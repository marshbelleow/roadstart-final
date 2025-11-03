<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Notifications | RoadStart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">

  @vite('resources/css/notifications.css')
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
      <a href="{{ route('user.home') }}" class="{{ request()->routeIs('user.home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('booking-step1') }}" class="{{ request()->routeIs('booking-step1') ? 'active' : '' }}">Book Now</a>
      <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'active' : '' }}">Pricing</a>
    </nav>

    <div class="nav-right">
      <a href="{{ route('notifications') }}" class="notification {{ request()->routeIs('notifications') ? 'active' : '' }}">
        <i class="fa-solid fa-bell"></i>
        <span class="badge" style="display:none;"></span>
      </a>
      <a href="{{ route('history') }}" class="{{ request()->routeIs('history') ? 'active' : '' }}">History</a>

      <!-- Styled logout like a link -->
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" class="logout-link">Logout</button>
      </form>
    </div>
  </div>
</header>

  <!-- ===== NOTIFICATIONS ===== -->
  <section class="notifications">
    <h2>Notifications</h2>
    <p class="subtitle">Stay updated with your bookings and important announcements
      <span id="unreadBadge" class="unread-badge">0 unread</span>
    </p>

    <div id="notificationList" class="notification-list"></div>
    <div id="noNotifications" class="placeholder" style="display:none;">
      <i class="fa-regular fa-bell-slash" style="font-size: 50px; color: #ffdb0d; margin-bottom: 10px;"></i>
      <p>You have no notifications yet.</p>
    </div>
  </section>
  <script>
document.addEventListener("DOMContentLoaded", () => {
  const list = document.getElementById("notificationList");
  const badge = document.getElementById("unreadBadge");
  const noNotif = document.getElementById("noNotifications");

  // 🔔 Navbar notification badge
  const navBadge = document.querySelector(".notification .badge");

  // Fetch user notifications dynamically
  fetch("/notifications/data", {
  credentials: "same-origin"
})

    .then((res) => res.json())
    .then((data) => {
      if (!data || data.length === 0) {
        noNotif.style.display = "block";
        badge.textContent = "0 unread";
        if (navBadge) navBadge.textContent = "0";
        return;
      }

      noNotif.style.display = "none";

      let unread = 0;
      list.innerHTML = "";

      data.forEach((n) => {
        const isUnread = !n.is_read;
        if (isUnread) unread++;

        const notif = document.createElement("div");
        notif.classList.add("notification-item");
        if (isUnread) notif.classList.add("unread");

        notif.innerHTML = `
          <div class="notification-content">
            <h4>${n.title || "Notification"}</h4>
            <p>${n.message}</p>
            <small>${new Date(n.created_at).toLocaleString()}</small>
          </div>
          <div class="notification-actions">
            ${
              isUnread
                ? `<button class="mark-read" data-id="${n.id}">
                    <i class="fa-solid fa-envelope-open-text"></i>
                   </button>`
                : ""
            }
            <button class="delete" data-id="${n.id}">
              <i class="fa-solid fa-trash"></i>
            </button>
          </div>
        `;
        list.appendChild(notif);
      });

      // 🟡 Update unread counts
      updateUnreadCount(unread);

      // Attach event listeners
      attachNotificationEvents();
    })
    .catch((err) => {
      console.error("Error loading notifications:", err);
      noNotif.style.display = "block";
    });

  // Update both in-page and navbar unread counts
  function updateUnreadCount(count) {
    badge.textContent = `${count} unread`;
    if (navBadge) {
      navBadge.textContent = count;
      navBadge.style.display = count > 0 ? "inline-block" : "none";
    }
  }

  // Mark notification as read
  function markAsRead(id, btn) {
    fetch(`/notifications/${id}/read`, {
      method: "PATCH",
      headers: {
        "X-CSRF-TOKEN": document
          .querySelector('meta[name="csrf-token"]')
          ?.getAttribute("content"),
        "Content-Type": "application/json",
      },
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          const item = btn.closest(".notification-item");
          item.classList.remove("unread");
          btn.remove();

          const unread = document.querySelectorAll(".notification-item.unread").length;
          updateUnreadCount(unread);
        }
      })
      .catch((err) => console.error("Error marking as read:", err));
  }

  // Delete notification
  function deleteNotification(id, btn) {
    fetch(`/notifications/${id}`, {
      method: "DELETE",
      headers: {
        "X-CSRF-TOKEN": document
          .querySelector('meta[name="csrf-token"]')
          ?.getAttribute("content"),
      },
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          btn.closest(".notification-item").remove();
          const unread = document.querySelectorAll(".notification-item.unread").length;
          updateUnreadCount(unread);

          if (document.querySelectorAll(".notification-item").length === 0) {
            noNotif.style.display = "block";
          }
        }
      })
      .catch((err) => console.error("Error deleting notification:", err));
  }

  // Event listeners
  function attachNotificationEvents() {
    document.querySelectorAll(".mark-read").forEach((btn) => {
      btn.addEventListener("click", () => markAsRead(btn.dataset.id, btn));
    });

    document.querySelectorAll(".delete").forEach((btn) => {
      btn.addEventListener("click", () => deleteNotification(btn.dataset.id, btn));
    });
  }
});
</script>
</body>
</html>
