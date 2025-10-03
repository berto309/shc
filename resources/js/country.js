document.addEventListener("DOMContentLoaded", function () {
  fetch("https://restcountries.com/v3.1/all")
    .then((response) => response.json())
    .then((data) => {
      const selectElement = document.getElementById("countries");
      data.forEach((country) => {
        const option = document.createElement("option");
        option.value = country.cca2; // Use country's 2-letter code as the value
        option.textContent = country.name.common; // Use country's common name for display
        selectElement.appendChild(option);
      });
    })
    .catch((error) => console.error("Error fetching countries:", error));
});
