@extends('layouts.master')

@section('title', 'Add Inventory Item')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Add Inventory Item</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_content">
                    <form action="{{ route('inventory.store') }}" method="POST">
                        @csrf
                        @include('inventory._form')
                        <div class="form-group">
                            <label>Opening stock (optional)</label>
                            <input type="number" step="0.001" min="0" name="opening_quantity" class="form-control"
                                   value="{{ old('opening_quantity', 0) }}">
                            <small class="text-muted">Saved as a receipt with the reference "Opening balance".</small>
                        </div>
                        <button class="btn btn-success"><i class="fa fa-save"></i> Save</button>
                        <a href="{{ route('inventory.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection