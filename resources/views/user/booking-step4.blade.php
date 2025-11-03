<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Driving Lesson Booking – Step 4</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/booking-step4.css')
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

  <main class="booking-container">
    <header class="top-header">
      <h1>Book Your Driving Lesson</h1>
      <div class="progress-row">
        <div class="progress-bar"><div id="progress" class="progress" style="width:66.6%"></div></div>
        <div id="stepText" class="step-text">Step 4 of 6</div>
      </div>
    </header>

    <section class="step-card" id="step4">
      <div class="card-header">
        <h2>Lesson Details</h2>
        <div class="instructor-note" id="instructorNote">Instructor will be assigned automatically by the school based on availability.</div>
      </div>

      <!-- THEORETICAL LESSON DETAILS -->
      <div id="theoreticalDetails" class="practical-section" style="display:none;">
        <h3>Theoretical Lesson Details</h3>
        <div class="mode-option active">
          <i class="fa-solid fa-users"></i>
          <div class="mode-info">
            <strong>Classroom</strong>
            <span>In-person at driving school</span>
          </div>
        </div>
        <form id="theoryForm" class="form-grid">
          <div class="two-columns">
            <div class="form-row">
              <label for="lessonDateTheo">Date</label>
              <input type="date" id="lessonDateTheo" required />
            </div>
            <div class="form-row">
              <label for="lessonTimeTheo">Time Slot</label>
              <div class="select-wrapper">
                <select id="lessonTimeTheo" required>
                  <option value="">Select Time Slot</option>
                  <option>8:00 AM</option>
                  <option>9:00 AM</option>
                  <option>10:00 AM</option>
                  <option>11:00 AM</option>
                  <option>1:00 PM</option>
                  <option>2:00 PM</option>
                  <option>3:00 PM</option>
                  <option>4:00 PM</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <label for="theoreticalDuration">Lesson Duration</label>
              <div class="select-wrapper">
                <select id="theoreticalDuration" required>
                  <option value="">Select Duration</option>
                  <option>1 hour</option>
                  <option>2 hours</option>
                </select>
              </div>
            </div>
          </div>
          <p class="total-display" id="theoreticalTotal"></p>
          <div class="summary-bar" id="theoreticalSummary"></div>
        </form>
      </div>

      <!-- PRACTICAL CAR -->
      <div id="practicalCarDetails" class="practical-section" style="display:none;">
        <div class="section-label">Lesson Package</div>

        <div class="lesson-packages" id="carPackages">
          <button type="button" class="package-btn" data-package="Beginner Package">
            <div class="package-main">
              <strong>Beginner Package</strong>
              <p>Intro to car controls, basic driving</p>
            </div>
            <span class="pkg-badge">5 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Intermediate Package">
            <div class="package-main">
              <strong>Intermediate Package</strong>
              <p>Road driving, turns, traffic handling</p>
            </div>
            <span class="pkg-badge">7 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Advanced Package">
            <div class="package-main">
              <strong>Advanced Package</strong>
              <p>Highway driving, parallel parking</p>
            </div>
            <span class="pkg-badge">10 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Defensive Driving Package">
            <div class="package-main">
              <strong>Defensive Driving Package</strong>
              <p>Hazard awareness, night driving</p>
            </div>
            <span class="pkg-badge">5 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Per Hour Lesson">
            <div class="package-main">
              <strong>Per Hour Lesson</strong>
              <p>Single-session booking, 1–3 hours</p>
            </div>
            <span class="pkg-badge">1 lesson</span>
          </button>
        </div>

        <form id="carForm" class="form-grid">
          <div class="form-row">
            <label for="carTransmission">Transmission Type</label>
            <div class="select-wrapper"><select id="carTransmission"><option value="">Select Transmission Type</option><option>Manual</option><option>Automatic</option></select></div>
          </div>

          <div class="form-row">
            <label for="carType">Vehicle Type</label>
            <div class="select-wrapper"><select id="carType"><option value="">Select car type</option><option>Sedan</option><option>SUV</option><option>Hatchback</option></select></div>
          </div>

          <div class="two-columns">
            <div class="form-row">
              <label for="carDate">Date</label>
              <input type="date" id="carDate" />
            </div>
            <div class="form-row">
              <label for="carTime">Time Slot</label>
              <div class="select-wrapper"><select id="carTime"><option value="">Select Time Slot</option><option>8:00 AM</option><option>9:00 AM</option><option>10:00 AM</option><option>11:00 AM</option><option>1:00 PM</option><option>2:00 PM</option><option>3:00 PM</option><option>4:00 PM</option></select></div>
            </div>
          </div>

          <div class="form-row">
            <label for="carDuration">Lesson Duration</label>
            <div class="select-wrapper">
              <select id="carDuration">
                <option value="">Select Duration</option>
                <option>1 hour</option>
                <option>2 hours</option>
                <option>3 hours</option>
              </select>
            </div>
          </div>

          <div class="form-row full-width">
            <label for="lessonLocation">Lesson Location</label>
            <textarea id="lessonLocation" rows="3" placeholder="Enter Lesson Location"></textarea>
          </div>
        </form>
        <div class="summary-bar" id="carSummary"></div>
      </div>

      <!-- PRACTICAL MOTORCYCLE -->
      <div id="practicalMotorDetails" class="practical-section" style="display:none;">
        <div class="section-label">Lesson Package</div>

        <div class="lesson-packages" id="motorPackages">
          <button type="button" class="package-btn" data-package="Beginner Motorcycle Package">
            <div class="package-main"><strong>Beginner Motorcycle Package</strong><p>Basic controls, balance, starting/stopping</p></div>
            <span class="pkg-badge">5 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Intermediate Motorcycle Package">
            <div class="package-main"><strong>Intermediate Motorcycle Package</strong><p>City riding, traffic rules</p></div>
            <span class="pkg-badge">7 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Advanced Motorcycle Package">
            <div class="package-main"><strong>Advanced Motorcycle Package</strong><p>Long rides, night riding, expressways</p></div>
            <span class="pkg-badge">10 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Defensive Riding Package">
            <div class="package-main"><strong>Defensive Riding Package</strong><p>Hazard awareness, wet roads, emergency braking</p></div>
            <span class="pkg-badge">5 lessons</span>
          </button>

          <button type="button" class="package-btn" data-package="Per Hour Ride">
            <div class="package-main"><strong>Per Hour Ride</strong><p>Single-session practice, 1–3 hours</p></div>
            <span class="pkg-badge">1 lesson</span>
          </button>
        </div>

        <form id="motorForm" class="form-grid">
          <div class="form-row">
            <label for="motorType">Motorcycle Type</label>
            <div class="select-wrapper"><select id="motorType"><option value="">Select motorcycle type</option><option>Manual</option><option>Automatic</option><option>Scooter</option></select></div>
          </div>

          <div class="two-columns">
            <div class="form-row">
              <label for="motorDate">Date</label>
              <input type="date" id="motorDate" />
            </div>
            <div class="form-row">
              <label for="motorTime">Time Slot</label>
              <div class="select-wrapper"><select id="motorTime"><option value="">Select Time Slot</option><option>8:00 AM</option><option>9:00 AM</option><option>10:00 AM</option><option>11:00 AM</option><option>1:00 PM</option><option>2:00 PM</option><option>3:00 PM</option><option>4:00 PM</option></select></div>
            </div>
          </div>

          <div class="form-row">
            <label for="motorDuration">Lesson Duration</label>
            <div class="select-wrapper">
              <select id="motorDuration">
                <option value="">Select Duration</option>
                <option>1 hour</option>
                <option>2 hours</option>
                <option>3 hours</option>
              </select>
            </div>
          </div>

          <div class="form-row full-width">
            <label for="motorLocation"> Lesson Location</label>
            <textarea id="motorLocation" rows="3" placeholder="Enter Lesson Location"></textarea>
          </div>
        </form>
        <div class="summary-bar" id="motorSummary"></div>
      </div>


      <!-- footer buttons -->
      <div class="card-footer">
        <button id="prevBtn" class="nav-btn prev">Previous</button>
        <button id="nextBtn" class="nav-btn next">Next</button>
      </div>
  </main>

  <!-- Pass routes to JS -->
  <script>
    window.prevStepUrl = "{{ route('booking-step3') }}";
    window.nextStepUrl = "{{ route('booking-step5') }}";
  </script>

  @vite('resources/js/booking-step4.js')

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
