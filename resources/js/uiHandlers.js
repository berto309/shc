// toggle hide and show
document.addEventListener("DOMContentLoaded", function () {
  const togglePassword = document.querySelector("#togglePassword");
  const passwordInput = document.querySelector("#password");

  togglePassword.addEventListener("click", function (e) {
    e.preventDefault();

    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      togglePassword.textContent = "Hide";
      text;
    } else {
      passwordInput.type = "password";
      togglePassword.textContent = "Show";
    }
  });
});

// toggle sidebar
document.addEventListener("DOMContentLoaded", function () {
  // Get the hamburger button, close button, and sidebar elements by their IDs
  const hamburger = document.getElementById("hamburger");
  const closebtn = document.getElementById("closebtn");
  const sidebar = document.getElementById("sidebar");
  // Get all anchor tags within the dropdown-menu
  const dropdownAnchors = document.querySelectorAll(".dropdown-menu a");

  hamburger.addEventListener("click", function () {
    sidebar.classList.remove("hidden");
  });

  closebtn.addEventListener("click", function () {
    sidebar.classList.add("hidden");
  });

  // Add click event listeners to each anchor tag
  dropdownAnchors.forEach(function (anchor) {
    anchor.addEventListener("click", function () {
      sidebar.classList.add("hidden");
    });
  });
});

// toggle user-details
document.addEventListener("DOMContentLoaded", function () {
  const dropdownToggle = document.getElementById("dropdownToggle");
  const dropdownMenu = document.getElementById("dropdownMenu");

  function toggleDropdown(event) {
    event.preventDefault();
    dropdownMenu.classList.toggle("hidden");
  }

  function closeDropdownIfClickedOutside(event) {
    if (
      !dropdownMenu.contains(event.target) &&
      !dropdownToggle.contains(event.target)
    ) {
      dropdownMenu.classList.add("hidden");
    }
  }

  // Listen for a click on the dropdown toggle
  dropdownToggle.addEventListener("click", toggleDropdown);

  // Listen for any click on the entire document
  document.addEventListener("click", closeDropdownIfClickedOutside);
});

// form-wizard functionality
document.addEventListener("DOMContentLoaded", () => {
  function showStep(stepId) {
    document.querySelectorAll(".form-step").forEach((step) => {
      step.classList.remove("active-step");
      if (step.id === stepId) {
        step.classList.add("active-step");
      }
    });

    document.querySelectorAll(".step").forEach((step) => {
      step.classList.remove("step-active");
      if (step.id === `step-indicator-${stepId.split("-")[1]}`) {
        step.classList.add("step-active");
      }
    });
  }

  // Initially, show the first step
  showStep("step-personal");

  // Handle next and previous button clicks
  document.querySelectorAll(".btn-next, .btn-prev").forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault(); // Prevent default button action
      const currentStep = e.target.closest(".form-step");
      const nextStepId = e.target.dataset.next;
      const previousStepId = e.target.dataset.previous;

      // Validation check for moving to the next step
      if (nextStepId && areFieldsValid(currentStep)) {
        showStep(nextStepId);
      } else if (previousStepId) {
        showStep(previousStepId);
      }
    });
  });

  // Handle form submission
  document.querySelector(".btn-submit").addEventListener("click", () => {
    const finalStep = document.querySelector(".active-step");
    if (areFieldsValid(finalStep)) {
      // Perform form validation or submission here
      alert("Form submitted!"); // Placeholder for demonstration
      // Normally, you would prevent default form submission and use AJAX or fetch to submit the form data
    } else {
      alert("Please fill in all required fields before submitting.");
    }
  });

  // Function to check if all required fields in the current step are filled
  function areFieldsValid(step) {
    const requiredInputs = step.querySelectorAll("[required]");
    for (let input of requiredInputs) {
      if (!input.value.trim()) {
        // Highlight or focus the first empty required field
        input.focus();
        return false;
      }
    }
    return true;
  }
});

function initializeDropdownComponents() {
  document.querySelectorAll(".dropdown-component").forEach((component) => {
    component.querySelectorAll(".dropdown-toggle").forEach((toggleButton) => {
      toggleButton.addEventListener("click", () => {
        const menu = toggleButton.nextElementSibling;
        // Close other dropdowns in the same component
        component.querySelectorAll(".dropdown-menu").forEach((otherMenu) => {
          if (otherMenu !== menu) {
            otherMenu.classList.add("hidden");
          }
        });
        // Toggle the clicked dropdown
        menu.classList.toggle("hidden");
      });
    });
  });
}

// Call the function to initialize the components
document.addEventListener("DOMContentLoaded", initializeDropdownComponents);
