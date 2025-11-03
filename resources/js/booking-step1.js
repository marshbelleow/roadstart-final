// Schools data and rendering
const schools = [
  {
    name: "UPS Driving School",
    address: "Perez Blvd, Dagupan City, 2400 Pangasinan",
    theoretical: 1300,
    practical: 1800,
    rating: 4.8,
    tags: ["Certified Instructors", "Modern Vehicles", "Flexible Schedule"],
  },
  {
    name: "Bakersfield Driving Academy",
    address: "39VC+72, Bonuan, Dagupan City, 2400 Pangasinan",
    theoretical: 1200,
    practical: 1600,
    rating: 4.6,
    tags: ["20+ Years Experience", "High Pass Rate", "Certified Instructors"],
  },
  {
    name: "PDI Driving Institute",
    address: "229 Perez Blvd, Dagupan City, Pangasinan",
    theoretical: 1400,
    practical: 1800,
    rating: 4.9,
    tags: ["Premium Service", "Latest Technology", "Expert Instructors"],
  },
  {
    name: "Blue Chip Driving School",
    address: "4 Perez Blvd, Downtown District, Dagupan City, Pangasinan",
    theoretical: 1300,
    practical: 1500,
    rating: 4.5,
    tags: ["Premium Service", "Latest Technology", "Expert Instructors"],
  },
];

let selectedSchool = null;

// Render school cards
const schoolList = document.getElementById("schoolList");
schoolList.innerHTML = schools
  .map(
    (s, i) => `
    <div class="school-card" data-index="${i}">
      <div class="rating-badge">
        <i class="fa-solid fa-star"></i> ${s.rating}
      </div>
      <h3>${s.name}</h3>
      <p>${s.address}</p>
      <small>Prices shown are starting rates and may vary.</small>
      <div class="course-info">
        <p>Theoretical Course: <strong>₱${s.theoretical}</strong></p>
        <p>Practical Course (per hour): <strong>₱${s.practical}</strong></p>
      </div>
      <div class="tags">
        ${s.tags.map((t) => `<span>${t}</span>`).join("")}
      </div>
    </div>
  `
  )
  .join("");

// Wire up school card selection
document.querySelectorAll(".school-card").forEach((card) => {
  card.addEventListener("click", (e) => {
    const index = Number(e.currentTarget.dataset.index);

    if (selectedSchool === schools[index]) {
      e.currentTarget.classList.remove("selected");
      selectedSchool = null;
      return;
    }

    document.querySelectorAll(".school-card").forEach((c) => c.classList.remove("selected"));
    e.currentTarget.classList.add("selected");
    selectedSchool = schools[index];
  });
});

// Clear all form data when starting from step 1
document.addEventListener('DOMContentLoaded', () => {
  if (document.referrer === '' || !document.referrer.includes('booking-step')) {
    localStorage.removeItem("formData");
    localStorage.removeItem("lessonDetails");
    localStorage.removeItem("additionalNotes");
  }
});

// ✅ Navigation
document.getElementById("nextBtn").addEventListener("click", () => {
  if (!selectedSchool) {
    alert("Please select a school to continue.");
    return;
  }

  // Save to localStorage
  const formData = JSON.parse(localStorage.getItem("formData")) || {};
  formData.schoolName = selectedSchool.name;
  localStorage.setItem("formData", JSON.stringify(formData));

  // ✅ Now redirect using URL from Blade
  window.location.href = window.nextStepUrl;
});
