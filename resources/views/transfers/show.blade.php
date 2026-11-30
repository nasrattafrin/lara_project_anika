@extends('layouts.master')

@section('title', 'Transfer #' . $transfer->id)

@section('content')
    @php
        $colors = [
            'requested' => 'info', 'approved' => 'primary', 'handed_over' => 'warning',
            'completed' => 'success', 'rejected' => 'danger', 'cancelled' => 'default',
        ];
        $steps = ['requested' => 'Requested', 'approved' => 'Approved', 'handed_over' => 'Handed over', 'completed' => 'Received'];
        $stepKeys = array_keys($steps);
        $current = array_search($transfer->status, $stepKeys);
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Transfer #{{ $transfer->id }}</h3></div>
        <div class="title_right">
            <a href="{{ route('transfers.index') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content text-center">
            @if(in_array($transfer->status, ['rejected', 'cancelled']))
                <span class="label label-{{ $colors[$transfer->status] }}" style="font-size:14px; padding:8px 14px;">
                    {{ ucfirst($transfer->status) }}
                </span>
                @if($transfer->decision_note)
                    <p class="text-muted" style="margin-top:10px;">{{ $transfer->decision_note }}</p>
                @endif
            @else
                @foreach($steps as $key => $label)
                    @php $i = array_search($key, $stepKeys); @endphp
                    <span class="label label-{{ $i < $current || $transfer->status === 'completed' ? 'success' : ($i == $current ? 'primary' : 'default') }}"
                          style="font-size:13px; padding:7px 12px; margin:2px; display:inline-block;">{{ $label }}</span>
                    @if(!$loop->last) <i class="fa fa-angle-right text-muted"></i> @endif
                @endforeach
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Details</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr><th>Job</th><td>{{ $transfer->job->job_number ?? '—' }} ({{ $transfer->job->order->order_number ?? '—' }})</td></tr>
                        <tr><th>From</th><td>{{ $transfer->fromUnit->name ?? '—' }}</td></tr>
                        <tr><th>To</th><td>{{ $transfer->toUnit->name ?? '—' }}</td></tr>
                        <tr><th>Reason</th><td>{{ $transfer->reason }}</td></tr>
                        <tr><th>Remaining quantity</th><td>{{ number_format($transfer->remaining_quantity) }}</td></tr>
                        <tr><th>Requested by</th><td>{{ $transfer->requester->name ?? '—' }}, {{ $transfer->created_at->format('d M Y H:i') }}</td></tr>
                        @if($transfer->decided_at)
                            <tr><th>Decision</th><td>{{ $transfer->decider->name ?? '—' }}, {{ $transfer->decided_at->format('d M Y H:i') }}</td></tr>
                        @endif
                        @if($transfer->handed_over_at)
                            <tr>
                                <th>Handover</th>
                                <td>
                                    {{ number_format($transfer->handover_quantity) }} pcs by {{ $transfer->handoverUser->name ?? '—' }},
                                    {{ $transfer->handed_over_at->format('d M Y H:i') }}
                                    @if($transfer->handover_note)<br><small class="text-muted">{{ $transfer->handover_note }}</small>@endif
                                </td>
                            </tr>
                        @endif
                        @if($transfer->completed_at)
                            <tr>
                                <th>Received</th>
                                <td>
                                    {{ number_format($transfer->received_quantity) }} pcs by {{ $transfer->receiver->name ?? '—' }},
                                    {{ $transfer->completed_at->format('d M Y H:i') }}
                                    @if($transfer->received_quantity !== $transfer->handover_quantity)
                                        <span class="label label-warning">Quantity differs</span>
                                    @endif
                                    @if($transfer->receive_note)<br><small class="text-muted">{{ $transfer->receive_note }}</small>@endif
                                </td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            {{-- requested: target approves or rejects, source can cancel --}}
            @if($transfer->status === 'requested')
                @if($canTarget)
                    <div class="x_panel">
                        <div class="x_title"><h2>Decision</h2><div class="clearfix"></div></div>
                        <div class="x_content">
                            <form action="{{ route('transfers.approve', $transfer->id) }}" method="POST" style="margin-bottom:12px;">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="decision_note" class="form-control" placeholder="Note (optional)">
                                    <span class="input-group-btn"><button class="btn btn-success"><i class="fa fa-check"></i> Approve</button></span>
                                </div>
                            </form>
                            <form action="{{ route('transfers.reject', $transfer->id) }}" method="POST">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="decision_note" class="form-control" placeholder="Rejection reason (required)" required>
                                    <span class="input-group-btn"><button class="btn btn-danger"><i class="fa fa-times"></i> Reject</button></span>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endif

            {{-- approved: source hands over --}}
            @if($transfer->status === 'approved' && $canSource)
                <div class="x_panel">
                    <div class="x_title"><h2>Handover</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        <form action="{{ route('transfers.handover', $transfer->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Quantity handed over (work in progress)</label>
                                <input type="number" name="handover_quantity" class="form-control" min="1"
                                       max="{{ $transfer->job->quantity }}" value="{{ $transfer->remaining_quantity }}" required>
                            </div>
                            <div class="form-group">
                                <label>Note (files, materials, condition)</label>
                                <input type="text" name="handover_note" class="form-control">
                            </div>
                            <button class="btn btn-warning"><i class="fa fa-truck"></i> Hand over job</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- handed over: target receives --}}
            @if($transfer->status === 'handed_over' && $canTarget)
                <div class="x_panel">
                    <div class="x_title"><h2>Receive</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        <form action="{{ route('transfers.receive', $transfer->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Quantity received (handed over: {{ number_format($transfer->handover_quantity) }})</label>
                                <input type="number" name="received_quantity" class="form-control" min="0"
                                       value="{{ $transfer->handover_quantity }}" required>
                            </div>
                            <div class="form-group">
                                <label>Note (required if the quantity differs)</label>
                                <input type="text" name="receive_note" class="form-control">
                            </div>
                            <button class="btn btn-success"><i class="fa fa-check"></i> Receive and resume production</button>
                        </form>
                    </div>
                </div>
            @endif

            @if(in_array($transfer->status, ['requested', 'approved']) && $canSource)
                <form action="{{ route('transfers.cancel', $transfer->id) }}" method="POST"
                      onsubmit="return confirm('Cancel this transfer?')">
                    @csrf
                    <button class="btn btn-default"><i class="fa fa-ban"></i> Cancel transfer</button>
                </form>
            @endif

            <a href="{{ route('jobs.show', $transfer->production_job_id) }}" class="btn btn-link">Open job history</a>
        </div>
    </div>
@endsection