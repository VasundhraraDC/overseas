@extends('layouts.auth')
@section('title','Login')
@php
  $role = request('role','candidate');               // ui label
  $roleCanonical = $role === 'candidate' ? 'user' : $role; // what backend expects
@endphp 
@php

  $role = request('role', 'candidate');

  $registerUrl = match ($role) {
    'recruiter' => route('recruiters.register'),
    'admin'     => route('register.admin'),
    default     => route('register.form'),
  };
  $registerUrl .= '?role=' . urlencode($role);

  $roleLabel = [
    'candidate' => 'Candidate',
    'recruiter' => 'Recruiter',
    'admin'     => 'Admin'
  ][$role] ?? 'User';
@endphp

@section('left')
  {{-- Left hero panel styled like landing page --}}
  <div class="login-hero">
    <div class="login-hero-bg"></div>
    <div class="login-hero-overlay"></div>
    <div class="login-hero-bling login-hero-blob-a"></div>
    <div class="login-hero-bling login-hero-blob-b"></div>

    <div class="login-hero-inner">
      <h1 class="hero-title">
        Gateway to
        <span class="hero-gradient">Global Opportunities</span>
      </h1>

      <p class="hero-sub">
        AI-powered platform connecting Himachali talent with overseas employment opportunities
      </p>

      <ul class="hero-kpis">
        <li><i class="bi bi-shield-check"></i> Secure OTP Login</li>
        <li><i class="bi bi-lightning-charge-fill"></i> Fast Applications</li>
        <li><i class="bi bi-people-fill"></i> Verified Recruiters</li>
      </ul>
    </div>
  </div>
@endsection

@section('content')
  {{-- Page-scoped styles (safe to keep here or move to auth-modern.css) --}}
  <style>
    /* ===== Left hero ===== */
    .login-hero{
      position: relative; min-height: 100%; padding: 48px 36px;
      display: grid; place-items: center; overflow: hidden;
    }
    .login-hero-bg{
      position:absolute; inset:0;
      background-image:url('https://images.unsplash.com/photo-1521208917413-8e10345c6e16?ixlib=rb-4.0.3&q=80&fm=jpg&crop=entropy');
      background-size:cover; background-position:center;
      transform:scale(1.02);
    }
    .login-hero-overlay{
      position:absolute; inset:0;
      background: linear-gradient(to bottom, rgba(30,64,175,.88), rgba(30,64,175,.82), rgba(30,64,175,.86));
    }
    .login-hero-bling{
      position:absolute; filter: blur(64px); opacity:.28; pointer-events:none;
    }
    .login-hero-blob-a{ width:28rem; height:28rem; border-radius:9999px; background:#7c3aed; top:-6rem; left:-6rem;}
    .login-hero-blob-b{ width:32rem; height:32rem; border-radius:9999px; background:#06b6d4; bottom:-8rem; right:-8rem;}

    .login-hero-inner{ position:relative; z-index:1; max-width: 640px; color:#fff; text-align:left; }
    .hero-title{
      font-weight:800; letter-spacing:-0.02em; line-height:1.1;
      font-size: clamp(28px, 4.5vw, 48px);
      text-shadow: 0 8px 24px rgba(0,0,0,.35);
      margin: 0 0 10px 0;
    }
    .hero-gradient{
      background: linear-gradient(90deg, #fbbf24, #fff, #a5f3fc);
      -webkit-background-clip:text; background-clip:text; color:transparent;
    }
    .hero-sub{
      font-size: clamp(16px, 2.2vw, 20px);
      opacity:.95; text-shadow: 0 4px 16px rgba(0,0,0,.35); margin: 6px 0 20px;
    }
    .hero-kpis{
      list-style:none; padding:0; margin:22px 0 0; display:grid; gap:10px;
    }
    .hero-kpis li{
      display:flex; align-items:center; gap:10px;
      background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18);
      border-radius: 999px; padding: 10px 14px; font-weight:600;
      box-shadow: inset 0 1px 0 rgba(255,255,255,.15);
    }

    /* ===== Right card (glowy white) ===== */
    .auth-card{
      position: relative; width: 100%; max-width: 520px;
      background: rgba(255,255,255,.92);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(15,23,42,.08);
      border-radius: 20px; padding: 26px 26px 22px;
      box-shadow: 0 24px 60px rgba(2,6,23,.18), 0 8px 24px rgba(2,6,23,.12);
    }
    .auth-card::before{
      content:""; position:absolute; inset:-12px; z-index:-1; border-radius: 28px;
      background: radial-gradient(70% 50% at 30% 0%, rgba(255,255,255,.55), transparent 60%),
                  radial-gradient(60% 50% at 100% 80%, rgba(165,243,252,.45), transparent 60%);
      filter: blur(20px);
    }
    .auth-card h2{
      font-weight:800; font-size: 26px; letter-spacing: -.01em; margin: 0 0 4px;
      color:#0f172a;
    }
    .sub{ color:#475569; margin-bottom: 14px; }

    .role-chip{
      display:inline-flex; align-items:center; gap:8px; font-weight:700; font-size: 12px;
      padding:6px 10px; border-radius:999px; letter-spacing:.02em;
      background: linear-gradient(90deg, rgba(30,64,175,.12), rgba(14,165,233,.12));
      border: 1px solid rgba(30,64,175,.2); color:#1e40af; margin-bottom: 10px;
    }
    .role-chip i{ font-size: 14px; }

    .form-field{ position:relative; margin-bottom:10px; }
    .field-icon{ position:absolute; top:10px; left:12px; color:#64748b; }
    .form-field input{
      width:100%; padding:10px 12px 10px 40px; border-radius:12px; border:1px solid #e2e8f0;
      outline: none; font-size:15px; transition: box-shadow .2s, border-color .2s, background-color .2s;
      background:#fff;
    }
    .form-field input:focus{ border-color:#60a5fa; box-shadow: 0 0 0 4px rgba(59,130,246,.15); }
    .helper{ color:#64748b; font-size: 13px; margin-top: 4px; }

    .btn-primary-modern{
      display:inline-flex; align-items:center; justify-content:center; gap:10px;
      border:none; border-radius: 12px; font-weight: 700; color:white;
      background: linear-gradient(90deg, #2563eb, #0ea5e9);
      box-shadow: 0 12px 28px rgba(37,99,235,.35);
      padding: 10px 14px; width:100%;
      transition: transform .06s ease, box-shadow .2s ease, filter .15s ease;
    }
    .btn-primary-modern:hover{ filter: brightness(1.05); box-shadow: 0 16px 36px rgba(37,99,235,.42); }
    .btn-primary-modern:active{ transform: translateY(1px); }

    .btn-muted{
      display:flex; align-items:center; justify-content:center; gap:10px;
      width:100%; padding: 10px 14px;
      background:#f1f5f9; color:#0f172a; border:1px solid #e2e8f0;
      border-radius:12px; font-weight:700;
    }
    .btn-muted img{ height:18px; }

    .divider{ position:relative; text-align:center; margin: 12px 0; color:#94a3b8; font-weight:600; }
    .divider::before, .divider::after{
      content:""; position:absolute; top:50%; width:38%; height:1px; background: #e2e8f0;
    }
    .divider::before{ left:0; } .divider::after{ right:0; }
    .divider span{ background:rgba(255,255,255,.9); padding:0 8px; }

    .otp-wrap{ display:flex; gap:10px; margin-top: 6px; }
    .otp-input{
      width:52px; height:52px; text-align:center; font-size:22px; font-weight:800; color:#0f172a;
      border:1px solid #e2e8f0; border-radius:12px; background:#fff;
      transition:border-color .2s, box-shadow .2s;
    }
    .otp-input:focus{ border-color:#60a5fa; box-shadow: 0 0 0 4px rgba(59,130,246,.15); outline:none; }

    .meta{ display:flex; align-items:center; justify-content: space-between; margin-top:10px; }
    .notice{ color:#475569; font-size: 13px; }
    .small-link{ color:#0ea5e9; font-weight:700; text-decoration:none; }
    .small-link:hover{ text-decoration:underline; }
  </style>

  <div class="auth-card">
    <div class="role-chip">
      <i class="bi bi-person-badge"></i> Signing in as <strong>{{ $roleLabel }}</strong>
    </div>

    <h2>Sign in</h2>
    <div class="sub">Use your mobile number or email to get an OTP.</div>

    {{-- Step 1: Enter Mobile/Email --}}
    <form id="loginForm" autocomplete="off" novalidate>
      @csrf
      <div class="form-field">
        <i class="bi bi-person field-icon"></i>
        <input type="text" id="login_input" name="login_input" placeholder="Mobile (10 digits) or Email" required>
      </div>
      <div class="helper">You’ll receive a one-time password for verification.</div>

      <button id="btn-send" type="submit" class="btn-primary-modern" style="margin-top:14px;">
        <i class="bi bi-chat-dots"></i> Send OTP
      </button>

      <div class="divider"><span>or</span></div>
      <button type="button" class="btn-muted" onclick="alert('Coming soon')">
        <img src="{{ asset('images/google.png') }}" alt=""> Sign in with SSO 
      </button>
    </form>

    {{-- Step 2: OTP --}}
    <form id="otpForm" style="display:none; margin-top:6px;" autocomplete="one-time-code">
      @csrf
      <label class="helper">Enter the 4-digit code sent to your number/email</label>
      <div class="otp-wrap" id="otpBoxes">
        <input class="otp-input" inputmode="numeric" pattern="[0-9]*" maxlength="1">
        <input class="otp-input" inputmode="numeric" pattern="[0-9]*" maxlength="1">
        <input class="otp-input" inputmode="numeric" pattern="[0-9]*" maxlength="1">
        <input class="otp-input" inputmode="numeric" pattern="[0-9]*" maxlength="1">
      </div>
      <div class="meta">
        <span class="notice">Didn’t get it? <a id="resendLink" href="#" class="small-link">Resend in 30s</a></span>
      </div>

      <button id="btn-verify" type="submit" class="btn-primary-modern" style="margin-top:12px;">
        <i class="bi bi-unlock"></i> Verify & Continue
      </button>
    </form>

    <div class="meta" style="margin-top:14px;">
      <span class="notice">New here?</span>
      <a class="small-link" href="{{ $registerUrl }}">Create an account</a>
    </div>
  </div>

  {{-- Your existing scripts stay as-is (base/CSRF helpers + OTP flow) --}}
  @push('scripts')
  <script>
    const ORIGIN    = window.location.origin;
    const BASE_PATH = "{{ trim(parse_url(url('/'), PHP_URL_PATH) ?? '', '/') }}";
    function isAbsolute(u){ return /^https?:\/\//i.test(String(u || '')); }
    function absUrl(path){
      if (!path) return ORIGIN + (BASE_PATH ? '/' + BASE_PATH : '');
      if (isAbsolute(path)) return path;
      const clean = String(path).replace(/^\//,'');
      return ORIGIN + (BASE_PATH ? '/' + BASE_PATH : '') + '/' + clean;
    }
    const ROLE = "{{ $roleCanonical }}";
    const SEND_OTP          = "{{ route('otp.send', [], false) }}";
    const VERIFY_OTP        = "{{ route('otp.verify', [], false) }}";
    const SEND_EMAIL_OTP    = "{{ route('email-otp.send', [], false) }}";
    const VERIFY_EMAIL_OTP  = "{{ route('email-otp.verify', [], false) }}";
    const DASHBOARD_DEFAULT = "{{ route('candidates.dashboard', [], false) }}";

    const loginForm  = document.getElementById('loginForm');
    const otpForm    = document.getElementById('otpForm');
    const resendLink = document.getElementById('resendLink');
    const btnSend    = document.getElementById('btn-send');
    const btnVerify  = document.getElementById('btn-verify');

    function getOtp(){ return [...document.querySelectorAll('#otpBoxes .otp-input')].map(i=>i.value).join(''); }
    function clearOtp(){ document.querySelectorAll('#otpBoxes .otp-input').forEach(i=>i.value=''); document.querySelector('#otpBoxes .otp-input')?.focus(); }
    document.querySelectorAll('#otpBoxes .otp-input').forEach((box, idx, all)=>{
      box.addEventListener('input', e=>{
        e.target.value = e.target.value.replace(/\D/g,'').slice(0,1);
        if(e.target.value && idx<all.length-1) all[idx+1].focus();
      });
      box.addEventListener('keydown', e=>{
        if(e.key==='Backspace' && !box.value && idx>0) all[idx-1].focus();
      });
    });

    let cooldown = 30, timerId=null;
    function startCooldown(){
      resendLink.style.pointerEvents='none';
      let left = cooldown;
      resendLink.textContent = `Resend in ${left}s`;
      timerId = setInterval(()=>{
        left--;
        resendLink.textContent = left>0 ? `Resend in ${left}s` : 'Resend OTP';
        if(left<=0){ clearInterval(timerId); resendLink.style.pointerEvents='auto'; }
      }, 1000);
    }

    async function defaultFetch(relativePath, { body } = {}){
      const url = absUrl(relativePath);
      const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      };
      const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
      if (csrf) headers['X-CSRF-TOKEN'] = csrf;

      const res  = await fetch(url, {
        method: 'POST',
        headers,
        credentials: 'same-origin',
        body: body ? JSON.stringify(body) : undefined
      });
      const text = await res.text();
      let data; try { data = text ? JSON.parse(text) : {}; } catch { data = { _raw: text }; }
      if (!res.ok) {
        const msg = data?.message || data?.error ||
                    (res.status === 419 ? 'Session expired (CSRF). Refresh and try again.' :
                     res.status === 404 ? 'Endpoint not found (404). Check route/base path.' :
                     res.status === 405 ? 'Method not allowed (405). Must be POST.' :
                     `Request failed (${res.status}).`);
        alert(msg); throw new Error(msg);
      }
      return data;
    }

    loginForm.addEventListener('submit', async (e)=>{
      e.preventDefault();
      const v = document.getElementById('login_input').value.trim();
      const isMobile = /^[0-9]{10}$/.test(v);
      const isEmail  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
      if(!isMobile && !isEmail){ alert('Enter a valid 10-digit mobile or email'); return; }
      btnSend.disabled = true; btnSend.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Sending…';
      const path    = isMobile ? SEND_OTP : SEND_EMAIL_OTP;
      const payload = isMobile ? { mobile_number: v } : { email_id: v };
      try{
        const data = await defaultFetch(path, { body: payload });
        if(data.success){
          localStorage.setItem('login_type', isMobile ? 'mobile' : 'email');
          localStorage.setItem('login_input', v);
          loginForm.style.display='none'; otpForm.style.display='block';
          clearOtp(); startCooldown();
        } else { alert(data.message || 'Failed to send OTP'); }
      } finally {
        btnSend.disabled=false; btnSend.innerHTML = '<i class="bi bi-chat-dots"></i> Send OTP';
      }
    });

    resendLink.addEventListener('click', async (e)=>{
      e.preventDefault();
      if(resendLink.style.pointerEvents==='none') return;
      const v         = localStorage.getItem('login_input') || '';
      const loginType = localStorage.getItem('login_type') || 'mobile';
      const path      = (loginType==='mobile') ? SEND_OTP : SEND_EMAIL_OTP;
      const payload   = (loginType==='mobile') ? { mobile_number: v } : { email_id: v };
      try { await defaultFetch(path, { body: payload }); startCooldown(); } catch{}
    });

    otpForm.addEventListener('submit', async (e)=>{
      e.preventDefault();
      const otp = getOtp();
      if(otp.length !== 4){ alert('Enter the 4-digit OTP'); return; }
      const v         = localStorage.getItem('login_input');
      const loginType = localStorage.getItem('login_type');
      const path      = (loginType==='mobile') ? VERIFY_OTP : VERIFY_EMAIL_OTP;
      const payload   = (loginType==='mobile') ? { otp, mobile_number: v, role: ROLE } : { otp, email_id: v, role: ROLE };  
      btnVerify.disabled=true; btnVerify.innerHTML='<span class="spinner-border spinner-border-sm"></span> Verifying…';
      try{
        const data = await defaultFetch(path, { body: payload });
        if(data.success){
          const target = data.redirect || DASHBOARD_DEFAULT;
          window.location.href = absUrl(target);
        } else { alert(data.message || 'Invalid OTP'); clearOtp(); }
      } finally {
        btnVerify.disabled=false; btnVerify.innerHTML='<i class="bi bi-unlock"></i> Verify & Continue';
      }
    });
  </script>
  @endpush
@endsection
