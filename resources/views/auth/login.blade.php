@extends('layouts.auth')
@section('title', 'Login')

@section('content')

<link rel="stylesheet" href="{{ asset('css/login.css') }}">

<div class="login-container">
    <div class="login-wrapper">
        <!-- Left -->
        <div class="login-left">
            <img src="{{ asset('images/login-illustration.png') }}" alt="Login Illustration">
        </div>

        <!-- Right -->
        <div class="login-right">
            <h2>Welcome to <span style="color:#6C63FF">Overseas Placement Portal</span></h2>
            <p>Login to continue</p>

            <!-- Step 1: Enter Mobile/Email -->
            <form id="loginForm" style="margin-bottom: 30px;">
                @csrf
                <label style="font-weight: 500; font-size: 14px;">Enter Mobile Number or Email</label>
                <div class="input-group" style="margin-top: 8px;">
                    <input type="text" id="login_input" name="login_input" placeholder="Enter mobile number or email" required>
                </div>
                <small style="color: #777;">You will receive an OTP</small>
                <button type="submit" class="social-btn" style="margin-top: 18px; background: linear-gradient(90deg, #6C63FF, #867dff); color: white; border: none;">
                    <img src="{{ asset('images/otp.png') }}" alt="Login"> Continue
                </button>
            </form>

            <!-- Step 2: OTP Input (Hidden initially) -->
            <form id="otpForm" style="display:none;">
                @csrf
                <label style="font-weight: 500; font-size: 14px;">Enter OTP</label>
                <div class="input-group" style="margin-top: 8px;">
                    <input type="text" id="otp_input" name="otp" placeholder="Enter OTP" required>
                </div>
                <button type="submit" class="social-btn" style="margin-top: 18px; background: linear-gradient(90deg, #6C63FF, #867dff); color: white; border: none;">
                    Verify OTP
                </button>
            </form>

            <!-- Social Login Buttons -->
            <div class="social-login">
                <button type="button" class="social-btn">
                    <img src="{{ asset('images/google.png') }}" alt="Google"> Sign in with Google
                </button>
                <button type="button" class="social-btn">
                    <img src="{{ asset('images/facebook.png') }}" alt="Facebook"> Login with HIM Access
                </button>
            </div>

            <div class="footer-text">
                Don't have an account? <a href="{{ route('register.form') }}">Register</a>
            </div>
        </div>
    </div>
</div>

<!-- AJAX Script -->
<script>
document.getElementById("loginForm").addEventListener("submit", function(e){
    e.preventDefault();
    let inputVal = document.getElementById("login_input").value.trim();

    // Check if it's mobile or email
    let isMobile = /^[0-9]{10}$/.test(inputVal);
    let isEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inputVal);

    let url = "";
    let payload = {};

    if(isMobile){
        url = "{{ url('/api/send-otp') }}";
        payload = { mobile_number: inputVal };
        localStorage.setItem("login_type", "mobile");
    } 
    else if(isEmail){
        url = "{{ url('/api/send-email-otp') }}";
        payload = { email_id: inputVal };
        localStorage.setItem("login_type", "email");
    } 
    else {
        alert("Enter a valid 10-digit mobile number or email");
        return;
    }

    fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            alert("OTP sent to " + inputVal);
            document.getElementById("loginForm").style.display = "none";
            document.getElementById("otpForm").style.display = "block";
            localStorage.setItem("login_input", inputVal);
        } else {
            alert(data.message);
        }
    })
    .catch(err => console.error(err));
});

// Verify OTP
document.getElementById("otpForm").addEventListener("submit", function(e){
    e.preventDefault();
    let otp = document.getElementById("otp_input").value.trim();
    let inputVal = localStorage.getItem("login_input");
    let loginType = localStorage.getItem("login_type");

    let url = "";
    let payload = { otp: otp };

    if(loginType === "mobile"){
        url = "{{ url('/api/verify-otp') }}";
        payload.mobile_number = inputVal;
    } else {
        url = "{{ url('/api/verify-email-otp') }}";
        payload.email_id = inputVal;
    }

    fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            alert("Login successful!");
            console.log("Candidate:", data.candidate);

            window.location.href = "/"; // redirect to dashboard/home
        } else {
            alert(data.message);
        }
    })
    .catch(err => console.error(err));
});
</script>
@endsection
