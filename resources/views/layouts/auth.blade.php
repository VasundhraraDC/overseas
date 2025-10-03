<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Overseas Placement Portal')</title>

  {{-- Bootstrap & Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  {{-- Modern auth styles (no Vite) --}}
  <link rel="stylesheet" href="{{ asset('css/auth-modern.css') }}">

  {{-- CSRF for AJAX --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
  <div class="auth-shell">
    <div class="brandbar">
      <div class="logo">
        <span class="dot"></span>
        Overseas Placement Portal
      </div>
      <div class="links">
        <a href="#">Help</a>
        <a href="#">Privacy</a>
      </div>
    </div>

    <div class="auth-grid">
      @yield('left')   {{-- optional left panel --}}
      <div>@yield('content')</div>
    </div>
  </div>

  <script>
  // App root, e.g. "http://3.6.59.182/overseas-placement/public"
  const APP_ROOT = "{{ rtrim(url('/'), '/') }}";
  const CSRF     = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // Use absolute URL as-is; otherwise prefix the app root
  function absUrl(p) {
    if (!p) return APP_ROOT;
    const s = String(p);
    if (/^https?:\/\//i.test(s)) return s;          // already absolute → don't prefix
    return APP_ROOT + (s.startsWith('/') ? s : '/' + s);
  }

  // Centralized POST helper with CSRF + JSON handling
  async function defaultFetch(path, { method = 'POST', body = null, headers = {} } = {}) {
    const url = absUrl(path);
    const res = await fetch(url, {
      method,
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': CSRF,
        ...headers
      },
      body: body ? JSON.stringify(body) : null
    });

    // Robust parse (JSON or text)
    const text = await res.text();
    let data; try { data = text ? JSON.parse(text) : {}; } catch { data = { _raw: text }; }

    if (!res.ok) {
      const msg =
        data?.message || data?.error ||
        (res.status === 419 ? 'Session expired (CSRF). Refresh and try again.' :
         res.status === 404 ? 'Endpoint not found (404).' :
         res.status === 405 ? 'Method not allowed (405).' :
         `HTTP ${res.status}`);
      console.error('HTTP error', res.status, url, data);
      throw new Error(msg);
    }
    return data;
  }

  // Expose to child views
  window.APP_ROOT = APP_ROOT;
  window.absUrl = absUrl;
  window.defaultFetch = defaultFetch;
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
