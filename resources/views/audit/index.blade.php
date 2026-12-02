@extends('layouts.master')

@section('title', 'Audit Log')

@section('content')
    @php
        $isPlatform = auth()->user()->role === 'platform_admin';
        $colors = [
            'auth' => 'default', 'order' => 'primary', 'quotation' => 'info', 'allocation' => 'warning',
            'invoice' => 'success', 'payment' => 'success', 'payroll' => 'danger', 'stock' => 'info',
            'transfer' => 'warning', 'tenant' => 'danger', 'employee' => 'primary', 'leave' => 'default',
        ];
    @endphp

    <div class="page-title"><div class="title_left"><h3>Audit Log</h3></div></div>
    <div class="clearfix"></div>

    <div class="x_panel">
        <div class="x_content">
            <form method="GET" class="form-inline" style="margin-bottom:15px;">
                <select name="action" class="form-control">
                    <option value="">All actions</option>
                    @foreach($groups as $g)
                        <option value="{{ $g }}" @selected(request('action') === $g)>{{ ucfirst($g) }}</option>
                    @endforeach
                </select>
                <input type="text" name="user" class="form-control" placeholder="User name" value="{{ request('user') }}">
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                <button class="btn btn-default">Filter</button>
                <a href="{{ route('audit.index') }}" class="btn btn-link">Reset</a>
            </form>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Time</th>
                        @if($isPlatform)<th>Press</th>@endif
                        <th>User</th><th>Action</th><th>Description</th><th>IP</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php $group = explode('.', $log->action)[0]; @endphp
                        <tr>
                            <td style="white-space:nowrap;">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            @if($isPlatform)<td>{{ $log->tenant->name ?? '—' }}</td>@endif
                            <td>{{ $log->user->name ?? 'System' }}</td>
                            <td><span class="label label-{{ $colors[$group] ?? 'default' }}">{{ $log->action }}</span></td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->ip_address }}</td>
                            <td>
                                @if($log->meta)
                                    <details>
                                        <summary>Details</summary>
                                        <pre style="font-size:11px; max-width:320px; white-space:pre-wrap;">{{ json_encode($log->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No audit entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $logs->links() }}
        </div>
    </div>
@endsection