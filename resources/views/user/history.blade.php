<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking History | RoadStart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite(['resources/css/history.css', 'resources/js/history.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <!-- ================= NAVBAR ================= -->
  <header class="navbar">
    <div class="container">
      <div class="logo">
        <img src="{{ asset('assets/rslogo.png') }}" alt="RoadStart Logo" />
      </div>

      <nav class="nav-links">
        <a href="{{ route('user.home') }}">Home</a>
        <a href="{{ route('booking-step1') }}">Book Now</a>
        <a href="{{ route('pricing') }}">Pricing</a>
      </nav>

      <div class="nav-right">
        <a href="{{ route('notifications') }}" class="notification">
          <i class="fa-solid fa-bell"></i>
          <span class="badge" style="display:none;"></span>
        </a>
        <a href="{{ route('history') }}" class="active">History</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" class="logout-link">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <!-- ================= BOOKING HISTORY ================= -->
  <section class="booking-history">
    <h2>Booking History</h2>
    <p class="subtitle">View and manage all your driving lesson bookings</p>

    <!-- Stats Summary -->
    <div class="stats-container">
      <div class="stat-card">
        <i class="fa-regular fa-calendar"></i>
        <div>
          <h3 id="totalBookings">{{ $total }}</h3>
          <p>Total Bookings</p>
        </div>
      </div>
      <div class="stat-card">
        <i class="fa-solid fa-car"></i>
        <div>
          <h3 id="completedBookings">{{ $completed }}</h3>
          <p>Completed</p>
        </div>
      </div>
      <div class="stat-card">
        <i class="fa-regular fa-clock"></i>
        <div>
          <h3 id="upcomingBookings">{{ $upcoming }}</h3>
          <p>Upcoming</p>
        </div>
      </div>
    </div>

    <!-- Bookings List -->
    @if($bookings->isEmpty())
      <div id="noBookings" class="placeholder">
        <i class="fa-regular fa-calendar-xmark" style="font-size: 50px; color: #ffdb0d; margin-bottom: 10px;"></i>
        <p>You don’t have any bookings yet. Start booking your lessons now!</p>
      </div>
    @else
      <div id="bookingList" class="booking-list">
        @foreach($bookings as $booking)
        <div class="booking-card"
          data-id="{{ $booking->id }}"
          data-school="{{ $booking->school_name }}"
          data-first="{{ $booking->first_name }}"
          data-last="{{ $booking->last_name }}"
          data-email="{{ $booking->email }}"
          data-dob="{{ $booking->dob }}"
          data-phone="{{ $booking->phone }}"
          data-license="{{ $booking->license_code }}"
          data-lesson="{{ $booking->lesson_type }}"
          data-vehicle="{{ $booking->vehicle_type }}"
          data-car="{{ $booking->car_type }}"
          data-transmission="{{ $booking->transmission }}"
          data-motor="{{ $booking->motor_type }}"
          data-package="{{ $booking->lesson_package }}"
          data-date="{{ $booking->lesson_date }}"
          data-time="{{ $booking->lesson_time }}"
          data-duration="{{ $booking->duration }}"
          data-location="{{ $booking->location }}"
          data-mode="{{ $booking->mode_of_lesson }}"
          data-price="{{ $booking->price }}"
          data-notes="{{ $booking->notes }}"
          data-status="{{ $booking->status }}"
        >
          <div class="booking-info">
            <div class="icon">
              @php
                $lessonType = strtolower($booking->lesson_type);
                $image = match ($lessonType) {
                  'theoretical' => 'assets/theoretical.svg',
                  'practical-car' => 'assets/practicalcar.svg',
                  'practical-motorcycle' => 'assets/practicalmotor.svg',
                  default => 'defaultcar.svg',
                };
              @endphp
              <img src="{{ asset($image) }}" alt="Lesson Type Icon" style="width: 40px; height: 40px;">
            </div>

            <div class="details">
              <h4>{{ $booking->school_name }}
                <span class="status {{ strtolower($booking->status) }}">{{ ucfirst($booking->status) }}</span>
              </h4>
              <p class="id">#RS-{{ $booking->id }}</p>
              <p class="lesson">{{ ucfirst($booking->lesson_type) }} • ₱{{ number_format($booking->price, 2) }}</p>

              <div class="meta">
                <span><i class="fa-regular fa-calendar"></i> {{ $booking->lesson_date }} at {{ $booking->lesson_time }}</span>
                <span><i class="fa-regular fa-user"></i> {{ $booking->first_name }} {{ $booking->last_name }}</span>
                @if($lessonType !== 'theoretical')
                  <span><i class="fa-solid fa-location-dot"></i> {{ $booking->location }}</span>
                @endif
              </div>
            </div>
          </div>

          <div class="card-buttons">
            <button class="view-btn"><i class="fa-regular fa-eye"></i> View Details</button>

            <!-- Cancel Button -->
            @if(!in_array(strtolower($booking->status), ['cancelled', 'completed', 'accepted', 'declined']))
                <form method="POST" action="{{ route('booking.cancel', $booking->id) }}" class="cancel-form" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="cancel-btn"><i class="fa-solid fa-ban"></i> Cancel</button>
                </form>
            @endif

            <!-- Delete Button -->
            <form method="POST" action="{{ route('booking.delete', $booking->id) }}" class="delete-form" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="delete-btn"><i class="fa-solid fa-trash"></i> Delete</button>
            </form>
          </div>
        </div>
        @endforeach
      </div>
    @endif
  </section>

  <!-- ================= MODAL ================= -->
  <div id="bookingModal" class="modal">
  <div class="modal-content">
    <span class="close-btn">&times;</span>
    <h3 class="modal-title">Booking Details</h3>

    <div id="modalDetails" class="modal-grid">
      <!-- JS fills this -->
    </div>
  </div>
</div>

  <!-- ================= SCRIPTS ================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("bookingModal");
  const modalDetails = document.getElementById("modalDetails");
  const closeBtn = document.querySelector(".close-btn");

  // ======================
  // VIEW DETAILS MODAL
  // ======================
  document.querySelectorAll(".view-btn").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const card = e.target.closest(".booking-card");
      if (!card) return;
      const lessonType = card.dataset.lesson?.toLowerCase() || "";

      let vehicleSection = `<p><strong>Vehicle Type:</strong> ${card.dataset.vehicle || ''}</p>`;

      if (lessonType === "theoretical") {
        let modeText = card.dataset.mode || "";
        if (modeText.toLowerCase() === "classroom") {
          modeText = "Face to Face, Classroom";
        }
        vehicleSection += `<p><strong>Mode of Lesson:</strong> ${modeText}</p>`;
      }

      if (lessonType === "practical-car") {
        if (card.dataset.car) vehicleSection += `<p><strong>Car Type:</strong> ${card.dataset.car}</p>`;
        if (card.dataset.transmission) vehicleSection += `<p><strong>Transmission:</strong> ${card.dataset.transmission}</p>`;
        if (card.dataset.location) vehicleSection += `<p><strong>Location:</strong> ${card.dataset.location}</p>`;
      }

      if (lessonType === "practical-motorcycle") {
        if (card.dataset.motor) vehicleSection += `<p><strong>Motor Type:</strong> ${card.dataset.motor}</p>`;
        if (card.dataset.location) vehicleSection += `<p><strong>Location:</strong> ${card.dataset.location}</p>`;
      }

      modalDetails.innerHTML = `
  <div class="modal-card">
    <h4>Student Details</h4>
    <p><strong>Name:</strong> ${card.dataset.first} ${card.dataset.last}</p>
    <p><strong>Email:</strong> ${card.dataset.email}</p>
    <p><strong>Phone:</strong> ${card.dataset.phone}</p>
    <p><strong>Date of Birth:</strong> ${
      card.dataset.dob
        ? new Date(card.dataset.dob).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
          })
        : 'N/A'
    }</p>
    <p><strong>License Code:</strong> ${card.dataset.license}</p>
  </div>

  <div class="modal-card">
    <h4>Booking Info</h4>
    <p><strong>Booking ID:</strong> #RS-${card.dataset.id}</p>
    <p><strong>School:</strong> ${card.dataset.school}</p>
    <p><strong>Lesson Type:</strong> ${card.dataset.lesson}</p>
    <p><strong>Status:</strong> ${card.dataset.status}</p>
    <p><strong>Date & Time:</strong> ${new Date(card.dataset.date).toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric'
      })} at ${card.dataset.time}</p>
    <p><strong>Duration:</strong> ${card.dataset.duration}</p>
    ${lessonType !== "theoretical" ? `<p><strong>Package:</strong> ${card.dataset.package}</p>` : ""}
  </div>

  <div class="modal-card">
    <h4>Lesson / Vehicle Details</h4>
    ${vehicleSection}
  </div>

  ${
    card.dataset.notes
      ? `<div class="modal-card"><h4>Additional Notes</h4><p>${card.dataset.notes}</p></div>`
      : ''
  }

  <p class="total-price">TOTAL PRICE: ₱${parseFloat(card.dataset.price).toLocaleString()}</p>
`;

      modal.style.display = "flex";
    });
  });

  // ======================
  // CLOSE MODAL
  // ======================
  if (closeBtn) {
    closeBtn.addEventListener("click", () => (modal.style.display = "none"));
  }
  window.addEventListener("click", (e) => {
    if (e.target === modal) modal.style.display = "none";
  });

  // ======================
  // CONFIRM DELETE
  // ======================
  document.querySelectorAll(".delete-form").forEach(form => {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const confirmed = confirm("Are you sure you want to delete this booking?");
      if (confirmed) form.submit();
    });
  });

  // ======================
  // CONFIRM CANCEL
  // ======================
  document.querySelectorAll(".cancel-form").forEach(form => {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const confirmed = confirm("Are you sure you want to cancel this booking?");
      if (confirmed) form.submit();
    });
  });
});
</script>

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
