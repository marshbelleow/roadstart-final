<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Driving Lesson Booking – Step 2</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">
  @vite('resources/css/booking-step2.css')
  @vite('resources/js/booking-common.js')

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
</head>
<body>
   <!-- Navbar -->
<header class="navbar">
  <div class="container">
    <div class="logo">
      <img src="{{ asset('assets/rslogo.png') }}" alt="RoadStart Logo" />
    </div>

    <nav class="nav-links">
      <a href="{{ route('user.home') }}">Home</a>
      <a href="{{ route('booking-step1') }}" class="active">Book Now</a>
      <a href="{{ route('pricing') }}">Pricing</a>
    </nav>

    <div class="nav-right">
      <a href="{{ route('notifications') }}" class="notification">
        <i class="fa-solid fa-bell"></i>
        <span class="badge" style="display:none;"></span>
      </a>
      <a href="{{ route('history') }}">History</a>
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" class="logout-link">Logout</button>
      </form>
    </div>
  </div>
</header>

  <!-- Step 2 Content -->
  <div class="booking-container">
    <header>
      <h1>Book Your Driving Lesson</h1>
      <div class="progress-bar">
        <div id="progress" class="progress" style="width: 33.3%;"></div>
      </div>
      <p id="stepText">Step 2 of 6</p>
    </header>

    <!-- Step 2 -->
    <section class="step active" id="step2">
      <div class="form-card">
        <h2>Personal Details</h2>
        <p class="subtitle">Please provide your personal information.</p>

      <!-- ✅ New Section (Styled Like Other Inputs) -->
        <div class="form-group full-width">
          <label for="registrationType">Who are you registering for?</label>
          <div class="select-wrapper">
            <select id="registrationType" name="registrationType" class="form-control">
              <option value="" disabled selected>Select Registration Type</option>
              <option value="myself">Myself</option>
              <option value="someoneElse">Someone else</option>
            </select>

                      <!-- Add user info as data attributes -->
          <div id="userData"
              data-firstname="{{ $user->first_name ?? '' }}"
              data-lastname="{{ $user->last_name ?? '' }}"
              data-email="{{ $user->email ?? '' }}">
          </div>
          </div>
        </div>

        <div class="form-grid">
          <label>First Name <input type="text" id="firstName" placeholder="Enter first name" /></label>
          <label>Last Name <input type="text" id="lastName" placeholder="Enter last name" /></label>
          <label class="full-width">Email Address <input type="email" id="email" placeholder="Enter email address" /></label>
          <label>Date of Birth <input type="date" id="dob" /></label>
          <label>Phone Number <input type="text" id="phone" placeholder="Enter phone number" /></label>
        </div>
      </div>
    </section>

    <!-- Navigation Buttons -->
    <div class="buttons">
      <button id="prevBtn">Previous</button>
      <button id="nextBtn">Next</button>
    </div>
  </div>

  <!-- PASS ROUTE HERE -->
  <script>
    window.prevStepUrl = "{{ route('booking-step1') }}";
    window.nextStepUrl = "{{ route('booking-step3') }}";
  </script>

    <script>
    window.loggedInUser = @json(auth()->user());
  </script>

  @vite('resources/js/booking-step2.js')

  <script>
document.addEventListener("DOMContentLoaded", () => {
  const navBadge = document.querySelector(".notification .badge");

  // If there's no badge in the navbar, stop
  if (!navBadge) return;

  // Fetch unread notification count
  function fetchUnreadCount() {
    fetch("/notifications/data")
      .then((res) => res.json())
      .then((data) => {
        if (!data || data.length === 0) {
          updateBadge(0);
          return;
        }

        const unread = data.filter((n) => !n.is_read).length;
        updateBadge(unread);
      })
      .catch((err) => console.error("Error fetching notification count:", err));
  }

  // Update the badge display
  function updateBadge(count) {
    if (count > 0) {
      navBadge.textContent = count;
      navBadge.style.display = "inline-block";
    } else {
      navBadge.textContent = "";
      navBadge.style.display = "none";
    }
  }

  // Initial load
  fetchUnreadCount();

  // Optional: refresh badge every 60 seconds
  setInterval(fetchUnreadCount, 60000);
});
</script>


</body>
</html>
