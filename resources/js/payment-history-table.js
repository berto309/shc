document.addEventListener("DOMContentLoaded", function () {
  const apiData = {
    totalRecords: 50,
    recordsPerPage: 10,
    currentPage: 1,
    totalPages: 5,
    data: [...Array(50)].map((_, index) => {
      const baseAmount = Math.random() * 1000;
      const paidAmount = Math.random() * baseAmount;
      const paymentTypes = ["full payment", "partial payment", "final payment"];
      const paymentSources = ["cash", "momo", "bank draft", "ghanaPay", "Visa"];
      return {
        accountNumber: `ACC${1000 + index}`,
        dateTime: new Date().toLocaleString(),
        billAmount: baseAmount.toFixed(2),
        paidAmount: paidAmount.toFixed(2),
        recipientCashier: `Cashier ${(index % 10) + 1}`,
        paymentType:
          paymentTypes[Math.floor(Math.random() * paymentTypes.length)],
        paymentSource:
          paymentSources[Math.floor(Math.random() * paymentSources.length)],
      };
    }),
  };

  function fetchPageData(pageNumber, searchTerm = "") {
    const filteredData = searchTerm
      ? apiData.data.filter((item) =>
          item.accountNumber.toLowerCase().includes(searchTerm.toLowerCase())
        )
      : apiData.data;

    const totalPages = Math.ceil(filteredData.length / apiData.recordsPerPage);
    apiData.totalPages = totalPages;

    const start = (pageNumber - 1) * apiData.recordsPerPage;
    const end = start + apiData.recordsPerPage;
    return filteredData.slice(start, end);
  }

  function updateTable(pageNumber, searchTerm = "") {
    const pageData = fetchPageData(pageNumber, searchTerm);
    const tableBody = document.getElementById("table-body");
    tableBody.innerHTML = "";

    if (pageData.length === 0) {
      const row = tableBody.insertRow();
      const cell = row.insertCell();
      cell.setAttribute("colspan", "7");
      cell.className = "text-center py-4";
      cell.textContent = "No data matches your search";
    } else {
      pageData.forEach((item) => {
        const row = tableBody.insertRow();
        row.className = "border-b";

        Object.keys(item).forEach((key) => {
          const cell = row.insertCell();
          cell.className =
            "px-5 py-3 border-b border-gray-200 bg-white text-sm text-center";
          cell.textContent = item[key];
        });
      });
    }

    updatePagination(pageNumber, searchTerm);
  }

  function updatePagination(currentPage, searchTerm) {
    const pagination = document.getElementById("pagination");
    pagination.innerHTML = "";

    const prevButton = document.createElement("button");
    prevButton.innerText = "Previous";
    prevButton.className =
      "px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer";
    prevButton.disabled = currentPage === 1;
    prevButton.onclick = () => updateTable(currentPage - 1, searchTerm);
    pagination.appendChild(prevButton);

    for (let i = 1; i <= apiData.totalPages; i++) {
      const pageButton = document.createElement("button");
      pageButton.innerText = i.toString();
      pageButton.className = `px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 ${
        currentPage === i ? "bg-gray-400" : ""
      } cursor-pointer`;
      pageButton.onclick = () => updateTable(i, searchTerm);
      pagination.appendChild(pageButton);
    }

    const nextButton = document.createElement("button");
    nextButton.innerText = "Next";
    nextButton.className =
      "px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer";
    nextButton.disabled = currentPage === apiData.totalPages;
    nextButton.onclick = () => updateTable(currentPage + 1, searchTerm);
    pagination.appendChild(nextButton);
  }

  // Search functionality
  const searchInput = document.getElementById("searchInput");
  searchInput.addEventListener("keyup", function () {
    updateTable(1, searchInput.value.trim());
  });

  // Initialize the table with the first page of data
  updateTable(apiData.currentPage, "");
});
