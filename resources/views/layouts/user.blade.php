<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Pendaki')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/basecamp.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        :root {
            --bg: #f8f8f8;
            --card: #f7f9fb;
            --accent: #0b7a57;
            --accent-2: #4caf7b;
            --text: #1f2d21;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        main { padding-top: 0px; }
        .pill {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(11,122,87,0.1);
            color: var(--accent);
            font-weight: 600;
            font-size: 0.9rem;
        }
        .pill-danger {
            background: rgba(220,53,69,0.12);
            color: #dc3545;
        }
        .section-title { font-weight: 700; letter-spacing: 0.3px; }
        footer { background: linear-gradient(135deg, #0b7a57, #154733); color: #e6efe8; }
    </style>
    @stack('head')
</head>
<body>
    @include('partials.navbar')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
