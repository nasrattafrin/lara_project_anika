<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Track your order')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #eef1f4; color: #222; }
        .wrap { max-width: 560px; margin: 0 auto; padding: 20px 14px 40px; }
        .brand { text-align: center; font-size: 13px; letter-spacing: 3px; color: #2a3f54; font-weight: bold; margin: 8px 0 16px; }
        .card { background: #fff; border-radius: 10px; padding: 22px; box-shadow: 0 2px 10px rgba(0,0,0,.07); }
        h1 { margin: 0 0 4px; font-size: 22px; color: #2a3f54; }
        .muted { color: #777; font-size: 13px; }
        input[type=text] { width: 100%; padding: 14px; font-size: 20px; text-align: center; letter-spacing: 3px;
            text-transform: uppercase; border: 2px solid #cfd6dd; border-radius: 8px; }
        button { width: 100%; margin-top: 12px; padding: 14px; font-size: 16px; border: 0; border-radius: 8px;
            background: #2a3f54; color: #fff; cursor: pointer; }
        .alert { background: #fdecea; color: #a12a1f; border-radius: 8px; padding: 12px; margin-bottom: 14px; font-size: 14px; }
        .meta { width: 100%; border-collapse: collapse; margin: 14px 0; font-size: 14px; }
        .meta td { padding: 7px 0; border-bottom: 1px solid #eee; }
        .meta td:last-child { text-align: right; font-weight: bold; }
        .steps { list-style: none; margin: 18px 0 0; padding: 0; }
        .steps li { position: relative; padding: 0 0 18px 34px; font-size: 15px; color: #999; }
        .steps li:before { content: ""; position: absolute; left: 8px; top: 20px; bottom: -2px; width: 2px; background: #dde2e7; }
        .steps li:last-child:before { display: none; }
        .steps li .dot { position: absolute; left: 0; top: 1px; width: 18px; height: 18px; border-radius: 50%;
            background: #dde2e7; border: 3px solid #fff; box-shadow: 0 0 0 1px #dde2e7; }
        .steps li.done { color: #1a7f4b; }
        .steps li.done .dot { background: #1a9e55; box-shadow: 0 0 0 1px #1a9e55; }
        .steps li.done:before { background: #1a9e55; }
        .steps li.current { color: #2a3f54; font-weight: bold; }
        .steps li.current .dot { background: #2a3f54; box-shadow: 0 0 0 4px rgba(42,63,84,.2); }
        .steps small { display: block; font-weight: normal; color: #777; margin-top: 2px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; }
        .badge.ok { background: #e3f6ec; color: #1a7f4b; }
        .badge.run { background: #e7edf3; color: #2a3f54; }
        .badge.bad { background: #fdecea; color: #a12a1f; }
        .foot { text-align: center; margin-top: 18px; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="brand">PRINTNEXUS</div>
        @yield('content')
        <div class="foot">Order tracking by PrintNexus</div>
    </div>
</body>
</html>