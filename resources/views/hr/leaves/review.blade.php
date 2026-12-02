@extends('layouts.master')

@section('title', 'Review Leave Request')

@section('content')
    @php
        $rows = $analysis['rows'];
        $levels = ['ok' => ['success', 'Safe'], 'warn' => ['warning', 'Caution'], 'danger' => ['danger', 'Risky']];
        $checked = session()->hasOldInput() ? (array) old('dates', []) : $analysis['suggested'];
        $employee = $leave->employee;
        $alertClass = ['all' => 'success', 'partial' => 'info', 'none' => 'danger'][$analysis['recommendation']];
    @endphp

    <div class="page-title">
        <div class="title_left"><h3>Review Leave Request</h3></div>
        <div class="title_right">
            <a href="{{ route('hr.leaves.index') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-4">
            <div class="x_panel">
                <div class="x_title"><h2>Request</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <tr><th>Employee</th><td>{{ $employee->name }} ({{ $employee->employee_code }})</td></tr>
                        <tr><th>Unit</th><td>{{ $employee->unit->name ?? '—' }}</td></tr>
                        <tr><th>Team size</th><td>{{ $analysis['team_size'] }} active staff</td></tr>
                        <tr><th>Type</th><td>{{ ucfirst($leave->type) }}</td></tr>
                        <tr>
                            <th>Requested</th>
                            <td>{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }} ({{ $leave->days }} day(s))</td>
                        </tr>
                        <tr><th>Reason</th><td>{{ $leave->reason }}</td></tr>
                        @if($analysis['quota_remaining'] !== null)
                            <tr>
                                <th>Paid leave balance</th>
                                <td>
                                    {{ $analysis['quota_remaining'] }} day(s) left
                                    <br><small class="text-muted">This request is not counted in the balance.</small>
                                </td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="alert alert-{{ $alertClass }}">
                <strong><i class="fa fa-lightbulb-o"></i> Suggestion:</strong> {{ $analysis['summary'] }}
                <div style="margin-top:8px;">
                    <button type="button" class="btn btn-sm btn-default" id="btn-suggest"><i class="fa fa-magic"></i> Apply suggestion</button>
                    <button type="button" class="btn btn-sm btn-default" id="btn-all">Select all</button>
                    <button type="button" class="btn btn-sm btn-default" id="btn-none">Select none</button>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger"><ul style="margin-bottom:0;">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif

            <form action="{{ route('hr.leaves.approve', $leave->id) }}" method="POST" id="leave-form"
                  data-suggested='@json($analysis['suggested'])'>
                @csrf

                <div class="x_panel">
                    <div class="x_title">
                        <h2>Days: <span id="selected-count">0</span> of {{ count($rows) }} selected</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <table class="table table-hover">
                            <thead>
                                <tr><th style="width:40px;"></th><th>Day</th><th>Risk</th><th style="width:160px;">Team present</th><th>Why</th></tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $row)
                                    @php [$color, $text] = $levels[$row['level']]; @endphp
                                    <tr class="{{ $row['level'] === 'danger' ? 'danger' : '' }}">
                                        <td>
                                            <input type="checkbox" class="day-box" name="dates[]" value="{{ $row['date'] }}"
                                                   @checked(in_array($row['date'], $checked, true))>
                                        </td>
                                        <td><strong>{{ $row['label'] }}</strong></td>
                                        <td><span class="label label-{{ $color }}">{{ $text }}</span></td>
                                        <td>
                                            <div class="progress" style="margin-bottom:2px; height:8px;">
                                                <div class="progress-bar progress-bar-{{ $color }}" style="width: {{ $row['coverage'] }}%;"></div>
                                            </div>
                                            <small>{{ $row['available'] }} of {{ $row['team_size'] }} ({{ $row['coverage'] }}%)</small>
                                        </td>
                                        <td>
                                            <ul style="margin:0; padding-left:16px; font-size:12px;">
                                                @foreach($row['notes'] as $note)
                                                    <li>{{ $note }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div id="partial-options" style="display:none;">
                            <div class="alert alert-warning">
                                You are approving fewer days than requested. A note is required.
                            </div>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="rest_as_unpaid" value="1" @checked(old('rest_as_unpaid'))>
                                    Count the days that are not approved as <strong>unpaid leave</strong>
                                    (use this if the employee will be away anyway, the salary is deducted for these days)
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Decision note</label>
                            <input type="text" name="decision_note" id="decision-note" class="form-control" maxlength="255"
                                   value="{{ old('decision_note') }}" placeholder="e.g. Two jobs are due on those days">
                        </div>

                        <button class="btn btn-success" id="approve-submit"><i class="fa fa-check"></i> Approve selected days</button>
                    </div>
                </div>
            </form>

            <div class="x_panel">
                <div class="x_title"><h2>Reject the whole request</h2><div class="clearfix"></div></div>
                <div class="x_content">
                    <form action="{{ route('hr.leaves.reject', $leave->id) }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="decision_note" class="form-control" placeholder="Reason (required)" required>
                            <span class="input-group-btn">
                                <button class="btn btn-danger"><i class="fa fa-times"></i> Reject</button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('leave-form');
        var boxes = Array.prototype.slice.call(document.querySelectorAll('.day-box'));
        var suggested = JSON.parse(form.getAttribute('data-suggested'));
        var counter = document.getElementById('selected-count');
        var partialBox = document.getElementById('partial-options');
        var note = document.getElementById('decision-note');
        var submit = document.getElementById('approve-submit');

        function refresh() {
            var selected = boxes.filter(function (b) { return b.checked; }).length;
            var partial = selected > 0 && selected < boxes.length;

            counter.textContent = selected;
            partialBox.style.display = partial ? 'block' : 'none';
            note.required = partial;
            submit.disabled = selected === 0;
        }

        function setAll(fn) {
            boxes.forEach(function (b) { b.checked = fn(b); });
            refresh();
        }

        boxes.forEach(function (b) { b.addEventListener('change', refresh); });

        document.getElementById('btn-suggest').addEventListener('click', function () {
            setAll(function (b) { return suggested.indexOf(b.value) !== -1; });
        });
        document.getElementById('btn-all').addEventListener('click', function () {
            setAll(function () { return true; });
        });
        document.getElementById('btn-none').addEventListener('click', function () {
            setAll(function () { return false; });
        });

        form.addEventListener('submit', function () {
            submit.disabled = true;
            submit.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving...';
        });

        refresh();
    })();
</script>
@endpush