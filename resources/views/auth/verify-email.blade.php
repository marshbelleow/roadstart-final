<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Email Verification | RoadStart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/verify-email.css')
</head>
<body>
  <div class="container">
      <div class="signup-box">
        <h2>Email Verification</h2>

        <p>
          We’ve sent a verification link to your email address.
          Please check your inbox to verify your account.
        </p>

        @if (session('message'))
          <p style="color:green;">{{ session('message') }}</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <button type="submit" class="login-btn">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="margin-top: 15px;">
          @csrf
          <button type="submit" class="login-btn" style="background:black;">Back to Login</button>
        </form>
      </div>
  </div>
</body>
</html>