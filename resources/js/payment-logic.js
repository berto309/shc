// Function to show the OTP input and change the button to "Finish Payment"
function showOTP() {
   document.getElementById('otp').style.display = 'block'
   document.getElementById('processPaymentBtn').style.display = 'none' // Hide "Process Payment" button
   document.getElementById('finishPaymentBtn').style.display = 'block' // Show "Finish Payment" button
}

document.addEventListener('DOMContentLoaded', function () {
   const paymentForm = document.getElementById('paymentForm')
   const paymentType = document.getElementById('paymentType')
   const paidBy = document.getElementById('paidBy')
   const finishPaymentBtn = document.getElementById('finishPaymentBtn')
   const paymentSource = document.getElementById('paymentSource')

   paymentSource.addEventListener('change', function () {
      const selectedPaymentSource = paymentSource.value
      if (selectedPaymentSource === 'MoMo') {
         document.getElementById('momoDetails').style.display = 'block'
      } else {
         document.getElementById('momoDetails').style.display = 'none'
      }
   })

   // Event listener for the payment type change
   paymentType.addEventListener('change', function () {
      const paymentTypeValue = paymentType.value
      document.getElementById('amountPaidContainer').style.display =
         paymentTypeValue === 'Partial Payment' ? 'block' : 'none'
   })

   // Event listener for the paid by change
   paidBy.addEventListener('change', function () {
      const paidByValue = paidBy.value
      const displayStyle = paidByValue === 'Others' ? 'block' : 'none'
      document.getElementById('payerContainer').style.display = displayStyle
   })

   // Function to handle form submission
   paymentForm.addEventListener('submit', function (event) {
      event.preventDefault() // Prevent the default form submission

      // Get the OTP value from the input field
      const otpValue = document.getElementById('otp').value

      // Here you would validate the OTP before finalizing the payment
      if (otpValue === 'correct OTP') {
         // Replace this with your actual OTP validation logic
         console.log('Finalizing payment...')
         alert('Payment has been processed successfully!')
         // Continue with the payment processing logic after successful OTP validation
      } else {
         console.log('Incorrect OTP, please try again.')
         alert('Incorrect OTP, please enter the correct one.')
         // Handle the case of incorrect OTP
      }
   })
})
