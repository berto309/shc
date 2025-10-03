<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // Includes date class
require_once '../../includes/sys-admin/billings/payments/getPaymentReceipt.php'; // get payment receipt
$title = 'Receipt - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
        <div class="flex justify-between items-center mt-2">
                <h2 class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Receipt <?= $receipt['id'] ?>
                </h2>
                <a href="./../billings/bill-details.php?id=<?= $receipt['inv_no'] ?>" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2  dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    View Bill
                </a>
            </div>
            <div class="pt-6" x-data="{
                async setSession(id, name) {
                            
                                        document.querySelector('#user').innerHTML = name
                                        
                                    
                                        const data = {
                                            sessionKey: id 
                                        };

                                        try {
                                            const response = await fetch('../../includes/sys-admin/estate/setEstateToDelete.php', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type' : 'application/json'
                                                },
                                                body: JSON.stringify(data)
                                            });

                                            const result = await response.text();
                                            this.responseMessage = result;
                                        
                                        } catch(error) {
                                            this.responseMesssage = 'Error:' + error.message;
                                        }
                                    }
            }">
            <div class="w-full relative overflow-x-auto  p-4 px-4  bg-gray-50 border border-gray-200 rounded-lg shadow sm:p-6">
                 <div class="flex justify-between  w-full">
                   <div class="flex items-center ">
                        <div class="">
                        <img src="../../resources/images/shc.png-removebg-preview.png"
                            class="w-[120px]  h-[89px]  mx-auto" alt=""  />
                        <span class="text-xs text-teal-700  font-bold mr-1">THE NATION'S NO1. BUILDER</span>
                        </div>
                        <div class="min-h-full  w-1 bg-teal-700">
                            
                        </div>
                    <div class="flex items-start">

                        <div class="ml-1">
                        <div class="text-teal-700 text-xl font-bold">STATE</div>
                        <div class="text-teal-700 text-xl font-bold">HOUSING</div>
                        <div class="text-teal-700 text-xl font-bold">COMPANY</div>
                        <div class="text-teal-700 text-xl font-bold">LTD.</div>
                        </div>

                    </div>
                   </div>
                                        <div class="mr-32 leading-3 space-y text-center">
                                            <h1 class="text-teal-700 text-base font-bold tracking-wider">STATE HOUSING
                                                COMPANY LTD.</h1>
                                            <div>
                                                <p class="text-teal-700 text-base font-semibold">Ring Road West, Adjacent
                                                    To Barclays Bank</p>
                                                <p class="text-teal-700 text-base font-semibold">P.O. Box 2753, ACCRA Tel:
                                                    0302 221 422 / Fax: 221402 / 234749</p>
                                                <p class="text-teal-700 text-base font-semibold">
                                                    www.statehousing.gov.gh / email: info@statehousing.gov.gh
                                                </p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="flex gap-5  mt-12">
                                        <div class="md:w-1/3 w-full space-y-2 font-semibold text-blue-600 text-sm">
                                            <div class="flex gap-3">
                                                <p>Date </p>
                                                <p><?= (new Date($receipt['payment_date']))->format('d-M-Y') ?></p>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>Estate </p>
                                                <p><?= $receipt['estate_name'] ?></p>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>Street/Project </p>
                                                <p></p>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>Hse/Plot No </p>
                                                <p><?= $receipt['plot_no'] ?></p>
                                            </div>
                                            <?php if($receipt['payment_source'] === 'Cash' || $receipt['payment_source'] === 'Cheque'): ?> 
                                            <div class="flex gap-3">
                                                <p>Cash/Cheque </p>
                                                <p><?= $receipt['payment_source'] ?></p>
                                            </div>
                                            <?php endif ?>
                                        </div>
                                        <div class="md:w-1/3 w-full space-y-2 font-semibold text-blue-600 text-sm">
                                        <div class="flex gap-3">
                                                <p>Receipt No </p>
                                                <p><?= $receipt['id'] ?></p>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>File No </p>
                                                <p><?= $receipt['file_no'] ?></p>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>Received From</p>
                                                <?php if($receipt['paid_by'] === 'Self'): ?>
                                                   <div class="flex gap-2">
                                                   <p><?= $receipt['client'] ?></p>
                                                    <a href="./../estates/owner.php?id=<?= $receipt['owner_id'] ?>" title="view estate owner" class="text-yellow-500 hover:text-yellow-700" onclick="showModal('.picture-modal', '${item.pictureUrl}')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.074 3.885c.745-.807 1.117-1.21 1.513-1.446a3.1 3.1 0 0 1 3.103-.047c.403.224.787.616 1.555 1.4c.768.785 1.152 1.178 1.37 1.589a3.29 3.29 0 0 1-.045 3.17c-.23.404-.625.785-1.416 1.546l-9.403 9.057c-1.498 1.443-2.247 2.164-3.183 2.53s-1.965.338-4.023.285l-.28-.008c-.626-.016-.94-.024-1.121-.231c-.183-.207-.158-.526-.108-1.164l.027-.346c.14-1.796.21-2.694.56-3.502s.956-1.463 2.166-2.774zM13 4l7 7m-6 11h8" color="currentColor"/></svg>
                                                    </a>
                                                   </div>
                                                <?php else: ?>
                                                    <?= $receipt['payer_name'] ?> - <?= $receipt['payer_contact'] ?>
                                                <?php endif ?>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>Cheque No </p>
                                                <p><?= $receipt['cheque_no'] ?></p>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>Bank Details </p>
                                                <p>SHIPPERS HOUSE</p>
                                            </div>
                                        </div>
                                        <div class="md:w-1/3 w-full space-y-2 font-semibold  text-sm">
                                        <div class="flex gap-3 text-blue-600">
                                                <p class="font-bold">Prepared by</p>
                                                <p><?= $receipt['cashier'] ?></p>
                                            </div>
                                            <div class="flex gap-3 text-blue-600">
                                                <p>Type</p>
                                                <p>Other payments</p>
                                            </div>
                                            <div class="flex gap-3">
                                                <p>Status</p>
                                                <?php if($receipt['status'] === 'failed'): ?>
                                                <p class="text-sm uppercase text-red-600"><?= $receipt['status'] ?></p>
                                                <?php elseif($receipt['status'] === 'pending'): ?>
                                                <p class="text-sm uppercase text-yellow-600"><?= $receipt['status'] ?></p>
                                                <?php elseif($receipt['status'] === 'pending otp'): ?>
                                                <p class="text-sm uppercase text-yellow-600"><?= $receipt['status'] ?></p>
                                                <?php elseif($receipt['status'] === 'success'): ?>
                                                <p class="text-sm uppercase text-green-600"><?= $receipt['status'] ?></p>
                                                <?php elseif($receipt['status'] === 'refunded'): ?>
                                                <p class="text-sm uppercase text-gray-600"><?= $receipt['status'] ?></p>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8">
                                    <table
                                                class="w-full  text-sm text-left rtl:text-right text-gray-600">
                                                <thead class="text-sm bg-gray-50 font-semibold text-gray-900 uppercase">
                                                    <tr>
                                                        <th scope="col" class="px-6 py-3 text-nowrap">
                                                            ITEM
                                                        </th>
                                                        <th scope="col" class="px-6 py-3  text-nowrap">
                                                            AMOUNT (GHS)
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-center text-nowrap">
                                                            BEING
                                                        </th>                    
                                                    </tr>
                                                </thead>

                                           

                                           
                                            <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                <th scope="row"
                                                    class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                INCOME LEASEHOLD
                                                </th>

                                                <th scope="row"
                                                    class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                (GHS) <?= roundOff($receipt['amount']) ?>
                                                </th>
                                                <th scope="row"
                                                    class="px-6 text-center  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                PAYMENT
                                                </th>
                                            </tr>

                                           
                                            <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                <th scope="row"
                                                    class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                Total Amount in figures - 
                                                </th>

                                                <th scope="row" colspan="3"
                                                    class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                (GHS) <?= roundOff($receipt['amount']) ?>
                                                </th>
                                                
                                            </tr>
                                           
                                            <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                <th scope="row"
                                                    class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">
                                                Total Amount (words) -
                                                </th>

                                                <th scope="row" colspan="3"
                                                    class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap uppercase dark:text-white text-sm">
                                                    <?= getFormattedNumber(locale: 'en_GH', value: $receipt['amount'], style: NumberFormatter::SPELLOUT) ?> GHANA CEDIS ONLY
                                                </th>
                                                
                                            </tr>



                                        </table>
                                    </div>

                                    <div class="mt-6 flex justify-end gap-x-3 mr-4">
                                    <?php if($receipt['status'] === PENDING): ?>
                                        <button @click="setSession(<?= $receipt['id'] ?>, '<?= 'Receipt ' . $receipt['id'] ?>')" data-modal-target="update-status-modal" data-modal-toggle="update-status-modal" class="py-2 px-3 inline-flex justify-center items-center gap-2 rounded-lg border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-transparent focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm dark:bg-neutral-800 dark:hover:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-white dark:focus:ring-offset-gray-800"
                                            >
                                            Update Status
                                        </button>
                                    <?php endif ?>
                                    <a class="py-2 px-3 inline-flex justify-center items-center gap-2 rounded-lg border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-transparent focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm dark:bg-neutral-800 dark:hover:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-white dark:focus:ring-offset-gray-800"
                                        href="#">
                                        <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="7 10 12 15 17 10" />
                                            <line x1="12" x2="12" y1="15" y2="3" />
                                        </svg>
                                        Bill PDF
                                    </a>
                                    <a class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none"
                                        href="#">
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
            </div>
            </div>
        </div>

                 <!-- Delete modal -->
    <div id="update-status-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg  text-gray-700 dark:text-white">
                        Update Status
                    </h3>
                    
                    <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="update-status-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5" x-data>
                    <form class="space-y-4" method="post" action="../../includes/sys-admin/billings/payments/updatePaymentStatus.php?id=<?= $receipt['id'] ?>">
                    <p class="text-base text-gray-600">Update  <span class="font-semibold" id="user"></span>?</p>

                    <div class="mb-4 col-span-3">
                            <label for="status" class="block text-gray-700 text-sm font-medium mb-2"> Status <span
                                    class="text-red-500">*</span></label>
                            <select id="status" name="status"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="success">Success</option>
                            </select>
                           
                        </div>

                        <div class="flex items-center gap-2 w-full">
                        <button type="button" data-modal-hide="update-status-modal" 
                            class=" text-white  w-1/2 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >Cancel</button>
                            <button type="submit" 
                                class=" text-white w-1/2 bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                               >Yes, update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
    
</body>

</html>
