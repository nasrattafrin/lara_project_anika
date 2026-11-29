@extends('layouts.master')

@section('title', 'New Order')

@section('content')
    <div class="page-title"><div class="title_left"><h3>New Order Request</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif

                    <div class="alert alert-info">
                        Send your request and the printing press will reply with a quotation.
                        You can accept it from the order page.
                    </div>

                    <form action="{{ route('portal.orders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Product <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" class="form-control"
                                   value="{{ old('product_name') }}" placeholder="e.g. Business cards" required>
                        </div>
                        <div class="form-group">
                            <label>Printing type <span class="text-danger">*</span></label>
                            <select name="process_type" class="form-control" required>
                                @foreach(\App\Models\Machine::TYPES as $key => $label)
                                    <option value="{{ $key }}" @selected(old('process_type') == $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control"
                                   value="{{ old('quantity', 1000) }}" min="1" required>
                        </div>
                        <div class="form-group">
                            <label>Needed by <span class="text-danger">*</span></label>
                            <input type="date" name="deadline" class="form-control"
                                   value="{{ old('deadline', now()->addDays(10)->format('Y-m-d')) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes" class="form-control" rows="3"
                                      placeholder="Size, paper, finishing or anything else we should know">{{ old('notes') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Artwork (optional)</label>
                            <input type="file" name="artwork" class="form-control" accept=".pdf,.png,.jpg,.jpeg,.tif,.tiff">
                            <small class="text-muted">PDF, PNG, JPG or TIFF, up to 10 MB. You can upload more versions later.</small>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fa fa-paper-plane"></i> Send Request</button>
                        <a href="{{ route('portal.orders.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection