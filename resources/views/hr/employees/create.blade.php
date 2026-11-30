@extends('layouts.master')

@section('title', 'Add Employee')

@section('content')
    <div class="page-title"><div class="title_left"><h3>Add Employee</h3></div></div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <form action="{{ route('hr.employees.store') }}" method="POST">
                @csrf
                @include('hr.employees._form')
                <button class="btn btn-success"><i class="fa fa-save"></i> Save</button>
                <a href="{{ route('hr.employees.index') }}" class="btn btn-default">Cancel</a>
            </form>
        </div>
    </div>
@endsection