<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Driving Lesson Booking – Step 3</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/booking-step3.css')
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

  <!--Step 3 Content -->
  <div class="booking-container">
    <header>
      <h1>Book Your Driving Lesson</h1>
      <div class="progress-bar">
        <div id="progress" class="progress" style="width: 50%;"></div>
      </div>
      <p id="stepText">Step 3 of 6</p>
    </header>

    <section class="step active" id="step3">
      <h2>Lesson Type & Vehicle</h2>
      <h3>Lesson Type</h3>
      <div class="lesson-options">
        <button class="lesson-btn" data-lesson="theoretical">
          <img src="{{ asset('assets/theoreticalsign.png') }}" alt="Theoretical sign" />
          <span>Theoretical Course</span>
        </button>
        <button class="lesson-btn" data-lesson="practical">
          <img src="{{ asset('assets/practicalsign.png') }}" alt="Practical sign" />
          <span>Practical Course</span>
        </button>
      </div>

      <h3>Vehicle Type</h3>
      <div class="vehicle-options">
        <button class="vehicle-btn" data-vehicle="Car">Car</button>
        <button class="vehicle-btn" data-vehicle="Motorcycle">Motorcycle</button>
      </div>

      <h3>Driver License Code</h3>
      <div class="license-options">
        <button class="license-btn" data-code="A">(A) Motorcycle</button>
        <button class="license-btn" data-code="A1">(A1) Tricycle</button>
        <button class="license-btn" data-code="B">(B) Light Vehicle</button>
        <button class="license-btn" data-code="B1">(B1) Passenger Van</button>
      </div>
    </section>

    <!-- Navigation -->
    <div class="buttons">
      <button id="prevBtn">Previous</button>
      <button id="nextBtn">Next</button>
    </div>
  </div>

  <!--Pass routes to JS -->
  <script>
    window.prevStepUrl = "{{ route('booking-step2') }}";
    window.nextStepUrl = "{{ route('booking-step4') }}";
  </script>

  <!--Correct JS loaded via Vite -->
  @vite('resources/js/booking-step3.js')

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
