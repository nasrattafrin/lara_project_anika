<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobTransfer;
use App\Models\ProductionJob;
use App\Models\Unit;
use App\Models\User;
use App\Services\TransferService;
use DomainException;
use Illuminate\Http\Request;

class JobTransferController extends Controller
{
    public function __construct(private TransferService $service) {}

    // ---------------- access helpers ----------------

    private function isPress(): bool
    {
        return auth()->user()->role === User::ROLE_PRESS_RESPONSIBLE;
    }

    private function isManagerOf(?int $unitId): bool
    {
        $user = auth()->user();

        return $user->role === User::ROLE_UNIT_MANAGER
            && $user->unit_id
            && (int) $user->unit_id === (int) $unitId;
    }

    private function canSource(JobTransfer $t): bool
    {
        return $this->isPress() || $this->isManagerOf($t->from_unit_id);
    }

    private function canTarget(JobTransfer $t): bool
    {
        return $this->isPress() || $this->isManagerOf($t->to_unit_id);
    }

    private function visible()
    {
        $user = auth()->user();
        $query = JobTransfer::with(['job.order', 'fromUnit', 'toUnit']);

        if ($user->role === User::ROLE_UNIT_MANAGER) {
            $query->where(function ($q) use ($user) {
                $q->where('from_unit_id', $user->unit_id)->orWhere('to_unit_id', $user->unit_id);
            });
        }

        return $query;
    }

    private function find($id): JobTransfer
    {
        return $this->visible()->findOrFail($id);
    }

    private function run(callable $action, $id, string $success)
    {
        try {
            $action();
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('transfers.show', $id)->with('success', $success);
    }

    // ---------------- pages ----------------

    public function index(Request $request)
    {
        $query = $this->visible()->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transfers = $query->paginate(15)->withQueryString();

        return view('transfers.index', compact('transfers'));
    }

    /** Request form: only the manager of the job's current unit */
    public function create($jobId)
    {
        $user = auth()->user();

        abort_unless($user->role === User::ROLE_UNIT_MANAGER && $user->unit_id, 403, 'Only a unit manager can request a transfer.');

        $job = ProductionJob::with('order.items')
            ->whereIn('unit_id', Unit::select('id'))
            ->where('unit_id', $user->unit_id)
            ->findOrFail($jobId);

        $targets = $this->service->eligibleTargets($job);

        return view('transfers.create', compact('job', 'targets'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        abort_unless($user->role === User::ROLE_UNIT_MANAGER && $user->unit_id, 403, 'Only a unit manager can request a transfer.');

        $data = $request->validate([
            'production_job_id' => 'required|integer',
            'to_unit_id' => 'required|integer',
            'reason' => 'required|string|max:255',
            'remaining_quantity' => 'required|integer|min:1',
        ]);

        $job = ProductionJob::whereIn('unit_id', Unit::select('id'))
            ->where('unit_id', $user->unit_id)
            ->findOrFail($data['production_job_id']);

        try {
            $transfer = $this->service->request(
                $job,
                (int) $data['to_unit_id'],
                $data['reason'],
                (int) $data['remaining_quantity']
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('transfers.show', $transfer->id)
            ->with('success', 'Transfer requested. Waiting for approval.');
    }

    public function show($id)
    {
        $transfer = $this->find($id);
        $transfer->load(['requester', 'decider', 'handoverUser', 'receiver']);

        return view('transfers.show', [
            'transfer' => $transfer,
            'canSource' => $this->canSource($transfer),
            'canTarget' => $this->canTarget($transfer),
        ]);
    }

    // ---------------- actions ----------------

    public function approve(Request $request, $id)
    {
        $transfer = $this->find($id);
        abort_unless($this->canTarget($transfer), 403, 'Only the receiving unit manager or the press responsible can approve.');

        $data = $request->validate(['decision_note' => 'nullable|string|max:255']);

        return $this->run(fn () => $this->service->approve($transfer, $data['decision_note'] ?? null), $id, 'Transfer approved.');
    }

    public function reject(Request $request, $id)
    {
        $transfer = $this->find($id);
        abort_unless($this->canTarget($transfer), 403, 'Only the receiving unit manager or the press responsible can reject.');

        $data = $request->validate(['decision_note' => 'required|string|max:255']);

        return $this->run(fn () => $this->service->reject($transfer, $data['decision_note']), $id, 'Transfer rejected.');
    }

    public function cancel($id)
    {
        $transfer = $this->find($id);
        abort_unless($this->canSource($transfer), 403, 'Only the source unit manager or the press responsible can cancel.');

        return $this->run(fn () => $this->service->cancel($transfer), $id, 'Transfer cancelled.');
    }

    public function handover(Request $request, $id)
    {
        $transfer = $this->find($id);
        abort_unless($this->canSource($transfer), 403, 'Only the source unit manager or the press responsible can hand over.');

        $data = $request->validate([
            'handover_quantity' => 'required|integer|min:1',
            'handover_note' => 'nullable|string|max:255',
        ]);

        return $this->run(
            fn () => $this->service->handover($transfer, (int) $data['handover_quantity'], $data['handover_note'] ?? null),
            $id,
            'Job handed over. It is now in transit.'
        );
    }

    public function receive(Request $request, $id)
    {
        $transfer = $this->find($id);
        abort_unless($this->canTarget($transfer), 403, 'Only the receiving unit manager or the press responsible can receive.');

        $data = $request->validate([
            'received_quantity' => 'required|integer|min:0',
            'receive_note' => 'nullable|string|max:255',
        ]);

        return $this->run(
            fn () => $this->service->receive($transfer, (int) $data['received_quantity'], $data['receive_note'] ?? null),
            $id,
            'Job received. Production can resume in the target unit.'
        );
    }
}