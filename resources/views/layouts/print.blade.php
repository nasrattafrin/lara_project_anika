<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        @page { size: A4; margin: 14mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #222; margin: 0; background: #eee; font-size: 13px; }
        .toolbar { max-width: 900px; margin: 16px auto 0; text-align: right; }
        .toolbar a, .toolbar button {
            display: inline-block; padding: 8px 16px; border: 0; border-radius: 4px; cursor: pointer;
            background: #2a3f54; color: #fff; text-decoration: none; font-size: 14px; margin-left: 6px;
        }
        .toolbar a.light { background: #999; }
        .sheet { max-width: 900px; margin: 12px auto 30px; background: #fff; padding: 36px; }
        .head { display: flex; justify-content: space-between; border-bottom: 3px solid #2a3f54; padding-bottom: 14px; margin-bottom: 18px; }
        .head h1 { margin: 0; font-size: 24px; color: #2a3f54; letter-spacing: 1px; }
        .muted { color: #777; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #f1f3f5; text-align: left; padding: 7px 8px; font-size: 11px; text-transform: uppercase; }
        td { padding: 7px 8px; border-bottom: 1px solid #e6e6e6; }
        .r { text-align: right; }
        .total td { font-weight: bold; border-top: 2px solid #2a3f54; }
        .net { background: #f1f3f5; font-size: 18px; font-weight: bold; }
        .sign { display: flex; justify-content: space-between; margin-top: 60px; }
        .sign div { width: 30%; border-top: 1px solid #555; padding-top: 6px; text-align: center; font-size: 12px; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { margin: 0; padding: 0; max-width: none; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="light">Back</a>
        <button onclick="window.print()">Print / Save as PDF</button>
    </div>
    <div class="sheet">
        @yield('content')
    </div>
</body>
</html>