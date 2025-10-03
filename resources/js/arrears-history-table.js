document.addEventListener("DOMContentLoaded", function () {
  const apiData = {
    totalRecords: 50,
    recordsPerPage: 10,
    currentPage: 1,
    totalPages: 5,
    data: [...Array(50)].map((_, index) => ({
      dateTime: new Date().toLocaleString(), // Example date and time
      billYear: 2023,
      billAmount: (Math.random() * 100).toFixed(2), // Random bill amount
      amountPaid: (Math.random() * 100).toFixed(2), // Random amount paid
      outstanding: (Math.random() * 100).toFixed(2), // Random outstanding amount
    })),
  };

  function fetchPageData(pageNumber) {
    const start = (pageNumber - 1) * apiData.recordsPerPage;
    const end = start + apiData.recordsPerPage;
    return apiData.data.slice(start, end);
  }

  function updateTable(pageNumber) {
    const pageData = fetchPageData(pageNumber);
    const tableBody = document.getElementById("arrearsTableBody");
    tableBody.innerHTML = "";

    if (pageData.length === 0) {
      const row = tableBody.insertRow();
      const cell = row.insertCell();
      cell.setAttribute("colspan", "5");
      cell.className = "text-center py-4";
      cell.textContent = "No data available";
      return;
    }

    pageData.forEach((item) => {
      const row = tableBody.insertRow();
      [
        "dateTime",
        "billYear",
        "billAmount",
        "amountPaid",
        "outstanding",
      ].forEach((key) => {
        const cell = row.insertCell();
        cell.className =
          "px-5 py-3 border-b border-gray-200 bg-white text-sm text-center";
        cell.textContent = item[key];
      });
    });
    updatePagination(pageNumber);
  }

  function updatePagination(currentPage) {
    const pagination = document.getElementById("arrearsPagination");
    pagination.innerHTML = "";

    const prevButton = document.createElement("button");
    prevButton.innerText = "Previous";
    prevButton.className =
      "px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer";
    prevButton.disabled = currentPage === 1;
    prevButton.onclick = () => updateTable(currentPage - 1);
    pagination.appendChild(prevButton);

    for (let i = 1; i <= apiData.totalPages; i++) {
      const pageButton = document.createElement("button");
      pageButton.innerText = i.toString();
      pageButton.className = `px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 ${
        currentPage === i ? "bg-gray-400" : ""
      } cursor-pointer`;
      pageButton.onclick = () => updateTable(i);
      pagination.appendChild(pageButton);
    }

    const nextButton = document.createElement("button");
    nextButton.innerText = "Next";
    nextButton.className =
      "px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer";
    nextButton.disabled = currentPage === apiData.totalPages;
    nextButton.onclick = () => updateTable(currentPage + 1);
    pagination.appendChild(nextButton);
  }

  updateTable(apiData.currentPage); // Initialize table with the first page of data
});
