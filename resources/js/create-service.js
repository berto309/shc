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
   showStep('step-personal')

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
