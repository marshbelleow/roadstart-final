<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Booking Management | RoadStart</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">
  @vite('resources/css/booking-management.css')
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
</head>

<body>
  <!-- ✅ SIDEBAR -->
  <aside class="sidebar">
    <div class="brand">
      <img class="brand-img" src="{{ asset('assets/rslogo.png') }}" alt="RoadStart Logo" />
    </div>
    <div class="nav">
      <a class="nav-link" href="{{ route('admin.dashboard') }}">Overview</a>
      <a class="nav-link" href="{{ route('admin.user-management') }}">User Management</a>
      <a class="nav-link active" href="{{ route('admin.booking-management') }}">Booking Management</a>
      <a href="{{ route('admin.school-prices') }}" class="nav-link">Price Management</a>
    </div>
    <button class="logout" onclick="window.location.href='{{ route('login') }}'">Logout</button>
  </aside>

  <!-- ✅ MAIN CONTENT -->
  <main class="main">
    <section class="section booking-panel">
      <div class="header">
        <div>
          <h2>Booking Management</h2>
          <p class="muted">Manage driving lesson appointments and schedules</p>
        </div>
      </div>

      <!-- 📊 KPI CARDS -->
      <div class="kpis">
        <div class="card kpi">
          <div class="label">Confirmed</div>
          <div class="value" id="confirmedCount">{{ $confirmedCount ?? '—' }}</div>
          <div class="muted small">Bookings confirmed</div>
        </div>
        <div class="card kpi">
          <div class="label">Pending</div>
          <div class="value" id="pendingCount">{{ $pendingCount ?? '—' }}</div>
          <div class="muted small">Awaiting confirmation</div>
        </div>
        <div class="card kpi">
          <div class="label">Declined</div>
          <div class="value" id="rejectedCount">{{ $rejectedCount ?? '—' }}</div>
          <div class="muted small">Bookings declined</div>
        </div>
        <div class="card kpi">
          <div class="label">Cancelled</div>
          <div class="value" id="cancelledCount">{{ $cancelledCount ?? '—' }}</div>
          <div class="muted small">Bookings cancelled</div>
        </div>
        <div class="card kpi">
          <div class="label">Completed</div>
          <div class="value" id="completedCount">{{ $completedCount ?? '—' }}</div>
          <div class="muted small">Bookings completed</div>
        </div>
      </div>

      <!-- 🔍 SEARCH BAR -->
      <div class="search-bar">
        <form action="{{ route('admin.booking-management') }}" method="GET">
          <input type="text" name="search" placeholder="Search by name, school, type, or status..." value="{{ $search ?? '' }}" />
          <button type="submit">Search</button>
        </form>
      </div>

      <!-- 📋 TABLE SECTION -->
      <div class="card table-section">
        <div class="header">
          <h3>All Bookings</h3>
          <span class="muted small">Complete list of driving lesson appointments</span>
        </div>

        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Student</th>
                <th>Registered By</th>
                <th>Booking Type</th>
                <th>School</th>
                <th>Date & Time</th>
                <th>Duration</th>
                <th>Type</th>
                <th>Status</th>
                <th class="align-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($bookings as $booking)
                <tr 
                  data-id="{{ $booking->id }}"
                  data-first="{{ $booking->registration_type === 'someoneElse' ? ($booking->first_name ?? 'N/A') : ($booking->user->firstname ?? 'N/A') }}"
                  data-last="{{ $booking->registration_type === 'someoneElse' ? ($booking->last_name ?? '') : ($booking->user->lastname ?? '') }}"
                  data-email="{{ $booking->email }}"
                  data-phone="{{ $booking->phone }}"
                  data-dob="{{ $booking->dob }}"
                  data-license="{{ $booking->license_code }}"
                  data-school="{{ $booking->school_name }}"
                  data-lesson="{{ $booking->lesson_type }}"
                  data-vehicle="{{ $booking->vehicle_type }}"
                  data-car="{{ $booking->car_type }}"
                  data-transmission="{{ $booking->transmission }}"
                  data-motor="{{ $booking->motor_type }}"
                  data-mode="{{ $booking->mode_of_lesson }}"
                  data-location="{{ $booking->location }}"
                  data-package="{{ $booking->lesson_package }}"
                  data-date="{{ $booking->lesson_date }}"
                  data-time="{{ $booking->lesson_time }}"
                  data-duration="{{ $booking->duration }}"
                  data-price="{{ $booking->price }}"
                  data-notes="{{ $booking->notes }}"
                  data-status="{{ $booking->status }}"
                >
                  <td>
                    {{-- ✅ STUDENT --}}
                    @if ($booking->registration_type === 'someoneElse')
                      {{ $booking->first_name ?? 'N/A' }} {{ $booking->last_name ?? '' }}
                    @else
                      {{ $booking->user->firstname ?? 'N/A' }} {{ $booking->user->lastname ?? '' }}
                    @endif
                  </td>

                  <td>
                    {{-- ✅ REGISTERED BY --}}
                    @if ($booking->registration_type === 'someoneElse')
                      {{ $booking->user->firstname ?? 'N/A' }} {{ $booking->user->lastname ?? '' }}
                    @else
                      —
                    @endif
                  </td>

                  <td>
                    {{-- ✅ BOOKING TYPE --}}
                    {{ $booking->registration_type === 'someoneElse' ? 'For Someone Else' : 'For Myself' }}
                  </td>

                  <td>{{ $booking->school_name ?? 'N/A' }}</td>
                  <td>{{ $booking->lesson_date }} | {{ $booking->lesson_time }}</td>
                  <td>{{ $booking->duration ?? '—' }}</td>
                  <td>{{ ucfirst($booking->lesson_type ?? '—') }}</td>
                  <td class="booking-status" style="font-weight:600; color:
                    {{ $booking->status === 'Accepted' ? '#4CAF50' :
                      ($booking->status === 'Declined' ? '#F44336' :
                      ($booking->status === 'Cancelled' ? '#FFDB0D' :
                      ($booking->status === 'Completed' ? '#2196F3' : '#FFFFFF'))) }}">
                    {{ ucfirst($booking->status ?? '—') }}
                  </td>
                  <td class="actions-cell">
                    <button class="btn-view"><i class="fa-regular fa-eye"></i> View Details</button>
                    <button class="btn btn-accept"
                      onclick="updateBookingStatus({{ $booking->id }}, 'Accepted', event)"
                      {{ $booking->status === 'Completed' ? 'disabled' : '' }}>
                      Accept
                    </button>

                    <button class="btn btn-decline"
                      onclick="updateBookingStatus({{ $booking->id }}, 'Declined', event)"
                      {{ $booking->status === 'Completed' ? 'disabled' : '' }}>
                      Decline
                    </button>

                    <button class="btn btn-complete" onclick="updateBookingStatus({{ $booking->id }}, 'Completed', event)">
                      <i class="fa-solid fa-check"></i> Completed
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="muted align-center">No booking records available</td>
                </tr>
              @endforelse
            </tbody>
          </table>
          <div class="pagination">
            {{ $bookings->links() }}
          </div>
        </div>
      </div>
    </section>
  </main>

   <!-- ================= MODAL ================= -->
  <div id="bookingModal" class="modal">
  <div class="modal-content">
    <span class="close-btn">&times;</span>
    <h3 class="modal-title">Booking Details</h3>

    <div id="modalDetails" class="modal-grid">
    </div>
  </div>
</div>

 <script>
  // Helper: update KPI numbers in UI
  function updateKPIValues(kpis) {
    document.getElementById("confirmedCount").textContent = kpis.confirmed;
    document.getElementById("pendingCount").textContent = kpis.pending;
    document.getElementById("rejectedCount").textContent = kpis.rejected;
    document.getElementById("cancelledCount").textContent = kpis.cancelled;
    document.getElementById("completedCount").textContent = kpis.completed;
  }

  // Fetch latest KPIs optionally on load/interval
  async function refreshKPIs() {
    try {
      const response = await fetch("{{ route('admin.booking-kpis') }}");
      if (!response.ok) throw new Error("Failed to fetch KPI data");
      const data = await response.json();
      updateKPIValues(data);
    } catch (err) {
      console.error("KPI refresh error:", err);
    }
  }

  // Robust status updater — use class-based selection, update dataset & UI
  async function updateBookingStatus(id, status, event) {
    // Defensive: prevent form submits / bubbling
    if (event) {
      if (typeof event.preventDefault === "function") event.preventDefault();
      if (typeof event.stopPropagation === "function") event.stopPropagation();
    }

    const confirmAction = confirm(`Are you sure you want to mark this booking as ${status}?`);
    if (!confirmAction) return;

    // Find the row (works whether called inline or via delegated listener)
    const target = event?.target ?? null;
    const row = target ? target.closest("tr") : document.querySelector(`tr[data-id="${id}"]`);
    if (!row) {
      alert("Unable to locate the booking row. Try refreshing the page.");
      return;
    }

    try {
      const response = await fetch(`/admin/bookings/${id}/update-status`, {
        method: "PATCH",
        headers: {
          "X-CSRF-TOKEN": "{{ csrf_token() }}",
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ status }),
      });

      if (!response.ok) {
        // show server error text if available
        const errText = await response.text().catch(()=>null);
        console.error("Server update failed:", errText);
        throw new Error("Server error while updating booking status");
      }

      const result = await response.json();

      if (!result || !result.success) {
        console.error("Unexpected result:", result);
        alert("Failed to update booking. Please try again.");
        return;
      }

      // Update the row dataset so the modal and other code see the new status
      row.dataset.status = status;

      // Find status cell by class (robust)
      const statusCell = row.querySelector(".booking-status");
      if (statusCell) {
        const display = String(status).charAt(0).toUpperCase() + String(status).slice(1);
        statusCell.textContent = display;
        statusCell.style.fontWeight = "600";
        statusCell.style.color =
          status === "Accepted" ? "#4CAF50" :
          status === "Declined" ? "#F44336" :
          status === "Cancelled" ? "#FFDB0D" :
          status === "Completed" ? "#2196F3" :
          "#FFFFFF";
      } else {
        // fallback: try to set 8th column if class isn't present
        const fallback = row.querySelector("td:nth-child(8)");
        if (fallback) {
          fallback.textContent = status;
        }
      }

      // update KPI cards
if (result.kpis) updateKPIValues(result.kpis);

// ✅ Send notification to the user after successful update
try {
  await fetch(`/admin/notifications/send`, {
    method: "POST",
    headers: {
      "X-CSRF-TOKEN": "{{ csrf_token() }}",
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      booking_id: id,
      status: status,
      message: `Your booking #RS-${id} has been ${status.toLowerCase()}.`,
    }),
  });
} catch (notifyErr) {
  console.warn("Notification not sent:", notifyErr);
}

alert(`Booking successfully marked as ${status}`);

    } catch (error) {
      console.error("Update error:", error);
      alert("An error occurred while updating the booking. See console for details.");
    }
  }

  // DOM ready
  document.addEventListener("DOMContentLoaded", () => {
    // refresh KPIs initially and every 10s
    refreshKPIs();
    setInterval(refreshKPIs, 10000);

    // Delegated click handler for 'View Details' and status buttons (keeps listeners working)
    const tableWrap = document.querySelector(".table-wrap");
    const modal = document.getElementById("bookingModal");
    const modalDetails = document.getElementById("modalDetails");
    const closeBtn = document.querySelector(".close-btn");

    if (tableWrap) {
      tableWrap.addEventListener("click", (e) => {
        const btn = e.target.closest("button");
        if (!btn) return;

        // View Details
        if (btn.classList.contains("btn-view")) {
          e.preventDefault();
          const row = btn.closest("tr");
          if (!row) return;
          openBookingModal(row, modal, modalDetails);
          return;
        }

        // Accept / Decline / Completed buttons
        if (btn.classList.contains("btn-accept")) {
          updateBookingStatus(btn.datasetId ?? btn.getAttribute('data-id') ?? btn.getAttribute('data-id'), 'Accepted', e);
          return;
        }

        if (btn.classList.contains("btn-decline")) {
          updateBookingStatus(btn.datasetId ?? btn.getAttribute('data-id') ?? btn.getAttribute('data-id'), 'Declined', e);
          return;
        }

        if (btn.classList.contains("btn-complete")) {
          updateBookingStatus(btn.datasetId ?? btn.getAttribute('data-id') ?? btn.getAttribute('data-id'), 'Completed', e);
          return;
        }
      });
    }

    // If you keep inline onclicks (existing), they still work because updateBookingStatus uses event.target.closest('tr')
    // Setup modal close
    if (closeBtn) closeBtn.addEventListener("click", () => modal.style.display = "none");
    window.addEventListener("click", e => { if (e.target === modal) modal.style.display = "none"; });
  });

  // helper to open modal (same logic as before, extracted)
  function openBookingModal(row, modal, modalDetails) {
    if (!row) return;
    const lessonType = (row.dataset.lesson || "").toLowerCase();

    let vehicleSection = `<p><strong>Vehicle Type:</strong> ${row.dataset.vehicle || ''}</p>`;
    if (lessonType === "theoretical") {
      let modeText = row.dataset.mode || "";
      if (modeText.toLowerCase() === "classroom") modeText = "Face to Face, Classroom";
      vehicleSection += `<p><strong>Mode of Lesson:</strong> ${modeText}</p>`;
    }
    if (lessonType === "practical-car") {
      if (row.dataset.car) vehicleSection += `<p><strong>Car Type:</strong> ${row.dataset.car}</p>`;
      if (row.dataset.transmission) vehicleSection += `<p><strong>Transmission:</strong> ${row.dataset.transmission}</p>`;
      if (row.dataset.location) vehicleSection += `<p><strong>Location:</strong> ${row.dataset.location}</p>`;
    }
    if (lessonType === "practical-motorcycle") {
      if (row.dataset.motor) vehicleSection += `<p><strong>Motor Type:</strong> ${row.dataset.motor}</p>`;
      if (row.dataset.location) vehicleSection += `<p><strong>Location:</strong> ${row.dataset.location}</p>`;
    }

    modalDetails.innerHTML = `
      <div class="modal-section">
        <h4>Student Details</h4>
        <p><strong>Name:</strong> ${row.dataset.first} ${row.dataset.last}</p>
        <p><strong>Email:</strong> ${row.dataset.email}</p>
        <p><strong>Phone:</strong> ${row.dataset.phone}</p>
        <p><strong>Date of Birth:</strong> ${row.dataset.dob}</p>
        <p><strong>License Code:</strong> ${row.dataset.license}</p>
      </div>

      <hr>

      <div class="modal-section">
        <h4>Booking Info</h4>
        <p><strong>Booking ID:</strong> #RS-${row.dataset.id}</p>
        <p><strong>School:</strong> ${row.dataset.school}</p>
        <p><strong>Lesson Type:</strong> ${row.dataset.lesson}</p>
        <p><strong>Status:</strong> ${row.dataset.status}</p>
        <p><strong>Date & Time:</strong> ${row.dataset.date} at ${row.dataset.time}</p>
        <p><strong>Duration:</strong> ${row.dataset.duration}</p>
        ${row.dataset.package ? `<p><strong>Package:</strong> ${row.dataset.package}</p>` : ""}
      </div>

      <hr>

      <div class="modal-section">
        <h4>Lesson / Vehicle Details</h4>
        ${vehicleSection}
      </div>

      ${row.dataset.notes ? `<hr><div class="modal-section"><h4>Additional Notes</h4><p>${row.dataset.notes}</p></div>` : ""}

      <hr>
      <p style="font-size: 1.2em; font-weight: 700; color: #ffdb0d; text-align: center; margin-top: 10px;">
        TOTAL PRICE: ₱${parseFloat(row.dataset.price ?? 0).toLocaleString()}
      </p>
    `;
    modal.style.display = "flex";
  }
</script>
</body>
</html>
