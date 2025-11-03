<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home | RoadStart</title>
   <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/home.css')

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
        <a href="{{ route('user.home') }}" class="active">Home</a>
        <a href="{{ route('booking-step1') }}">Book Now</a>
        <a href="{{ route('pricing') }}">Pricing</a>
      </nav>

      <div class="nav-right">
        <a href="{{ route('notifications') }}" class="notification">
          <i class="fa-solid fa-bell"></i>
          <span class="badge" style="display:none;"></span>
        </a>
        <a href="{{ route('history') }}">History</a>

        <!-- Styled logout like a link -->
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="logout-link">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <!-- Background and Hero Content -->
  <main class="home-bg">
    <div class="hero-content">
      <div class="hero-text">
        <h1>
          Book Driving Lessons <br />
          Quickly and Confidently <br />
          with RoadStart
        </h1>
        <p>
          From new learners to experienced drivers, private lessons to full
          driving packages, RoadStart’s online booking system helps you
          schedule and manage your driving lessons with ease. Build confidence
          on the road while RoadStart streamlines your booking.
        </p>
        <button class="btn-primary" onclick="window.location.href='{{ route('booking-step1') }}'">
          Book Now
        </button>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="footer-container">
      <div class="footer-left">
        <img src="{{ asset('assets/LOGOFOOTER.png') }}" alt="RoadStart Footer Logo" />
        <p>
          Dagupan's premier driving education platform connecting students
          with certified schools since 2025.
        </p>
      </div>

      <div class="footer-contact">
        <h3>Contact</h3>
        <p>+63 915 422 3100</p>
        <p>roadstartph@gmail.com</p>
        <p>Dagupan City, Philippines</p>
      </div>

      <div class="footer-right">
        © 2025 RoadStart Philippines. All Rights Reserved.
      </div>
    </div>
  </footer>

  <script>
document.addEventListener("DOMContentLoaded", () => {
  // ==========================
  // Personalized Greeting
  // ==========================
  console.log("Welcome {{ Auth::user()->firstname ?? '' }} {{ Auth::user()->lastname ?? '' }}");

  // ==========================
  // Notification Badge Updater
  // ==========================
  const navBadge = document.querySelector(".notification .badge");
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

  // Refresh every 60 seconds
  setInterval(fetchUnreadCount, 60000);
});
</script>
</body>
</html>
