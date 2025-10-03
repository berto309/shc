<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/billings/payments/getPayments.php'; 
$title = 'Payments Report - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <h2 class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                Payments Report
            </h2>
            <section class="grid md:grid-cols-3 gap-5">
                <!-- total transaction -->
                <!-- <div
                    class="max-w-md shadow-md flex flex-col bg-white border border-t-4 border-t-blue-600 rounded-xl dark:bg-gray-300 dark:border-t-blue-500 dark:shadow-neutral-700/70">
                    <div class="p-4 md:p-5">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">
                            Total Transactions
                        </h3>
                        <p class="mt-2 text-gray-500 dark:text-neutral-400 font-semibold text-xl">
                            GHS 567,400,000
                        </p>
                    </div>
                </div> -->
                <!-- end total transaction -->

                <!-- successful transaction -->
                <!-- <div
                    class="max-w-md shadow-md flex flex-col bg-white border border-t-4 border-t-green-600 rounded-xl dark:bg-gray-300 dark:border-t-green-500 dark:shadow-neutral-700/70">
                    <div class="p-4 md:p-5">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">
                            Successful Transactions
                        </h3>
                        <p class="mt-2 text-gray-500 dark:text-neutral-400 font-semibold text-xl">
                            GHS 564,443,000
                        </p>
                    </div>
                </div> -->
                <!-- end successful transaction -->

                <!-- failed transaction -->
                <!-- <div
                    class="max-w-md shadow-md flex flex-col bg-white border border-t-4 border-t-red-600 rounded-xl dark:bg-gray-300 dark:border-t-red-500 dark:shadow-neutral-700/70">
                    <div class="p-4 md:p-5">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">
                            Failed Transactions
                        </h3>
                        <p class="mt-2 text-gray-500 dark:text-neutral-400 font-semibold text-xl">
                            GHS 443,000
                        </p>
                    </div>
                </div> -->
                <!-- end failed transaction -->
            </section>
            <!-- filters -->
            <div
                class="md:flex md:space-x-8 items-center space-y-4 md:space-y-0 pb-5 border-2 p-5 rounded-lg border-dashed border-gray-200 my-10">
                <!-- filter by year -->
                <div class="md:w-96">
                    <select
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        required>
                        <!--replace with data from database -->
                        <option value="">Select Payment Mode</option>
                        <option>Cash</option>
                        <option>MoMo</option>
                        <option>Bank Direct</option>
                        <option>GhanaPay</option>
                        <option>Visa</option>
                        <option>Bank Draft</option>
                    </select>
                </div>
                <!-- filter by product -->
                <div class="md:w-96">
                    <select
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        required>
                        <!--replace with data from database -->
                        <option value="">Select Status</option>
                        <option value="greater-accra">Successful</option>
                        <option value="ashanti">Failed</option>
                    </select>
                </div>
                <!-- filter by date -->
                <div class="md:w-96">
                <input type="date" id="date"  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full md:w-auto p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"/>
                </div>
            </div>
            <!-- end of filters -->
            <section>
                <div class="my-4 md:flex items-center justify-end lg:my-0">
                    <!-- search input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="search" id="onetime-searchInput"
                            class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search" required />
                    </div>
                </div>
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill Number
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payer Name
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payer Contact
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Recipient Name
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Amount
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Transaction ID
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Date & Time
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Type of Bill
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payment Source
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payment Mode
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payment Type
                                </th>
                              
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Transaction Channel
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Receipt View
                                </th>
                            </tr>
                        </thead>
                        <tbody id="transaction-table-body">
                            <!-- Table data goes here -->
                            <?php foreach ($payments as $payment): ?>
                                            <tr>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><a href="./bill-details.php?id=<?= $payment['billing_id'] ?>" class="text-blue-600 hover:text-blue-800 underline"><?= $payment['billing_type_id'] ?></a></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['payer_name'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['payer_contact'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['cashier'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['amount'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['transaction_id'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['payment_date'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['bill_type'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['payment_source'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['payment_mode'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['payment_type'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $payment['transaction_channel'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                                <a href="./view-receipt.php?<?= $payment['id'] ?>" class="text-blue-500 underline hover:text-blue-700" onclick="showModal('.picture-modal', '${item.pictureUrl}')">
                                                    View Receipt
                                                </a>
                                                </td>
                                            </tr>
                            <?php endforeach ?>
                                        <?php if(empty($payments)): ?>
                                            <td colspan="12" class="text-center py-4">No data</td>
                                        <?php endif ?>
                        </tbody>
                    </table>
                </div>
                <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                    <div class="pagination" id="onetime-pagination"
                        class="pagination flex justify-center items-center gap-4 mt-4">
                        <!-- Pagination goes here -->
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
    <!-- <script src="./../../resources/js/transaction.js"></script> -->
</body>

</html>
