<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'View Service - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <div class="flex justify-between items-center">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Services
                </h2>
                <a href="./create-service.php"
                    class="inline-flex px-5 py-2 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-all  focus:ring-4 focus:ring-blue-300 sm:w-auto ">
                    Create
                </a>
            </div>
            <!-- view estate data and table -->
            <div class="w-full lg:w-[80%]  overflow-y-auto">
                <section>
                    <div class="my-4 flex items-center justify-end lg:my-0">
                        <div class="relative max-w-[18rem] lg:w-80">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"></path>
                                </svg>
                            </div>
                            <input type="search" id="searchInput"
                                class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Search... ">

                        </div>
                    </div>
                    <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                        <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Bill No
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Leasee
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Contact
                                    </th>
                                    <!-- ... Other headers -->
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Service
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Payment Status
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Service Cost/Price
                                    </th>
                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Paid Amount
                                    </th>

                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Status
                                    </th>

                                    <th
                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                        Actions
                                    </th>

                                </tr>
                            </thead>
                            <tbody id="table-body">
                                <!-- Table data goes here -->
                            </tbody>
                        </table>
                    </div>
                </section>
                <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                    <div class="pagination" id="pagination"
                        class="pagination flex justify-center items-center gap-4 mt-4">
                        <!-- Pagination goes here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
      
    <?php include('./../../layouts/admin/scripts.php')?>
      <!-- Specific javascript files for this page will be here -->
      <script src="./../../resources/js/transaction.js"></script>
    <script src="./../../resources/js/table-services.js"></script>
</body>

</html>
