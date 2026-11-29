@extends('layouts.master')

@section('title', 'Edit Order')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Edit Order {{ $order->order_number }}</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif

                    <p class="text-muted">
                        Status: <strong>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</strong>.
                        Status changes automatically as the order moves through the workflow.
                    </p>

                    <form action="{{ route('orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Deadline <span class="text-danger">*</span></label>
                            <input type="date" name="deadline" class="form-control"
                                   value="{{ old('deadline', $order->deadline?->format('Y-m-d')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $order->notes) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Update</button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection