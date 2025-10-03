document.addEventListener("DOMContentLoaded", function () {
  const formWizard = document.querySelector(".form-wizard");
  const formSteps = formWizard.querySelectorAll(".form-step");
  const stepIndicators = formWizard.querySelectorAll(".step-indicator");
  let currentStepIndex = 0;

  function updateStepIndicator(index) {
    stepIndicators.forEach((indicator, idx) => {
      indicator.classList.toggle("bg-[#1B98B0]", idx === index);
      indicator.classList.toggle("text-white", idx === index);
      indicator.classList.toggle("text-gray-800", idx !== index);
    });
  }

  function showStep(index) {
    formSteps.forEach((step, idx) => {
      step.style.display = idx === index ? "block" : "none";
    });
    updateStepIndicator(index);
    currentStepIndex = index;

    // Display summary if the next step is the Summary step
    if (formSteps[index] && formSteps[index].dataset.step === "summary") {
      displaySummary();
    }
  }

  function checkRequiredFields(step) {
    const inputs = step.querySelectorAll("input[required], select[required]");
    let isValid = true;
    inputs.forEach((input) => {
      if (!input.checkValidity()) {
        input.classList.add("border", "border-red-500");
        isValid = false;
      } else {
        input.classList.remove("border", "border-red-500");
      }
    });
    return isValid;
  }

  function displaySummary() {
    const summaryContent = document.getElementById("summaryContent");
    summaryContent.innerHTML = ""; // Clear previous summary

    formWizard.querySelectorAll(".form-step").forEach((step) => {
      const inputs = step.querySelectorAll("input, select");

      inputs.forEach((input) => {
        if (input.value && !input.disabled) {
          // Create the container div for each summary item
          const summaryItem = document.createElement("div");
          summaryItem.className =
            "mb-2 p-2 bg-transparent rounded-md shadow border";

          // Create a paragraph for the input name
          const nameParagraph = document.createElement("p");
          nameParagraph.className = "px-4 text-[#1B98B0] font-medium text-base";
          nameParagraph.innerHTML = `${input.name} : `;

          // Create a span for the input value
          const valueSpan = document.createElement("span");
          valueSpan.className = "text-gray-700";
          valueSpan.textContent = ` ${input.value}`;

          // Append the name paragraph and value span to the summary item container
          summaryItem.appendChild(nameParagraph);
          nameParagraph.appendChild(valueSpan); // Append value inside the paragraph for inline display

          // Append the summary item to the summary content container
          summaryContent.appendChild(summaryItem);
        }
      });
    });
  }

  formWizard.addEventListener("click", function (e) {
    if (e.target.matches(".btn-next")) {
      const currentStep = formSteps[currentStepIndex];
      if (!checkRequiredFields(currentStep)) {
        e.preventDefault(); // Prevent moving to the next step
        alert("Please fill all required fields before proceeding."); // User feedback
        return;
      }
      const nextIndex =
        currentStepIndex + 1 < formSteps.length
          ? currentStepIndex + 1
          : currentStepIndex;
      showStep(nextIndex);
    } else if (e.target.matches(".btn-prev")) {
      const prevIndex = currentStepIndex - 1 >= 0 ? currentStepIndex - 1 : 0;
      showStep(prevIndex);
    }
  });

  // Initially show the first step and mark the first step indicator as active
  showStep(0);
});
