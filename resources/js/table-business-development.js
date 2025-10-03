document.addEventListener('DOMContentLoaded', function () {
   // Define the simulated data structure based on the new table headers
   const apiData = {
      totalRecords: 50,
      recordsPerPage: 10,
      currentPage: 1,
      totalPages: 5,
      data: [...Array(50)].map((_, index) => ({
         estateName: `Estate ${index + 1}`,
         streetName: `Street ${Math.floor(Math.random() * 100) + 1}`,
         region: `Region ${Math.floor(Math.random() * 5) + 1}`,
         blockStartNo: Math.floor(Math.random() * 100) + 1,
         blockEndNo: Math.floor(Math.random() * 100) + 100,
         parcelStartNo: Math.floor(Math.random() * 1000) + 1,
         parcelEndNo: Math.floor(Math.random() * 1000) + 1000,
         plotStartNo: Math.floor(Math.random() * 500) + 1,
         plotSize: `${(Math.random() * 10).toFixed(2)} acres`,
         propertyCategory: `Category ${Math.floor(Math.random() * 3) + 1}`,
         username: `User${index + 1}`,
         effectiveDate: new Date().toLocaleDateString(),
         createdDate: new Date(
            new Date().setDate(
               new Date().getDate() - Math.floor(Math.random() * 10)
            )
         ).toLocaleDateString(),
      })),
   }

   // Function to search and filter data
   function fetchPageData(pageNumber, searchTerm = '') {
      const filteredData = searchTerm
         ? apiData.data.filter((item) =>
              Object.values(item).some((value) =>
                 value
                    .toString()
                    .toLowerCase()
                    .includes(searchTerm.toLowerCase())
              )
           )
         : apiData.data

      const totalPages = Math.ceil(filteredData.length / apiData.recordsPerPage)
      apiData.totalPages = totalPages

      const start = (pageNumber - 1) * apiData.recordsPerPage
      const end = start + apiData.recordsPerPage
      return filteredData.slice(start, end)
   }

   // Function to update the table with data
   function updateTable(pageNumber, searchTerm = '') {
      const pageData = fetchPageData(pageNumber, searchTerm)
      const tableBody = document.getElementById('table-body')
      tableBody.innerHTML = '' // Clear the table body

      if (pageData.length === 0) {
         const row = tableBody.insertRow()
         const cell = row.insertCell()
         cell.setAttribute('colspan', '13')
         cell.className = 'text-center py-4'
         cell.textContent = 'No data matches your search'
      } else {
         pageData.forEach((item) => {
            const row = tableBody.insertRow()
            row.className = 'border-b'

            Object.keys(item).forEach((key) => {
               const cell = row.insertCell()
               cell.className =
                  'px-5 py-3 border-b border-gray-200 bg-white text-sm text-center'

               cell.textContent = item[key]
            })
         })
      }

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
      prevButton.disabled = currentPage === 1
      prevButton.onclick = () => updateTable(currentPage - 1, searchTerm)
      pagination.appendChild(prevButton)

      // Page numbers
      for (let i = 1; i <= apiData.totalPages; i++) {
         const pageButton = document.createElement('button')
         pageButton.innerText = i
         pageButton.className = `px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 ${
            currentPage === i ? 'bg-gray-400' : ''
         } cursor-pointer`
         pageButton.onclick = () => updateTable(i, searchTerm)
         pagination.appendChild(pageButton)
      }

      // Next Button
      const nextButton = document.createElement('button')
      nextButton.innerText = 'Next'
      nextButton.className =
         'px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-[#1B98B0] hover:text-white disabled:opacity-50 cursor-pointer'
      nextButton.disabled = currentPage === apiData.totalPages
      nextButton.onclick = () => updateTable(currentPage + 1, searchTerm)
      pagination.appendChild(nextButton)
   }

   // Event listener for the search input
   const searchInput = document.getElementById('searchInput')
   searchInput.addEventListener('keyup', function () {
      updateTable(1, searchInput.value)
   })

   // Initialize the table
   updateTable(apiData.currentPage)
})
