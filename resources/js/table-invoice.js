document.addEventListener('DOMContentLoaded', function () {
   // Define the simulated data structure based on the new table headers
   const apiData = {
      totalRecords: 50,
      recordsPerPage: 10,
      currentPage: 1,
      totalPages: 5,
      data: [...Array(50)].map((_, index) => {
         const baseAmount = Math.random() * 1000
         const paidAmount = Math.random() * baseAmount
         // Randomly choose between 'Ground Rent' and 'Lease Renewal'
         const billType = Math.random() < 0.5 ? 'G-Rent' : 'Renewal'
         const statuses = [
            'Pending',
            'Under Review',
            'In Progress',
            'Completed',
         ]
         const valuationStatus =
            statuses[Math.floor(Math.random() * statuses.length)]

         return {
            billNo: `BILL${index + 1}`,
            billType: billType,
            billAmount: baseAmount.toFixed(2),
            discount: (Math.random() * 100).toFixed(2),
            penalty: (Math.random() * 50).toFixed(2),
            paidAmount: paidAmount.toFixed(2),
            outstandingAmount: (baseAmount - paidAmount).toFixed(2),
            valuationStatus: valuationStatus,
            plotSize: `${(Math.random() * 10).toFixed(2)}`,
            noOfYears: Math.floor(Math.random() * 10) + 1,
            rateMultiplier: Math.floor(Math.random() * 10) + 1,
            billGeneratedDate: new Date().toLocaleString(),
            billDueDate: new Date(
               new Date().setMonth(new Date().getMonth() + 1)
            ).toLocaleString(),
         }
      }),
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

      let totalBillAmount = 0
      let totalDiscount = 0
      let totalPenalty = 0
      let totalPaidAmount = 0
      let totalOutstandingAmount = 0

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

               // Sum columns as we build the table rows
               if (key === 'billAmount')
                  totalBillAmount += parseFloat(item[key])
               if (key === 'discount') totalDiscount += parseFloat(item[key])
               if (key === 'penalty') totalPenalty += parseFloat(item[key])
               if (key === 'paidAmount')
                  totalPaidAmount += parseFloat(item[key])
               if (key === 'outstandingAmount')
                  totalOutstandingAmount += parseFloat(item[key])

               if (key === 'billNo') {
                  cell.innerHTML = `<a href="../admin/bill-details.php" class="text-blue-600 underline hover:text-blue-800">${item[key]}</a>`
               } else {
                  cell.textContent = item[key]
               }
            })
         })

         // Add a footer row for totals
         const footerRow = tableBody.insertRow()
         footerRow.className = 'bg-gray-100'
         // Add cells for each column header
         Object.keys(pageData[0]).forEach((key, index) => {
            const footerCell = footerRow.insertCell()
            footerCell.className =
               'pr-5 py-3 border-t border-gray-200 bg-gray-100 text-sm text-center font-semibold'

            // Insert the totals in the corresponding footer cells
            if (key === 'billNo') footerCell.textContent = 'TOTAL:'
            if (key === 'billAmount')
               footerCell.textContent = totalBillAmount.toFixed(2)
            if (key === 'discount')
               footerCell.textContent = totalDiscount.toFixed(2)
            if (key === 'penalty')
               footerCell.textContent = totalPenalty.toFixed(2)
            if (key === 'paidAmount')
               footerCell.textContent = totalPaidAmount.toFixed(2)
            if (key === 'outstandingAmount')
               footerCell.textContent = totalOutstandingAmount.toFixed(2)
            // Span the first cell across all preceding columns that don't have totals
            if (index === 0) footerCell.setAttribute('colspan', '1')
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
