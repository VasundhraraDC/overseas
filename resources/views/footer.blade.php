<footer id="hp-footer" class="relative mt-24 border-t border-white/10 text-slate-200">
  {{-- Decorative soft ridge --}}
  <div class="pointer-events-none absolute inset-x-0 -top-10 h-10 bg-gradient-to-b from-transparent to-white/10"></div>

  <div class="max-w-7xl mx-auto px-6 md:px-8 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
    <div class="space-y-4">
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/hp-gov-logo.png') }}"
             alt="Gov of HP"
             class="h-10 w-auto rounded-sm bg-white/10 ring-1 ring-white/10 p-1">
        <div>
          <div class="text-lg font-extrabold text-white">HP Overseas Job Portal</div>
          <div class="text-sm text-slate-300">Government of Himachal Pradesh</div>
        </div>
      </div>
      <p class="text-sm leading-6 text-slate-300">
        A secure, AI-assisted platform helping Himachali talent connect with verified overseas opportunities.
      </p>
      <div class="inline-flex items-center gap-2 text-xs text-slate-200 rounded-xl bg-white/10 ring-1 ring-white/10 px-3 py-2 backdrop-blur">
        <i class="fa fa-shield-halved text-emerald-400"></i>
        Secure &amp; verified platform
      </div>
    </div>

    <div>
      <h6 class="text-xs font-semibold tracking-widest text-white uppercase mb-3">For Candidates</h6>
      <ul class="space-y-2">
        <li><a class="footer-a" href="{{ route('register.form', [], false) }}">Create Profile</a></li>
        <li><a class="footer-a" href="{{ route('login', [], false) }}">Login</a></li>
        <li><a class="footer-a" href="#portals">How it works</a></li>
      </ul>
    </div>

    <div>
      <h6 class="text-xs font-semibold tracking-widest text-white uppercase mb-3">For Recruiters</h6>
      <ul class="space-y-2">
        <li><a class="footer-a" href="{{ route('recruiters.register', [], false) }}">Join as Agent</a></li>
        <li><a class="footer-a" href="{{ route('login', [], false) }}">Post a Job</a></li>
      </ul>
    </div>

    <div>
      <h6 class="text-xs font-semibold tracking-widest text-white uppercase mb-3">Legal</h6>
      <ul class="space-y-2">
        <li><a class="footer-a" href="#">Terms of Service</a></li>
        <li><a class="footer-a" href="#">Privacy Policy</a></li>
        <li><a class="footer-a" href="#">Help &amp; Support</a></li>
      </ul>
    </div>
  </div>

  <div class="border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6 md:px-8 py-5 flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-slate-300">
      <div>© {{ date('Y') }} Government of Himachal Pradesh. All rights reserved.</div>
      <div class="flex items-center gap-5">
        <a class="footer-a" href="#">Accessibility</a>
        <a class="footer-a" href="#">Data Security</a>
        <a class="footer-a" href="#">Contact</a>
      </div>
    </div>
  </div>
</footer>
    