<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RoadStart | Signup</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Use Vite for CSS -->
  @vite('resources/css/register.css')
</head>
<body>
      <div class="signup-page">
        <div class="overlay"></div>
        
        <div class="signup-card">
      <h2>SIGN UP</h2>

      <!--Laravel Registration Form -->
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <!--Error messages -->
        @if ($errors->any())
          <p class="error">{{ $errors->first() }}</p>
        @endif
        @if (session('error'))
          <p class="error">{{ session('error') }}</p>
        @endif

        <label for="firstName">First Name</label>
        <input 
          type="text" 
          name="firstname" 
          id="firstName" 
          placeholder="First name" 
          value="{{ old('firstname') }}" 
          required 
        />

        <label for="lastName">Last Name</label>
        <input 
          type="text" 
          name="lastname" 
          id="lastName" 
          placeholder="Last name" 
          value="{{ old('lastname') }}" 
          required 
        />

        <label for="email">Email</label>
        <input 
          type="email" 
          name="email" 
          id="email" 
          placeholder="Enter your Email" 
          value="{{ old('email') }}" 
          required 
        />

        <label for="password">Password</label>
        <div class="password-wrapper">
          <input 
            type="password" 
            name="password" 
            id="password" 
            placeholder="Enter your Password" 
            required 
          />
          <img 
            src="{{ asset('assets/eyeslash.svg') }}" 
            alt="Toggle Password" 
            id="togglePassword" 
            class="eye-icon"
          >
        </div>

        <label for="password_confirmation">Confirm Password</label>
        <div class="password-wrapper">
          <input 
            type="password" 
            name="password_confirmation" 
            id="password_confirmation" 
            placeholder="Confirm your Password" 
            required 
          />
          <img src="{{ asset('assets/eyeslash.svg') }}" class="eye-icon" alt="Toggle Password">
        </div>

        <button type="submit" id="submitBtn">Sign up</button>

        <div class="login-link">
          Already have an account?
          <a href="{{ url('/login') }}">Login here</a>
        </div>
      </form>
    </div>
  </div>

  <script>
document.addEventListener('DOMContentLoaded', () => {
  const toggles = document.querySelectorAll('.eye-icon');

  toggles.forEach(toggle => {
    toggle.addEventListener('click', () => {
      const input = toggle.previousElementSibling;
      const isPassword = input.type === 'password';

      input.type = isPassword ? 'text' : 'password';
      toggle.src = isPassword 
        ? "{{ asset('assets/eye.svg') }}" 
        : "{{ asset('assets/eyeslash.svg') }}";
    });
  });
});
</script>
</body>
</html>
