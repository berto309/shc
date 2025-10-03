document.addEventListener("DOMContentLoaded", function () {
    let status = ['Submitted', 'Executed', 'In process']
    let names = ['Lacota Hawkins Junior', 'Adrian Serrano', 'Cally Carson', 'Tony Hopkins Kauffman', 'Barclay Dudley', 'Whitney Ortega', 'Macey Cortez']
    const apiData = {
      totalRecords: 50,
      recordsPerPage: 10,
      currentPage: 1,
      totalPages: 5,
      data: [...Array(7)].map((_, index) => {
        return {
          appId: `APPL-${index + 1}`,
          name: names[index],
          status: status[Math.floor(Math.random()*status.length)],
          dateOfAppointment: new Date(
            new Date().setMonth(new Date().getMonth() + 1)
         ).toLocaleString()
         
        };
      }),
    };
  
    function fetchPageData(pageNumber, searchTerm = "") {
      const filteredData = searchTerm
        ? apiData.data.filter(
            (item) =>
              item.appId.toLowerCase().includes(searchTerm.toLowerCase()) ||
              item.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
              item.status.toLowerCase().includes(searchTerm.toLowerCase()) 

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
          if (key === "appId") {
            // Username as a clickable link
            const usernameLink = document.createElement("a");
            usernameLink.href = `../admin/client-application.php`; // Modify this URL as needed
            usernameLink.textContent = value;
            usernameLink.className = "text-blue-600 hover:underline";
            cell.appendChild(usernameLink);
          } else {
            cell.textContent = value;
          }
        });
  
  
          // Add action buttons
          const deleteCell = row.insertCell()
          deleteCell.innerHTML = `<div class="flex justify-center space-x-2">
      <a href="./client-application.php"   title="View staff member" class="text-blue-500 hover:text-blue-700">
      <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" class="text-lg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="4" fill="currentColor"/><path fill="currentColor" d="M30.94 15.66A16.69 16.69 0 0 0 16 5A16.69 16.69 0 0 0 1.06 15.66a1 1 0 0 0 0 .68A16.69 16.69 0 0 0 16 27a16.69 16.69 0 0 0 14.94-10.66a1 1 0 0 0 0-.68M16 22.5a6.5 6.5 0 1 1 6.5-6.5a6.51 6.51 0 0 1-6.5 6.5"/></svg>
      </a>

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
  
    
// Function to show modal and set picture URL
function showModal(modalSelector, pictureUrl) {
    const modal = document.querySelector(modalSelector) // Select the modal
    if (!modal) return
    modal.querySelector('.image-to-view').src = pictureUrl // Set the source of the image
    modal.classList.remove('hidden') // Show the modal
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
  