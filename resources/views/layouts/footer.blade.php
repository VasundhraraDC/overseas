<footer id="hp-footer" class="relative bg-slate-950 text-slate-200 mt-16">
  <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-indigo-500/40 via-cyan-400/40 to-emerald-400/40"></div>

  <!-- Top CTA -->
  <div class="border-b border-slate-800/60">
    <div class="mx-auto max-w-7xl px-6 py-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
      <h4 class="text-lg font-semibold text-white">Ready to explore global opportunities?</h4>
      <div class="flex gap-3">
        <a href="{{ route('register.form') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Create Candidate Account</a>
        <a href="{{ route('recruiters.register') }}" class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/15 hover:bg-white/15">Recruiters: Get Started</a>
      </div>
    </div>
  </div>

  <div class="mx-auto max-w-7xl px-6 py-14">
    <div class="hp-footer-links">
      <!-- Brand -->
      <section class="hp-footer-brand">
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/hp-gov-logo.png') }}" alt="HP Logo" class="h-10 w-10 rounded bg-white p-1">
          <h5 class="text-2xl font-extrabold tracking-tight text-white">HP Overseas Job Portal</h5>
        </div>
        <p class="mt-4 max-w-md text-slate-400">Empowering Himachali talent with global opportunities through AI-driven matching.</p>

        <div class="mt-6 flex items-center gap-4">
          <a aria-label="Twitter" href="#" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 hover:bg-white/15">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor"><path d="M8.29 20c7.55 0 11.68-6.26 11.68-11.68 0-.18 0-.36-.01-.54A8.35 8.35 0 0 0 22 5.92a8.19 8.19 0 0 1-2.36.65 4.12 4.12 0 0 0 1.8-2.27 8.23 8.23 0 0 1-2.61 1 4.1 4.1 0 0 0-7 3.74A11.63 11.63 0 0 1 3.15 4.9a4.1 4.1 0 0 0 1.27 5.48 4.06 4.06 0 0 1-1.86-.52v.05a4.1 4.1 0 0 0 3.29 4.02 4.1 4.1 0 0 1-1.85.07 4.1 4.1 0 0 0 3.83 2.85A8.23 8.23 0 0 1 2 18.57 11.63 11.63 0 0 0 8.29 20"/></svg>
          </a>
          <a aria-label="LinkedIn" href="#" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 hover:bg-white/15">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5.001 2.5 2.5 0 0 1 0-5zM4 9h2v12H4zM9 9h1.9v1.64h.03c.26-.5 1.02-1.02 2.1-1.02C15.42 9.62 17 11 17 14v7h-2v-6.22c0-1.48-.53-2.5-1.86-2.5-1.01 0-1.6.68-1.86 1.33-.1.24-.12.57-.12.9V21H9z"/></svg>
          </a>
          <a aria-label="YouTube" href="#" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 hover:bg-white/15">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.4 3.5 12 3.5 12 3.5s-7.4 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c2 .6 9.4.6 9.4.6s7.4 0 9.4-.6a3 3 0 0 0 2.1-2.1c.4-1.9.5-3.9.5-5.8s0-3.9-.5-5.8zM9.75 15.02v-6l6 3-6 3z"/></svg>
          </a>
        </div>
      </section>

      <!-- Columns -->
      <section class="hp-footer-col">
        <h6 class="hp-footer-h">For Candidates</h6>
        <ul class="hp-footer-list">
          <li><a href="{{ route('jobs.list') }}">Find Jobs</a></li>
          <li><a href="{{ route('candidates.resume.preview') }}">Resume Builder</a></li>
          <li><a href="{{ url('/resources/interview-prep') }}">Interview Prep</a></li>
          <li><a href="{{ url('/stories') }}">Success Stories</a></li>
        </ul>
      </section>

      <section class="hp-footer-col">
        <h6 class="hp-footer-h">For Employers</h6>
        <ul class="hp-footer-list">
          <li><a href="{{ route('jobs.create') }}">Post Jobs</a></li>
          <li><a href="{{ route('recruiters.dashboard') }}">Recruiter Dashboard</a></li>
          <li><a href="{{ url('/partners') }}">Partner Program</a></li>
          <li><a href="{{ url('/pricing') }}">Pricing</a></li>
        </ul>
      </section>

      <section class="hp-footer-col">
        <h6 class="hp-footer-h">Support</h6>
        <ul class="hp-footer-list">
          <li><a href="{{ url('/help') }}">Help Center</a></li>
          <li><a href="{{ url('/contact') }}">Contact Us</a></li>
          <li><a href="{{ url('/privacy') }}">Privacy Policy</a></li>
          <li><a href="{{ url('/terms') }}">Terms of Service</a></li>
        </ul>
        <div class="mt-6 text-sm text-slate-400">
          <p>Department of Labour & Employment</p>
          <p>Government of Himachal Pradesh</p>
          <p class="mt-1">📞 +91-XXXX-XXX-XXX</p>
          <p>✉️ support@hp-overseas.gov.in</p>
        </div>
      </section>
    </div>

    <div class="mt-10 border-t border-slate-800/60 pt-6 text-center text-sm text-slate-500">
      © {{ date('Y') }} Government of Himachal Pradesh. All rights reserved. • Built with AI-first technology
    </div>
  </div>
</footer>

<style>
/* Scoped solely to #hp-footer — won’t affect other layouts */
/* Scoped solely to #hp-footer */
#hp-footer .hp-footer-links{
  display:flex;
  flex-wrap:wrap;           /* mobile/tablet: can stack */
  gap:2.5rem;               /* reduce gap to help fit */
}
#hp-footer .hp-footer-brand{
  flex:0 1 100%;            /* full row on small screens */
  min-width:260px;
}
#hp-footer .hp-footer-col{
  flex:1 1 220px;           /* columns wrap naturally on small screens */
}

/* ≥1024px: force one row */
@media (min-width:1024px){
  #hp-footer .hp-footer-links{ flex-wrap:nowrap; }
  #hp-footer .hp-footer-brand{ flex:0 0 34%; max-width:34%; }  /* brand ~1/3 */
  #hp-footer .hp-footer-col{  flex:0 0 22%; max-width:22%; min-width:0; } /* three equal cols */
}
    
</style>
   