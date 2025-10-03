document.addEventListener("DOMContentLoaded", function () {
  // Define the simulated data structure based on the new table headers
  const apiData = {
    totalRecords: 50,
    recordsPerPage: 10,
    currentPage: 1,
    totalPages: 5,
    data: [...Array(50)].map((_, index) => {
      const baseAmount = Math.random() * 1000;
      const paidAmount = (Math.random() * baseAmount) ;
      const serviceCostPrice = Math.random() * paidAmount;
      const leasee = Math.random() < 0.5 ? 'Robert Ntim' : 'Orison Tetteh';
      const contact = Math.random() < 0.5 ? '0246309236' : '0503245544';
      const serviceName = Math.random() < 0.5 ? "New" : "Existing";
      
      return {
        billNo: `BILL${index + 1}`,
        leasee: leasee,
        contact: contact,
        serviceName: serviceName,
        paymentStatus: 'Partial',
        serviceCostPrice: baseAmount.toFixed(2),
        paidAmount:  (baseAmount - paidAmount).toFixed(2),
        status: 'Pending',
      };
    }),
  };

  // Function to search and filter data
  function fetchPageData(pageNumber, searchTerm = "") {
    const filteredData = searchTerm
      ? apiData.data.filter((item) =>
          Object.values(item).some((value) =>
            value.toString().toLowerCase().includes(searchTerm.toLowerCase())
          )
        )
      : apiData.data;

    const totalPages = Math.ceil(filteredData.length / apiData.recordsPerPage);
    apiData.totalPages = totalPages;

    const start = (pageNumber - 1) * apiData.recordsPerPage;
    const end = start + apiData.recordsPerPage;
    return filteredData.slice(start, end);
  }

  // Function to update the table with data
  function updateTable(pageNumber, searchTerm = "") {
    const pageData = fetchPageData(pageNumber, searchTerm);
    const tableBody = document.getElementById("table-body");
    tableBody.innerHTML = ""; // Clear the table body

    let totalBillAmount = 0;
    let totalDiscount = 0;
    let totalPenalty = 0;
    let totalPaidAmount = 0;
    let totalOutstandingAmount = 0;

    if (pageData.length === 0) {
      const row = tableBody.insertRow();
      const cell = row.insertCell();
      cell.setAttribute("colspan", "12");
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

          // Sum columns as we build the table rows
          if (key === "billAmount") totalBillAmount += parseFloat(item[key]);
          if (key === "discount") totalDiscount += parseFloat(item[key]);
          if (key === "penalty") totalPenalty += parseFloat(item[key]);
          if (key === "paidAmount") totalPaidAmount += parseFloat(item[key]);
          if (key === "outstandingAmount")
            totalOutstandingAmount += parseFloat(item[key]);

          if (key === "billNo") {
            cell.innerHTML = `<a href="./bill-details.php" class="text-blue-600 underline hover:text-blue-800">${item[key]}</a>`;
          } else {
            cell.textContent = item[key];
          }
        });

         // Add action buttons
         const deleteCell = row.insertCell()
         deleteCell.innerHTML = `<div class="flex justify-center space-x-2">
 
         <a href="./service.php"   title="View user" class="text-blue-500 hover:text-blue-700">
         <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" class="text-lg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="4" fill="currentColor"/><path fill="currentColor" d="M30.94 15.66A16.69 16.69 0 0 0 16 5A16.69 16.69 0 0 0 1.06 15.66a1 1 0 0 0 0 .68A16.69 16.69 0 0 0 16 27a16.69 16.69 0 0 0 14.94-10.66a1 1 0 0 0 0-.68M16 22.5a6.5 6.5 0 1 1 6.5-6.5a6.51 6.51 0 0 1-6.5 6.5"/></svg>
         </a>
     <button data-modal-target="reset-password-modal" data-modal-toggle="reset-password-modal"  title="Reset password" class="text-yellow-500 hover:text-yellow-700" onclick="deleteRecord('${item.account_no}')">
     <svg xmlns="http://www.w3.org/2000/svg" class="text-lg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M12.63 2c5.53 0 10.01 4.5 10.01 10s-4.48 10-10.01 10c-3.51 0-6.58-1.82-8.37-4.57l1.58-1.25C7.25 18.47 9.76 20 12.64 20a8 8 0 0 0 8-8a8 8 0 0 0-8-8C8.56 4 5.2 7.06 4.71 11h2.76l-3.74 3.73L0 11h2.69c.5-5.05 4.76-9 9.94-9m2.96 8.24c.5.01.91.41.91.92v4.61c0 .5-.41.92-.92.92h-5.53c-.51 0-.92-.42-.92-.92v-4.61c0-.51.41-.91.91-.92V9.23c0-1.53 1.25-2.77 2.77-2.77c1.53 0 2.78 1.24 2.78 2.77zm-2.78-2.38c-.75 0-1.37.61-1.37 1.37v1.01h2.75V9.23c0-.76-.62-1.37-1.38-1.37"/></svg>  
     </button>
   </div>` // Include your action buttons here
 
      });

      // Add a footer row for totals
      // const footerRow = tableBody.insertRow();
      // footerRow.className = "bg-gray-100";
      // // Add cells for each column header
      // Object.keys(pageData[0]).forEach((key, index) => {
      //   const footerCell = footerRow.insertCell();
      //   footerCell.className =
      //     "pr-5 py-3 border-t border-gray-200 bg-gray-100 text-sm text-center font-semibold";

      //   // Insert the totals in the corresponding footer cells
      //   if (key === "billNo") footerCell.textContent = "TOTAL:";
      //   if (key === "billAmount")
      //     footerCell.textContent = totalBillAmount.toFixed(2);
      //   if (key === "discount")
      //     footerCell.textContent = totalDiscount.toFixed(2);
      //   if (key === "penalty") footerCell.textContent = totalPenalty.toFixed(2);
      //   if (key === "paidAmount")
      //     footerCell.textContent = totalPaidAmount.toFixed(2);
      //   if (key === "outstandingAmount")
      //     footerCell.textContent = totalOutstandingAmount.toFixed(2);
      //   // Span the first cell across all preceding columns that don't have totals
      //   if (index === 0) footerCell.setAttribute("colspan", "1");
      // });
    }

    updatePagination(pageNumber, searchTerm);
  }

  // Pagination function
  function updatePagination(currentPage, searchTerm = "") {
    const pagination = document.getElementById("pagination");
    pagination.innerHTML = ""; // Clear the pagination

    // Previous Button
    const prevButton = document.createElement("button");
    prevButton.innerText = "Previous";
    prevButton.className =
      "px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer";
    prevButton.disabled = currentPage === 1;
    prevButton.onclick = () => updateTable(currentPage - 1, searchTerm);
    pagination.appendChild(prevButton);

    // Page numbers
    for (let i = 1; i <= apiData.totalPages; i++) {
      const pageButton = document.createElement("button");
      pageButton.innerText = i;
      pageButton.className = `px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 ${
        currentPage === i ? "bg-gray-400" : ""
      } cursor-pointer`;
      pageButton.onclick = () => updateTable(i, searchTerm);
      pagination.appendChild(pageButton);
    }

    // Next Button
    const nextButton = document.createElement("button");
    nextButton.innerText = "Next";
    nextButton.className =
      "px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-[#1B98B0] hover:text-white disabled:opacity-50 cursor-pointer";
    nextButton.disabled = currentPage === apiData.totalPages;
    nextButton.onclick = () => updateTable(currentPage + 1, searchTerm);
    pagination.appendChild(nextButton);
  }

  // Event listener for the search input
  const searchInput = document.getElementById("searchInput");
  searchInput.addEventListener("keyup", function () {
    updateTable(1, searchInput.value);
  });

  // Initialize the table
  updateTable(apiData.currentPage);
});
