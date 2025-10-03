document.addEventListener("DOMContentLoaded", function () {
  let roles = ['Super Admin', 'Admin', 'Back office', 'Customer Support', 'Self Service'];
  
  const apiData = {
    totalRecords: 50,
    recordsPerPage: 10,
    currentPage: 1,
    totalPages: 5,
    data: [...Array(50)].map((_, index) => {
      return {
        username: `user${index + 1}`,
        firstName: `FirstName${index + 1}`,
        lastName: `LastName${index + 1}`,
        role: roles[Math.floor(Math.random()*roles.length)],
        mobileNo: `1234567890${index}`,
        email: `user${index + 1}@example.com`,
        status: Math.random() < 0.5, // Randomly true or false for status
      };
    }),
  };

  function fetchPageData(pageNumber, searchTerm = "") {
    const filteredData = searchTerm
      ? apiData.data.filter(
          (item) =>
            item.username.toLowerCase().includes(searchTerm.toLowerCase()) ||
            item.firstName.toLowerCase().includes(searchTerm.toLowerCase()) ||
            item.lastName.toLowerCase().includes(searchTerm.toLowerCase())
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
          "px-5 py-3 border-b border-gray-200 bg-white text-sm text-center";
        if (key === "username") {
          // Username as a clickable link
          const usernameLink = document.createElement("a");
          usernameLink.href = `../admin/view-user.php`; // Modify this URL as needed
          usernameLink.textContent = value;
          usernameLink.className = "text-blue-600 hover:underline";
          cell.appendChild(usernameLink);
        } else if (key === "status") {
          const toggle = document.createElement("label");
          toggle.className = "switch";
          toggle.innerHTML = `<input type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" ${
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


        // Add action buttons
        const deleteCell = row.insertCell()
        deleteCell.innerHTML = `<div class="flex justify-center space-x-2">

        <a href="./view-user.php"   title="View user" class="text-blue-500 hover:text-blue-700">
        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" class="text-lg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="4" fill="currentColor"/><path fill="currentColor" d="M30.94 15.66A16.69 16.69 0 0 0 16 5A16.69 16.69 0 0 0 1.06 15.66a1 1 0 0 0 0 .68A16.69 16.69 0 0 0 16 27a16.69 16.69 0 0 0 14.94-10.66a1 1 0 0 0 0-.68M16 22.5a6.5 6.5 0 1 1 6.5-6.5a6.51 6.51 0 0 1-6.5 6.5"/></svg>
        </a>
    <button data-modal-target="reset-password-modal" data-modal-toggle="reset-password-modal"  title="Reset password" class="text-yellow-500 hover:text-yellow-700" onclick="deleteRecord('${item.account_no}')">
    <svg xmlns="http://www.w3.org/2000/svg" class="text-lg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M12.63 2c5.53 0 10.01 4.5 10.01 10s-4.48 10-10.01 10c-3.51 0-6.58-1.82-8.37-4.57l1.58-1.25C7.25 18.47 9.76 20 12.64 20a8 8 0 0 0 8-8a8 8 0 0 0-8-8C8.56 4 5.2 7.06 4.71 11h2.76l-3.74 3.73L0 11h2.69c.5-5.05 4.76-9 9.94-9m2.96 8.24c.5.01.91.41.91.92v4.61c0 .5-.41.92-.92.92h-5.53c-.51 0-.92-.42-.92-.92v-4.61c0-.51.41-.91.91-.92V9.23c0-1.53 1.25-2.77 2.77-2.77c1.53 0 2.78 1.24 2.78 2.77zm-2.78-2.38c-.75 0-1.37.61-1.37 1.37v1.01h2.75V9.23c0-.76-.62-1.37-1.38-1.37"/></svg>  
    </button>
  </div>` // Include your action buttons here

  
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
