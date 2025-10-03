document.addEventListener('DOMContentLoaded', function () {
   const apiData = {
      totalRecords: 50,
      recordsPerPage: 10,
      currentPage: 1,
      totalPages: Math.ceil(50 / 10),
      data: [...Array(50)].map((_, index) => ({
         billNo: `BILL${index + 1}`,
         billType: `Type${(index % 3) + 1}`,
         lesseeName: `Lessee ${index + 1}`,
         residentialAddress: `Address ${index + 1}`,
         billAmount: parseFloat((Math.random() * 1000).toFixed(2)),
         amountPaid: parseFloat((Math.random() * 1000).toFixed(2)),
         outstandingAmount: parseFloat((Math.random() * 1000).toFixed(2)),
         dateTime: new Date().toLocaleString(),
      })),
   }

   function fetchPageData(pageNumber, searchTerm = '') {
      let filteredData = apiData.data
      if (searchTerm) {
         filteredData = filteredData.filter((item) =>
            item.billNo.toLowerCase().includes(searchTerm.toLowerCase())
         )
      }

      const totalPages = Math.ceil(filteredData.length / apiData.recordsPerPage)
      apiData.totalPages = totalPages

      const start = (pageNumber - 1) * apiData.recordsPerPage
      const end = start + apiData.recordsPerPage
      return filteredData.slice(start, end)
   }

   function updateTable(pageNumber, searchTerm = '') {
      const pageData = fetchPageData(pageNumber, searchTerm)
      const tableBody = document.getElementById('onetime-table-body')
      tableBody.innerHTML = ''

      if (pageData.length === 0) {
         const row = tableBody.insertRow()
         const cell = row.insertCell()
         cell.setAttribute('colspan', '8')
         cell.className = 'text-center py-4'
         cell.textContent = 'No data matches your search'
         return
      }

      pageData.forEach((item) => {
         const row = tableBody.insertRow()
         Object.keys(item).forEach((key) => {
            const cell = row.insertCell()
            cell.className =
               'px-5 py-3 border-b border-gray-200 bg-white text-sm text-center'

            // Conditionally modify the 'billNo' field
            if (key === 'billNo') {
               cell.innerHTML = `<a href="../admin/bill-details.php" class="text-blue-600 underline hover:text-blue-800">${item[key]}</a>`
            } else {
               cell.textContent = item[key]
            }
         })
      })

      updatePagination(pageNumber, searchTerm)
   }

   function updatePagination(currentPage, searchTerm = '') {
      const pagination = document.getElementById('onetime-pagination')
      pagination.innerHTML = ''

      const prevButton = document.createElement('button')
      prevButton.innerText = 'Previous'
      prevButton.className =
         'px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer'
      prevButton.disabled = currentPage === 1
      prevButton.onclick = () => updateTable(currentPage - 1, searchTerm)
      pagination.appendChild(prevButton)

      for (let i = 1; i <= apiData.totalPages; i++) {
         const pageButton = document.createElement('button')
         pageButton.innerText = i.toString()
         pageButton.className = `px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 ${
            currentPage === i ? 'bg-gray-400' : ''
         } cursor-pointer`
         pageButton.onclick = () => updateTable(i, searchTerm)
         pagination.appendChild(pageButton)
      }

      const nextButton = document.createElement('button')
      nextButton.innerText = 'Next'
      nextButton.className =
         'px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 disabled:opacity-50 cursor-pointer'
      nextButton.disabled = currentPage === apiData.totalPages
      nextButton.onclick = () => updateTable(currentPage + 1, searchTerm)
      pagination.appendChild(nextButton)
   }

   // Event listener for the search input
   const searchInput = document.getElementById('onetime-searchInput')
   searchInput.addEventListener('input', () => {
      updateTable(1, searchInput.value.trim())
   })

   // Initialize the table with the first page of data
   updateTable(apiData.currentPage)
})
