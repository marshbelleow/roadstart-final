// Common functionality for all booking steps
const totalSteps = 6;

// Update progress bar and button states
function updateProgress(currentStep) {
  const progress = document.getElementById("progress");
  const stepText = document.getElementById("stepText");
  const nextBtn = document.getElementById("nextBtn");
  const prevBtn = document.getElementById("prevBtn");

  if (progress && stepText) {
    const percentage = (currentStep / totalSteps) * 100;
    progress.style.width = `${percentage}%`;
    stepText.textContent = `Step ${currentStep} of ${totalSteps}`;
  }

  if (prevBtn) {
    prevBtn.disabled = currentStep === 1;
  }

  if (nextBtn) {
    nextBtn.textContent = currentStep === totalSteps ? "Finish" : "Next";
  }
}