{{-- Header (glass, sticky) --}}
<nav class="navbar-glass">
  <div class="mx-auto max-w-7xl px-4 md:px-6 h-16 md:h-20 flex items-center justify-between gap-4">

    {{-- Brand --}}
    <a href="{{ url('/') }}" class="brand-wrap">
      <img src="{{ asset('images/hp-gov-logo.png') }}" alt="Gov of HP" class="h-10 w-auto rounded-sm bg-white/80 ring-1 ring-slate-200/70 p-1">
      <div class="leading-tight">
        <div class="brand-title">HP Overseas Job Portal</div>
        <div class="brand-sub">Government of Himachal Pradesh</div>
      </div>
    </a>

    {{-- Right controls --}}
    <div class="flex items-center gap-3">
      {{-- Role selector (guest only) --}}
      @guest
      <div class="role-select relative">
        <label for="roleSelect" class="sr-only">Select role</label>
        <select id="roleSelect" class="select-modern" aria-label="Select role">
          <option value="candidate">Candidate</option>
          <option value="recruiter">Recruitment Agent</option>
          <option value="employer">Employer</option>
        </select>
        <i class="fa fa-user-gear pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-500"></i>
      </div>
      @endguest

      {{-- Login / Dashboard --}}
      @guest
        <a id="loginBtn" href="{{ route('login') }}" class="btn-login">
          <i class="fa fa-right-to-bracket"></i><span>Login</span>
        </a>
      @else
        <a href="{{ route('candidates.dashboard', [], false) }}" class="btn-login">
          <i class="fa fa-gauge-high"></i><span>Dashboard</span>
        </a>
      @endguest
    </div>
  </div>
</nav>

{{-- Map role -> login URL (guest only) --}}
@guest
<script>
(() => {
  // Always use absolute Laravel URLs here.
  const baseLogin = "{{ route('login') }}";

  const routes = {
    candidate: baseLogin,
    recruiter: baseLogin + '?role=recruiter',
    employer:  baseLogin + '?role=employer',
  };

  const sel = document.getElementById('roleSelect');
  const btn = document.getElementById('loginBtn');

  const apply = () => {
    const key = sel && sel.value in routes ? sel.value : 'candidate';
    btn.href = routes[key];
    localStorage.setItem('hp_role', key);
  };

  // restore previous choice
  const saved = localStorage.getItem('hp_role');
  if (sel && saved && (saved in routes)) sel.value = saved;

  apply();
  sel && sel.addEventListener('change', apply, { passive: true });
})();
</script>
@endguest
  