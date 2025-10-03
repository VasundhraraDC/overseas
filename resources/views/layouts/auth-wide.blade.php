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
    font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    background: #f9fafb; /* light neutral background */
  }

  .auth-wrapper {
    display: flex;
    min-height: 100vh;
  }

  /* ==== Side rails: light pastel gradient ==== */
  .side-blue {
    flex: 0.4;
    background: linear-gradient(
      180deg,
      #fdfbff 0%,
      #f0f9ff 40%,
      #ecfdf5 100%
    );
    border-right: 1px solid rgba(0,0,0,0.05);
    border-left: 1px solid rgba(0,0,0,0.05);
  }

  /* ==== Form area: clean white with subtle tint ==== */
  .form-container {
    flex: 4;
    background: linear-gradient(
      180deg,
      #ffffff 0%,
      #f9fafb 100%
    );
    padding: 40px;
    overflow-y: auto;
  }

  /* Optional: cards look elevated */
  .form-container .card,
  .form-container .card-soft {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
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
