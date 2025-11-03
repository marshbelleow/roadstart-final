// Initialize step
document.addEventListener('DOMContentLoaded', () => {
  updateProgress(2);
});

// Initialize formData from localStorage or create new object
let formData = JSON.parse(localStorage.getItem("formData")) || {
  firstName: "",
  lastName: "",
  email: "",
  dob: "",
  phone: "",
  registrationType: "" // ✅ added new field
};

// Wire up form inputs to persist data
function wireInputs() {
  const ids = ["firstName", "lastName", "email", "dob", "phone"];
  ids.forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;

    // Restore saved value
    if (id === "dob" && formData[id]) {
      const date = new Date(formData[id]);
      el.value = date.toISOString().split('T')[0];
      const formatted = date.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
      el.setAttribute('data-formatted', formatted);
    } else {
      el.value = formData[id] || "";
    }

    // Add input/change listeners
    el.addEventListener("input", e => {
      formData[id] = e.target.value;
      localStorage.setItem("formData", JSON.stringify(formData));
    });
  });

  // Set maximum date for DOB (must be at least 17 years old)
  const dobInput = document.getElementById("dob");
  if (dobInput) {
    const today = new Date();
    const minAgeDate = new Date(today.getFullYear() - 17, today.getMonth(), today.getDate());
    dobInput.max = minAgeDate.toISOString().split('T')[0];

    // Format date on change
    dobInput.addEventListener("change", () => {
      const date = new Date(dobInput.value);
      const formatted = date.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
      dobInput.setAttribute('data-formatted', formatted);
    });
  }

  // Restrict phone to digits only (max 11)
  const phoneInput = document.getElementById("phone");
  if (phoneInput) {
    phoneInput.addEventListener("input", (e) => {
      e.target.value = e.target.value.replace(/\D/g, "");
      if (e.target.value.length > 11) e.target.value = e.target.value.slice(0, 11);
      formData.phone = e.target.value;
      localStorage.setItem("formData", JSON.stringify(formData));
    });
  }
}

// ✅ Wire up registrationType select
function wireRegistrationType() {
  const select = document.getElementById("registrationType");
  const userData = document.getElementById("userData");
  if (!select) return;

  // Restore saved value
  if (formData.registrationType) {
    select.value = formData.registrationType;
  }

  select.addEventListener("change", (e) => {
    formData.registrationType = e.target.value;
    localStorage.setItem("formData", JSON.stringify(formData));

    const isSomeoneElse = e.target.value === "someoneElse";
    const personalFields = ["firstName", "lastName", "email"];

    personalFields.forEach((id) => {
      const field = document.getElementById(id);
      if (!field) return;

      // Lock fields unless registering for someone else
      field.disabled = !isSomeoneElse;

      // ✅ Auto-fill if “Myself”
      if (!isSomeoneElse && userData) {
        if (id === "firstName") field.value = userData.dataset.firstname || "";
        if (id === "lastName") field.value = userData.dataset.lastname || "";
        if (id === "email") field.value = userData.dataset.email || "";
      }

      // ✅ Clear fields if “Someone Else”
      if (isSomeoneElse) {
        if (["firstName", "lastName", "email"].includes(id)) field.value = "";
      }
    });
  });
}

// === Auto-fill user info when "Myself" is selected ===
function autoFillUserInfo() {
  const select = document.getElementById("registrationType");
  if (!select) return;

  const personalFields = {
    firstName: document.getElementById("firstName"),
    lastName: document.getElementById("lastName"),
    email: document.getElementById("email"),
  };

  // ✅ Get user info from Blade (Laravel)
  const user = window.loggedInUser || {};

  // When dropdown changes
  select.addEventListener("change", (e) => {
    const value = e.target.value;

    if (value === "myself") {
      // ✅ Auto-fill fields from user data
      if (personalFields.firstName) personalFields.firstName.value = user.firstname || user.first_name || "";
      if (personalFields.lastName) personalFields.lastName.value = user.lastname || user.last_name || "";
      if (personalFields.email) personalFields.email.value = user.email || "";

      // Disable editing to make it visually obvious
      Object.values(personalFields).forEach((field) => {
        if (field) field.disabled = true;
      });
    } else {
      // ✅ Enable editing again if registering for someone else
      Object.values(personalFields).forEach((field) => {
        if (field) {
          field.disabled = false;
          field.value = "";
        }
      });
    }
  });

  // ✅ Auto-trigger if page reloads and “Myself” is already selected
  if (select.value === "myself") {
    select.dispatchEvent(new Event("change"));
  }
}

// Validate form data
function validateForm() {
  formData.firstName = document.getElementById("firstName").value.trim();
  formData.lastName = document.getElementById("lastName").value.trim();
  formData.email = document.getElementById("email").value.trim();
  formData.dob = document.getElementById("dob").value;
  formData.phone = document.getElementById("phone").value.trim();
  formData.registrationType = document.getElementById("registrationType")?.value || "";

  if (!formData.registrationType) {
    alert("Please select a registration type.");
    return false;
  }

  if (!formData.firstName || !formData.lastName) {
    alert("Please enter your full name.");
    return false;
  }
  if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(formData.email)) {
    alert("Please enter a valid email address.");
    return false;
  }
  if (!formData.dob) {
    alert("Please enter your date of birth.");
    return false;
  }

  // DOB validation: must be at least 17 years old
  const dob = new Date(formData.dob);
  const today = new Date();
  const minAgeDate = new Date(today.getFullYear() - 17, today.getMonth(), today.getDate());
  if (dob > minAgeDate) {
    alert("You must be at least 17 years old to register.");
    return false;
  }
  if (dob > today || isNaN(dob.getTime())) {
    alert("Please enter a valid date of birth.");
    return false;
  }

  // Phone validation: exactly 11 digits
  if (!/^\d{11}$/.test(formData.phone)) {
    alert("Please enter a valid 11-digit phone number (numbers only).");
    return false;
  }

  localStorage.setItem("formData", JSON.stringify(formData));
  return true;
}

// ✅ Navigation (NOW using routes from Blade)
document.getElementById("prevBtn").addEventListener("click", () => {
  window.location.href = window.prevStepUrl;
});

document.getElementById("nextBtn").addEventListener("click", () => {
  if (validateForm()) {
    window.location.href = window.nextStepUrl;
  }
});

wireInputs();
wireRegistrationType();
autoFillUserInfo(); // ✅ new line
