<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password | Roadstart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  <!-- Laravel Vite CSS -->
  @vite('resources/css/reset-password.css')
</head>
<body>
  <div class="container">
      <div class="signup-box">
        <h2>Reset Password</h2>

        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">

          <label for="email">Email</label>
          <input type="email" name="email" value="{{ request()->email }}" required>

          <label for="password">New Password</label>
          <div class="password-wrapper">
            <input type="password" name="password" id="password" placeholder="Enter new password" required>
            <img 
              src="{{ asset('assets/eyeslash.svg') }}" 
              alt="Toggle Password" 
              id="togglePassword" 
              class="eye-icon"
            >
          </div>

          <label for="password_confirmation">Confirm Password</label>
          <div class="password-wrapper">
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm new password" required>
            <img 
              src="{{ asset('assets/eyeslash.svg') }}" 
              alt="Toggle Password" 
              id="togglePassword2" 
              class="eye-icon"
            >
          </div>

          <button type="submit" class="login-btn">Reset Password</button>
        </form>

        <p style="margin-top: 15px;">
          Back to <a href="{{ route('login') }}">Login</a>
        </p>
      </div>
  </div>

  <script>
    // Password field toggle
    const togglePassword = document.getElementById("togglePassword");
    const passwordField = document.getElementById("password");

    togglePassword.addEventListener("click", () => {
      const type = passwordField.type === "password" ? "text" : "password";
      passwordField.type = type;
      togglePassword.src = type === "text"
        ? "{{ asset('assets/eye.svg') }}"
        : "{{ asset('assets/eyeslash.svg') }}";
    });

    // Password confirmation toggle
    const togglePassword2 = document.getElementById("togglePassword2");
    const passwordField2 = document.getElementById("password_confirmation");

    togglePassword2.addEventListener("click", () => {
      const type = passwordField2.type === "password" ? "text" : "password";
      passwordField2.type = type;
      togglePassword2.src = type === "text"
        ? "{{ asset('assets/eye.svg') }}"
        : "{{ asset('assets/eyeslash.svg') }}";
    });
  </script>

</body>
</html>
