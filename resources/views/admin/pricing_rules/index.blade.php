@extends('layouts.master')

@section('title', 'Pricing Rules')

@section('content')
    <div class="page-title">
        <div class="title_left"><h3>Pricing Rules</h3></div>
        <div class="title_right">
            <a href="{{ route('pricing-rules.create') }}" class="btn btn-primary pull-right">
                <i class="fa fa-plus"></i> Add Rule
            </a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="alert alert-info">
        Price per order item = (material + printing + finishing) &times; quantity, plus profit %, then tax % on top.
        One active rule is used for each printing type.
    </div>

    <div class="x_panel">
        <div class="x_content">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Printing type</th>
                        <th>Material / pc</th>
                        <th>Printing / pc</th>
                        <th>Finishing / pc</th>
                        <th>Cost / pc</th>
                        <th>Profit</th>
                        <th>Tax</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rules as $r)
                        <tr>
                            <td>{{ $r->typeLabel() }}</td>
                            <td>৳{{ number_format($r->material_cost, 4) }}</td>
                            <td>৳{{ number_format($r->printing_cost, 4) }}</td>
                            <td>৳{{ number_format($r->finishing_cost, 4) }}</td>
                            <td><strong>৳{{ number_format($r->baseCostPerPiece(), 4) }}</strong></td>
                            <td>{{ $r->profit_percent }}%</td>
                            <td>{{ $r->tax_percent }}%</td>
                            <td>
                                <span class="label label-{{ $r->is_active ? 'success' : 'default' }}">
                                    {{ $r->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pricing-rules.edit', $r) }}" class="btn btn-xs btn-info">Edit</a>
                                <form action="{{ route('pricing-rules.destroy', $r) }}" method="POST" style="display:inline;"
                                      onsubmit="return confirm('Delete this pricing rule?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                No pricing rules yet. Add one for each printing type, otherwise quotations cannot be generated.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection