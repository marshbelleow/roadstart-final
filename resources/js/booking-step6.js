document.addEventListener("DOMContentLoaded", async () => {
  const $id = (id) => document.getElementById(id);
  const fmtCurrency = (n) =>
    new Intl.NumberFormat("en-PH", { style: "currency", currency: "PHP" }).format(n || 0);
  const formatDate = (iso) => {
    if (!iso) return "";
    const d = new Date(iso);
    return isNaN(d)
      ? iso
      : d.toLocaleDateString("en-PH", { year: "numeric", month: "short", day: "numeric" });
  };
  const escapeHtml = (s) =>
    s
      ? String(s).replace(/[&<>"']/g, (m) => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[m]))
      : "";

  // Retrieve saved data
  const formData = JSON.parse(localStorage.getItem("formData") || "{}");
  const lesson = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
  const notes = lesson.notes || lesson.additionalNotes || localStorage.getItem("additionalNotes") || "";

  // Extract details
  const school = formData.school_name || formData.schoolName || "Not selected";
  const firstName = formData.firstName || "";
  const lastName = formData.lastName || "";
  const registrationType = formData.registrationType || "myself";
  const email = formData.email || "";
  const birthday = formData.dob || "";
  const phone = formData.phone || "";
  const licenseCode = formData.licenseCode || lesson.licenseCode || "";
  const lessonType = (lesson.lessonType || formData.lessonType || "").toLowerCase();
  const vehicleType = lesson.vehicle || formData.vehicleType || "";
  const packageName = lesson.selectedPackage || "";
  const transmission = lesson.transmission || "";
  const carType = lesson.carType || "";
  const motorType = lesson.motorType || "";
  const lessonDate = lesson.lessonDate || "";
  const lessonTime = lesson.lessonTime || "";
  const location = lesson.location || "";
  const modeOfLesson = lesson.modeOfLesson || "Face to face, Classroom";

  // ✅ FETCH DYNAMIC PRICING FROM DB
  let dbPrices = null;
  if (school && school !== "Not selected") {
    try {
      const res = await fetch(`/api/school-prices/${encodeURIComponent(school)}`);
      if (res.ok) dbPrices = await res.json();
    } catch (e) {
      console.warn("⚠ Failed to load DB pricing, using fallback", e);
    }
  }

    // --- DEBUG: show what's in localStorage (remove later if you want) ---
  console.log("lessonDetails (raw):", lesson);

  // Determine price per hour and total
  let pricePerHour = lesson.pricePerHour ?? null; // prefer stored per-hour price
  let savedTotal = lesson.totalPrice ?? lesson.price ?? 0;
  let hours = 0;
  if (lesson.duration) {
    const n = parseInt(lesson.duration, 10);
    hours = Number.isFinite(n) ? n : 0;
  }

  // If we didn't have pricePerHour saved, derive from DB (same mapping logic)
  if (!pricePerHour && dbPrices && !lessonType.includes("theoretical")) {
    const pkg = packageName.toLowerCase();
    const prefix = lessonType.includes("car") ? "car" : "motor";

    const dbKey =
      pkg.includes("beginner") ? `${prefix}_beginner` :
      pkg.includes("intermediate") ? `${prefix}_intermediate` :
      pkg.includes("advanced") ? `${prefix}_advanced` :
      pkg.includes("defensive") ? `${prefix}_defensive` :
      `${prefix}_per_hour`;

    pricePerHour = dbPrices[dbKey] ?? null;
  }

  // --- FALLBACK: if duration missing but we have pricePerHour and total, infer hours ---
  if (!lesson.duration && pricePerHour && savedTotal && Number(pricePerHour) > 0) {
    const inferred = Math.round(Number(savedTotal) / Number(pricePerHour));
    if (inferred > 0) {
      hours = inferred;
      // set a friendly duration string (e.g. "2 hours")
      const inferredDurationStr = `${hours} hour${hours > 1 ? "s" : ""}`;
      // update local `lesson` object for display
      lesson.duration = inferredDurationStr;
      // persist back into localStorage so backend receives it as well
      try {
        const stored = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
        stored.duration = inferredDurationStr;
        localStorage.setItem("lessonDetails", JSON.stringify(stored));
        console.info("Inferred and saved lesson.duration =", inferredDurationStr);
      } catch (err) {
        console.warn("Could not persist inferred duration:", err);
      }
    }
  }

  // If we didn't have pricePerHour saved, derive from DB (same mapping logic)
  if (!pricePerHour && dbPrices && !lessonType.includes("theoretical")) {
    const pkg = packageName.toLowerCase();
    const prefix = lessonType.includes("car") ? "car" : "motor";

    const dbKey =
      pkg.includes("beginner") ? `${prefix}_beginner` :
      pkg.includes("intermediate") ? `${prefix}_intermediate` :
      pkg.includes("advanced") ? `${prefix}_advanced` :
      pkg.includes("defensive") ? `${prefix}_defensive` :
      `${prefix}_per_hour`;

    pricePerHour = dbPrices[dbKey] ?? null;
  }

  // Compute total for practical lessons (pricePerHour * hours) when applicable
  if (!lessonType.includes("theoretical")) {
    // if we have pricePerHour and a duration, compute; otherwise fall back to savedTotal
    if (pricePerHour && hours > 0) {
      savedTotal = Number(pricePerHour) * hours;
    } else {
      // if pricePerHour but no hours (shouldn't happen), attempt 1 hour fallback
      if (pricePerHour && hours === 0) savedTotal = Number(pricePerHour);
      // else savedTotal remains whatever was stored (or 0)
    }
  } else {
    // theoretical – fixed price from DB or saved
    if (dbPrices) {
      const key = (licenseCode === "A" || licenseCode === "A1")
        ? "theoretical_motorcycle"
        : "theoretical_car";
      savedTotal = dbPrices[key] ?? savedTotal;
    }
  }

  const duration = lesson.duration || "Not set";

  const priceLabel =
    lessonType.includes("theoretical")
      ? `Theoretical ${licenseCode === "A" || licenseCode === "A1" ? "Motorcycle" : "Car"} Course`
      : lessonType.includes("car")
      ? `Practical Car – ${packageName}`
      : lessonType.includes("motor")
      ? `Practical Motorcycle – ${packageName}`
      : "Selected Lesson";

  // Populate confirmation info
  $id("studentInfo").innerHTML = `
  <div>
    <p><strong>First Name:</strong> ${escapeHtml(firstName)}</p>
    <p><strong>Last Name:</strong> ${escapeHtml(lastName)}</p>
    <p><strong>Email:</strong> ${escapeHtml(email)}</p>
    <p><strong>Birthday:</strong> ${formatDate(birthday)}</p>
  </div>
  <div>
    <p><strong>Phone:</strong> ${escapeHtml(phone)}</p>
    <p><strong>School:</strong> ${escapeHtml(school)}</p>
    <p><strong>Registering For:</strong> ${registrationType === "someoneElse" ? "Someone Else" : "Myself"}</p>
  </div>
`;

  if (lessonType.includes("theoretical")) {
  $id("lessonInfo").innerHTML = `
    <p><strong>Lesson Type:</strong> Theoretical</p>
    <p><strong>License Code:</strong> ${escapeHtml(licenseCode)}</p>
    <p><strong>Lesson Mode:</strong> ${escapeHtml(modeOfLesson)}</p>
    ${lesson.duration ? `<p><strong>Duration:</strong> ${escapeHtml(lesson.duration)}${lesson.duration > 1 ? "s" : ""}</p>` : ""}
  `;
  } else if (lessonType.includes("car")) {
    $id("lessonInfo").innerHTML = `
      <p><strong>Lesson Type:</strong> Practical – Car</p>
      <p><strong>License Code:</strong> ${escapeHtml(licenseCode)}</p>
      <p><strong>Lesson Package:</strong> ${escapeHtml(packageName)}</p>
      <p><strong>Transmission:</strong> ${escapeHtml(transmission)}</p>
      <p><strong>Vehicle Type:</strong> ${escapeHtml(vehicleType)}</p>
      <p><strong>Car Type:</strong> ${escapeHtml(carType)}</p>
    `;
  } else if (lessonType.includes("motor")) {
    $id("lessonInfo").innerHTML = `
      <p><strong>Lesson Type:</strong> Practical – Motorcycle</p>
      <p><strong>License Code:</strong> ${escapeHtml(licenseCode)}</p>
      <p><strong>Lesson Package:</strong> ${escapeHtml(packageName)}</p>
      <p><strong>Motorcycle Type:</strong> ${escapeHtml(motorType)}</p>
    `;
  }

  $id("scheduleInfo").innerHTML = `
    <p><strong>Date:</strong> ${lessonDate ? formatDate(lessonDate) : "Not set"}</p>
    <p><strong>Time Slot:</strong> ${escapeHtml(lessonTime) || "Not set"}</p>
    ${lessonType.includes("theoretical") ? "" : `<p><strong>Duration:</strong> ${escapeHtml(duration)}</p>`}
  `;

  $id("locationInfo").innerHTML = lessonType.includes("theoretical")
    ? `<p><strong>Lesson Mode:</strong> ${escapeHtml(modeOfLesson)}</p>`
    : `<p><strong>Lesson Location:</strong> ${escapeHtml(location) || "Not provided"}</p>`;

  // Price block: show per-hour + duration breakdown for practical lessons
  if (!lessonType.includes("theoretical")) {
    const perHourText = pricePerHour ? fmtCurrency(pricePerHour) + " per hour" : "Rate not available";
    const hoursText = (lesson.duration && lesson.duration !== "") ? lesson.duration : "Not set";
    const totalText = fmtCurrency(savedTotal);

    $id("priceInfo").innerHTML = `
      <p><strong>Selected:</strong> ${escapeHtml(priceLabel)}</p>
      <p><strong>Price per Hour:</strong> ${escapeHtml(perHourText)}</p>
      <p><strong>Duration:</strong> ${escapeHtml(hoursText)}</p>
      <p><strong>Total Price:</strong> ${escapeHtml(totalText)}</p>
    `;
  } else {
    $id("priceInfo").innerHTML = `
      <p><strong>Selected:</strong> ${escapeHtml(priceLabel)}</p>
      <p><strong>Total Price:</strong> ${fmtCurrency(savedTotal)}</p>
    `;
  }

  $id("notesInfo").innerHTML = `<p>${notes ? escapeHtml(notes) : "No additional notes provided."}</p>`;

  // --- Navigation buttons ---
  $id("prevBtn").addEventListener("click", () => {
    window.location.href = window.prevStepUrl; // Laravel route passed from Blade
  });

  // --- Save booking to backend ---
  const finishBtn = $id("finishBtn");
  if (finishBtn) {
    finishBtn.addEventListener("click", async () => {
      const bookingData = {
        school_name: school,
        registration_type: registrationType,
        first_name: firstName,
        last_name: lastName,
        email,
        dob: birthday,
        phone,
        lesson_type: lessonType,
        vehicle_type: vehicleType,
        license_code: licenseCode,
        lesson_date: lessonDate,
        lesson_time: lessonTime,
        duration,
        location,
        mode_of_lesson: modeOfLesson,
        price: savedTotal,
        notes,
      };

      if (!lessonType.includes("theoretical")) {
        bookingData.lesson_package = packageName;
        bookingData.transmission = transmission;
        bookingData.price_per_hour = pricePerHour || null;
      }
      if (lessonType.includes("motor")) bookingData.motor_type = motorType;
      if (lessonType.includes("car")) bookingData.car_type = carType;

      const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

      try {
        const response = await fetch("/bookings", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": token,
            "Accept": "application/json",
          },
          body: JSON.stringify(bookingData),
        });

        if (!response.ok) throw new Error("Booking failed");

        alert("✅ Booking saved!");
        window.location.href = window.successPageUrl;
      } catch (err) {
        alert("❌ Error saving booking: " + err.message);
      }
    });
  }
});
