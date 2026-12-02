<?php

namespace App\Services;

use App\Models\JobStatusLog;
use App\Models\JobTransfer;
use App\Models\ProductionJob;
use App\Models\Unit;
use DomainException;
use Illuminate\Support\Facades\DB;

class TransferService
{
    private const MOVABLE_STATUSES = ['queued', 'printing'];

    /**
     * Units that can take this job: active, with an active machine
     * for every printing type the order needs.
     * Also returns backlog and estimated days (free time check).
     */
    public function eligibleTargets(ProductionJob $job): array
    {
        $job->loadMissing('order.items');

        $types = $job->order->items->pluck('process_type')->filter()->unique()->values()->all();

        $units = Unit::where('status', 'active')
            ->where('id', '!=', $job->unit_id)
            ->with(['machines' => fn ($q) => $q->where('status', 'active')])
            ->get();

        $targets = [];

        foreach ($units as $unit) {
            $machines = $unit->machines;

            if ($machines->isEmpty()) {
                continue;
            }

            $hasAllTypes = collect($types)->every(
                fn ($t) => $machines->where('process_type', $t)->isNotEmpty()
            );

            if (!$hasAllTypes) {
                continue;
            }

            $matching = empty($types) ? $machines : $machines->whereIn('process_type', $types);
            $capacity = (int) $matching->sum('capacity_per_day');

            if ($capacity <= 0) {
                continue;
            }

            $backlog = (int) ProductionJob::where('unit_id', $unit->id)
                ->whereIn('status', ['queued', 'printing'])
                ->sum('quantity');

            $targets[] = [
                'unit' => $unit,
                'capacity' => $capacity,
                'backlog' => $backlog,
                'days' => round(($backlog + (int) $job->quantity) / $capacity, 1),
            ];
        }

        usort($targets, fn ($a, $b) => $a['days'] <=> $b['days']);

        return $targets;
    }

    public function request(ProductionJob $job, int $toUnitId, string $reason, int $remaining): JobTransfer
    {
        return DB::transaction(function () use ($job, $toUnitId, $reason, $remaining) {
            $job = ProductionJob::whereKey($job->id)->lockForUpdate()->firstOrFail();

            if (!in_array($job->status, self::MOVABLE_STATUSES, true)) {
                throw new DomainException('Only queued or printing jobs can be transferred.');
            }

            if (JobTransfer::where('production_job_id', $job->id)->whereIn('status', JobTransfer::OPEN)->exists()) {
                throw new DomainException('This job already has an open transfer.');
            }

            if ($remaining < 1 || $remaining > (int) $job->quantity) {
                throw new DomainException('The remaining quantity must be between 1 and ' . $job->quantity . '.');
            }

            $eligible = collect($this->eligibleTargets($job))->pluck('unit.id')->all();

            if (!in_array($toUnitId, $eligible, true)) {
                throw new DomainException('The target unit cannot run this job (no matching active machine).');
            }

            $transfer = JobTransfer::create([
                'tenant_id' => Unit::whereKey($job->unit_id)->value('tenant_id'),
                'production_job_id' => $job->id,
                'from_unit_id' => $job->unit_id,
                'to_unit_id' => $toUnitId,
                'status' => 'requested',
                'reason' => $reason,
                'remaining_quantity' => $remaining,
                'requested_by' => auth()->id(),
            ]);

            $this->log($job, "Transfer #{$transfer->id} requested: {$reason}");

            return $transfer;
        });
    }

    public function approve(JobTransfer $transfer, ?string $note): void
    {
        DB::transaction(function () use ($transfer, $note) {
            $transfer = $this->lock($transfer);

            if ($transfer->status !== 'requested') {
                throw new DomainException('Only requested transfers can be approved.');
            }

            $transfer->update([
                'status' => 'approved',
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'decision_note' => $note,
            ]);

            $this->log($transfer->job, "Transfer #{$transfer->id} approved");
        });
    }

    public function reject(JobTransfer $transfer, string $note): void
    {
        DB::transaction(function () use ($transfer, $note) {
            $transfer = $this->lock($transfer);

            if ($transfer->status !== 'requested') {
                throw new DomainException('Only requested transfers can be rejected.');
            }

            $transfer->update([
                'status' => 'rejected',
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'decision_note' => $note,
            ]);

            $this->log($transfer->job, "Transfer #{$transfer->id} rejected: {$note}");
        });
    }

    public function cancel(JobTransfer $transfer): void
    {
        DB::transaction(function () use ($transfer) {
            $transfer = $this->lock($transfer);

            if (!in_array($transfer->status, ['requested', 'approved'], true)) {
                throw new DomainException('This transfer can no longer be cancelled.');
            }

            $transfer->update(['status' => 'cancelled']);

            $this->log($transfer->job, "Transfer #{$transfer->id} cancelled");
        });
    }

    /** Source unit hands the job over (custody leaves the source unit) */
    public function handover(JobTransfer $transfer, int $quantity, ?string $note): void
    {
        DB::transaction(function () use ($transfer, $quantity, $note) {
            $transfer = $this->lock($transfer);

            if ($transfer->status !== 'approved') {
                throw new DomainException('Only approved transfers can be handed over.');
            }

            if ($quantity < 1 || $quantity > (int) $transfer->job->quantity) {
                throw new DomainException('The handover quantity must be between 1 and ' . $transfer->job->quantity . '.');
            }

            $transfer->update([
                'status' => 'handed_over',
                'handover_by' => auth()->id(),
                'handover_quantity' => $quantity,
                'handover_note' => $note,
                'handed_over_at' => now(),
            ]);

            $this->log($transfer->job, "Transfer #{$transfer->id} handed over ({$quantity} pcs). Job is in transit");
        });
    }

    /** Target unit receives the job: it now belongs to the target unit and production resumes */
    public function receive(JobTransfer $transfer, int $quantity, ?string $note): void
    {
        DB::transaction(function () use ($transfer, $quantity, $note) {
            $transfer = $this->lock($transfer);

            if ($transfer->status !== 'handed_over') {
                throw new DomainException('Only handed over transfers can be received.');
            }

            if ($quantity < 0) {
                throw new DomainException('The received quantity cannot be negative.');
            }

            if ($quantity !== (int) $transfer->handover_quantity && empty($note)) {
                throw new DomainException('The received quantity differs from the handover quantity. Please add a note.');
            }

            $job = ProductionJob::whereKey($transfer->production_job_id)->lockForUpdate()->firstOrFail();

            if ((int) $job->unit_id !== (int) $transfer->from_unit_id) {
                throw new DomainException('The job is no longer in the source unit.');
            }

            $job->update(['unit_id' => $transfer->to_unit_id]);

            $transfer->update([
                'status' => 'completed',
                'received_by' => auth()->id(),
                'received_quantity' => $quantity,
                'receive_note' => $note,
                'completed_at' => now(),
            ]);

            $from = $transfer->fromUnit->name ?? 'unit ' . $transfer->from_unit_id;
            $to = $transfer->toUnit->name ?? 'unit ' . $transfer->to_unit_id;
            $diff = $quantity !== (int) $transfer->handover_quantity
                ? " (handed over {$transfer->handover_quantity}, received {$quantity})"
                : " ({$quantity} pcs)";

            $this->log($job, "Transfer #{$transfer->id} completed: {$from} to {$to}{$diff}");
        });
    }

    private function lock(JobTransfer $transfer): JobTransfer
    {
        $locked = JobTransfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();
        $locked->load('job', 'fromUnit', 'toUnit');

        return $locked;
    }

    /** Custody trail: the job history shows every transfer step */
       /** Custody trail: the job history and the audit log both show every transfer step */
    private function log(ProductionJob $job, string $note): void
    {
        JobStatusLog::create([
            'production_job_id' => $job->id,
            'actor_id' => auth()->id(),
            'from_status' => $job->status,
            'to_status' => $job->status,
            'note' => $note,
        ]);

        Audit::log('transfer.event', $job, $note);
    }
}