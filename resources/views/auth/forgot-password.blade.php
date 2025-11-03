<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password | Roadstart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/forgot-password.css')
</head>
<body>
  <div class="container">
      <div class="forgotpass-box">
        <h2>Forgot Password</h2>

        @if (session('status'))
          <p style="color:green;">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
          @csrf
          <label for="email">Enter your email</label>
          <input type="email" name="email" placeholder="Enter your registered email" required>
          <button type="submit" class="login-btn">Send Password Reset Link</button>
        </form>

        <p style="margin-top: 15px;">
          Remembered your password? <a href="{{ route('login') }}">Login</a>
        </p>
      </div>
  </div>
</body>
</html>
