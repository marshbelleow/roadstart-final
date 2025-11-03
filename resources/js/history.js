document.addEventListener("DOMContentLoaded", () => {
  const bookingList = document.getElementById("bookingList");
  const noBookings = document.getElementById("noBookings");
  const total = document.getElementById("totalBookings");
  const completed = document.getElementById("completedBookings");
  const upcoming = document.getElementById("upcomingBookings");

  // --- Temporary mock data (replace with backend data later) ---
  let history = [
    {
      id: 1,
      school_name: "UPS Driving School",
      lesson_type: "practical-car",
      price: 5500,
      status: "Upcoming",
      date: "2025-10-31",
      time: "9:00 AM",
      first_name: "Jonabelle",
      last_name: "Ballesteros",
      location: "Dagupan",
    },
    {
      id: 2,
      school_name: "PDI Driving Institute",
      lesson_type: "theoretical",
      price: 2400,
      status: "Completed",
      date: "2025-09-12",
      time: "10:30 AM",
      first_name: "Jonabelle",
      last_name: "Ballesteros",
      location: "Face to Face",
    },
  ];

  // --- Function: Update Stats ---
  const updateStats = () => {
    total.textContent = history.length;
    completed.textContent = history.filter(b => b.status === "Completed").length;
    upcoming.textContent = history.filter(b => b.status === "Upcoming").length;
  };

  // --- Function: Render Bookings ---
  const renderBookings = () => {
    if (history.length === 0) {
      bookingList.innerHTML = "";
      noBookings.style.display = "block";
      updateStats();
      return;
    } else {
      noBookings.style.display = "none";
    }

    bookingList.innerHTML = history.map(booking => `
      <div class="booking-card" data-id="${booking.id}">
        <div class="booking-info">
          <div class="icon"><i class="fa-solid fa-car-side"></i></div>
          <div class="details">
            <h4>${booking.school_name} 
              <span class="status ${booking.status.toLowerCase()}">${booking.status}</span>
            </h4>
            <p class="id">#${booking.id}</p>
            <p class="lesson">${booking.lesson_type} • ₱${booking.price.toLocaleString()}</p>
            <div class="meta">
              <span><i class="fa-regular fa-calendar"></i> ${booking.date} at ${booking.time}</span>
              <span><i class="fa-regular fa-user"></i> ${booking.first_name} ${booking.last_name}</span>
              ${
                booking.lesson_type.includes("theoretical")
                  ? ""
                  : `<span><i class="fa-solid fa-location-dot"></i> ${booking.location}</span>`
              }
            </div>
          </div>
        </div>
        <div class="card-buttons">
          <button class="view-btn"><i class="fa-regular fa-eye"></i> View Details</button>
          <button class="delete-btn"><i class="fa-solid fa-trash"></i> Delete</button>
        </div>
      </div>
    `).join("");

    attachEventListeners();
    updateStats();
  };

  // --- Function: Attach Events ---
  const attachEventListeners = () => {
    const modal = document.getElementById("bookingModal");
    const modalDetails = document.getElementById("modalDetails");
    const closeBtn = document.querySelector(".close-btn");

    // View details
    document.querySelectorAll(".view-btn").forEach((btn, i) => {
      btn.addEventListener("click", () => {
        const b = history[i];
        const locationRow = b.lesson_type.includes("theoretical")
          ? ""
          : `<p><strong>Location:</strong> ${b.location}</p>`;

        modalDetails.innerHTML = `
          <p><strong>School:</strong> ${b.school_name}</p>
          <p><strong>Lesson:</strong> ${b.lesson_type.replace(/-/g, " ").replace(/\b\w/g, c => c.toUpperCase())}</p>
          <p><strong>Date:</strong> ${b.date} at ${b.time}</p>
          <p><strong>Student:</strong> ${b.first_name} ${b.last_name}</p>
          ${locationRow}
          <hr style="margin: 10px 0; border: none; border-top: 1px solid #ccc;">
          <p style="
            font-size: 1.2em;
            font-weight: 700;
            color: #ffdb0d;
            text-align: center;
            margin-top: 10px;
          ">TOTAL PRICE: ₱${b.price.toLocaleString()}</p>
        `;

        modal.style.display = "flex";
      });
    });

    // Close modal
    closeBtn.addEventListener("click", () => (modal.style.display = "none"));
    window.addEventListener("click", (e) => {
      if (e.target === modal) modal.style.display = "none";
    });

    // Delete booking
    document.querySelectorAll(".delete-btn").forEach(btn => {
      btn.addEventListener("click", (e) => {
        const card = e.target.closest(".booking-card");
        const id = parseInt(card.dataset.id);
        history = history.filter(b => b.id !== id);
        renderBookings(); // re-render and update stats
      });
    });
  };

  // --- Initialize ---
  renderBookings();
});
