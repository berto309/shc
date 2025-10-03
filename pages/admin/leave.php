<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Leave Request - SHC Office Automation System'; // title in <head></head> tag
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
                Leave Request
            </h2>

            <!-- Leave form -->
            <div class="w-full p-4 px-4 bg-white border border-gray-200 rounded-lg shadow sm:p-6">
                <form method="post" action="./staff-data.php">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6"
                        x-data="{ allocationLeave: null, leave_days_taken: null, remaining_days: null, alloError: null }">
                        <div class="mb-4 col-span-3">
                            <label for="employee" class="block text-gray-700 text-sm font-medium mb-2">Employee <span
                                    class="text-red-500">*</span></label>
                            <select id="employee" name="employee"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="Lacota Hawkins Junior">
                                    Lacota Hawkins Junior
                                </option>
                                <option value="Adrian Serrano">
                                    Adrian Serrano
                                </option>
                                <option value="Cally Carson">Cally Carson</option>
                                <option value="Tony Hokpins Hoffman">
                                    Tony Hokpins Hoffman
                                </option>
                                <option value="Whitney Ortega">
                                    Whitney Ortega
                                </option>
                                <option value="Macey Cortez">Macey Cortez</option>
                            </select>
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="department"
                                class="block text-gray-700 text-sm font-medium mb-2">Department<span
                                    class="text-red-500">*</span></label>
                            <select id="department" name="department"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Human Resource">
                                    Human Resource
                                </option>
                                <option value="Customer Service Support">
                                    Customer Service Support
                                </option>
                                <option value="Self-Service">Self-Service</option>
                                <option value="Back-Office">Back-Office</option>
                            </select>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="leave-allocation" class="block text-gray-700 text-sm font-medium mb-2">Leave
                                Allocation Days<span class="text-red-500">*</span></label>
                            <select x-model="allocationLeave" id="leave-allocation" name="leave-allocation"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="35">
                                    Junior Staff Leave - 35 days
                                </option>
                                <option value="45">
                                    Senior Staff Leave - 45 days
                                </option>
                            </select>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="other" class="block text-gray-700 text-sm font-medium mb-2">Leave days
                                taken<span class="text-red-500">*</span></label>
                            <input type="number" x-model="leave_days_taken" id="other" name="other"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required min="1" placeholder="Enter leave days to be taken"
                                autocomplete="off" />
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="remaining" class="block text-gray-700 text-sm font-medium mb-2">Remaining
                                leave days<span class="text-red-500">*</span></label>
                            <input type="number" x-model="remaining_leave_days" id="remaining" name="remaining"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                readonly />
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="commence_date"
                                class="block text-gray-700 text-sm font-medium mb-2">Commencement date<span
                                    class="text-red-500">*</span></label>
                            <input type="date" id="commence_date" name="commence_date"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                autocomplete="off" />
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="resumption_date"
                                class="block text-gray-700 text-sm font-medium mb-2">Resumption date<span
                                    class="text-red-500">*</span></label>
                            <input type="date" id="resumption_date" name="resumption_date"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="delegate" class="block text-gray-700 text-sm font-medium mb-2">Delegation of
                                Authority Name<span class="text-red-500">*</span></label>
                            <input type="text" id="delegate" name="delegate"
                                placeholder="Enter delegate of authority name"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" />
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="contact" class="block text-gray-700 text-sm font-medium mb-2">Emergency
                                contact number<span class="text-red-500">*</span></label>
                            <input type="text" id="contact" name="contact"
                                placeholder="Enter emergency contact number"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" />
                        </div>
                    </section>
                    <div class="flex items-center justify-end mt-6">
                        <button type="submit"
                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            Save
                        </button>
                    </div>
                </form>
            </div>
            <!--  End leave form -->
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>

   <!-- Specific javascript files will be here -->
   <script src="./../../resources/js/leave-requests.js"></script>
</body>

</html>
