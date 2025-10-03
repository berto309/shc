document.addEventListener("DOMContentLoaded", function () {
  const apiData = {
    totalRecords: 50,
    recordsPerPage: 10,
    currentPage: 1,
    totalPages: 5,
    data: [
      { role: 'Super Admin'}, 
      { role: 'Admin'}, 
      { role: 'Customer Service Support'},
      { role: 'Back office'},
      { role: 'Self Service'}
    ],
  };

  function fetchPageData(pageNumber, searchTerm = "") {
    const filteredData = searchTerm
      ? apiData.data.filter(
          (item) =>
            item.role.toLowerCase().includes(searchTerm.toLowerCase())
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
      return;
    }

    pageData.forEach((item) => {
      const row = tableBody.insertRow();
      Object.entries(item).forEach(([key, value]) => {
        const cell = row.insertCell();
        cell.className =
          "px-5 py-3 border-b border-gray-200 bg-white text-sm";

        if (key === "username") {
          // Username as a clickable link
          const usernameLink = document.createElement("a");
          usernameLink.href = `/user/${value}`; // Modify this URL as needed
          usernameLink.textContent = value;
          usernameLink.className = "text-blue-600 hover:underline";
          cell.appendChild(usernameLink);
        } else if (key === "status") {
          const toggle = document.createElement("label");
          toggle.className = "switch";
          toggle.innerHTML = `<input type="checkbox" ${
            value ? "checked" : ""
          }><span class="slider round"></span>`;
          toggle.firstElementChild.onchange = function () {
            toggleStatus(item);
          };
          cell.appendChild(toggle);
        } else {
          cell.textContent = value;
        }
      });

      
    });

    updatePagination(pageNumber, searchTerm);
  }

  function toggleStatus(userItem) {
    // Toggle user status here. For now, we'll just log to the console.
    userItem.status = !userItem.status;
    console.log(
      `Status for ${userItem.username} toggled to ${
        userItem.status ? "Active" : "Inactive"
      }`
    );
    // You should make an API call or update your data source here.
  }

  function resetPassword(username) {
    console.log(`Password for ${username} reset.`);
    // You should make an API call or update your data source here.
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

  const searchInput = document.getElementById("searchInput");
  searchInput.addEventListener("keyup", function () {
    updateTable(1, searchInput.value.trim());
  });

  updateTable(apiData.currentPage, "");
});
