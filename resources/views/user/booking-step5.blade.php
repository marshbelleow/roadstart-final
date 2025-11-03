<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Driving Lesson Booking – Step 5</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/booking-step5.css')
  @vite('resources/js/booking-common.js')

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
</head>
<body>
  <!--Navbar -->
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

  <!-- Step 5 Content -->
  <div class="booking-container">
    <header>
      <h1>Book Your Driving Lesson</h1>
      <div class="progress-bar">
        <div id="progress" class="progress" style="width: 83.3%;"></div>
      </div>
      <p id="stepText">Step 5 of 6</p>
    </header>

    <section class="step active" id="step5">
      <h2>Additional Information</h2>
      <textarea id="notes" placeholder="Any special requests?"></textarea>
    </section>

    <!-- Navigation Buttons -->
    <div class="buttons">
      <button id="prevBtn">Previous</button>
      <button id="nextBtn">Next</button>
    </div>
  </div>
  <!-- Pass routes to JS -->
  <script>
    window.prevStepUrl = "{{ route('booking-step4') }}";
    window.nextStepUrl = "{{ route('booking-step6') }}";
  </script>

  <!-- Load external JS -->
  @vite('resources/js/booking-step5.js')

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

