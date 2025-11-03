// Step 4 logic: show correct section, handle validation, save data
document.addEventListener("DOMContentLoaded", async () => {
  try { if (typeof updateProgress === "function") updateProgress(4); } catch (e) {}

  const formData = JSON.parse(localStorage.getItem("formData") || "{}");
  const saved = JSON.parse(localStorage.getItem("lessonDetails") || "{}");

  // --- Normalize lesson type and DL code ---
  let lessonType = (formData.lessonType || "").toLowerCase();
  const dl = (formData.licenseCode || "").toUpperCase();

  // --- Identify which practical section to show ---
  if (lessonType === "practical") {
    if (dl === "A" || dl === "A1") {
      lessonType = "practical-motorcycle";
    } else if (dl === "B" || dl === "B1") {
      lessonType = "practical-car";
    }
  } else if (lessonType === "theoretical") {
    lessonType = "theoretical";
  }

  // --- DOM Elements ---
  const theoSection = document.getElementById("theoreticalDetails");
  const carSection = document.getElementById("practicalCarDetails");
  const motorSection = document.getElementById("practicalMotorDetails");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  const classroomBtn = document.querySelector("#theoreticalDetails .mode-option");

  // summary containers
  const carSummary = document.getElementById("carSummary");
  const motorSummary = document.getElementById("motorSummary");

  // duration selects
  const carDurationSelect = document.getElementById("carDuration");
  const motorDurationSelect = document.getElementById("motorDuration");

  // --- pricing will be loaded from DB ---
  let pricing = {
    theoretical: { car: 0, motorcycle: 0 },
    car: { beginner: 0, intermediate: 0, advanced: 0, defensive: 0, perHour: 0 },
    motorcycle: { beginner: 0, intermediate: 0, advanced: 0, defensive: 0, perHour: 0 }
  };

  async function loadPricing() {
    const selectedSchool = formData.schoolName || "UPS Driving School";
    try {
      const res = await fetch(`/api/school-prices/${encodeURIComponent(selectedSchool)}`);
      if (!res.ok) {
        console.warn("Failed to fetch pricing, status:", res.status);
        return;
      }
      const row = await res.json();

      // Map DB columns to the pricing structure used by the UI
      pricing = {
        theoretical: {
          car: Number(row.theoretical_car) || 0,
          motorcycle: Number(row.theoretical_motorcycle) || 0
        },
        car: {
          beginner: Number(row.car_beginner) || 0,
          intermediate: Number(row.car_intermediate) || 0,
          advanced: Number(row.car_advanced) || 0,
          defensive: Number(row.car_defensive) || 0,
          perHour: Number(row.car_per_hour) || 0
        },
        motorcycle: {
          beginner: Number(row.motor_beginner) || 0,
          intermediate: Number(row.motor_intermediate) || 0,
          advanced: Number(row.motor_advanced) || 0,
          defensive: Number(row.motor_defensive) || 0,
          perHour: Number(row.motor_per_hour) || 0
        }
      };

      console.log("Loaded pricing from DB:", pricing);
    } catch (err) {
      console.warn("Error loading pricing:", err);
    }
  }

  // Load pricing before rendering price UI
  await loadPricing();

  // --- Theoretical mode ---
  // --- Theoretical mode ---
if (classroomBtn) {
  const priceBoxId = "theoreticalPriceBox";
  const selectedSchool = formData.schoolName || "UPS Driving School";
  const isCar = dl === "B" || dl === "B1";
  const lessonKey = isCar ? "car" : "motorcycle";

  classroomBtn.classList.remove("active");

  function updateTheoPrice(show, totalPrice = null) {
    const oldBox = document.getElementById(priceBoxId);
    if (oldBox) oldBox.remove();

    if (show) {
      const basePrice = pricing.theoretical[lessonKey] || 0;
      const infoBox = document.createElement("div");
      infoBox.id = priceBoxId;
      infoBox.className = "price-info";
      infoBox.style.marginTop = "15px";
      infoBox.style.padding = "12px";
      infoBox.style.borderRadius = "10px";
      infoBox.style.background = "#222";
      infoBox.style.color = "#fff";
      infoBox.style.fontSize = "14px";
      infoBox.innerHTML = `
        <strong>${selectedSchool}</strong><br>
        Theoretical ${lessonKey === "car" ? "Car" : "Motorcycle"}: ₱${basePrice.toLocaleString()} per hour
        ${totalPrice ? `<div style="margin-top:8px;font-weight:600;">Total: ₱${totalPrice.toLocaleString()}</div>` : ""}
      `;
      classroomBtn.parentElement.appendChild(infoBox);
    }
  }

  classroomBtn.addEventListener("click", () => {
    const isActive = classroomBtn.classList.toggle("active");
    updateTheoPrice(isActive);
  });

  if (saved.lessonType === "theoretical" && saved.modeOfLesson === "classroom") {
    classroomBtn.classList.add("active");
    updateTheoPrice(true, saved.totalPrice || null);
  }

  // --- Update total inside the card when duration changes ---
  const theoDurationSelect = document.getElementById("theoreticalDuration");
  if (theoDurationSelect) {
    theoDurationSelect.addEventListener("change", () => {
      const selected = theoDurationSelect.value;
      const basePrice = pricing.theoretical[lessonKey] || 0;
      const hours = parseInt(selected) || 0;
      const total = basePrice * hours;

      const lessonDetails = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
      const updated = {
        ...lessonDetails,
        lessonType: "theoretical",
        duration: selected,
        pricePerHour: basePrice,
        totalPrice: total,
      };
      localStorage.setItem("lessonDetails", JSON.stringify(updated));

      // Rebuild the card showing total price inside
      updateTheoPrice(true, total);
    });

    if (saved.duration) theoDurationSelect.value = saved.duration;
  }
}

  // --- Hide all by default ---
  if (theoSection) theoSection.style.display = "none";
  if (carSection) carSection.style.display = "none";
  if (motorSection) motorSection.style.display = "none";

  // --- Show the correct section ---
  if (lessonType === "theoretical" && theoSection) {
    theoSection.style.display = "block";
  } else if (lessonType === "practical-car" && carSection) {
    carSection.style.display = "block";
  } else if (lessonType === "practical-motorcycle" && motorSection) {
    motorSection.style.display = "block";
  }

  // --- Vehicle / Motorcycle options based on DL code ---
  const carTypeSelect = document.getElementById("carType");
  const motorTypeSelect = document.getElementById("motorType");

  if (motorTypeSelect) {
    if (dl === "A") {
      motorTypeSelect.innerHTML = `
      <option value="">Select motorcycle type</option>
      <option>Standard Motorcycle</option>
      <option>Scooter</option>
      <option>Underbone</option>
      <option>Manual Transmission Motorcycle</option>
      <option>Motorcycle with Sidecar</option>
      <option>Student's Own Motorcycle</option>`;
    } else if (dl === "A1") {
      motorTypeSelect.innerHTML = `
      <option value="">Select tricycle type</option>
      <option>Standard Tricycle</option>
      <option>Passenger Tricycle</option>
      <option>Cargo Tricycle</option>
      <option>Electric Tricycle (E-Trike)</option>
      <option>Student's Own Tricycle</option>`;
    }
  }

  if (carTypeSelect) {
    if (dl === "B") {
      carTypeSelect.innerHTML = `
      <option value="">Select car type</option>
      <option>Sedan</option>
      <option>SUV</option>
      <option>Hatchback</option>`;
    } else if (dl === "B1") {
      carTypeSelect.innerHTML = `
      <option value="">Select vehicle type</option>
      <option>Passenger Van</option>
      <option>Utility Vehicle (MPV)</option>
      <option>Mini Bus / Shuttle Type</option>
      <option>Light Delivery Van</option>
      <option>Student's Own Van</option>`;
    }
  }

  // --- Disable past dates ---
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const todayStr = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
    .toISOString().split("T")[0];

  ["carDate", "motorDate", "lessonDateTheo"].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.min = todayStr;
  });

  // --- Price display helpers ---
  function showPackagePrice(packageName, type) {
    const pkgKey = packageName.toLowerCase().includes("beginner") ? "beginner"
      : packageName.toLowerCase().includes("intermediate") ? "intermediate"
      : packageName.toLowerCase().includes("advanced") ? "advanced"
      : packageName.toLowerCase().includes("defensive") ? "defensive"
      : "perHour";

    const priceKey = pkgKey === "perHour" ? "perHour" : pkgKey;

    // Use pricing object
    let basePrice = 0;
    if (type === "car") {
      basePrice = pricing.car[priceKey] || 0;
    } else {
      basePrice = pricing.motorcycle[priceKey] || 0;
    }

    // Save base price & package into lessonDetails in localStorage
    const prev = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
    const updated = {
      ...prev,
      pricePerHour: basePrice,       // price per hour
      totalPrice: basePrice,         // will be overwritten when duration chosen
      selectedPackage: packageName,
      lessonType: type === "car" ? "practical-car" : "practical-motorcycle"
    };
    localStorage.setItem("lessonDetails", JSON.stringify(updated));

    // Show the UI info box
    const containerId = type === "car" ? "carPackages" : "motorPackages";
    const container = document.getElementById(containerId);
    if (!container) return;

    // remove previous info boxes
    const oldInfo = container.parentElement.querySelectorAll(".price-info");
    oldInfo.forEach(el => el.remove());

    const selectedSchool = formData.schoolName || "UPS Driving School";
    const infoBox = document.createElement("div");
    infoBox.className = "price-info";
    infoBox.style.marginTop = "15px";
    infoBox.style.padding = "12px";
    infoBox.style.borderRadius = "10px";
    infoBox.style.background = "#222";
    infoBox.style.color = "#fff";
    infoBox.style.fontSize = "14px";
    infoBox.innerHTML = `
  <strong>${selectedSchool}</strong><br>
  ${packageName}: ₱${Number(basePrice).toLocaleString()} per hour
  <div class="total-line" style="margin-top:8px;font-weight:600;"></div>
`;
    container.parentElement.appendChild(infoBox);

    // Also update summary area (if duration already selected)
    updateSummaryUI(type);
  }

  function clearPackagePrice(type) {
    const containerId = type === "car" ? "carPackages" : "motorPackages";
    const container = document.getElementById(containerId);
    if (!container) return;
    const infoBoxes = container.parentElement.querySelectorAll(".price-info");
    infoBoxes.forEach(box => box.remove());

    // clear stored price-related fields (but keep other lesson data)
    const prev = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
    if (prev) {
      delete prev.pricePerHour;
      delete prev.duration;
      delete prev.totalPrice;
      delete prev.selectedPackage;
      delete prev.lessonType;
      localStorage.setItem("lessonDetails", JSON.stringify(prev));
    }
  }

  // read hours from a duration string like "2 hours" or "1 hour"
  function parseHours(durationStr) {
    if (!durationStr) return 0;
    const n = parseInt(durationStr, 10);
    return Number.isFinite(n) ? n : 0;
  }

  function updateSummaryUI(type) {
  const lessonDetails = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
  const pricePerHour = Number(lessonDetails.pricePerHour || 0);
  const durationStr = lessonDetails.duration || "";
  const hours = parseHours(durationStr);

  const container = type === "car" ? carSummary : motorSummary;
  if (!container) return;

  container.innerHTML = "";

  if (!lessonDetails.selectedPackage) {
    container.textContent = "";
    return;
  }

  const p = document.createElement("div");
  p.className = "summary-content";

  if (pricePerHour && hours) {
    const total = pricePerHour * hours;

    // ✅ UPDATE BLACK CARD
    const totalLine = container.parentElement.querySelector(".total-line");
    if (totalLine) {
      totalLine.innerHTML = `Total: <strong>₱${Number(total).toLocaleString()}</strong>`;
    }

    // save to localStorage
    const prev = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
    const updated = { ...prev, pricePerHour, duration: durationStr, totalPrice: total };
    localStorage.setItem("lessonDetails", JSON.stringify(updated));
  }


    container.appendChild(p);
  }

  function wirePackages(containerId, type) {
    const container = document.getElementById(containerId);
    if (!container) return; 
    const buttons = container.querySelectorAll(".package-btn");

    buttons.forEach(btn => {
      btn.addEventListener("click", () => {
        const isActive = btn.classList.contains("active");
        // Remove active from all
        buttons.forEach(b => b.classList.remove("active"));
        clearPackagePrice(type);
        if (isActive) {
          // user clicked the active one -> unselect
          return;
        }
        btn.classList.add("active");
        // dataset.package must exist on your .package-btn elements (you already use this)
        showPackagePrice(btn.dataset.package, type);
      });
    });

    // If there's a saved package selected, try to re-activate its button
    const savedLesson = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
    if (savedLesson && savedLesson.selectedPackage && savedLesson.lessonType) {
      const matchBtn = Array.from(buttons).find(b => b.dataset.package === savedLesson.selectedPackage);
      if (matchBtn) {
        buttons.forEach(b => b.classList.remove("active"));
        matchBtn.classList.add("active");
        // show the box and summary
        showPackagePrice(savedLesson.selectedPackage, type);
      }
    }
  }

  wirePackages("carPackages", "car");
  wirePackages("motorPackages", "motorcycle");

  // --- wire duration selects to update calculation ---
  if (carDurationSelect) {
    carDurationSelect.addEventListener("change", () => {
      const lessonDetails = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
      const selected = carDurationSelect.value;
      if (!lessonDetails || !lessonDetails.pricePerHour) {
        // just save duration if no package picked yet
        const prev = lessonDetails || {};
        prev.duration = selected || null;
        localStorage.setItem("lessonDetails", JSON.stringify(prev));
        // update UI if package exists
        updateSummaryUI("car");
        return;
      }
      // update stored duration and recompute total
      const prev = lessonDetails;
      prev.duration = selected || null;
      const hours = parseHours(selected);
      prev.totalPrice = (Number(prev.pricePerHour || 0) * hours) || undefined;
      localStorage.setItem("lessonDetails", JSON.stringify(prev));
      updateSummaryUI("car");
    });

    // preload from saved
    if (saved.duration) carDurationSelect.value = saved.duration;
  }

  if (motorDurationSelect) {
    motorDurationSelect.addEventListener("change", () => {
      const lessonDetails = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
      const selected = motorDurationSelect.value;
      if (!lessonDetails || !lessonDetails.pricePerHour) {
        const prev = lessonDetails || {};
        prev.duration = selected || null;
        localStorage.setItem("lessonDetails", JSON.stringify(prev));
        updateSummaryUI("motorcycle");
        return;
      }
      const prev = lessonDetails;
      prev.duration = selected || null;
      const hours = parseHours(selected);
      prev.totalPrice = (Number(prev.pricePerHour || 0) * hours) || undefined;
      localStorage.setItem("lessonDetails", JSON.stringify(prev));
      updateSummaryUI("motorcycle");
    });

    if (saved.duration) motorDurationSelect.value = saved.duration;
  }

  // initialize summaries if a package was already selected
  updateSummaryUI("car");
  updateSummaryUI("motorcycle");

  // --- Navigation ---
  prevBtn.addEventListener("click", () => {
    window.location.href = window.prevStepUrl;
  });

  nextBtn.addEventListener("click", () => {
    const data = {};
    const todayStr = new Date().toISOString().split("T")[0];
    const lessonDetails = JSON.parse(localStorage.getItem("lessonDetails") || "{}");

    if (theoSection && theoSection.style.display === "block") {
  const classroomBtn = document.querySelector("#theoreticalDetails .mode-option");
  const lessonDate = document.getElementById("lessonDateTheo");
  const lessonTime = document.getElementById("lessonTimeTheo");
  const theoDurationSelect = document.getElementById("theoreticalDuration");

  if (!classroomBtn.classList.contains("active")) return alert("Please select mode.");
  if (!lessonDate.value || lessonDate.value < todayStr) return alert("Please choose a valid date.");
  if (!lessonTime.value) return alert("Please choose a time.");

  data.lessonType = "theoretical";
  data.modeOfLesson = "classroom";
  data.lessonDate = lessonDate.value;
  data.lessonTime = lessonTime.value;
  data.duration = theoDurationSelect ? theoDurationSelect.value || null : null;

  // price stored earlier when user toggled classroom
  const basePrice = pricing.theoretical[(dl === "A" || dl === "A1") ? "motorcycle" : "car"] || 0;
  const hours = parseInt(data.duration) || 0;
  data.pricePerHour = basePrice;
  data.price = basePrice * hours;
  data.totalPrice = data.price;
}

    else if (carSection && carSection.style.display === "block") {
      const pkg = document.querySelector("#carPackages .package-btn.active");
      const date = document.getElementById("carDate");
      const time = document.getElementById("carTime");
      const transmission = document.getElementById("carTransmission");
      const typeSel = document.getElementById("carType");
      const loc = document.getElementById("lessonLocation");
      const durationSel = document.getElementById("carDuration");

      if (!pkg) return alert("Please select a lesson package.");
      if (!date.value || date.value < todayStr) return alert("Please choose a valid date.");
      if (!time.value) return alert("Please choose a time slot.");
      if (!transmission.value) return alert("Please choose a transmission type.");
      if (!typeSel.value) return alert("Please choose a car type.");
      if (!loc.value.trim()) return alert("Please enter location.");
      if (!durationSel || !durationSel.value) return alert("Please select a duration.");

      data.vehicleType = "Car";
      data.lessonType = "practical-car";
      data.selectedPackage = pkg.dataset.package;
      data.lessonDate = date.value;
      data.lessonTime = time.value;
      data.transmission = transmission.value;
      data.carType = typeSel.value;
      data.location = loc.value.trim();

      // Ensure pricePerHour and duration are present (if user clicked package earlier they are)
      const pricePerHour = lessonDetails.pricePerHour || pricing.car.perHour || 0;
      const hours = parseHours(durationSel.value);
      data.pricePerHour = pricePerHour;
      data.duration = durationSel.value;
      data.price = Number(pricePerHour) * hours; // total price
      data.totalPrice = data.price; // keep backwards compatibility
    } 
    else if (motorSection && motorSection.style.display === "block") {
      const pkg = document.querySelector("#motorPackages .package-btn.active");
      const date = document.getElementById("motorDate");
      const time = document.getElementById("motorTime");
      const typeSel = document.getElementById("motorType");
      const loc = document.getElementById("motorLocation");
      const durationSel = document.getElementById("motorDuration");

      if (!pkg) return alert("Please select a lesson package.");
      if (!date.value || date.value < todayStr) return alert("Please choose a valid date.");
      if (!time.value) return alert("Please choose a time slot.");
      if (!typeSel.value) return alert("Please choose a motorcycle type.");
      if (!loc.value.trim()) return alert("Please enter location.");
      if (!durationSel || !durationSel.value) return alert("Please select a duration.");

      data.vehicleType = "Motorcycle";
      data.lessonType = "practical-motorcycle";
      data.selectedPackage = pkg.dataset.package;
      data.lessonDate = date.value;
      data.lessonTime = time.value;
      data.motorType = typeSel.value;
      data.location = loc.value.trim();

      const pricePerHour = lessonDetails.pricePerHour || pricing.motorcycle.perHour || 0;
      const hours = parseHours(durationSel.value);
      data.pricePerHour = pricePerHour;
      data.duration = durationSel.value;
      data.price = Number(pricePerHour) * hours;
      data.totalPrice = data.price;
    }

    // persist lesson details for step6
    const merged = { ...lessonDetails, ...data };
    // keep legacy totalPrice property
    if (merged.price !== undefined) merged.totalPrice = merged.price;
    localStorage.setItem("lessonDetails", JSON.stringify(merged));
    window.location.href = window.nextStepUrl;
  });
});