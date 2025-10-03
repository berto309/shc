<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/billings/getBill.php'; // get bill 
$title = 'Bill Details - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <div class="flex justify-between items-center mb-6 mt-4">
                <a href="javascript:history.go(-1)" class="px-8 py-2 text-xs font-medium text-center inline-flex items-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    <svg class="w-3 h-3 text-white me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                    </svg>
                    <b>Return</b>

                </a>
                <ul class="list-outside ...">
                  <li style="color: #0080ff; transition: color 0.15s ease-in-out; display:flex; background-color: 0.15s ease-in-out; border-color: 0.15s ease-in-out; font-size: 1rem; padding: 0.5rem 1rem;">
                    <a href="../dashboards/admin_dashboard.php">Dashboard /</a>
                    <a href="#">Billing Dashboard</a> /
                    <span>Bill Details</a>
                  </li>
                </ul>
            </div>
            <hr></hr>
            <div class="flex justify-between items-center mt-2">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    <?= $billDetail['inv_no'] ?>
                </h2>
                <div class="flex items-center justify-between">
                    <a href="./billing-dashboard.php" 
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2  dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                        All bills
                    </a>
                    <button id="makePayment" type="button" x-data
                        @click="document.querySelector('.payment-statement').classList.remove('hidden')"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2  dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                        Generate Payment Statement
                    </button>
                </div>
            </div>
            <div class="pt-6">
                <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                    <ul class="flex overflow-x-auto text-nowrap -mb-px text-sm font-medium text-center"
                        id="default-styled-tab" data-tabs-toggle="#default-styled-tab-content"
                        data-tabs-active-classes="text-blue-600 hover:text-blue-600 dark:text-blue-500 dark:hover:text-blue-500 border-blue-600 dark:border-blue-500"
                        data-tabs-inactive-classes="dark:border-transparent text-gray-500 hover:text-gray-600 dark:text-gray-400 border-gray-100 hover:border-gray-300 dark:border-gray-700 dark:hover:text-gray-300"
                        role="tablist">
                        <li class="me-2" role="presentation">
                            <button class="inline-block p-4 border-b-2 rounded-t-lg" id="billDocument-styled-tab"
                                data-tabs-target="#styled-billDocument" type="button" role="tab"
                                aria-controls="billDocument" aria-selected="false">
                                Bill Document
                            </button>
                        </li>
                        <li class="me-2" role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="paymnt-styled-tab" data-tabs-target="#styled-payment" type="button"
                                role="tab" aria-controls="payment" aria-selected="false">
                                Single Bill Payment
                            </button>
                        </li>
                        <li class="me-2" role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="account-styled-tab" data-tabs-target="#styled-account" type="button"
                                role="tab" aria-controls="account" aria-selected="false">
                                Payment on Account
                            </button>
                        </li>
                        <li class="me-2" role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="history-styled-tab" data-tabs-target="#styled-history" type="button"
                                role="tab" aria-controls="history" aria-selected="false">
                                Payment History
                            </button>
                        </li>
                        <li role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="arrears-styled-tab" data-tabs-target="#styled-arrears" type="button"
                                role="tab" aria-controls="arrears" aria-selected="false">
                                Arrears History
                            </button>
                        </li>
                        <li role="presentation">
                            <button
                                class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                id="adjustment-styled-tab" data-tabs-target="#styled-adjustment" type="button"
                                role="tab" aria-controls="adjustment" aria-selected="false">
                                Adjustment
                            </button>
                        </li>
                    </ul>
                </div>
                <div id="default-styled-tab-content">
                    <div class="hidden rounded-lg bg-white pb-4 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-billDocument" role="tabpanel" aria-labelledby="billDocument-tab">
                        <!-- Invoice -->
                        <div>
                            <div class="w-full" x-data="{ 
                            openModal: false , 
                            viaEmail: true,
                            sendVia: '<?= EMAIL ?>',
                            countryCode: '',  
                            phoneNumber: '<?= $billDetail['phone'] ?>' , 
                            email: '<?= $billDetail['email'] ?>', 
                            errorMessage: '',
                            disableButton: false,
                              init() {
                                    this.iti = intlTelInput(this.$refs.phoneInput, {
                                        utilsScript: `./../../resources/js/utils.js`,
                                         initialCountry: 'gh',
                                         nationalMode: true,
                                       
                                    });

                                     this.$refs.phoneInput.addEventListener('countrychange', () => {
                                        this.validatePhoneNumber();

                                        const countryData = this.iti.getSelectedCountryData();
                                        this.countryCode  = countryData.iso2;
                            
                                    });
                                },
                                msgTypeSelected(e) {
                                  if(e.target.value === '<?= SMS ?>') {
                                            this.iti.setNumber(this.phoneNumber);
                                  }
                                },
                                validatePhoneNumber() {
                                        const countryData = this.iti.getSelectedCountryData();
                                        if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
                                        
                                            this.phoneNumber =  this.iti.getNumber()
                                        

                                            this.errorMessage = '';
                                        
                                        } else {
                                    
                                    
                                           let errorMaps = [
                                            'Invalid number',
                                            'Invalid country code',
                                            'Too short', 
                                            'Too long',
                                            'Invalid number'
                                        ];
                                        const errorCode = this.iti.getValidationError()
                                        this.phoneNumber = '';
                                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'
                                        
                                        }

                                               
                                        if (countryData && countryData.dialCode) {
                                        
                                            if(countryData.iso2 === 'gh') {
                                                const dialCode = countryData.dialCode;
                                                this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                                               
                                            }
                                          
                                        }
                                    }
                                        }">
                                <!-- Card -->
                                <div class="flex flex-col pt-8 px-12 bg-white dark:bg-neutral-800">
                                   
                                
                                    <!-- Grid -->
                                    <div class="flex items-center">
                                        <div>
                                            <img src="../../resources/images/shc.png-removebg-preview.png"
                                                class="w-60 h-30" alt="" />
                                        </div>

                                        <div class="flex-1 text-center leading-3 space-y-5">
                                            <h1 class="text-red-700 text-5xl font-bold tracking-wider">STATE HOUSING
                                                COMPANY LTD.</h1>
                                            <div>
                                                <p class="text-gray-800 text-xl font-semibold">Ring Road West, Adjacent
                                                    To Barclays Bank</p>
                                                <p class="text-gray-800 text-xl font-semibold">P.O. Box 2753, ACCRA Tel:
                                                    0302 221 422 / Fax: 221402 / 234749</p>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <p class="mt-4 text-lg text-gray-800 font-medium mx-auto">GROUND RENT DEMAND NOTE
                                    </p>
                                    <div class="text-center h-0.5 bg-gray-800"></div>
                                    <p class="text-gray-800 font-medium text-base mt-3">Please TAKE NOTE that ground
                                        rent in respect of the under-mentioned property for the year ending
                                        31-December-2019 become due on 01-January-2019.</p>

                                    <!-- bill details -->
                                    <div class="relative overflow-x-auto py-10">
                                    <table
                                            class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600">
                                            <thead class="text-sm bg-gray-50 font-semibold text-gray-900 uppercase">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        LESSEE
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        STREET NAME
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        FILE NO
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        PROPERTY NO
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        CLASS
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        LOCATION
                                                    </th>
                                                    <th rowspan="1" class="px-6 py-3 max-w-[10%]  text-center">
                                                        GROUND <br /> RENT <br /> PAYABLE
                                                        <br /> (GHS)
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tr class=" border-b text-gray-600 font-bold ">
                                                <td class="px-6 py-4 text-sm w-[15%]">
                                                    <span style="text-transform: uppercase;">
                                                        <?=$billDetail['client']?>
                                                    </span>
                                                </td>
                                                <th scope="row"
                                                    class="px-6 text-center py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm">
                                                    <span style="text-transform: uppercase;">
                                                        <?=$billDetail['file_no']?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-center">
                                                    <span style="text-transform: uppercase;">
                                                        <?=$billDetail['account_no']?>
                                                    </span>
                                                </td>
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                    <span style="text-transform: uppercase;">
                                                        <?=$billDetail['class']?>
                                                    </span>
                                                </th>
                                                <td class="px-6 py-4 text-sm">
                                                    <?=$billDetail['estate_address']?>
                                                </td>
                                            </tr>
                                            <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                <th scope="row"
                                                    class="px-6 text-center py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm">

                                                </td>
                                                <td class="px-6 py-4 text-sm text-center">

                                                </td>
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm border-none">

                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    Current Charge
                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    <?php roundOff($billDetail['bill_amount']);?>
                                                </td>
                                            </tr>
                                            <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                <th scope="row"
                                                    class="px-6 text-center py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm">

                                                </td>
                                                <td class="px-6 py-4 text-sm text-center">

                                                </td>
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm border-none">

                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    2006-2018
                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    <?php roundOff($billDetail['bill_amount']);?>
                                                </td>
                                            </tr>


                                            <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                <th scope="row"
                                                    class="px-6 text-center py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm">

                                                </td>
                                                <td class="px-6 py-4 text-sm text-center">

                                                </td>
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm border-none">

                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    Total Amount Due
                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    <?php roundOff($billDetail['bill_amount']);?>
                                                </td>
                                            </tr>
                                            <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                <th scope="row"
                                                    class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                    Lease Expiry Date:
                                                </th>
                                                <td class="px-6 py-4 text-sm">
                                                    <?php humanDate($billDetail['lease_expiry_date']);?>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-center">

                                                </td>
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                </th>
                                                <td class="px-6 py-4 text-sm border-none">

                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    Total Amount Due <br /> ( ) Credit Balance
                                                </td>
                                                <td class="px-6 py-4 text-sm">
                                                    <?php roundOff($billDetail['bill_amount']);?>
                                                </td>
                                            </tr>

                                        </table>
                                        <!-- bill details -->
                                    </div>
                                </div>
                                <!-- End Card -->
                                <!-- Buttons -->
                                <div class="mt-6 flex justify-end gap-x-3 mr-4">
                                

                                        <button @click="openModal = true" type="button" class="py-2 px-3 inline-flex justify-center items-center gap-2 rounded-lg border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-transparent focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm dark:bg-neutral-800 dark:hover:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-white dark:focus:ring-offset-gray-800">
                                            Send
                                        </button>
                                  
                                    <a class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none"
                                        href="print-bill-details.php?id=<?= $billDetail['inv_no'] ?>" target="_blank">
                                        <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <polyline points="6 9 6 2 18 2 18 9" />
                                            <path
                                                d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                            <rect width="12" height="8" x="6" y="14" />
                                        </svg>
                                        Print
                                    </a>
                                </div>
                                <!-- End Buttons -->


                                <!-- openModal create bill -->
                                             <!-- Create Bill Modal -->
            <div  @openModal.window="openModal = true"  x-on:keydown.esc.prevent="openModal = false" x-cloak>
 
 <!-- END Placeholder -->

 <!-- Modal Backdrop -->
 <div
   x-cloak
   x-show="openModal"
   x-transition:enter="transition ease-out duration-300"
   x-transition:enter-start="opacity-0"
   x-transition:enter-end="opacity-100"
   x-transition:leave="transition ease-in duration-200"
   x-transition:leave-start="opacity-100"
   x-transition:leave-end="opacity-0"
   x-bind:aria-hidden="!openModal"
   tabindex="-1"
   role="dialog"
   class="z-50 fixed inset-0 overflow-y-auto overflow-x-hidden bg-zinc-900/75 p-4 backdrop-blur-sm will-change-auto lg:p-8"
 x-cloak>
   <!-- Modal Dialog -->
   <div
     x-cloak
     x-show="openModal"
     x-on:click.away="openModal = false"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-90 -translate-y-full"
     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-125 translate-y-full"
     role="document"
     class="mx-auto flex w-full max-w-3xl flex-col overflow-hidden rounded-lg bg-white shadow-sm will-change-auto dark:bg-zinc-800 dark:text-zinc-100"
   >
     <div
       class="flex items-center justify-between bg-zinc-50 px-5 py-4 dark:bg-zinc-700/20"
     >
       <h3 class="text-lg font-bold">Send bill to client</h3>
       
       <div class="-my-4">
         <button
           x-on:click="openModal = false"
           type="button"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold leading-5 text-zinc-800 hover:border-zinc-300 hover:text-zinc-900 hover:shadow-sm focus:ring-zinc-300/25 active:border-zinc-200 active:shadow-none dark:border-zinc-700 dark:bg-transparent dark:text-zinc-300 dark:hover:border-zinc-600 dark:hover:text-zinc-200 dark:focus:ring-zinc-600/50 dark:active:border-zinc-700"
         >
           <svg
             class="hi-solid hi-x -mx-1 inline-block size-4"
             fill="currentColor"
             viewBox="0 0 20 20"
             xmlns="http://www.w3.org/2000/svg"
           >
             <path
               fill-rule="evenodd"
               d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
               clip-rule="evenodd"
             ></path>
           </svg>
         </button>
       </div>
     </div>
     <form class="space-y-4" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"  method="post" action="../../includes/sys-admin/billings/sendBillToEstateOwnerViaEmailOrSMS.php">
       <div class="grow p-5">
           <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
           <input type="hidden" name="name" value="<?= $billDetail['client'] ?>"/>
            <input type="hidden" name="billId" value="<?= $billDetail['inv_no'] ?>" />
            <input type="hidden" name="account_no" value="<?= $billDetail['account_no'] ?>" />
            <input type="hidden" name="amount" value="<?= $billDetail['bill_amount'] ?>" />
            <div class="max-sm:col-span-2 md:col-span-1">
                   <label for="notify"
                       class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select Message Type</label>
                       <select id="notify_via" @change="msgTypeSelected" 
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                               name="notify_via" x-model="sendVia" required>
                               <option value="">Select</option>
                               <option value="<?= EMAIL ?>"><?= EMAIL ?></option>
                               <option value="<?= SMS ?>"><?= SMS ?></option>
                       </select>
               </div>

               <div x-show="sendVia !== '<?= EMAIL ?>'" class="max-sm:col-span-2 md:col-span-1">
               <label for="payerContact"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Phone Number 
                <span class="text-red-500">*</span></label>
                    <input type="tel" x-ref="phoneInput" id="payerContact" @input="validatePhoneNumber" :required="sendVia !== '<?= EMAIL ?>'"
            class="bg-gray-50 border w-full border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
             autocomplete="off">
            <input type="hidden" name="payer_contact" x-model="phoneNumber" />
            <input type="hidden" name="country_code" x-model="countryCode" />
            <p class='text-sm text-red-600 font-medium mt-1' x-text="errorMessage"></p>
               </div>

               <div x-show="sendVia === '<?= EMAIL ?>'" class="max-sm:col-span-2 md:col-span-1">
               <label for="mail"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email
                <span class="text-red-500">*</span></label>
                    <input type="email" x-model="email" name="email" id="mail" placeholder="Enter email" :required="sendVia === '<?= EMAIL ?>'"
            class="bg-gray-50 border w-full border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
             autocomplete="off">
               </div>
             
       </div>
     <div
       class="flex items-center justify-end gap-1.5 border-t border-zinc-100 px-5 py-4 dark:border-zinc-700/50"
     >
       <button
         x-on:click="openModal = false"
         type="button"
         class="inline-flex items-center justify-center bg-gray-400 hover:bg-gray-500 gap-2 rounded-lg border b border-zinc-200 px-3 py-2 text-sm font-semibold leading-5 text-white hover:border-zinc-300  hover:shadow-sm focus:ring-zinc-300/25 active:border-zinc-200 active:shadow-none dark:border-zinc-700 dark:bg-transparent dark:text-zinc-300 dark:hover:border-zinc-600 dark:hover:text-zinc-200 dark:focus:ring-zinc-600/50 dark:active:border-zinc-700"
       >
         Close
         
       </button>
       <button
         x-show="!disableButton"
         type="submit"
         :disabled="errorMessage.length > 0"
         :class="{ 'opacity-50': errorMessage.length > 0 }"
         class="inline-flex items-center justify-center gap-2 rounded-lg border bg-blue-700 hover:bg-blue-800 border-zinc-800 px-3 py-2 text-sm font-medium leading-5 text-white hover:border-blue-300  focus:outline-none focus:ring-2 focus:ring-zinc-500/50 active:border-zinc-700 active:bg-zinc-700 dark:border-zinc-700/50 dark:bg-zinc-700/50 dark:ring-zinc-700/50 dark:hover:border-zinc-700 dark:hover:bg-zinc-700/75 dark:active:border-zinc-700/50 dark:active:bg-zinc-700/50"
       >
         Send Bill
       </button>
       <button x-show="disableButton"
         class="inline-flex opacity-50 items-center justify-center gap-2 rounded-lg border bg-blue-700 hover:bg-blue-800 border-zinc-800 px-3 py-2 text-sm font-medium leading-5 text-white hover:border-blue-300  focus:outline-none focus:ring-2 focus:ring-zinc-500/50 active:border-zinc-700 active:bg-zinc-700 dark:border-zinc-700/50 dark:bg-zinc-700/50 dark:ring-zinc-700/50 dark:hover:border-zinc-700 dark:hover:bg-zinc-700/75 dark:active:border-zinc-700/50 dark:active:bg-zinc-700/50"
       >
         Processing...
       </button>
       
     </div>
     </form>
   </div>
   
   <!-- END Modal Dialog -->
 </div>
 <!-- END Modal Backdrop -->
</div>
   
                            </div>
                        </div>
                        <!-- End Invoice -->
                    </div>

                    <div class="hidden border-2 border-dashed p-4 rounded-lg "
                        id="styled-payment" role="tabpanel" aria-labelledby="payment-tab">
                        <div class="relative" x-data="{
                                errors: {},
                                message: '',
                                isOtpLoading: false,
                                amountPaidInput: null,
                                otpSent: false,
                                paymentSourceInput: false,
                                paidByInput: false,
                                paymentSourceInputCheque: false,
                                paymentSourceInputMomo: false,
                                phoneNumber: '',
                                countryCode: '',
                                responseMessage: '',
                                errorMessage: '',
                                otpSuccessMsg: '',
                                otpErrorMsg: '',
                                form: {
                                    estate_owner_id: <?= $billDetail['estate_owner_id'] ?>,
                                    payer_contact: '<?= $billDetail['phone'] ?>',
                                    paid_by_contact: '',
                                    paid_by:'',
                                    payment_source: '',
                                    payment_type: '',
                                    paid_amount: null,
                                    account_no: '<?=$billDetail['account_no']?>'
                                },
                                iti: null,
                                 init() {
                                    this.iti = intlTelInput(this.$refs.phoneInput, {
                                        utilsScript: `./../../resources/js/utils.js`,
                                         initialCountry: 'gh',
                                         nationalMode: true,
                                       
                                    });

                                     this.$refs.phoneInput.addEventListener('countrychange', () => {
                                        this.validatePhoneNumber();

                                        const countryData = this.iti.getSelectedCountryData();
                                        this.countryCode  = countryData.iso2;
                            
                                    });
                                },
                                validatePhoneNumber() {
                                        const countryData = this.iti.getSelectedCountryData();
                                        if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
                                        
                                            this.phoneNumber =  this.iti.getNumber()
                                        

                                            this.errorMessage = '';
                                        
                                        } else {
                                    
                                    
                                           let errorMaps = [
                                            'Invalid number',
                                            'Invalid country code',
                                            'Too short', 
                                            'Too long',
                                            'Invalid number'
                                        ];
                                        const errorCode = this.iti.getValidationError()
                                        this.phoneNumber = '';
                                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'
                                        
                                        }

                                               
                                        if (countryData && countryData.dialCode) {
                                        
                                            if(countryData.iso2 === 'gh') {
                                                const dialCode = countryData.dialCode;
                                                this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                                                this.form.payer_contact = this.phoneNumber
                                            }
                                          
                                        }
                                },
                                hasError(field) {
                            
                                    if (this.errors[field] && this.errors[field].length > 0) {
                            
                                        return this.errors[field][0]
                                    } else {
                                        return ''
                                    }
                            
                            
                                },
                                paymentTypeSelected(e) {
                            
                                    const amountPaid = document.querySelector('#amountPaidContainer')
                                    
                                    this.form.payment_type = e.target.value
                            
                                    if (e.target.value === 'Full Payment') {
                                      
                                        this.amountPaidInput = this.form.paid_amount = <?= $billDetail['outstanding_amount'] ?>
                                        
                                        
                                    } else {
                            
                                        this.amountPaidInput = null
                                    }
                            
                            
                                },
                                 paymentSourceSelected(e) {
                                 
                                    this.form.payment_source = e.target.value
                                    
                                    if (e.target.value === 'Momo') {
                            
                                        this.paymentSourceInputMomo = true
                                        this.paymentSourceInputCheque = false
                                        
                                    }else if (e.target.value === 'Cheque') {
                            
                                        this.paymentSourceInputCheque = true
                                        this.paymentSourceInputMomo = false
                                    
                                    } else if (e.target.value === 'Cash') {
                                        this.paymentSourceInputCheque = false
                                        this.paymentSourceInputMomo = false
                                    }
                            
                                },
                                paymentSourceMomoSelected(e) {
                            
                                     if (e.target.value === 'Momo') {
                            
                                        this.paymentSourceInputMomo = true
                                    } else {
                            
                                        this.paymentSourceInputMomo = false
                                    }
                            
                            
                                },
                                paymentSourceChequeSelected(e) {
                            
                                     if (e.target.value === 'Cheque') {
                            
                                        this.paymentSourceInputCheque = true
                                    } else {
                            
                                        this.paymentSourceInputCheque = false
                                    }
                            
                            
                                },
                                paidBySelected(e) {
                            
                                    this.form.paid_by = e.target.value

                                    if (e.target.value === 'Others') {
                            
                                        this.paidByInput = true
                                        
                                    } else {
                            
                                        this.paidByInput = false

                                    }
                            
                            
                                },
                                validatePaymentAmount(e){
                                
                                  this.form.paid_amount = e.target.value
                                  
                                  if(e.target.value > <?= $billDetail['outstanding_amount'] ?>) {
                                    this.message  = 'Amount can not be greater outstanding amount'
                                  } else {
                                    this.message = ''
                                  }
                                },

                                async sendOTP() {
                                    if(this.form.paid_by === ''){
                                            alert('Select Paid By to choose who to receive OTP')
                                            return;
                                    }
                                    if(this.form.paid_by == 'Self' && this.form.payer_contact === ''){
                                            alert('Enter estate owner phone')
                                            return;
                                    }

                                    if(this.form.paid_by === 'Others' && this.form.paid_by_contact === ''){
                                            alert('Enter phone number of person paying for estate owner ')
                                            return;
                                    }

                                    this.isOtpLoading = true
                                    this.message = ''
                                    this.otpSuccessMsg = ''
                                    this.otpErrorMsg = ''
                                
                                    await fetch('../../includes/sys-admin/billings/payments/sendPaymentOTP.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify(this.form)
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                
                                        if(data.success) {
                                            
                                            this.otpSuccessMsg = data.message
                                            this.otpErrorMsg = ''
                                            this.otpSent = true
                                            setTimeout(() => this.otpSuccessMsg = '', 500)


                                        } else {
                                            this.otpSuccessMsg = ''
                                            this.otpErrorMsg = data.error
                                             setTimeout(() => this.otpSuccessMsg = '', 500)

                                            
                                        }
                                    })
                                    .catch(error => {
                                        console.log(error)
                                        console.error('Error:' , error)
                                    })
                                    .finally(() => this.isOtpLoading = false);
                            }
                             
                            }"
                               >

                               
                                <form method="post" action="../../includes/sys-admin/billings/payments/makeSingleBillPayment.php?id=<?= $billDetail['id'] ?>&estate_owner_id=<?= $billDetail['estate_owner_id'] ?>">
                                    <div class="col-span-6 mb-4" style="display: none;">
                                            <label for="billAmt"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill ID
                                                <span class="text-red-500">*</span></label>
                                            <input type="number" name="billId" id="billId" value="<?= $billDetail['id'];?>" />
                                            <input type="text" name="billInvNo" id="billInvNo" value="<?= $billDetail['inv_no'];?>" />
                                            
                                        </div>
                                        <div class="col-span-6 mb-4" style="display: none;">
                                            <label for="billAmt"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Estate Owner ID
                                                <span class="text-red-500">*</span></label>
                                            <input type="number" name="estOwnerId" id="estOwnerId" value="<?= $billDetail['estate_owner_id'];?>" />
                                        </div>    
                                    <section class="grid md:grid-cols-6 gap-5 pt-5">
                                        <div class=" max-sm:col-span-6 md:col-span-6  border rounded-lg mt-6 hidden">
                                            <div class="w-full p-4 border-b">
                                                <h3 class="text-lg font-medium text-gray-800"><?= $billDetail['inv_no'] ?></h3>

                                            </div>

                                            <div class="flex md:flex-row flex-col justify-between md:gap-2 ">

                                                <div class="w-full p-5 flex md:flex-row flex-col">
                                                <div class="w-full space-y-4">
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Client</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium"><?= $billDetail['client'] ?></span>

                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Phone</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium"><?= $billDetail['phone'] ?></span>

                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Estate
                                                                Account No</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium"><?= $billDetail['account_no'] ?></span>
                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Bill
                                                                Amount</span>
                                                            <span class="text-gray-800 text-base font-medium">
                                                                GHs <?php roundOff($billDetail['bill_amount']);?>
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Outstanding
                                                                Amount</span>
                                                            <span class="text-gray-800 text-base font-medium">
                                                                GHs <?php
                                                                    roundOff($billDetail['outstanding_amount']);
                                                                ?> 
                                                            </span>
                                                        </div>



                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                    <label for="payerName"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Invoice No </label>
                                                    <input type="text" 
                                                        value="<?= $billDetail['inv_no'] ?>"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    readonly />
                                                </div>
                                                                             

                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                    <label for="payerName"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Invoice Amount </label>
                                                    <input type="number" 
                                                        value="<?= $billDetail['bill_amount'] ?>"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    readonly />
                                                </div>
                                        <?php if($billDetail['outstanding_amount'] > 0): ?>
                                            <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                    <label for="payerName"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Outstanding Amount </label>
                                                    <input type="number" 
                                                        value="<?= $billDetail['outstanding_amount'] ?>"
                                                        style="background-color: #ea4335; color:white;"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    readonly />
                                                </div>
                                        <?php else: ?>
                                            <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                    <label for="payerName"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Outstanding Amount </label>
                                                    <input type="number" 
                                                        value="0.00"
                                                        style="background-color: #3ec476; color:white;"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    readonly />
                                                </div>
                                        <?php endif ?>
                                                                             
                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                            <label for="paymentType"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                Type
                                                <span class="text-red-500">*</span></label>
                                            <select id="paymentType" name="payment_type" @change="paymentTypeSelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full focus:ring-blue-500 focus:border-blue-500 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select Payment Type</option>
                                                <option value="Part Payment">
                                                    Part Payment
                                                </option>
                                                <option value="Full Payment">
                                                    Full Payment
                                                </option>
                                                <option value="Further Payment">
                                                    Further Payment
                                                </option>
                                                <option value="Partial Payment">
                                                    Final Payment
                                                </option>
                                            </select>
                                        </div>
                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                            <label for="billAmt"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Amount (GHS)
                                                <span class="text-red-500">*</span></label>
                                            <input type="number" name="amount" x-model="amountPaidInput" @input="validatePaymentAmount" id="billAmt" min="1"
                                                placeholder="Enter Amount"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required />
                                                <p class='text-sm text-red-600 font-medium mt-1' x-text="message"></p>
                                        </div>
                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                            <label for="paymentSource"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                Source
                                                <span class="text-red-500">*</span></label>
                                            <select id="paymentSource" name="payment_source" @change="paymentSourceSelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select Payment Source</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Momo">MoMo</option>
                                                <option value="Bank Direct">Bank Direct</option>
                                                <option value="GhanaPay">GhanaPay/Ghana QR</option>
                                                <option value="Visa">Visa</option>
                                                <option value="Bank Draft">Bank Draft</option>
                                            </select>
                                        </div>
                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6" x-show="paymentSourceInputCheque">
                                            <label for="cheqNo"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Cheque Number
                                                <span class="text-red-500">*</span></label>
                                            <input type="text" name="cheque_no" id="cheqNo"
                                                placeholder="Enter cheque no"  autocomplete="off"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                :required="paymentSourceInputCheque" />
                                        </div>
                                       
                                            <div x-show="paymentSourceInputMomo" class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                <label for="mobileOperator"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                    Operator
                                                    <span class="text-red-500">*</span></label>
                                                <select id="mobileOperator" name="mobile_operator"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    :required="paymentSourceInputMomo">
                                                    <option value="">Select Mobile Operator</option>
                                                    <option value="MTN">MTN</option>
                                                    <option value="Telecel">Telecel</option>
                                                    <option value="AirtelTigo">AirtelTigo</option>
                                                </select>
                                            </div>
                                            <div x-show="paymentSourceInputMomo" class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                <label for="mobileMoneyNumber"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                    Money Number
                                                    <span class="text-red-500">*</span></label>
                                                <input type="text" id="mobileMoneyNumber" name="mobile_no"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    placeholder="Enter mobile money number" :required="paymentSourceInputMomo" />
                                            </div>
                                       


                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6">
                                            <label for="paidBy"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Paid
                                                By
                                                <span class="text-red-500">*</span></label>
                                            <select id="paidBy" name="paid_by" @change="paidBySelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select</option>
                                                <option value="Self">
                                                    Self (owner of property)
                                                </option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>

                                        <div class="mb-4 md:col-span-2 max-sm:col-span-6" x-show="paidByInput">
                                            <label for="payerContact"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                Phone Number of Payer
                                                <span class="text-red-500">*</span></label>
                                                <input type="tel" x-ref="phoneInput" id="payerContact" @input="validatePhoneNumber"
                                        class="bg-gray-50 border w-full border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        :required="paidByInput" autocomplete="off" value="<?= old('payer_contact') ?>">
                                        <input type="hidden" name="payer_contact" x-model="phoneNumber" />
                                        <input type="hidden" name="country_code" x-model="countryCode" />
                                        <p class='text-sm text-red-600 font-medium mt-1' x-text="errorMessage"></p>
                                                </div>
                                                <div class="mb-4 md:col-span-2 max-sm:col-span-6" x-show="paidByInput">
                                                    <label for="payerName"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                        Name of Payer <span class="text-red-500">*</span></label></label>
                                                    <input type="text" name="payer_name" x-model="form.payer_name" id="payerName" autocomplete="off"
                                                        placeholder="enter name of payer"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                        :required="paidByInput" />
                                                </div>

                                                <div class="mb-4 md:col-span-2 max-sm:col-span-6" x-show="otpSent">
                                                    <label for="otp"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">OTP Code
                                                        <span class="text-red-500">*</span></label>
                                                    <input type="number" name="code"  id="otp" max="999999"
                                                        placeholder="Enter OTP code" autocomplete="off"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                        required />
                                                        <div class="flex items-center mt-2 justify-end gap-3">
                                                        <button x-show="!otpSent" @click.prevent="sendOTP" type="button"
                                                        class="text-sm font-medium text-shc hover:underline dark:text-blue-500">Send
                                                        OTP</button>
                                                        <button x-show="otpSent" @click.prevent="sendOTP" type="button"
                                                        class="text-sm font-medium text-shc hover:underline dark:text-blue-500">Resend
                                                        OTP</button>
                                                        </div> 
                                                        <p class='text-sm text-green-600 font-medium mt-1' x-text="otpSuccessMsg"></p>
                                                        <p class='text-sm text-red-600 font-medium mt-1' x-text="otpErrorMsg"></p> 
                                                    </div>
                                            </section>
                                            <div class="flex justify-end pt-2 mt-4">
                                                <div x-show="isOtpLoading">
                                                    <p class='text-sm text-blue-600 font-medium mr-1'>Sending OTP...</p>
                                                </div>   
                                                <button type="button" :disabled="isOtpLoading" @click.prevent="sendOTP" x-show="!otpSent"
                                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                                    Process Payment
                                                </button>
                                                <button type="submit" x-show="otpSent"  :disabled="message.length > 0 || errorMessage.length > 0 || otpErrorMsg.length > 0"
                                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                                    Finish Payment
                                                </button>
                                            </div>
                                </form>
                          
                        </div>
                        
                    </div>

                    <div class="hidden border-2 border-dashed p-4 rounded-lg  dark:bg-gray-800"
                        id="styled-account" role="tabpanel" aria-labelledby="account-tab">
                        <div class="relative" x-data="{
                                breakdownSummary: [], 
                                amount: null,
                                estate_id: null, 
                                payment_source: null,    
                                errors: {},
                                message: '',
                                otpSent: false,
                                errorMessage: '',
                                totalOutStand: 0.00,
                                noBills: false,
                                isLoading: false,
                                isOtpLoading: false,
                                otpSuccessMsg: '',
                                otpErrorMsg: '',
                                form: {
                                    estate_owner_id: '',
                                    payer_contact: '',
                                    paid_by_contact: '',
                                    paid_by:'',
                                    account: true,
                                    payment_source: '',
                                    payment_type: '',
                                    account_no: '',
                                    paid_amount: null
                                },
                                amountPaidInput: false,
                                paymentSourceInput: false,
                                paidByInput: false,
                                paymentSourceInputCheque: false,
                                paymentSourceInputMomo: false,
                                estates: [],
                                billTypes: [],
                                client_id: null,
                                estate_id: null,
                                bill_type: null,
                                phoneNumber: '',
                                countryCode: '',
                                responseMessage: '',
                                errorMsg: '',
                                iti: null,
                                billingSummary: {
                                    client: null,
                                    estate_name: null,
                                    bill_type: null,
                                    prop_class_rate: null,
                                    rate_multiplier: null,
                                    prop_class: null,
                                    plot_size: null,
                                    num_of_years: null,
                                    bill_total: null
                                },
                                init() {

                         this.iti = intlTelInput(this.$refs.phoneInput, {
                                        utilsScript: `./../../resources/js/utils.js`,
                                         initialCountry: 'gh',
                                         nationalMode: true,
                                       
                                    });

                                     this.$refs.phoneInput.addEventListener('countrychange', () => {
                                        this.validatePhoneNumber();

                                        const countryData = this.iti.getSelectedCountryData();
                                        this.countryCode  = countryData.iso2;
                            
                                    });


                        const self = this;
                        const userSelect = new Choices('#user-select', {
                            removeItemButton: true,
                            searchResultLimit: 10,
                            renderChoiceLimit: 10,
                            duplicateItemsAllowed: false,
                            noResultsText: 'No results found',
                            noChoicesText: 'No choices to choose from',
                            itemSelectText: 'Select',
                            searchPlaceholderValue: 'Search for estate owner',
                            placeholder: true,
                            placeholderValue: 'Select', 
                            shouldSort: false,
                            searchFloor: 1,
                            allowHTML: true
                        });

                                
                        const estateSelect = new Choices('#estate-select', {
                            removeItemButton: true,
                            searchResultLimit: 10,
                            renderChoiceLimit: 10,
                            duplicateItemsAllowed: false,
                            noResultsText: 'No results found',
                            noChoicesText: 'No choices to choose from',
                            itemSelectText: 'Select',
                            searchPlaceholderValue: 'Search for account no',
                            placeholder: true,
                            placeholderValue: 'Select', 
                            shouldSort: false,
                            searchFloor: 1,
                            allowHTML: true
                        });

                       
                        // Load the first 10 users when the page loads
                        fetch('../../includes/sys-admin/estate/api/getEstateOwnersLimitApi.php')
                            .then(response => response.json())
                            .then(data => {
                    
                                data.forEach(user => {
                                    userSelect.setChoices([{ value: user.id, label: user.text }], 'value', 'label', false);
                                });
                            })
                            .catch(error => {
                                console.log(error)
                            });

                       

                                // Search function to fetch users
                                const searchUsers = (query) => {
                                    fetch(`../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            userSelect.clearChoices();
                                            userSelect.setChoices(data, 'id', 'text', true);
                                        });
                                };

                                // Debounce function to throttle search requests
                                const debounce = (func, delay) => {
                                    let debounceTimer;
                                    return function() {
                                        const context = this;
                                        const args = arguments;
                                        clearTimeout(debounceTimer);
                                        debounceTimer = setTimeout(() => func.apply(context, args), delay);
                                    }
                                };

                                // Add event listener for searching users with debouncing
                                userSelect.passedElement.element.addEventListener('search', debounce(function(event) {
                                    if (event.detail.value.length >= 1) {
                                        searchUsers(event.detail.value);
                                    }
                                }, 500)); 

                                // Add event listener to get selected user
                                userSelect.passedElement.element.addEventListener('change', function(event) {
                                        const id = userSelect.getValue(true)
                                        self.form.estate_owner_id = id
                                        estateSelect.clearStore()
                                
                                    fetch(`../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`)
                                        .then(response => response.json())
                                        .then(data => {
                                    
                                        this.client_id = data.id
                                        this.form.estate_owner_id = data.id
                                           fetch(`../../includes/sys-admin/estate/api/getClientEstatesApi.php?id=${id}`)
                                                .then(response => response.json())
                                                .then(data => {


                                                    
                                                    this.estate_id = id

                                                    estateSelect.clearStore()

                                                    data.forEach(est => {
                                                estateSelect.setChoices([{ value: est.id, label: `${est.account_no}` }], 'value', 'label', false);
                                            });

                                                })
                                                .catch(error => {
                                                    console.log(error)
                                                });
                                    
                                        })
                                        .catch(error => {
                                            console.log(error)
                                        });
                                }); 

                                // Add event listener to get the selected bill type 
                                estateSelect.passedElement.element.addEventListener('change', function(event) {
                                        const obj = estateSelect.getValue()
                                        
                                        self.form.account_no = obj.label
                                        
                                        const id = estateSelect.getValue(true)
                                        
                                        self.estate_id = id
                                        
                                        self.estateSelected(id) 


                                }); 

                                },
                                
                                 validatePaymentAmount(e){
                                
                                  this.form.paid_amount = e.target.value
                                  
                                },

                                
                                async sendOTP() {
                                    if(this.form.paid_by === ''){
                                            alert('Select Paid By to choose who to receive OTP')
                                            return;
                                    }

                                    if(this.form.paid_by === 'Others' && this.form.paid_by_contact === ''){
                                            alert('Enter phone number of person paying for estate owner ')
                                            return;
                                    }

                                    this.isOtpLoading = true
                                    this.message = ''
                                    this.otpSuccessMsg = ''
                                    this.otpErrorMsg = ''
                                    
                                    await fetch('../../includes/sys-admin/billings/payments/sendPaymentOTP.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify(this.form)
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                
                                        if(data.success) {
                                            this.otpSent = true
                                            this.otpSuccessMsg = data.message
                                            this.otpErrorMsg = ''
                                            setTimeout(() => this.otpSuccessMsg = '', 500)


                                        } else {
                                            this.otpSuccessMsg = ''
                                            this.otpErrorMsg = data.error
                                             setTimeout(() => this.otpSuccessMsg = '', 500)

                                            
                                        }
                                    })
                                    .catch(error => {
                                        console.log(error)
                                        console.error('Error:' , error)
                                    })
                                    .finally(() => this.isOtpLoading = false);
                            },
                                 validatePhoneNumber() {
                                        const countryData = this.iti.getSelectedCountryData();
                                        if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
                                        
                                            this.phoneNumber =  this.iti.getNumber()


                                            this.errorMsg = '';
                                        
                                        } else {
                                    
                                    
                                           let errorMaps = [
                                            'Invalid number',
                                            'Invalid country code',
                                            'Too short', 
                                            'Too long',
                                            'Invalid number'
                                        ];
                                        const errorCode = this.iti.getValidationError()
                                        this.phoneNumber = '';
                                        this.errorMsg = errorMaps[errorCode] || 'Invalid number'
                                        
                                        }

                                               
                                        if (countryData && countryData.dialCode) {
                                        
                                            if(countryData.iso2 === 'gh') {
                                                const dialCode = countryData.dialCode;
                                                this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                                               
                                            }
                                          
                                        }
                                },
                                async estateSelected(id) {
                                       
                                        await fetch(`../../includes/sys-admin/billings/payments/getTotalOutstandingAmountForAccount.php?estate_id=${id}`)
                                        .then(response => response.json())
                                        .then(data => {
                                
                                           if(data.success) {
                                           
                                             this.totalOutStand = data.data 
                                         
                                           } 
                                            
                                        })
                                        .catch(error => {
                                            
                                            console.log(error)
                                        })
                                },
                                hasError(field) {
                            
                                    if (this.errors[field] && this.errors[field].length > 0) {
                            
                                        return this.errors[field][0]
                                    } else {
                                        return ''
                                    }
                            
                            
                                },
                                showBreakdownButton(){
                                  return (this.amount !==  null && this.estate_id != null && this.payment_source != null)
                                },
                                async getPaymentBreakdown() {
                                        if(!this.showBreakdownButton()) {
                                          alert('Estate Account Number, Amount and payment source is required.')
                                          return;
                                        }

                                        this.isLoading = false
                                        await fetch(`../../includes/sys-admin/billings/payments/getPaymentOnAccountSummary.php?estate_id=${this.estate_id}&amount=${this.amount}&payment_source=this.payment_source`)
                                        .then(response => response.json())
                                        .then(data => {
                                
                                           if(data.success) {

                                           
                                           this.breakdownSummary = data.data                                                                                                               
                                           this.message = data.message
                                           this.errorMessage = ''
                                           


                                           } else {
                                             this.breakdownSummary = []
                                             this.errorMessage = data.error
                                             this.message = ''
                                             
                                           }

                                            
                                        })
                                        .catch(error => {
                                            this.breakdownSummary = []
                                            this.message = ''
                                            this.error = ''
                                            
                                            console.log(error)
                                        })
                                        .finally(() => this.isLoading = false);  
                                },
                                paymentTypeSelected(e) {
                            
                                    const amountPaid = document.querySelector('#amountPaidContainer')
                                    
                                    this.form.payment_type = e.target.value
                            
                                    if (e.target.value === 'Partial Payment' || e.target.value === 'Final Payment') {
                            
                                        this.amountPaidInput = true
                                    } else {
                            
                                        this.amountPaidInput = false
                                    }
                            
                            
                                },
                                 paymentSourceSelected(e) {
                                    
                                     this.form.payment_source = e.target.value
                                     
                                    if (e.target.value === 'Momo') {
                            
                                        this.paymentSourceInputMomo = true
                                        this.paymentSourceInputCheque = false
                                       
                                        
                                    }else if (e.target.value === 'Cheque') {
                            
                                        this.paymentSourceInputCheque = true
                                        this.paymentSourceInputMomo = false
                                    
                                    } else if (e.target.value === 'Cash') {
                                        this.paymentSourceInputCheque = false
                                        this.paymentSourceInputMomo = false
                                    }
                            
                                },
                                paymentSourceMomoSelected(e) {
                            
                                     if (e.target.value === 'Momo') {
                            
                                        this.paymentSourceInputMomo = true
                                    } else {
                            
                                        this.paymentSourceInputMomo = false
                                    }
                            
                            
                                },
                                paymentSourceChequeSelected(e) {
                            
                                     if (e.target.value === 'Cheque') {
                            
                                        this.paymentSourceInputCheque = true
                                    } else {
                            
                                        this.paymentSourceInputCheque = false
                                    }
                            
                            
                                },
                                paidBySelected(e) {
                            
                            
                                    if (e.target.value === 'Others') {
                            
                                        this.paidByInput = true
                                    } else {
                            
                                        this.paidByInput = false
                                    }
                            
                            
                                }, 
                                userSelected() {

                                },
                                
                                getClientEstates(id) {
                    
                                    fetch(`../../includes/sys-admin/estate/api/getClientEstatesApi.php?id=${id}`)
                                    .then(response => response.json())
                                    .then(data => {


                                        console.log(data)
                                        this.estate_id = id
                                      

                                          data.forEach(est => {
                                    estateSelect.setChoices([{ value: est.id, label: est.account_no }], 'value', 'label', false);
                                });

                                    })
                                    .catch(error => {
                                        console.log(error)
                                    });
                                    
                                }
                             
                            }"
                            @item.window="getClientEstates($event.detail)">
                            <?php if($billDetail['outstanding_amount'] > 0): ?>
                                <form method="post" action="../../includes/sys-admin/billings/payments/makePaymentOnAccount.php">
                                <div class="hidden"><input type="text" name="billInvNo" id="billInvNo" value="<?= $billDetail['inv_no'];?>" /></div>
                                   <section class="grid md:grid-cols-6 gap-5 pt-5">
                                           <div class=" max-sm:col-span-6 md:col-span-6  border rounded-lg mt-6 hidden">
                                               <div class="w-full p-4 border-b">
                                                   <h3 class="text-lg font-medium text-gray-800">Bill #<?= $billDetail['id'] ?></h3>
   
                                               </div>
                                               
                                               <div class="flex md:flex-row flex-col justify-between md:gap-2">
   
                                                   <div class="w-full p-5 flex md:flex-row flex-col">
                                                   <div class="w-full space-y-4">
                                                           <div
                                                               class="flex md:flex-row flex-col justify-between md:items-center">
                                                               <span
                                                                   class="text-gray-500 text-base font-medium">Client</span>
                                                               <span
                                                                   class="text-gray-800 text-base font-medium"><?= $billDetail['client'] ?></span>
   
                                                           </div>
                                                           <div
                                                               class="flex md:flex-row flex-col justify-between md:items-center">
                                                               <span
                                                                   class="text-gray-500 text-base font-medium">Estate
                                                                   Account No</span>
                                                               <span
                                                                   class="text-gray-800 text-base font-medium"><?= $billDetail['account_no'] ?></span>
                                                           </div>
                                                           <div
                                                               class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                               <span
                                                                   class="text-gray-500 text-base font-medium">Bill
                                                                   Amount</span>
                                                               <span class="text-gray-800 text-base font-medium">
                                                                   GHs <?php roundOff($billDetail['bill_amount']);?>
                                                               </span>
                                                           </div>
                                                           <div
                                                               class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                               <span
                                                                   class="text-gray-500 text-base font-medium">Outstanding
                                                                   Amount</span>
                                                               <span class="text-gray-800 text-base font-medium">
                                                                   GHs <?php
                                                                       roundOff($billDetail['outstanding_amount']);
                                                                   ?> 
                                                               </span>
                                                           </div>
   
   
   
                                                       </div>
   
                                                   </div>
   
                                               </div>
   
                                           </div>
                                           
                                                                                 
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6">
                                               <label for="paymentType"
                                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                   Type
                                                   <span class="text-red-500">*</span></label>
                                               <select id="paymentType" name="payment_type" @change="paymentTypeSelected"
                                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   required>
                                                   <option value="">Select Payment Type</option>
                                                   <option value="Full Payment">
                                                       Full Payment
                                                   </option>
                                                   <option value="Partial Payment">
                                                       Partial Payment
                                                   </option>
                                                   <option value="Partial Payment">
                                                       Further Payment
                                                   </option>
                                                   <option value="Partial Payment">
                                                       Final Payment
                                                   </option>
                                               </select>
                                           </div> 
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6">
                                               <label for="user-select"
                                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Client
                                               <span class="text-red-500">*</span></label>
                                               <div class="flex items-center gap-2">
                                               <select  name="estate_owner_id" id="user-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                   <option value="">Select</option>
                                               </select>
                                               </div>
                                           </div>
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6">
                                               <label for="estate-select"
                                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Estate Account number
                                               <span class="text-red-500">*</span></label>
                                               <div class="flex items-center gap-2">
                                               <select  name="estate_id" id="estate-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                                   <option value="">Select</option>
                                               </select>
                                               </div>
                                           </div>
                                           <!-- <div x-show="totalOutStand != null"  class="col-span-6 p-3 rounded-lg bg-gray-50 text-center text-blue-900 mb-3 dark:bg-gray-800 border-2 border-dashed" id="styled-map" role="tabpanel" aria-labelledby="map-tab">
                                           <p x-text="`Total outstanding amount for account: GHS ${totalOutStand}`"></p>
                                       </div> -->

                                            <div x-show="totalOutStand > 0" class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                    <label for="payerName"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Outstanding Amount (GHS) </label>
                                                    <div
                                                        :value="totalOutStand"
                                                        style="background-color: #3ec476; color:white;"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    x-text="totalOutStand"></div>
                                                </div>
                                       
                                            <div x-show="totalOutStand <= 0" class="mb-4 md:col-span-2 max-sm:col-span-6">
                                                    <label for="payerName"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                        Outstanding Amount (GHS) </label>
                                                    <div
                                                        
                                                        style="background-color: #ea4335; color:white;"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   >0.00</div>
                                                </div>
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6">
                                               <label for="billAmt"
                                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Amount (GHS)
                                                   <span class="text-red-500">*</span></label>
                                               <input type="number" name="amount" id="billAmt" min="1" @input="validatePaymentAmount"
                                                   placeholder="Enter Amount"
                                                   x-model="amount"
                                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   required />
                                           </div>
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6">
                                               <label for="paymentSource"
                                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                   Source
                                                   <span class="text-red-500">*</span></label>
                                               <select id="paymentSource" name="payment_source" x-model="payment_source" @change="paymentSourceSelected"
                                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   required>
                                                   <option value="">Select Payment Source</option>
                                                   <option value="Cash">Cash</option>
                                                   <option value="Cheque">Cheque</option>
                                                   <option value="Momo">MoMo</option>
                                                   <option value="Bank Direct">Bank Direct</option>
                                                   <option value="GhanaPay">GhanaPay/Ghana QR</option>
                                                   <option value="Visa">Visa</option>
                                                   <option value="Bank Draft">Bank Draft</option>
                                               </select>
                                           </div>
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6" x-show="paymentSourceInputCheque">
                                               <label for="cheqNo"
                                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Cheque Number
                                                   <span class="text-red-500">*</span></label>
                                               <input type="text" name="cheque_no" id="cheqNo"
                                                   placeholder="Enter cheque no"  autocomplete="off"
                                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   :required="paymentSourceInputCheque" />
                                           </div>
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6 "id="momoDetails"
                                               x-show="paymentSourceInputMomo"
                                               class="flex-col space-y-3 items-center border p-4 rounded-lg border-dashed border-gray-200">
                                               <div class="mb-4">
                                                   <label for="mobileOperator"
                                                       class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                       Operator
                                                       <span class="text-red-500">*</span></label>
                                                   <select id="mobileOperator" name="mobile_operator"
                                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                       :required="paymentSourceInputMomo">
                                                       <option value="">Select Mobile Operator</option>
                                                       <option value="MTN">MTN</option>
                                                       <option value="Telecel">Telecel</option>
                                                       <option value="AirtelTigo">AirtelTigo</option>
                                                   </select>
                                               </div>
                                               <div>
                                                   <label for="mobileMoneyNumber"
                                                       class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                       Money Number
                                                       <span class="text-red-500">*</span></label>
                                                   <input type="text" id="mobileMoneyNumber" name="mobile_no"
                                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                       placeholder="Enter mobile money number" :required="paymentSourceInputMomo" />
                                               </div>
                                           </div>
   
   
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6">
                                               <label for="paidBy"
                                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Paid
                                                   By
                                                   <span class="text-red-500">*</span></label>
                                               <select id="paidBy" name="paid_by" x-model="form.paid_by" @change="paidBySelected"
                                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   required>
                                                   <option value="">Select</option>
                                                   <option value="Self">
                                                       Self (owner of property)
                                                   </option>
                                                   <option value="Others">Others</option>
                                               </select>
                                           </div>
   
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6" x-show="paidByInput">
                                               <label for="payerContact"
                                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                   Phone Number of Payer
                                                   <span class="text-red-500">*</span></label>
                                                   <input type="tel" x-ref="phoneInput" id="payerContact"  @input="validatePhoneNumber"
                                               class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                               :required="paidByInput" autocomplete="off" value="<?= old('payer_contact') ?>">
                                               <input type="hidden" name="payer_contact" x-model="phoneNumber" />
                                               <input type="hidden" name="country_code" x-model="countryCode" />
                                               <p class='text-sm text-red-600 font-medium mt-1' x-text="errorMsg"></p>
                                           </div>
                                           <div class="mb-4 md:col-span-3 max-sm:col-span-6" x-show="paidByInput">
                                               <label for="payerName"
                                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                   Name of Payer <span class="text-red-500">*</span></label></label>
                                               <input type="text" name="payer_name" id="payerName" autocomplete="off"
                                                   placeholder="enter name of payer"
                                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   :required="paidByInput" />
                                           </div>
                                           <div class="col-span-6" x-show="breakdownSummary.length > 0">
                                               <p class="text-lg font-semibold text-blue-600">Payment Breakdown</p>
                                               <div class="overflow-x-auto mt-4 border p-2 rounded-lg w-full  mb-2">
                                                   <table class="min-w-full leading-normal">
                                               <thead>
                                                   <tr>
                                                   <th
                                                           class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                           Bill 
                                                       </th>
                                                       <th
                                                           class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                           Year
                                                       </th>
                                                       <th
                                                           class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                           Outstanding (GHS)
                                                       </th>
                                                       <th
                                                           class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                           Amount (GHS)
                                                       </th>
                                                       <th
                                                           class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                           Arrears (GHS)
                                                       </th>
                                                   </tr>
                                               </thead>
                                               <tbody id="table-body">
                                               <!-- Table data goes here -->
                                               
                                                       <template x-for="bill,i in breakdownSummary" :key="i">
                                                   <tr>
                                                               <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="'BILL ' + bill.id"></td>
                                                               <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.year"></td>
                                                               <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.outstanding_amount"></td>
                                                               <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.amount"></td>
                                                               <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.current_outstand"></td>
                                                           
                                                           </tr>
                                                   </template>
                                               
                                                           
                                               </tbody>
                                           </table>
                                           </div>
                                   
                                       </div>
                                       <div x-show="message.length > 0" class="col-span-6 p-3 rounded-lg bg-gray-50 text-center text-blue-900 mb-3 dark:bg-gray-800 border-2 border-dashed" id="styled-map" role="tabpanel" aria-labelledby="map-tab">
                                           <p x-text="message"></p>
                                       </div>
                                       <div x-show="errorMessage.length > 0" class="col-span-6 p-3 rounded-lg bg-red-50 text-center text-red-900 mb-3 dark:bg-red-800 border-2 border-dashed" id="styled-map" role="tabpanel" aria-labelledby="map-tab">
                                           <p x-text="errorMessage"></p>
                                       </div>
                                         
                                       <div class="mb-4 md:col-span-3 max-sm:col-span-6" x-show="otpSent">
                                                    <label for="otp"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">OTP Code
                                                        <span class="text-red-500">*</span></label>
                                                    <input type="number" name="code"  id="otp" max="999999"
                                                        placeholder="Enter OTP code" autocomplete="off"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                        required />
                                                        <div class="flex items-center mt-2 justify-end gap-3">
                                                        <button x-show="!otpSent" @click.prevent="sendOTP" type="button"
                                                        class="text-sm font-medium text-shc hover:underline dark:text-blue-500">Send
                                                        OTP</button>
                                                        <button x-show="otpSent" @click.prevent="sendOTP" type="button"
                                                        class="text-sm font-medium text-shc hover:underline dark:text-blue-500">Resend
                                                        OTP</button>
                                                        </div> 
                                                        <p class='text-sm text-green-600 font-medium mt-1' x-text="otpSuccessMsg"></p>
                                                        <p class='text-sm text-red-600 font-medium mt-1' x-text="otpErrorMsg"></p> 
                                                    </div>
                                       </section>
                                       <div class="flex justify-end pt-2 mt-4">
                                        <div x-show="isOtpLoading">
                                            <p class='text-sm text-blue-600 font-medium mr-1'>Sending OTP...</p>
                                        </div>   
                                                <button type="button" x-show="!otpSent" :disabled="isOtpLoading" @click.prevent="sendOTP" x-show="!otpSent"
                                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                                    Process Payment
                                                </button>
                                           <button type="button" x-show="showBreakdownButton" @click="getPaymentBreakdown"
                                               class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                               Show payment breakdown
                                           </button>
                                           <button type="submit" x-show="otpSent" :disabled="errorMessage.length > 0 || errorMsg.length > 0"
                                               class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                               Finish Payment
                                           </button>
                                       </div>
                                   </form>
                            <?php else: ?>
                                Outstanding None. Bill paid.
                            <?php endif ?>
                        </div>
                        
                    </div>
                    <div class="hidden border-2 border-dashed p-2 rounded-lg bg-gray-50 dark:bg-gray-800"
                                id="styled-history" role="tabpanel" aria-labelledby="history-tab" x-data="{
                                    init() {
                                        this.debounce(this.fetchData, 800);
                                    },
                                    responseMessage: null,
                                    user: null,
                                    data: [],
                                    loading: false,
                                    search: '',
                                    status: 'active',
                                    pagination: {
                                        total: 0,
                                        per_page: 10,
                                        current_page: 1,
                                        total_pages: 0,
                                        links: []
                                    },
                                    fetchData() {
                                        
                                        this.loading = true;
                                        
                                        fetch(`../../includes/sys-admin/billings/payments/getBillPayments.php?id=<?= $billDetail['id'] ?>&page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                
                                                this.data = data.data.data;
                                                this.pagination = data.data.pagination;
                                              
                                            })
                                            .catch((error) => {
                                               console.log(error)
                                                
                                            })
                                            .finally(() => this.loading = false );
                                    },
                                   
                                debounce(func, delay) {
                                    let timer;
                                    return function (...args) {
                                        clearTimeout(timer);
                                        timer = setTimeout(() => {
                                            func.apply(this, args);
                                        }, delay);
                                    };
                                },
                                prevPage() {
                                    if (this.pagination.current_page > 1) {
                                        this.pagination.current_page--;
                                        this.fetchData();
                                    }
                                },
                                nextPage() {
                                    if (this.pagination.current_page < this.pagination.total_pages) {
                                        this.pagination.current_page++;
                                        this.fetchData();
                                    }
                                },
                                  goToPage(page) {
                                    this.pagination.current_page = page;
                                    this.fetchData();
                                }
                            }" x-init="fetchData">
                                <div class="md:flex justify-end items-center">
                                    <!-- search input -->
                                    <div class="md:flex justify-start items-center">
                                    <!-- search input -->
                                </div>
                                </div>
                                
                                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                                    <table class="min-w-full leading-normal">
                                        <thead>
                                            <tr>
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Account No
                                                </th>
                                          
                                                <!-- ... Other headers -->
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Paid Amount
                                                </th>
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Paid By
                                                </th>
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Recipient
                                                </th>
                                                <!-- <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Payment Type
                                                </th> -->
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Payment Source
                                                </th>
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Status
                                                </th>
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Date & Time
                                                </th>
                                                <th
                                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                    Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            <!-- Table data goes here -->
                                            <template x-if="!loading && data.length === 0">
                                                <td colspan="7" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                                            </template>
                                            <template x-for="bpay in data" :key="index + 1">
                                            <tr>
                                            
                                            <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                                <a :href="`./view-estate.php?id=${bpay.account_no}`" class="text-blue-600 whitespace-nowrap hover:text-blue-800 underline" x-text="bpay.account_no"></a>
                                            </td>
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bpay.amount">
                                                   </td>
                                                 <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                                    <span x-show="bpay.paid_by === 'Self'" class="whitespace-nowrap" x-text="bpay.client"></span>
                                                    <span x-show="bpay.paid_by === 'Others'" class="whitespace-nowrap" x-text="`${bpay.payer_name} - ${bpay.payer_contact}`"></span>
                                                   </td>
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 whitespace-nowrap bg-white text-sm text-center" x-text="bpay.cashier"></td>                                                    
                                                <!-- <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bpay.payment_type">
                                                   </td> -->
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bpay.payment_source">
                                                    </td>
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bpay.status">
                                                    </td>
                                                    <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bpay.payment_date">
                                                    </td>
                                                    <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-xs text-center" >
                                                    <a  class="btn-submit whitespace-nowrap text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-2 py-2 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" :href="`./../transactions/receipt.php?id=${bpay.id}`"> View Receipt</a>
                                                    </td>
                                            </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                                <div class="pagination" id="pagination" x-show="pagination.total > pagination.per_page"
                                    class="pagination flex justify-center items-center gap-4 mt-4">
                                    <!-- Pagination goes here -->
                        
                            <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="prevPage" :class="{ 'disabled:opacity-50' : pagination.current_page == 1 }" :disabled="pagination.current_page === 1">Previous</button>
                            <template x-for="page in pagination.total_pages" :key="page">
                                <button class="px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" :class="{ 'bg-gray-400': page === pagination.current_page }" @click="goToPage(page)" x-text="page"></button>
                            </template>
                            <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="nextPage" :disabled="pagination.current_page === pagination.total_pages" :class="{ 'disabled:opacity-50' : pagination.current_page == pagination.total_pages }">Next</button>
                                </div>
                                </div>
                    </div>
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-arrears"
                        role="tabpanel" aria-labelledby="arrears-tab" x-data="{
                                    init() {
                                        this.debounce(this.fetchData, 800);
                                    },
                                    responseMessage: null,
                                    user: null,
                                    data: [],
                                    loading: false,
                                    search: '',
                                    status: 'active',
                                    pagination: {
                                        total: 0,
                                        per_page: 10,
                                        current_page: 1,
                                        total_pages: 0,
                                        links: []
                                    },
                                    fetchData() {
                                        
                                        this.loading = true;
                                        
                                        fetch(`../../includes/sys-admin/billings/getBillArrears.php?id=<?= $billDetail['id'] ?>&page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                
                                                this.data = data.data.data;
                                                this.pagination = data.data.pagination;
                                              
                                            })
                                            .catch((error) => {
                                               console.log(error)
                                                
                                            })
                                            .finally(() => this.loading = false );
                                    },
                                   
                                debounce(func, delay) {
                                    let timer;
                                    return function (...args) {
                                        clearTimeout(timer);
                                        timer = setTimeout(() => {
                                            func.apply(this, args);
                                        }, delay);
                                    };
                                },
                                prevPage() {
                                    if (this.pagination.current_page > 1) {
                                        this.pagination.current_page--;
                                        this.fetchData();
                                    }
                                },
                                nextPage() {
                                    if (this.pagination.current_page < this.pagination.total_pages) {
                                        this.pagination.current_page++;
                                        this.fetchData();
                                    }
                                },
                                  goToPage(page) {
                                    this.pagination.current_page = page;
                                    this.fetchData();
                                    console.log(this.pagination.current_page)
                                }
                            }" x-init="fetchData">

                            <div class="grid place-items-end" >
                                <h2 class="my-4 text-base font-medium leading-none tracking-tight text-gray-500 md:text-3xl dark:text-white">
                                    Bill Amount: <span class="text-blue-700">GHS <?= roundOff($billDetail['bill_amount']) ?></span>
                                </h2>
                                <?php if($billDetail['outstanding_amount'] > 0): ?>
                                    <h2 class="my-1 text-base font-medium leading-none text-gray-500  tracking-tight  md:text-3xl dark:text-white">
                                    Outstanding: <span class="text-yellow-400 font-medium">GHS <?= roundOff($billDetail['outstanding_amount']) ?></span>
                                   </h2>
                                <?php else: ?>
                                    <h2 class=" text-base font-medium text-blue-700 leading-none tracking-tight  md:text-3xl dark:text-white">
                                    Outstanding: <span class="text-green-400 font-medium">None. Bill paid</span>
                                   </h2>
                                <?php endif ?>
                            </div>
                        <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                            <table class="min-w-full leading-normal">
                                <thead>
                                    <tr>
                                        <th
                                            class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                            Date & Time
                                        </th>
                                        <th
                                            class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                            Paid Amount
                                        </th>
                                        <th
                                            class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                            Payment Source
                                        </th>
                                        <th
                                            class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                            Status
                                        </th>
                                        <th
                                            class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                            Outstanding
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="table-body">
                                            <!-- Table data goes here -->
                                            <template x-if="!loading && data.length === 0">
                                                <td colspan="7" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                                            </template>
                                            <template x-for="arrear in data" :key="index + 1">
                                            <tr>
                                            
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="arrear.payment_date">
                                                    </td>
                                              
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="arrear.amount">
                                                   </td>
                                                   <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="arrear.payment_source">
                                                   </td>
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="arrear.status">
                                                   </td>
                                                <td
                                                    class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="arrear.arrears">
                                                   </td>                                                   
                                            </tr>
                                            </template>
                                        </tbody>
                            </table>
                            
                              <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                                      <div class="pagination" id="pagination" x-show="pagination.total > pagination.per_page"
                                          class="pagination flex justify-center items-center gap-4 mt-4">
                                          <!-- Pagination goes here -->
                              
                                  <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="prevPage" :class="{ 'disabled:opacity-50' : pagination.current_page == 1 }" :disabled="pagination.current_page === 1">Previous</button>
                                  <template x-for="page in pagination.total_pages" :key="page">
                                      <button class="px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" :class="{ 'bg-gray-400': page === pagination.current_page }" @click="goToPage(page)" x-text="page"></button>
                                  </template>
                                  <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="nextPage" :disabled="pagination.current_page === pagination.total_pages" :class="{ 'disabled:opacity-50' : pagination.current_page == pagination.total_pages }">Next</button>
                                      </div>
                                      </div>
                        </div>
                    </div>
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed"
                        id="styled-adjustment" role="tabpanel" aria-labelledby="adjustment-tab">
                        <form>
                            <section class="grid max-sm:grid max-sm:grid-cols-1 md:grid-cols-2 gap-6 lg:grid-cols-3">
                                <div>
                                    <label for="billNo"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill
                                        Number:</label>
                                    <input type="text" id="billNo" aria-label="disabled input 2"
                                        class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        disabled value="bill number here" readonly />
                                </div>
                                <div>
                                    <label for="billAmount"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill
                                        Amount:</label>
                                    <input type="text" id="billAmount" aria-label="disabled input 2"
                                        class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        disabled value="bill number here" readonly />
                                </div>
                                <div>
                                    <label for="adjustmentAmount"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Adjustment
                                        Amount:</label>
                                    <input type="number" id="adjustmentAmount"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        placeholder="Adjustment Amount" required />
                                </div>
                                <div>
                                    <label for="adjustmentType"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Adjustment
                                        Type:</label>
                                    <select id="adjustmentType"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        required>
                                        <option>Select Adjustment Type</option>
                                        <option>Downward</option>
                                        <option>Upward</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="document"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Document:</label>
                                    <input type="file" id="document"
                                        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                        aria-describedby="user_avatar_help" />
                                </div>
                                <div>
                                    <label for="adjustmentReason"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Adjustment
                                        Reason:</label>
                                    <textarea id="adjustmentReason"
                                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        rows="4" cols="20" required></textarea>
                                </div>
                            </section>
                            <div class="text-end mt-10">
                                <button type="submit"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

          
         

            <!-- Create Payment Statement -->

             <div class="payment-statement hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50">
                <div
                    class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5">
                    <div class="flex flex-col items-center justify-center w-full h-full">
                        <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                            <div class="bg-white rounded-lg shadow-2xl p-6" x-data="{
                                form: {
                                    block_num: null,
                                    plot_num: null,
                                    estate_code_id: '',
                                    payment_source: '',
                                    payment_type: '',
                                    account_no: '<?=$billDetail['account_no']?>'
                                },
                                errors: {},
                                message: null,
                                isLoading: false,
                                amountPaidInput: false,
                                paymentSourceInput: false,
                                paymentSourceInputMomo: false,
                                paymentSourceInputCheque: false,
                                paidByInput: false,
                            
                                hasError(field) {
                            
                                    if (this.errors[field] && this.errors[field].length > 0) {
                            
                                        return this.errors[field][0]
                                    } else {
                                        return ''
                                    }
                            
                            
                                },
                                paymentTypeSelected(e) {
                            
                                    const amountPaid = document.querySelector('#amountPaidContainer')
                                    
                                    this.form.payment_type = e.target.value
                            
                                    if (e.target.value === 'Partial Payment' || e.target.value === 'Final Payment') {
                            
                                        this.amountPaidInput = true
                                    } else {
                            
                                        this.amountPaidInput = false
                                    }
                            
                            
                                },
                                paymentSourceSelected(e) {
                            
                                    this.form.payment_source = e.target.value
                                    
                                    if (e.target.value === 'Momo') {
                            
                                        this.paymentSourceInputMomo = true
                                        this.paymentSourceInputCheque = false

                                    }else if (e.target.value === 'Cheque') {
                            
                                        this.paymentSourceInputCheque = true
                                        this.paymentSourceInputMomo = false
                                    } 
                            
                                },
                                paidBySelected(e) {
                            
                            
                                    if (e.target.value === 'Others') {
                            
                                        this.paidByInput = true
                                    } else {
                            
                                        this.paidByInput = false
                                    }
                            
                            
                                },
                                async createBlockNumber() {
                                    this.isLoading = true
                                    this.errors = {},
                                        this.message = null,
                            
                                        await fetch('../../../../includes/sys-admin/estate/block-numbers/api/createPlotBlockNumberApi.php', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json'
                                            },
                                            body: JSON.stringify(this.form)
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                            
                                            if (data.success) {
                            
                                                window.location.reload()
                                            } else {
                                                console.log(data)
                                                this.errors = data.errors
                            
                                            }
                                        })
                                        .catch(error => {
                                            console.log(error)
                                            console.error('Error:', error)
                                        })
                                        .finally(() => this.isLoading = false);
                                }
                            }"
                                >
                                <!-- Modal header -->
                                <div class="flex justify-between items-center pb-3">
                                    <h2
                                        class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                        Generate Payment Statement
                                    </h2>
                                    <button x-data
                                        @click="document.querySelector('.payment-statement').classList.add('hidden')"
                                        class="text-gray-600 hover:text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                            viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                                        </svg>
                                    </button>
                                </div>
                                <!-- Modal content -->
                                <form>
                                    <section class="grid grid-cols-1 md:grid-cols-6  gap-4">
                                        <div class=" max-sm:col-span-6 mb-4 md:col-span-3 max-sm:col-span-6  border rounded-lg mt-6">
                                            <div class="w-full p-4 border-b">
                                                <h3 class="text-lg font-medium text-gray-800">Bill #1</h3>

                                            </div>

                                            <div class="flex md:flex-row flex-col justify-between md:gap-2">

                                                <div class="w-full p-5 flex md:flex-row flex-col">
                                                    <div class="w-full space-y-4">
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Client</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium">John
                                                                Johnny
                                                                Doe</span>

                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Estate
                                                                Account No</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium">AND123456</span>
                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Bill
                                                                Amount</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium">2000.00</span>
                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Outstanding
                                                                Amount</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium">1000.00</span>
                                                        </div>



                                                    </div>

                                                </div>

                                            </div>

                                        </div>
                                       
                                        <div class="md:col-span-6">
                                            <label for="paymentType"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                Type
                                                <span class="text-red-500">*</span></label>
                                            <select id="paymentType" @change="paymentTypeSelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select Payment Type</option>
                                                <option value="Full Payment">
                                                    Full Payment
                                                </option>
                                                <option value="Partial Payment">
                                                    Partial Payment
                                                </option>
                                                <option value="Partial Payment">
                                                    Further Payment
                                                </option>
                                                <option value="Partial Payment">
                                                    Final Payment
                                                </option>
                                            </select>
                                        </div>
                                        <div class="md:col-span-6" id="amountPaidContainer"
                                            x-show="amountPaidInput"
                                            class="border p-4 rounded-lg border-dashed border-gray-200">
                                            <label for="amountPaid"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                Amount Paid:</label>
                                            <input type="text" id="amountPaid"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required />
                                        </div>
                                        <div class="md:col-span-6">
                                            <label for="paymentSource"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                Source
                                                <span class="text-red-500">*</span></label>
                                            <select id="paymentSource"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select Payment Source</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Momo">MoMo</option>
                                                <option value="Bank Direct">Bank Direct</option>
                                                <option value="GhanaPay">GhanaPay/Ghana QR</option>
                                                <option value="Visa">Visa</option>
                                                <option value="Bank Draft">Bank Draft</option>
                                            </select>
                                        </div>
                                        <div class="md:col-span-6 "id="momoDetails"
                                            x-show="paymentSourceInput"
                                            class="flex-col space-y-3 items-center border p-4 rounded-lg border-dashed border-gray-200">
                                            <div class="mb-4">
                                                <label for="mobileOperator"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                    Operator
                                                    <span class="text-red-500">*</span></label>
                                                <select id="mobileOperator"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    required>
                                                    <option value="">Select Mobile Operator</option>
                                                    <option value="MTN">MTN</option>
                                                    <option value="Telecel">Telecel</option>
                                                    <option value="AirtelTigo">AirtelTigo</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="mobileMoneyNumber"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                    Money Number
                                                    <span class="text-red-500">*</span></label>
                                                <input type="text" id="mobileMoneyNumber" 
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    placeholder="Enter mobile money number" required />
                                            </div>
                                        </div>


                                        <div class="col-span-6 mb-4">
                                            <label for="paidBy"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Paid
                                                By
                                                <span class="text-red-500">*</span></label>
                                            <select id="paidBy" @change="paidBySelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select</option>
                                                <option value="Self">
                                                    Self (owner of property)
                                                </option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>

                                        <div class="col-span-6 mb-4" x-show="paidByInput">
                                            <label for="payerContact"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                Phone Number of Payer
                                                <span class="text-red-500">*</span></label>
                                            <input type="text" id="payerContact" x-model="form.paid_by_contact"
                                                placeholder="enter phone number"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required />
                                        </div>
                                        <div class="col-span-6 mb-4" x-show="paidByInput">
                                            <label for="payerName"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                Name of Payer:</label>
                                            <input type="text" id="payerName"
                                                x-model="form.paid_by_contact_name"
                                                placeholder="enter your name"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required />
                                        </div>
                                    </section>
                                    <div class="flex justify-end pt-2 mt-4">
                                        <button type="submit" :class="{ 'opacity-50': isLoading }"
                                            :disabled="isLoading"
                                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                            Finish Payment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
   <script src="./../../resources/js/choices.min.js"></script>
   <script src="./../../resources/js/int-tel-input.min.js"></script>
</body>

</html>