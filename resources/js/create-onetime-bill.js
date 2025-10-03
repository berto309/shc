document.addEventListener('DOMContentLoaded', () => {
   function showStep(stepId) {
      // Hide all steps
      document.querySelectorAll('.form-step').forEach((step) => {
         step.classList.add('hidden') // Using Tailwind's 'hidden' class to hide
      })

      // Show the current step
      document.getElementById(stepId).classList.remove('hidden') // Show the current step

      // Update step indicators to reflect the current step
      document.querySelectorAll('.step').forEach((indicator) => {
         // Example: Remove 'text-blue-600', 'font-bold' classes for inactive steps
         indicator.classList.remove('text-blue-400', 'font-medium')
         // Add 'text-gray-500' to indicate inactive if it's not already part of the class list in your HTML
         indicator.classList.add('text-gray-500')
      })

      // Add 'text-blue-600', 'font-bold' to the current step indicator and remove 'text-gray-500'
      // Adjust these classes as needed to match your design
      document
         .getElementById(`step-indicator-${stepId.split('-')[1]}`)
         .classList.replace('text-gray-500', 'text-blue-600')
      document
         .getElementById(`step-indicator-${stepId.split('-')[1]}`)
         .classList.add('font-medium')
   }

   // Initially, show the first step
   showStep('step-searchClient')

   // Handle clicks on "Next" and "Previous" buttons
   document.querySelectorAll('.btn-next, .btn-prev').forEach((button) => {
      button.addEventListener('click', (e) => {
         e.preventDefault() // Prevent default form submission

         const currentStep = e.target.closest('.form-step')
         const nextStepId = e.target.dataset.next
         const previousStepId = e.target.dataset.previous

         // Check if moving to the next step is valid (all required fields are filled)
         if (nextStepId && areFieldsValid(currentStep)) {
            showStep(nextStepId)
         } else if (previousStepId) {
            showStep(previousStepId) // Show the previous step without validation
         }
      })
   })

   // Function to check if all required fields in the current step are filled
   function areFieldsValid(step) {
      const requiredInputs = step.querySelectorAll('[required]')
      for (let input of requiredInputs) {
         if (!input.value.trim()) {
            input.focus() // Focus the first empty required field
            return false // Indicate that some fields are not valid
         }
      }
      return true // All required fields are filled
   }
})

document
   .querySelector('.btn-next[data-next="step-confirmation"]')
   .addEventListener('click', function () {
      // Fetch all input values
      var accountNumber = document.getElementById('accountNumber').value
      var phoneNumber = document.getElementById('phoneNumber').value
      var billNumber = document.getElementById('billNumber').value
      var lesseeName = document.getElementById('lesseeName').value
      var contact = document.getElementById('contact').value
      var emailAddress = document.getElementById('email-address').value
      var otherNames = document.getElementById('other-names').value
      var ghanaPost = document.getElementById('ghanaPost').value
      var country = document.getElementById('countries').value
      var residentialAddress = document.getElementById(
         'residential-address'
      ).value
      var billType = document.getElementById('billType').value
      var subBillType = document.getElementById('subBillType').value
      var paymentAmount = document.querySelector('input[name="Payment"]').value

      // Prepare HTML content for the summary
      var summaryHtml = `
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Account Number: ${accountNumber}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Phone Number: ${phoneNumber}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Bill Number: ${billNumber}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Lessee Name: ${lesseeName}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Contact Number: ${contact}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Email Address: ${emailAddress}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Other Names: ${otherNames}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Ghana Post Address: ${ghanaPost}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Country: ${country}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Residential Address: ${residentialAddress}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Bill Type: ${billType}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Sub-Bill Type: ${subBillType}</p>
        <p class="mb-5 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">Payment Amount: $${paymentAmount}</p>
    `

      // Display summary in the confirmation step
      document.getElementById('summaryContent').innerHTML = summaryHtml
   })
