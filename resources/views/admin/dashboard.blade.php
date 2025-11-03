<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Overview | RoadStart</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">
    @vite('resources/css/dashboard.css')

    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <!-- ✅ SIDEBAR -->
    <aside class="sidebar">
      <div class="brand">
        <img class="brand-img" src="{{ asset('assets/rslogo.png') }}" alt="RoadStart Logo" />
      </div>

      <div class="nav">
        <a class="nav-link active" href="{{ route('admin.dashboard') }}">Overview</a>
        <a class="nav-link" href="{{ route('admin.user-management') }}">User Management</a>
        <a class="nav-link" href="{{ route('admin.booking-management') }}">Booking Management</a>
        {{-- This route name is correct based on your web.php file --}}
      <a href="{{ route('admin.school-prices') }}" class="nav-link">Price Management</a>
      </div>

      <button class="logout" onclick="window.location.href='{{ route('login') }}'">
        Logout
      </button>
    </aside>

    <!-- ✅ MAIN CONTENT -->
    <main class="main">
      <div class="dashboard-wrapper">
        <div class="dashboard-header">
          <div>
            <h1>Dashboard Overview</h1>
            <p>Welcome to the RoadStart admin dashboard</p>
          </div>

          <!-- 🔔 Notification Button -->
          <div class="header-actions">
            <div class="notif-wrapper" id="notifButton">
              <img
                src="{{ asset('assets/notification-bell.svg') }}"
                class="notif-icon"
                alt="Notifications"
              />
              @if(isset($unreadCount) && $unreadCount > 0)
                <span class="notif-count">{{ $unreadCount }}</span>
              @endif
            </div>

            <!-- 🔽 Notification Dropdown -->
            <div class="notif-dropdown" id="notifDropdown">
              <div class="notif-header">
                <strong>Notifications</strong>
                @if(isset($unreadCount) && $unreadCount > 0)
                  <button id="clearNotifBtn" class="clear-btn">Clear All</button>
                @endif
              </div>

              <div id="notifList">
                @if($notifications->count() > 0)
                  @foreach($notifications as $notif)
                    <div class="notif-item {{ $notif->is_read ? 'read' : '' }}" data-id="{{ $notif->id }}">
                      <div class="notif-header">
                        <strong>[{{ $notif->user ? $notif->user->firstname . ' ' . $notif->user->lastname : 'System' }}]</strong>
                        <div class="notif-actions">
                          <button class="mark-read" data-id="{{ $notif->id }}">Mark as Read</button>
                          <button class="delete-notif" data-id="{{ $notif->id }}">Clear</button>
                        </div>
                      </div>

                      <div class="notif-content">
                        <span class="notif-title">{{ $notif->title }}</span>
                        <p class="notif-message">{{ $notif->message }}</p>
                      </div>

                      <span class="notif-time">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                  @endforeach
                @else
                  <p>No new notifications</p>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- 📊 KPI Cards -->
<div class="kpis">
  <div class="card kpi">
    <div class="icon">
      <img src="{{ asset('assets/totalusers.svg') }}" alt="" />
    </div>
    <div>
      <div class="label">Total Users</div>
      <div class="value">{{ $totalUsers ?? '0' }}</div>
      <div class="delta {{ ($totalUsersDelta ?? 0) > 0 ? 'up' : (($totalUsersDelta ?? 0) < 0 ? 'down' : 'neutral') }}">
        <span class="delta-number">
          {{ $totalUsersDelta ?? '0' }}%
        </span> from last month
      </div>
    </div>
  </div>

  <div class="card kpi">
    <div class="icon">
      <img src="{{ asset('assets/activebookings.svg') }}" alt="" />
    </div>
    <div>
      <div class="label">Active Bookings</div>
      <div class="value">{{ $activeBookings ?? '0' }}</div>
      <div class="delta {{ ($activeBookingsDelta ?? 0) > 0 ? 'up' : (($activeBookingsDelta ?? 0) < 0 ? 'down' : 'neutral') }}">
        <span class="delta-number">
          {{ $activeBookingsDelta ?? '0' }}%
        </span> from last month
      </div>
    </div>
  </div>

  <div class="card kpi">
    <div class="icon">
      <img src="{{ asset('assets/lessonsbooked.svg') }}" alt="" />
    </div>
    <div>
      <div class="label">Lessons Booked</div>
      <div class="value">{{ $lessonsBooked ?? '0' }}</div>
      <div class="delta {{ ($lessonsBookedDelta ?? 0) > 0 ? 'up' : (($lessonsBookedDelta ?? 0) < 0 ? 'down' : 'neutral') }}">
        <span class="delta-number">
          {{ $lessonsBookedDelta ?? '0' }}%
        </span> from last month
      </div>
    </div>
  </div>
</div>

        <!-- 📈 Charts Section -->
        <div class="charts-section">
          <!-- Bar Chart -->
          <div class="chart-card">
            <div class="header">
              <h3>Weekly Bookings</h3>
              <span class="muted small">Bookings scheduled for this week</span>
            </div>
            <div class="chart">
              <canvas id="weeklyChart"></canvas>
            </div>
          </div>

          <!-- Pie Chart -->
          <div class="chart-card">
            <div class="header">
              <h3>Lesson Type Distribution</h3>
              <span class="muted small">Monthly revenue over the past 6 months</span>
            </div>
            <div class="chart">
              <canvas id="lessonChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- ✅ Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
      // 📊 Weekly Bookings (dynamic)
      const weeklyData = @json($weeklyBookings);
      new Chart(document.getElementById("weeklyChart"), {
        type: "bar",
        data: {
          labels: weeklyData.labels,
          datasets: [
            {
              label: "Bookings",
              data: weeklyData.data,
              backgroundColor: "#ffbf00",
              borderRadius: 8,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
              ticks: { color: "#ccc" },
              grid: { color: "rgba(255,255,255,0.1)" },
            },
            x: {
              ticks: { color: "#ccc" },
              grid: { display: false },
            },
          },
          plugins: { legend: { display: false } },
          maintainAspectRatio: false,
        },
      });

      // 🥧 Lesson Type Distribution (dynamic)
      const lessonData = @json($lessonDistribution);
      new Chart(document.getElementById("lessonChart"), {
        type: "doughnut",
        data: {
          labels: lessonData.labels,
          datasets: [
            {
              data: lessonData.data,
              backgroundColor: ["#ffbf00", "#f59e0b"],
              borderWidth: 0,
            },
          ],
        },
        options: {
          plugins: {
            legend: {
              position: "right",
              labels: { color: "#ccc", font: { size: 13 } },
            },
          },
          cutout: "65%",
          maintainAspectRatio: false,
        },
      });
    </script>

    <!-- 🔔 Notifications Script -->
<script>
const notifButton = document.getElementById("notifButton");
const notifDropdown = document.getElementById("notifDropdown");

notifButton.addEventListener("click", () => {
  notifDropdown.classList.toggle("show");
});

// 🧭 Close dropdown when clicking outside
window.addEventListener("click", (e) => {
  if (!notifButton.contains(e.target) && !notifDropdown.contains(e.target)) {
    notifDropdown.classList.remove("show");
  }
});

// 🧹 Clear All Notifications
const clearBtn = document.getElementById("clearNotifBtn");
if (clearBtn) {
  clearBtn.addEventListener("click", async () => {
    try {
      const response = await fetch('{{ route("admin.notifications.clear") }}', {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": "{{ csrf_token() }}",
          Accept: "application/json",
        },
      });

      const data = await response.json();
      if (data.success) {
        document.getElementById("notifList").innerHTML = "<p>No new notifications</p>";
        document.querySelector(".notif-count")?.remove();
        clearBtn.remove();
      }
    } catch (error) {
      console.error("Error clearing notifications:", error);
    }
  });
}

// ✅ Mark as Read + Delete Single Notification
document.addEventListener("click", async (e) => {
  const target = e.target;

  // --- Mark as Read ---
  if (target.classList.contains("mark-read")) {
    const id = target.dataset.id;
    try {
      const response = await fetch(`/admin/notifications/mark-read/${id}`, {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": "{{ csrf_token() }}",
          Accept: "application/json",
        },
      });

      const data = await response.json();
      if (data.success) {
        const notifItem = target.closest(".notif-item");
        notifItem.classList.add("read");
        target.remove(); // remove button

        // Instantly reduce the badge count
const badge = document.querySelector(".notif-count");
if (badge) {
  let currentCount = parseInt(badge.textContent) || 0;
  if (currentCount > 1) {
    badge.textContent = currentCount - 1;
  } else {
    badge.remove(); // remove badge if zero left
  }
}

// Also refresh from backend (to stay in sync)
updateNotificationCount();
      }
    } catch (error) {
      console.error("Error marking as read:", error);
    }
  }

  // --- Delete Single Notification ---
  if (target.classList.contains("delete-notif")) {
    const id = target.dataset.id;
    try {
      const response = await fetch(`/admin/notifications/delete/${id}`, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": "{{ csrf_token() }}",
          Accept: "application/json",
        },
      });

      const data = await response.json();
      if (data.success) {
        const notifItem = target.closest(".notif-item");
        notifItem.remove();

        // If empty, reset UI
        if (!document.querySelector(".notif-item")) {
          document.getElementById("notifList").innerHTML = "<p>No new notifications</p>";
          document.querySelector(".notif-count")?.remove();
          clearBtn?.remove();
        }

        updateNotificationCount();
      }
    } catch (error) {
      console.error("Error deleting notification:", error);
    }
  }
});

// 🔄 Auto-update notification count badge every 5 seconds
async function updateNotificationCount() {
  try {
    const response = await fetch('{{ route("admin.notifications.count") }}');
    const data = await response.json();
    let countElement = document.querySelector(".notif-count");

    if (data.count > 0) {
      if (!countElement) {
        countElement = document.createElement("span");
        countElement.className = "notif-count";
        notifButton.appendChild(countElement);
      }
      countElement.textContent = data.count;
    } else {
      countElement?.remove();
    }
  } catch (error) {
    console.error("Error fetching notification count:", error);
  }
}

updateNotificationCount();
setInterval(updateNotificationCount, 5000);
</script>

<style>
  .notif-item.read {
    opacity: 0.6;
  }
</style>

  </body>
</html>
