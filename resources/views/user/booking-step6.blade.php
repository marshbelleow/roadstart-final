<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Driving Lesson Booking – Step 6</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/booking-step6.css') 
  @vite('resources/js/booking-common.js')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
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
        <span class="badge">3</span>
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


  <main class="booking-container">
    <header>
      <h1>Book Your Driving Lesson</h1>
      <div class="progress-bar"><div id="progress" class="progress" style="width:100%"></div></div>
      <p id="stepText">Step 6 of 6</p>
    </header>

    <section class="step confirmation-details" id="step6">
      <h2 class="section-title">Booking Confirmation</h2>

      <div id="confirmationPanel">
        <!-- Student Information -->
        <div class="section-title" style="margin-top:0">Student Information</div>
        <div class="info-grid" id="studentInfo">
          <!-- Filled by JS -->
        </div>

        <!-- Lesson Details -->
        <div class="section-title">Lesson Details</div>
        <div class="info-grid" id="lessonInfo">
          <!-- Filled by JS -->
        </div>

        <!-- Schedule -->
        <div class="section-title">Schedule</div>
        <div class="info-grid" id="scheduleInfo">
          <!-- Filled by JS -->
        </div>

        <!-- Location -->
        <div class="section-title">Location</div>
        <div class="info-grid" id="locationInfo">
          <!-- Filled by JS -->
        </div>

        <!-- Total Fee -->
        <div class="section-title">Total Fee</div>
        <div class="info-grid" id="priceInfo">
          <!-- Filled by JS -->
        </div>

        <!-- Additional Information -->
        <div class="section-title">Additional Notes</div>
        <div class="info-grid" id="additionalInfo">
          <div class="additional-info">
            <p class="muted"><i class="fa-solid fa-circle-info" style="color:#f4c430;margin-right:8px"></i> Please arrive 15 minutes before your scheduled time.</p>
            <p class="muted"><i class="fa-solid fa-id-card" style="color:#f4c430;margin-right:8px"></i> Bring a valid ID for verification.</p>
            <p class="muted"><i class="fa-solid fa-file-medical" style="color:#f4c430;margin-right:8px"></i> Medical certificate is required for first-time drivers.</p>
            <p class="muted"><i class="fa-solid fa-car" style="color:#f4c430;margin-right:8px"></i> Ensure your vehicle is in good condition (if using own vehicle).</p>
          </div>
        </div>

        <!-- Additional Notes -->
        <div class="section-title">Additional Notes</div>
        <div class="info-grid" id="notesInfo">
          <!-- Filled by JS -->
        </div>
      </div>

      <div class="buttons" style="margin-top:30px">
        <button id="prevBtn">Previous</button>
        <button id="finishBtn">Finish</button>
      </div>
    </section>
  </main>

   <script>
    window.prevStepUrl = "{{ route('booking-step5') }}";
    window.successPageUrl = "{{ route('booking-success') }}";
    window.apiBookingUrl = "{{ url('/api/bookings') }}";
  </script>

  @vite('resources/js/booking-step6.js')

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
