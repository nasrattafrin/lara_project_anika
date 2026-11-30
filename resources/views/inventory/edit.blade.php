@extends('layouts.master')

@section('title', 'Edit Inventory Item')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Edit {{ $item->name }}</h3></div></div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-8">
            <div class="x_panel">
                <div class="x_content">
                    <div class="alert alert-info">
                        Stock quantity cannot be edited here. Post a receipt, issue or adjustment from the item page so every change is recorded.
                    </div>
                    <form action="{{ route('inventory.update', $item->id) }}" method="POST">
                        @csrf @method('PUT')
                        @include('inventory._form')
                        <button class="btn btn-success"><i class="fa fa-save"></i> Update</button>
                        <a href="{{ route('inventory.show', $item->id) }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection