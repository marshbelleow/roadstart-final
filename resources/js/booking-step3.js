// step3.js — updated
document.addEventListener('DOMContentLoaded', () => {
  updateProgress(3);
});

// Load saved form data
let formData = JSON.parse(localStorage.getItem("formData")) || {
  lessonType: "",
  vehicleType: "",
  licenseCode: ""
};

// Utility to persist
function persistForm() {
  localStorage.setItem("formData", JSON.stringify(formData));
}

// ----- LESSON TYPE -----
document.querySelectorAll(".lesson-btn").forEach((btn) => {
  const lessonType = btn.dataset.lesson;
  if (formData.lessonType === lessonType) btn.classList.add("active");

  btn.addEventListener("click", () => {
    if (btn.classList.contains("active")) {
      btn.classList.remove("active");
      formData.lessonType = "";
    } else {
      document.querySelectorAll(".lesson-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      formData.lessonType = lessonType;
    }
    persistForm();
    updateLicenseAvailability();
  });
});

// ----- VEHICLE TYPE -----
function setVehicleSelectionUI(vehicleType) {
  document.querySelectorAll(".vehicle-btn").forEach(b => {
    if (b.dataset.vehicle === vehicleType) b.classList.add("active");
    else b.classList.remove("active");
  });
}

document.querySelectorAll(".vehicle-btn").forEach((btn) => {
  const vehicleType = btn.dataset.vehicle;

  if (formData.vehicleType === vehicleType) btn.classList.add("active");

  btn.addEventListener("click", () => {
    if (btn.classList.contains("active")) {
      btn.classList.remove("active");
      formData.vehicleType = "";
    } else {
      document.querySelectorAll(".vehicle-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      formData.vehicleType = vehicleType;
    }
    // if vehicle changed, clear licenseCode if it's incompatible (updateLicenseAvailability will handle)
    persistForm();
    updateLicenseAvailability();
  });
});

// ----- LICENSE CODE -----
document.querySelectorAll(".license-btn").forEach((btn) => {
  const licenseCode = btn.dataset.code;

  if (formData.licenseCode === licenseCode) btn.classList.add("active");

  btn.addEventListener("click", () => {
    if (btn.style.display === 'none') return;

    if (btn.classList.contains("active")) {
      btn.classList.remove("active");
      formData.licenseCode = "";
    } else {
      document.querySelectorAll(".license-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      formData.licenseCode = licenseCode;

      // IMPORTANT: enforce vehicle type based on license code
      if (licenseCode === 'A' || licenseCode === 'A1') {
        formData.vehicleType = 'Motorcycle';
      } else if (licenseCode === 'B' || licenseCode === 'B1') {
        formData.vehicleType = 'Car';
      }
      // update UI vehicle buttons to reflect forced selection
      setVehicleSelectionUI(formData.vehicleType);
    }
    persistForm();
    updateLicenseAvailability();
  });
});

// ----- LICENSE AVAILABILITY -----
function updateLicenseAvailability() {
  const licenseA = document.querySelector('.license-btn[data-code="A"]');
  const licenseA1 = document.querySelector('.license-btn[data-code="A1"]');
  const licenseB = document.querySelector('.license-btn[data-code="B"]');
  const licenseB1 = document.querySelector('.license-btn[data-code="B1"]');

  if (!licenseA || !licenseA1 || !licenseB || !licenseB1) return;

  // If user explicitly selected vehicle, hide the other group
  if (formData.vehicleType === 'Car') {
    // Show B/B1, hide A/A1
    [licenseB, licenseB1].forEach(el => el.style.display = '');
    [licenseA, licenseA1].forEach(el => {
      if (el.classList.contains('active')) {
        el.classList.remove('active');
        formData.licenseCode = '';
      }
      el.style.display = 'none';
    });
  } else if (formData.vehicleType === 'Motorcycle') {
    // Show A/A1, hide B/B1
    [licenseA, licenseA1].forEach(el => el.style.display = '');
    [licenseB, licenseB1].forEach(el => {
      if (el.classList.contains('active')) {
        el.classList.remove('active');
        formData.licenseCode = '';
      }
      el.style.display = 'none';
    });
  } else {
    // No vehicle selected: show all
    [licenseA, licenseA1, licenseB, licenseB1].forEach(el => el.style.display = '');
  }

  // If a license is already chosen but mismatch with vehicle, enforce vehicle to match license
  if (formData.licenseCode) {
    if (formData.licenseCode === 'A' || formData.licenseCode === 'A1') {
      formData.vehicleType = 'Motorcycle';
      setVehicleSelectionUI('Motorcycle');
    } else if (formData.licenseCode === 'B' || formData.licenseCode === 'B1') {
      formData.vehicleType = 'Car';
      setVehicleSelectionUI('Car');
    }
    persistForm();
  }
}

// ----- VALIDATION -----
function validateStep3() {
  if (!formData.lessonType) {
    alert("Please select a lesson type.");
    return false;
  }
  if (!formData.vehicleType) {
    alert("Please select a vehicle type.");
    return false;
  }
  if (!formData.licenseCode) {
    alert("Please select a license code.");
    return false;
  }
  return true;
}

document.getElementById("prevBtn").addEventListener("click", () => {
  window.location.href = window.prevStepUrl;
});

document.getElementById("nextBtn").addEventListener("click", () => {
  if (validateStep3()) {
    persistForm();
    window.location.href = window.nextStepUrl;
  }
});


// ----- INITIAL SETUP -----
updateLicenseAvailability();
