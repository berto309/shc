document.addEventListener("DOMContentLoaded", () => {
  // Function to save form data to localStorage
  function saveFormData() {
    const formData = {};
    document
      .querySelectorAll(".form-step input, .form-step select")
      .forEach((input) => {
        formData[input.id] = input.value;
      });
    localStorage.setItem("formData", JSON.stringify(formData));
  }

  // Function to load form data from localStorage
  function loadFormData() {
    const formData = JSON.parse(localStorage.getItem("formData"));
    if (formData) {
      Object.keys(formData).forEach((key) => {
        const input = document.getElementById(key);
        if (input) {
          input.value = formData[key];
        }
      });
    }
  }

  // Load form data on page load
  loadFormData();

  // Save form data on input change
  document
    .querySelectorAll(".form-step input, .form-step select")
    .forEach((input) => {
      input.addEventListener("change", saveFormData);
    });

  // Example to handle form submission and clear localStorage
  document.querySelector(".btn-submit").addEventListener("click", (e) => {
    e.preventDefault(); // Prevent form submission for demonstration
    // Here, handle your form submission (e.g., AJAX request)
    // After successful submission:
    localStorage.removeItem("formData"); // Clear saved form data
    alert("Form submitted!"); // Placeholder feedback
  });
});
