document.addEventListener('DOMContentLoaded', function () {
   const apiData = {
      totalRecords: 50,
      recordsPerPage: 10,
      currentPage: 1,
      totalPages: Math.ceil(50 / 10),
      data: [...Array(50)].map((_, index) => ({
         billNo: `BILL${index + 1}`,
         transactionID: `TRANS${index + 1}`,
         dateTime: new Date().toLocaleString(),
         recipientName: `Recipient ${index + 1}`,
         billType: ['Ground rent', 'Document Search', 'Lease Renewal'][
            index % 3
         ], // Examples: Ground Rent, Document Search
         paymentSource: ['MoMo', 'Cash', 'Bank Draft'][index % 3], // Examples: payment on account, single bill payment
         paymentMode: [
            'payment on account',
            'single bill Payment',
            'Full Payment',
         ][index % 3], // Examples: Cash, MoMo
         paymentType: ['Full Payment', 'Partial Payment', 'Full Payment'][
            index % 3
         ], // Examples: Full, Partial
         payerName: `Payer ${index + 1}`,
         payerContact: `Contact ${index + 1}`,
         transactionChannel: ['Web', 'Mobile App', 'Self Service'][index % 3], // Examples: web, Mobile App, Self Service
         amount: parseFloat((Math.random() * 1000).toFixed(2)),
         receiptView: `<a href="../admin/view-receipt.php" class="text-blue-600 underline hover:text-blue-800">View Receipt</a>`,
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
      const tableBody = document.getElementById('transaction-table-body')
      tableBody.innerHTML = ''

      if (pageData.length === 0) {
         const row = tableBody.insertRow()
         const cell = row.insertCell()
         cell.setAttribute('colspan', '13')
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
            if (key === 'billNo') {
               cell.innerHTML = `<a href="../admin/bill-details.php?billId=${item[
                  key
               ].substring(
                  4
               )}" class="text-blue-600 underline hover:text-blue-800">${
                  item[key]
               }</a>`
            } else if (key === 'receiptView') {
               cell.innerHTML = item[key]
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
