@extends('layouts.master')

@section('title', 'Request Transfer')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Request Transfer: {{ $job->job_number }}</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Job</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr><th>Order</th><td>{{ $job->order->order_number ?? '—' }}</td></tr>
                        <tr><th>Stage</th><td>{{ ucfirst($job->status) }}</td></tr>
                        <tr><th>Quantity</th><td>{{ number_format($job->quantity) }}</td></tr>
                        <tr><th>Deadline</th><td>{{ $job->deadline?->format('d M Y') ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="x_panel">
                <div class="x_title"><h2>Transfer details</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif

                    @if(empty($targets))
                        <div class="alert alert-warning">
                            No other unit can run this job. A unit needs an active machine for the printing type of this order.
                        </div>
                        <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-default">Back to job</a>
                    @else
                        <form action="{{ route('transfers.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="production_job_id" value="{{ $job->id }}">

                            <div class="form-group">
                                <label>Target unit <span class="text-danger">*</span></label>
                                <select name="to_unit_id" class="form-control" required>
                                    @foreach($targets as $t)
                                        <option value="{{ $t['unit']->id }}" @selected(old('to_unit_id') == $t['unit']->id)>
                                            {{ $t['unit']->name }}: backlog {{ number_format($t['backlog']) }} pcs,
                                            about {{ $t['days'] }} days to finish
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Only units with a matching active machine are listed, fastest first.</small>
                            </div>
                            <div class="form-group">
                                <label>Remaining quantity <span class="text-danger">*</span></label>
                                <input type="number" name="remaining_quantity" class="form-control" min="1"
                                       max="{{ $job->quantity }}" value="{{ old('remaining_quantity', $job->quantity) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Reason <span class="text-danger">*</span></label>
                                <input type="text" name="reason" class="form-control" value="{{ old('reason') }}"
                                       placeholder="e.g. Machine breakdown, unit overloaded" required>
                            </div>
                            <button class="btn btn-warning"><i class="fa fa-exchange"></i> Request Transfer</button>
                            <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-default">Cancel</a>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection