// Define apiData in the global scope
const apiData = {
   totalRecords: 50,
   recordsPerPage: 10,
   currentPage: 1,
   totalPages: 5,
   data: [...Array(50)].map((_, index) => {
      const statuses = ['Active', 'Suspend', 'Expired']
      const status = statuses[Math.floor(Math.random() * statuses.length)]
      return {
         account_no: `ACC${index + 1}`,
         file_no: `FILE ${index + 1}`,
         ownername: `Owner ${index + 1}`,
         property_type: Math.random() < 0.5 ? 'Leasehold' : 'Freehold',
         contact_no: `20500000${index + 1}`,
         estate_name: `Estate name ${index + 1}`,
         status: status,
      }
   }),
}

// Function to fetch the page data
function fetchPageData(pageNumber, searchTerm = '') {
   const filteredData = searchTerm
      ? apiData.data.filter((item) =>
           item.account_no.toLowerCase().includes(searchTerm.toLowerCase())
        )
      : apiData.data

   const totalPages = Math.ceil(filteredData.length / apiData.recordsPerPage)
   apiData.totalPages = totalPages // Ensure totalPages is up-to-date

   const start = (pageNumber - 1) * apiData.recordsPerPage
   const end = start + apiData.recordsPerPage
   return filteredData.slice(start, end)
}

// Function to update the table with page data
function updateTable(pageNumber, searchTerm = '') {
   const pageData = fetchPageData(pageNumber, searchTerm)
   const tableBody = document.getElementById('table-body')
   tableBody.innerHTML = '' // Clear the table body

   // Handling no data found
   if (pageData.length === 0) {
      const row = tableBody.insertRow()
      const cell = row.insertCell()
      cell.setAttribute('colspan', '8') // Adjust based on your number of columns
      cell.className = 'text-center py-4'
      cell.textContent = 'No data matches your search'
      return
   }

   // Populate table with data
   pageData.forEach((item) => {
      const row = tableBody.insertRow()
      row.className = 'border-b'
      Object.keys(item).forEach((key) => {
         const cell = row.insertCell()
         cell.className = 'px-6 py-4 whitespace-nowrap'
         if (key === 'account_no') {
            cell.innerHTML = `<a href="../admin/edit-estate.php" class="text-blue-600 hover:text-blue-800 underline">${item[key]}</a>`
         } else {
            cell.textContent = item[key]
         }
      })

      // Add action buttons
      const deleteCell = row.insertCell()
      deleteCell.innerHTML = `<div class="flex justify-start space-x-2">
  <button title="view picture" class="view-picture-btn text-blue-500 hover:text-blue-700" onclick="showModal('.picture-modal', '${item.pictureUrl}')">
    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 1024 1024"><path fill="currentColor" d="M928 160H96c-17.7 0-32 14.3-32 32v640c0 17.7 14.3 32 32 32h832c17.7 0 32-14.3 32-32V192c0-17.7-14.3-32-32-32M338 304c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64m513.9 437.1a8.11 8.11 0 0 1-5.2 1.9H177.2c-4.4 0-8-3.6-8-8c0-1.9.7-3.7 1.9-5.2l170.3-202c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l99.4 118l158.1-187.5c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l229.6 271.6c2.6 3.3 2.2 8.4-1.2 11.2"/></svg>
  </button>
  <button title="view document" class="text-blue-500 hover:text-blue-700" onclick="showModal('.picture-modal', '${item.pictureUrl}')">
    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 32 32"><circle cx="22" cy="24" r="2" fill="currentColor"/><path fill="none" d="M22 28a4 4 0 1 1 4-4a4.004 4.004 0 0 1-4 4m0-6a2 2 0 1 0 2 2a2.003 2.003 0 0 0-2-2"/><path fill="currentColor" d="M29.777 23.479A8.64 8.64 0 0 0 22 18a8.64 8.64 0 0 0-7.777 5.479L14 24l.223.522A8.64 8.64 0 0 0 22 30a8.64 8.64 0 0 0 7.777-5.478L30 24ZM22 28a4 4 0 1 1 4-4a4.005 4.005 0 0 1-4 4"/><path fill="currentColor" d="M12 28H8V4h8v6a2.006 2.006 0 0 0 2 2h6v4h2v-6a.91.91 0 0 0-.3-.7l-7-7A.909.909 0 0 0 18 2H8a2.006 2.006 0 0 0-2 2v24a2.006 2.006 0 0 0 2 2h4Zm6-23.6l5.6 5.6H18Z"/></svg>
  </button>
  <button title="send message" class="text-green-500 hover:text-green-700" onclick="showModal('.message-modal')">
    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z"/></svg>
  </button>
  <button title="generate bill" class="text-yellow-500 hover:text-yellow-400" onclick="showModal('.bill-modal')">
    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 20 20"><path fill="currentColor" d="M10 2v4.5A1.5 1.5 0 0 0 11.5 8H16v8.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 4 16.5v-13A1.5 1.5 0 0 1 5.5 2zm1 .25V6.5a.5.5 0 0 0 .5.5h4.25z"/></svg>
  </button>
  <button title="delete document" class="text-red-500 hover:text-red-700" onclick="deleteRecord('${item.account_no}')">
    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24"><path fill="currentColor" d="M7.615 20q-.69 0-1.152-.462Q6 19.075 6 18.385V6H5V5h4v-.77h6V5h4v1h-1v12.385q0 .69-.462 1.152q-.463.463-1.153.463zm2.193-3h1V8h-1zm3.384 0h1V8h-1z"/></svg>
  </button>
</div>` // Include your action buttons here
   })

   // Update pagination after table update
   updatePagination(pageNumber, searchTerm)
}

// Pagination function
function updatePagination(currentPage, searchTerm = '') {
   const pagination = document.getElementById('pagination')
   pagination.innerHTML = '' // Clear the pagination

   // Previous Button
   const prevButton = document.createElement('button')
   prevButton.innerText = 'Previous'
   prevButton.className =
      'px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer'
   prevButton.disabled = currentPage <= 1
   prevButton.addEventListener('click', function () {
      updateTable(currentPage - 1, searchTerm)
   })
   pagination.appendChild(prevButton)

   // Page Buttons
   for (let i = 1; i <= apiData.totalPages; i++) {
      const pageButton = document.createElement('button')
      pageButton.innerText = i
      pageButton.className = `px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 ${
         currentPage === i ? 'bg-gray-400' : ''
      } cursor-pointer`
      pageButton.addEventListener('click', function () {
         updateTable(i, searchTerm)
      })
      pagination.appendChild(pageButton)
   }

   // Next Button
   const nextButton = document.createElement('button')
   nextButton.innerText = 'Next'
   nextButton.className =
      'px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer'
   nextButton.disabled = currentPage >= apiData.totalPages
   nextButton.addEventListener('click', function () {
      updateTable(currentPage + 1, searchTerm)
   })
   pagination.appendChild(nextButton)
}

// Function to delete a record
function deleteRecord(accountNo) {
   console.log('Deleting record:', accountNo)
   if (confirm('Are you sure you want to delete this record?')) {
      const recordIndex = apiData.data.findIndex(
         (item) => item.account_no === accountNo
      )
      if (recordIndex > -1) {
         apiData.data.splice(recordIndex, 1)
         apiData.totalRecords = apiData.data.length
         apiData.totalPages = Math.ceil(
            apiData.totalRecords / apiData.recordsPerPage
         )

         if (apiData.currentPage > apiData.totalPages) {
            apiData.currentPage = Math.max(apiData.totalPages, 1)
         }

         updateTable(apiData.currentPage)
      } else {
         alert('Record not found.')
      }
   }
}

// Function to show modal and set picture URL
function showModal(modalSelector, pictureUrl) {
   console.log(pictureUrl);
   const modal = document.querySelector(modalSelector) // Select the modal
   if (!modal) return
   modal.querySelector('.image-to-view').src = pictureUrl // Set the source of the image
   modal.classList.remove('hidden') // Show the modal
}

// Function to hide modal
function hideModal(modal) {
   if (!modal) return
   modal.classList.add('hidden')
}

// Example URL for demonstration
const propertyDocumentImageUrl =
   'https://via.placeholder.com/500x300?text=Property+Document'

// Function to show modal and set picture URL
function showModal(modalSelector) {
   const modal = document.querySelector(modalSelector) // Select the modal
   if (!modal) return
   const imageView = modal.querySelector('.image-to-view')
   imageView.src = propertyDocumentImageUrl // Set the source of the image dynamically
   imageView.alt = 'Property Document' // Optionally set a dynamic alt text
   modal.classList.remove('hidden') // Show the modal
}

document.addEventListener('DOMContentLoaded', () => {
   const searchInput = document.getElementById('searchInput')
   searchInput.addEventListener('keyup', () =>
      updateTable(1, searchInput.value)
   )
   updateTable(apiData.currentPage, '')
})
