// booking-step5.js

document.addEventListener("DOMContentLoaded", () => {
  try {
    if (typeof updateProgress === "function") updateProgress(5);
  } catch (e) {}

  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  const notesField = document.getElementById("notes");

  // ✅ Load existing note if user already typed something
  const saved = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
  if (saved.notes) {
    notesField.value = saved.notes;
  }

  // ✅ Go back to Step 4
  prevBtn.addEventListener("click", () => {
    window.location.href = window.prevStepUrl;
  });

  // ✅ Save and go to Step 6
  nextBtn.addEventListener("click", () => {
    const noteValue = notesField.value.trim();
    const lessonDetails = JSON.parse(localStorage.getItem("lessonDetails") || "{}");
    lessonDetails.notes = noteValue;
    localStorage.setItem("lessonDetails", JSON.stringify(lessonDetails));

    window.location.href = window.nextStepUrl;
  });
});
