@extends('layouts.public')

@section('title', 'Track your order')

@section('content')
    <div class="card">
        <h1>Track your order</h1>
        <p class="muted">Enter the tracking code from your invoice or from the printing press. No login needed.</p>

        @if($notFound)
            <div class="alert">
                We could not find an order for this code. Please check the code and try again.
            </div>
        @endif

        <form method="GET" action="{{ route('track.index') }}">
            <input type="text" name="code" value="{{ $code && $code !== 'invalid' ? $code : '' }}"
                   placeholder="XXXXX-XXXXX" maxlength="14" autocomplete="off" autofocus required>
            <button type="submit">Track order</button>
        </form>
    </div>
@endsection