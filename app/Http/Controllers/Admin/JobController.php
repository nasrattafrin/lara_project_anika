<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobStatusLog;
use App\Models\JobTransfer;
use App\Models\ProductionJob;
use App\Models\Unit;
use App\Models\User;
use App\Services\Audit;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    /**
     * Jobs this user may see:
     * - tenant isolation comes from the Unit scope
     * - unit managers and operators see only the jobs of their own unit
     */
    private function visibleJobs()
    {
        $user = auth()->user();

        $query = ProductionJob::with(['unit', 'order.items'])
            ->whereIn('unit_id', Unit::select('id'));

        if (in_array($user->role, [User::ROLE_UNIT_MANAGER, User::ROLE_OPERATOR], true)) {
            $query->where('unit_id', $user->unit_id);
        }

        return $query;
    }

    private function inTransit(ProductionJob $job): bool
    {
        return JobTransfer::where('production_job_id', $job->id)->where('status', 'handed_over')->exists();
    }

    public function index(Request $request)
    {
        $query = $this->visibleJobs();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jobs = $query->latest()->paginate(15)->withQueryString();

        $noUnit = in_array(auth()->user()->role, [User::ROLE_UNIT_MANAGER, User::ROLE_OPERATOR], true)
            && !auth()->user()->unit_id;

        return view('admin.jobs.index', compact('jobs', 'noUnit'));
    }

    public function show($id)
    {
        $job = $this->visibleJobs()->with('logs.actor')->findOrFail($id);

        return view('admin.jobs.show', compact('job'));
    }

    /** Printable job card with a QR code that opens the scan page */
    public function card($id)
    {
        $job = $this->visibleJobs()->with(['order.items', 'order.files', 'unit.tenant'])->findOrFail($id);

        return view('admin.jobs.card', compact('job'));
    }

    /** Type a job number when there is no camera: goes to the same page the QR code opens */
    public function find(Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:30']);

        $code = strtoupper(trim($data['code']));

        if (!$this->visibleJobs()->where('job_number', $code)->exists()) {
            return back()->with('error', 'No job with this number was found in your unit.');
        }

        return redirect()->route('jobs.scan', $code);
    }

    /** Mobile friendly page that the QR code opens */
    public function scan(string $code)
    {
        $job = $this->visibleJobs()
            ->with(['logs.actor', 'order.items'])
            ->where('job_number', strtoupper($code))
            ->firstOrFail();

        $inTransit = $this->inTransit($job);

        return view('admin.jobs.scan', compact('job', 'inTransit'));
    }

    /**
     * Move to the next stage (queued, printing, qc, ready, delivered).
     * The optional "from" field makes a double tap harmless: the second request is refused.
     */
    public function advance(Request $request, $id)
    {
        $job = $this->visibleJobs()->findOrFail($id);
        $user = auth()->user();

        if ($this->inTransit($job)) {
            return back()->with('error', 'This job is in transit between units. Complete the transfer first.');
        }

        $next = $job->nextStatus();

        if (!$next) {
            return back()->with('error', 'This job is already delivered.');
        }

        // Delivery can only be confirmed by a manager or the press responsible
        if ($next === 'delivered' && $user->role === User::ROLE_OPERATOR) {
            abort(403, 'Operators cannot confirm delivery.');
        }

        $via = $request->input('via') === 'scan' ? ' via QR scan' : '';

        try {
            $this->moveTo($job, $next, 'Stage advanced' . $via, false, $request->input('from'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Job moved to: {$next}");
    }

    /** QC failed: send the job back to printing (qc -> printing) */
    public function rework(Request $request, $id)
    {
        $data = $request->validate([
            'note' => 'required|string|max:255',
        ]);

        $job = $this->visibleJobs()->findOrFail($id);

        if ($this->inTransit($job)) {
            return back()->with('error', 'This job is in transit between units. Complete the transfer first.');
        }

        if ($job->status !== 'qc') {
            return back()->with('error', 'Rework can only be requested from the QC stage.');
        }

        $via = $request->input('via') === 'scan' ? ' (via QR scan)' : '';

        try {
            $this->moveTo($job, 'printing', 'Rework: ' . $data['note'] . $via, true, 'qc');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Job sent back to printing for rework.');
    }

    private function moveTo(ProductionJob $job, string $to, string $note, bool $isRework = false, ?string $expectedFrom = null): void
    {
        DB::transaction(function () use ($job, $to, $note, $isRework, $expectedFrom) {
            // Lock the row: two quick taps can never move the job twice
            $job = ProductionJob::whereKey($job->id)->lockForUpdate()->firstOrFail();

            if ($expectedFrom !== null && $expectedFrom !== '' && $job->status !== $expectedFrom) {
                throw new DomainException("The job is already in the {$job->status} stage. Please check the current stage.");
            }

            $from = $job->status;

            $job->status = $to;

            if ($isRework) {
                $job->rework_count = $job->rework_count + 1;
            }
            if ($to === 'delivered') {
                $job->completed_at = now();
            }
            $job->save();

            JobStatusLog::create([
                'production_job_id' => $job->id,
                'actor_id'          => auth()->id(),
                'from_status'       => $from,
                'to_status'         => $to,
                'note'              => $note,
            ]);

            Audit::log('job.stage', $job, "Job {$job->job_number}: {$from} to {$to}", ['note' => $note]);

            // Keep the order status in step with the job
            $orderStatus = match ($to) {
                'printing'  => 'in_production',
                'qc'        => 'qc',
                'ready'     => 'ready',
                'delivered' => 'delivered',
                default     => null,
            };

            if ($orderStatus && $job->order) {
                $job->order->update(['status' => $orderStatus]);
            }
        });
    }
}