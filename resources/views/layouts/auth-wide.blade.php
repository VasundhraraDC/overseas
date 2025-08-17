<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Overseas Placement Portal')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .auth-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .side-blue {
            background-color: #007bff;
            flex: 0.4;
        }
        .form-container {
            flex: 4;
            background-color: #fff;
            padding: 40px;
            overflow-y: auto;
        }
    </style>

    @stack('styles')
</head>
<body>
<div class="auth-wrapper">
    <div class="side-blue d-none d-md-block"></div>
    <div class="form-container">
        @yield('content')
    </div>
    <div class="side-blue d-none d-md-block"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
