<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel Queue Learning') }}</title>
    <style>
        :root { color-scheme: light; --ink: #172033; --muted: #64748b; --line: #e2e8f0; --blue: #2563eb; --bg: #f5f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 15px/1.55 system-ui, -apple-system, Segoe UI, sans-serif; }
        .wrap { width: min(100% - 32px, 980px); margin: 38px auto; }
        .hero { margin-bottom: 22px; }
        h1 { margin: 0 0 7px; font-size: clamp(27px, 4vw, 36px); letter-spacing: -1px; }
        h2 { margin: 0 0 14px; font-size: 19px; }
        p { margin: 6px 0; color: var(--muted); }
        .panel { background: white; border: 1px solid var(--line); border-radius: 14px; padding: 22px; margin: 16px 0; box-shadow: 0 5px 18px rgba(15,23,42,.035); }
        label { display: block; font-weight: 650; margin-bottom: 7px; }
        textarea { width: 100%; min-height: 92px; resize: vertical; border: 1px solid #cbd5e1; border-radius: 9px; padding: 11px 12px; font: inherit; }
        textarea:focus { outline: 3px solid #dbeafe; border-color: var(--blue); }
        .check { display: flex; align-items: flex-start; gap: 9px; margin: 13px 0; color: #475569; }
        .check input { margin-top: 5px; }
        button, .button { border: 0; border-radius: 9px; background: var(--blue); color: white; padding: 10px 15px; font: inherit; font-weight: 650; cursor: pointer; text-decoration: none; display: inline-block; }
        button:hover, .button:hover { background: #1d4ed8; }
        .muted-button { background: #475569; padding: 7px 11px; font-size: 13px; }
        .notice { border-radius: 9px; padding: 11px 13px; margin: 14px 0; }
        .success { background: #ecfdf5; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .task { border: 1px solid var(--line); border-radius: 11px; padding: 15px; margin: 12px 0; }
        .task-head { display: flex; justify-content: space-between; gap: 12px; align-items: center; flex-wrap: wrap; }
        .task-message { font-weight: 650; overflow-wrap: anywhere; }
        .meta { font-size: 13px; color: var(--muted); margin-top: 7px; }
        .status { border-radius: 100px; padding: 4px 10px; font-size: 12px; font-weight: 750; text-transform: uppercase; letter-spacing: .35px; }
        .queued { background: #eff6ff; color: #1d4ed8; }
        .processing { background: #fff7ed; color: #c2410c; }
        .completed { background: #ecfdf5; color: #047857; }
        .failed { background: #fef2f2; color: #b91c1c; }
        .result { margin-top: 9px; font-size: 14px; color: #047857; overflow-wrap: anywhere; }
        .failure { margin-top: 9px; font-size: 14px; color: #b91c1c; overflow-wrap: anywhere; }
        .empty { padding: 26px; text-align: center; border: 1px dashed #cbd5e1; border-radius: 10px; color: var(--muted); }
        code { background: #f1f5f9; padding: 2px 5px; border-radius: 5px; }
        .hint { background: #f8fafc; padding: 12px 14px; border-radius: 9px; margin-top: 15px; }
        .inline-form { display: inline; }
        @media (max-width: 560px) { .wrap { margin-top: 22px; } .panel { padding: 16px; } }
    </style>
</head>
<body>
    <main class="wrap">
        @yield('content')
    </main>
</body>
</html>
