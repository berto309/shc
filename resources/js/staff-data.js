document.addEventListener("DOMContentLoaded", function () {
    let roles = ['Super Admin', 'Admin', 'Back office', 'Customer Support', 'Self Service'];
    let empTypes = ['Contract', 'National Service Personnel', 'Permanent']
    let names = ['Lacota Hawkins Junior', 'Adrian Serrano', 'Cally Carson', 'Tony Hopkins Kauffman', 'Barclay Dudley', 'Whitney Ortega', 'Macey Cortez']
    const apiData = {
      totalRecords: 50,
      recordsPerPage: 10,
      currentPage: 1,
      totalPages: 5,
      data: [...Array(7)].map((_, index) => {
        return {
          staffNumber: `STAFF-${index + 1}`,
          name: names[index],
          position: 'Position',
          empType: empTypes[Math.floor(Math.random()*empTypes.length)],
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
              item.staffNumber.toLowerCase().includes(searchTerm.toLowerCase()) ||
              item.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
              item.position.toLowerCase().includes(searchTerm.toLowerCase()) ||
              item.empType.toLowerCase().includes(searchTerm.toLowerCase()) ||
              item.dateOfAppointment.toLowerCase().includes(searchTerm.toLowerCase()) 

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
            usernameLink.href = `../admin/view-staff.php`; // Modify this URL as needed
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
      <a href="./staff.php"   title="View staff member" class="text-blue-500 hover:text-blue-700">
      <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" class="text-lg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="4" fill="currentColor"/><path fill="currentColor" d="M30.94 15.66A16.69 16.69 0 0 0 16 5A16.69 16.69 0 0 0 1.06 15.66a1 1 0 0 0 0 .68A16.69 16.69 0 0 0 16 27a16.69 16.69 0 0 0 14.94-10.66a1 1 0 0 0 0-.68M16 22.5a6.5 6.5 0 1 1 6.5-6.5a6.51 6.51 0 0 1-6.5 6.5"/></svg>
      </a>
 <button title="Attachment" class="text-yellow-500 hover:text-yellow-400" data-modal-target="show-attachment-modal" data-modal-toggle="show-attachment-modal" >
   <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 20 20"><path fill="currentColor" d="M10 2v4.5A1.5 1.5 0 0 0 11.5 8H16v8.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 4 16.5v-13A1.5 1.5 0 0 1 5.5 2zm1 .25V6.5a.5.5 0 0 0 .5.5h4.25z"/></svg>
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
  