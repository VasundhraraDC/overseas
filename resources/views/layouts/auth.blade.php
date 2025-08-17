<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Overseas Placement Portal')</title>

    {{-- ✅ Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- ✅ Optional: Global custom styles --}}
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .auth-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            max-width: 100%;
            width: 500px;
            padding: 25px;
        }
    </style>

    {{-- ✅ Allow child pages to push extra styles --}}
    @stack('styles')
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-card">
            @yield('content')
        </div>
    </div>

    {{-- ✅ Bootstrap JS + Popper --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- ✅ Allow child pages to push extra JS --}}
    @stack('scripts')
</body>
</html>
