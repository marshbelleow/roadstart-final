<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking Successful | RoadStart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/booking-success.css')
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

  <!-- ===== SUCCESS SECTION ===== -->
  <section class="success-section">
    <div class="success-card">
      <i class="fa-solid fa-circle-check"></i>
      <h2>Booking Successful!</h2>
      <p>
        Thank you for booking your driving lesson with <strong>RoadStart</strong>.<br />
        Your schedule has been confirmed, and a confirmation has been sent to your account.
      </p>

      <div class="buttons">
        <a href="{{ route('history') }}" class="btn primary">View Booking History</a>
        <a href="{{ route('user.home') }}" class="btn secondary">Back to Home</a>
      </div>
    </div>
  </section>

  <script>
    window.prevStepUrl = "{{ route('booking-step5') }}";
    window.successPageUrl = "{{ route('booking-success') }}";
    window.apiBookingUrl = "{{ url('/api/bookings') }}";
  </script>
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
