<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ROADSTART | Login</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  <meta name="csrf-token" content="{{ csrf_token() }}">
  @vite('resources/css/login.css')

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
</head>
<body>
  <div class="login-page">
    <div class="overlay"></div>

    <div class="login-card">
      <h2>SIGN IN</h2>

      <!-- Laravel form submission -->
      <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Show error messages -->
        @if(session('error'))
          <p class="error">{{ session('error') }}</p>
        @endif

        @if ($errors->any())
          <p class="error">{{ $errors->first() }}</p>
        @endif

        <label for="email">Email</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          placeholder="Enter your Email" 
          value="{{ old('email') }}"
          required 
        />

        <label for="password">Password</label>
        <div class="password-wrapper">
          <input 
            type="password" 
            id="password" 
            name="password"
            placeholder="Enter your Password" 
            required 
          />
          <img 
            src="{{ asset('assets/eyeslash.svg') }}" 
            alt="Toggle Password" 
            id="togglePassword" 
            class="eye-icon"
          />
        </div>

        <div class="forgot">
          <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>

        <button type="submit">Login</button>

        <div class="signup">
          <p>
            Don’t have an account yet?
            <a href="{{ route('register') }}">Sign up</a>
          </p>
        </div>
      </form>
    </div>
  </div>

  <!-- Script -->
  <script>
    // Toggle password visibility
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', () => {
      const type = passwordInput.type === 'password' ? 'text' : 'password';
      passwordInput.type = type;
      togglePassword.src = type === 'text'
         ? "{{ asset('assets/eye.svg') }}"
        : "{{ asset('assets/eyeslash.svg') }}";
    });
  </script>
</body>
</html>
