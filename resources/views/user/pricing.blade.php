<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pricing | RoadStart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">
  
  @vite('resources/css/pricing.css')
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
</head>
<body>
  
<header class="navbar">
  <div class="container">
    <div class="logo">
      <img src="{{ asset('assets/rslogo.png') }}" alt="RoadStart Logo" />
    </div>

    <nav class="nav-links">
      <a href="{{ route('user.home') }}">Home</a>
      <a href="{{ route('booking-step1') }}">Book Now</a>
      <a href="{{ route('pricing') }}"class="active" >Pricing</a>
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

<main class="pricing-section">
  <h1>Driving Lesson Prices</h1>

  <section class="price-card">
    <div class="card-header">
      <div>
        <h2>Driving Lesson Price List</h2>
        <p>Prices shown are starting rates. Final cost may vary depending on the lesson package selected.</p>
      </div>
    </div>

    <table>
  <thead>
    <tr>
      <th>School</th>
      <th>Theoretical (Car)</th>
      <th>Theoretical (Motorcycle)</th>
      <th>Practical (Car)</th>
      <th>Practical (Motorcycle)</th>
    </tr>
  </thead>

  <tbody id="price-table-body"></tbody>
</table>
  </section>

  <section class="cta-card">
    <h2>Ready to Start Learning?</h2>
    <p>
      Choose your preferred driving school and book your lesson today. All our partner schools offer
      quality training with certified instructors.
    </p>
    <button onclick="window.location.href='{{ route('booking-step1') }}'">
      Book your Lesson Now
    </button>
  </section>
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
fetch('/school-prices')
  .then(response => response.json())
  .then(data => {
    const tbody = document.getElementById('price-table-body');
    tbody.innerHTML = '';

    data.forEach(school => {
      tbody.innerHTML += `
        <tr>
          <td>
            <strong>${school.school_name}</strong><br>
            <span style="font-size: 13px; opacity: .8;">${school.description ?? ''}</span>
          </td>

          <td>₱${school.theoretical_car ?? '-'}</td>
          <td>₱${school.theoretical_motorcycle ?? '-'}</td>

          <td>₱${school.car_beginner ?? '-'}</td>
          <td>₱${school.motor_beginner ?? '-'}</td>
        </tr>
      `;
    });
  });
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

<script>
function loadPrices() {
  fetch('/school-prices')
    .then(response => response.json())
    .then(data => {
      const tbody = document.getElementById('price-table-body');
      tbody.innerHTML = '';
      data.forEach(school => {
        tbody.innerHTML += `
          <tr>
            <td><strong>${school.school_name}</strong></td>
            <td>₱${school.theoretical_car ?? '-'}</td>
            <td>₱${school.theoretical_motorcycle ?? '-'}</td>
            <td>₱${school.car_beginner ?? '-'}</td>
            <td>₱${school.motor_beginner ?? '-'}</td>
          </tr>
        `;
      });
    })
    .catch(error => console.error('Error loading school prices:', error));
}

loadPrices();
setInterval(loadPrices, 60000); // refresh every 60 seconds
</script>

</body>
</html>
