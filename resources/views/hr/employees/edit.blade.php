@extends('layouts.master')

@section('title', 'Edit Employee')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Edit {{ $employee->name }}</h3></div></div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <form action="{{ route('hr.employees.update', $employee->id) }}" method="POST">
                @csrf @method('PUT')
                @include('hr.employees._form')
                <button class="btn btn-success"><i class="fa fa-save"></i> Update</button>
                <a href="{{ route('hr.employees.show', $employee->id) }}" class="btn btn-default">Cancel</a>
            </form>
        </div>
    </div>
@endsection