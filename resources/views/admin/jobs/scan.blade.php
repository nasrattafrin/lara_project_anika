@extends('layouts.master')

@section('title', 'Scan ' . $job->job_number)

@section('content')
    @php
        $role = auth()->user()->role;
        $stages = ['queued' => 'Queued', 'printing' => 'Printing', 'qc' => 'Quality check', 'ready' => 'Ready', 'delivered' => 'Delivered'];
        $keys = array_keys($stages);
        $currentIndex = array_search($job->status, $keys);
        $next = $job->nextStatus();
        $buttonText = [
            'printing' => 'Start Printing',
            'qc' => 'Send to QC',
            'ready' => 'Pass QC (Mark Ready)',
            'delivered' => 'Confirm Delivery',
        ];
        $canAdvance = $next && !$inTransit && !($next === 'delivered' && $role === 'operator');
        $overdue = $job->deadline && $job->deadline->isPast() && $job->status !== 'delivered';
        $order = $job->order;
    @endphp

    <div class="x_panel text-center" style="margin-top:10px;">
        <div class="x_content">
            <div class="text-muted">Job</div>
            <div style="font-size:34px; font-weight:bold; line-height:1.1;">{{ $job->job_number }}</div>
            <div style="margin-top:8px;">
                <span class="label label-primary" style="font-size:16px; padding:8px 16px;">{{ $stages[$job->status] ?? ucfirst($job->status) }}</span>
            </div>
            @if($overdue)
                <div class="alert alert-danger" style="margin:12px 0 0;">
                    <i class="fa fa-exclamation-triangle"></i> Deadline passed on {{ $job->deadline->format('d M Y') }}
                </div>
            @endif
        </div>
    </div>

    {{-- Stage progress --}}
    <div class="x_panel text-center">
        <div class="x_content">
            @foreach($stages as $key => $label)
                @php $i = array_search($key, $keys); @endphp
                <span class="label label-{{ $i < $currentIndex ? 'success' : ($i == $currentIndex ? 'primary' : 'default') }}"
                      style="display:inline-block; margin:2px; padding:6px 10px;">{{ $label }}</span>
            @endforeach
        </div>
    </div>

    {{-- Actions --}}
    <div class="x_panel">
        <div class="x_content">
            @if($inTransit)
                <div class="alert alert-warning" style="margin-bottom:0;">
                    This job is in transit between units. The stage cannot change until the receiving unit confirms the transfer.
                </div>
            @elseif(!$next)
                <div class="alert alert-success" style="margin-bottom:0;">This job is delivered. Nothing more to do.</div>
            @elseif($canAdvance)
                <form action="{{ route('jobs.advance', $job->id) }}" method="POST" class="stage-form">
                    @csrf
                    <input type="hidden" name="via" value="scan">
                    <input type="hidden" name="from" value="{{ $job->status }}">
                    <button class="btn btn-success btn-lg btn-block" style="padding:18px; font-size:20px;">
                        <i class="fa fa-check"></i> {{ $buttonText[$next] }}
                    </button>
                </form>
            @else
                <div class="alert alert-info" style="margin-bottom:0;">
                    The next step is delivery. A unit manager or the press responsible confirms it.
                </div>
            @endif

            @if($job->status === 'qc' && !$inTransit)
                <hr>
                <form action="{{ route('jobs.rework', $job->id) }}" method="POST" class="stage-form">
                    @csrf
                    <input type="hidden" name="via" value="scan">
                    <div class="form-group">
                        <label>QC failed? Enter the reason</label>
                        <input type="text" name="note" class="form-control input-lg" placeholder="e.g. Colour mismatch" required>
                    </div>
                    <button class="btn btn-danger btn-lg btn-block"><i class="fa fa-undo"></i> Send for Rework</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Job details --}}
    <div class="x_panel">
        <div class="x_title"><h2>Details</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <table class="table table-bordered">
                <tr><th>Order</th><td>{{ $order->order_number ?? '—' }}</td></tr>
                @foreach($order->items ?? [] as $item)
                    <tr>
                        <th>Product</th>
                        <td>
                            {{ $item->product_name }}
                            <br><small class="text-muted">{{ \App\Models\Machine::TYPES[$item->process_type] ?? '' }}</small>
                        </td>
                    </tr>
                @endforeach
                <tr><th>Quantity</th><td>{{ number_format($job->quantity) }}</td></tr>
                <tr><th>Unit</th><td>{{ $job->unit->name ?? '—' }}</td></tr>
                <tr><th>Deadline</th><td>{{ $job->deadline?->format('d M Y') ?? '—' }}</td></tr>
                <tr><th>Rework count</th><td>{{ $job->rework_count }}</td></tr>
                @if($order && $order->notes)
                    <tr><th>Order notes</th><td>{{ $order->notes }}</td></tr>
                @endif
            </table>

            <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-default"><i class="fa fa-list"></i> Full job page</a>
            <a href="{{ route('jobs.card', $job->id) }}" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Job card</a>
        </div>
    </div>

    {{-- Latest history --}}
    <div class="x_panel">
        <div class="x_title"><h2>Latest changes</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <table class="table table-striped">
                <tbody>
                    @foreach($job->logs->take(4) as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M H:i') }}</td>
                            <td>{{ $log->from_status ?? '—' }} &rarr; <strong>{{ $log->to_status }}</strong></td>
                            <td>{{ $log->actor->name ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // A second tap on a slow phone must not send the form twice
    document.querySelectorAll('.stage-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            form.querySelectorAll('button').forEach(function (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving...';
            });
        });
    });
</script>
@endpush