<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Dashboard Report - SHC Office Automation System'; // title in <head></head> tag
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
                Dashboard Report
            </h2>

            <!-- Reporting -->
            <div
                class="text-slate-600 mx-auto grid  grid-cols-2 gap-4 px-4 py-1 sm:my-10 sm:rounded-md sm:border sm:shadow">
                <div
                    class="col-span-2 col-start-1 flex flex-col items-center justify-between border-b py-3 sm:flex-row">
                    <p class="font-medium">Overview</p>
                    <div class="flex items-center gap-2">
                        <button
                            class="inline-flex px-5 py-2 text-sm font-medium text-center text-white bg-red-500 rounded-lg hover:bg-red-600 transition-all  focus:ring-4 focus:ring-red-300 sm:w-auto ">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-1">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>

                            Report PDF
                        </button>
                        <button
                            class="inline-flex px-5 py-2 text-sm font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-all  focus:ring-4 focus:ring-blue-300 sm:w-auto ">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-1">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                            </svg>
                            Print
                        </button>
                    </div>
                </div>
                <div
                    class="col-span-2 -mx-4 bg-gradient-to-t bg-gray-100 px-4 py-8 sm:col-span-1 sm:mx-0 sm:rounded-xl sm:py-4">
                    <div class="flex justify-between items-center">
                        <p class="mb-4 font-medium text-shc">Applications</p>
                        <select
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="last-month">Daily</option>
                            <option value="last-month">Weekly</option>
                            <option value="last-month">Monthly</option>
                        </select>
                    </div>
                    <div class="mb-6 flex max-w-xs">
                        <div
                            class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-400 sm:mr-3 sm:mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-6 w-6 text-indigo-400">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                        </div>
                        <div class="px-4">
                            <p class="mb-1 text-2xl font-black text-shc">50</p>
                            <p class="font-medium text-shc">Total</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap justify-between">
                        <div class="flex flex-col items-center px- py-1">
                            <p class="text-lg font-medium text-shc">15</p>
                            <p class="text-xs font-medium text-shc">Submitted</p>
                        </div>
                        <div class="mb-1 flex flex-col items-center  px-4 py-1  sm:mr-1 sm:mb-0">
                            <p class="text-lg font-medium text-shc">24</p>
                            <p class="text-xs font-medium text-shc">In process</p>
                        </div>
                        <div class="mb-1 flex flex-col items-cente px-4 py-1 sm:mr-1 sm:mb-0">
                            <p class="text-lg font-medium text-shc">11</p>
                            <p class="text-xs font-medium text-shc">Executed</p>
                        </div>
                    </div>
                    <div
                        class="col-span-2 col-start-1 flex items-center justify-center border-t mt-2 border-gray-200 pt-1 sm:flex-row">
                        <a href="./applications-report.php">View all</a>
                    </div>
                </div>
                <div
                    class="col-span-2 -mx-4 bg-gradient-to-t bg-gray-100 px-4 py-8 sm:col-span-1 sm:mx-0 sm:rounded-xl sm:py-4">
                    <div class="flex justify-between items-center">
                        <p class="mb-4 font-medium text-shc">Payments</p>
                        <div class="flex items-center gap-1">
                            <select
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="">Select Estate</option>
                                <option value="last-month">Corey Estate</option>
                                <option value="last-month">John Estate</option>
                            </select>
                            <select
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="">Select Revenue stream</option>
                                <option value="last-month">Revenue Stream 1</option>
                                <option value="last-month">Revenue Stream 2</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-6 flex max-w-xs">
                        <div
                            class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-400 sm:mr-3 sm:mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" width="1em" height="1em"
                                viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M23 8v10c0 1.1-.9 2-2 2H5c-.55 0-1-.45-1-1s.45-1 1-1h16V8c0-.55.45-1 1-1s1 .45 1 1M4 16c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3h12c1.66 0 3 1.34 3 3v7c0 1.1-.9 2-2 2zm3-6c0 1.66 1.34 3 3 3s3-1.34 3-3s-1.34-3-3-3s-3 1.34-3 3" />
                            </svg>
                        </div>
                        <div class="px-4">
                            <p class="mb-1 text-2xl font-black text-shc">1800</p>
                            <p class="font-medium text-shc">Total</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap justify-between">
                        <div class="flex flex-col items-cente px-4 py-1">
                            <p class="text-lg font-medium text-shc">232</p>
                            <p class="text-xs font-medium text-shc">Daily</p>
                        </div>
                        <div class="flex flex-col items-cente px-4 py-1">
                            <p class="text-lg font-medium text-shc">400</p>
                            <p class="text-xs font-medium text-shc">Weekly</p>
                        </div>
                        <div class="flex flex-col items-cente px-4 py-1">
                            <p class="text-lg font-medium text-shc">50</p>
                            <p class="text-xs font-medium text-shc">Monthly</p>
                        </div>
                    </div>
                    <div
                        class="col-span-2 col-start-1 flex items-center justify-center border-t mt-2 border-gray-200 pt-1 sm:flex-row">
                        <a href="./payments-report.php">View all</a>
                    </div>
                </div>
                <div class="col-span-2 col-start-1 grid grid-cols-2 gap-6 border-t  sm:grid-cols-4  ">
                    <div class="col-span-2 col-start-1 flex flex-col justify-between border-b py-3 sm:flex-row">
                        <p class="font-medium">KPI</p>
                        <div class="flex items-center gap-2">
                            <select
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="">Select Region</option>
                                <option value="ashanti">Ashanti</option>
                                <option value="volta">Volta</option>
                                <option value="central">Central</option>
                                <option value="eastern">Eastern</option>
                                <option value="northern">Northern</option>
                                <option value="upper-east">Upper East</option>
                                <option value="upper-west">Upper West</option>
                                <option value="western">Western</option>
                                <option value="brong-ahafo">Brong-Ahafo</option>
                                <option value="western-north">Western North</option>
                                <option value="ahafo">Ahafo</option>
                                <option value="bono-east">Bono East</option>
                                <option value="oti">Oti</option>
                                <option value="north-east">North East</option>
                                <option value="savannah">Savannah</option>
                            </select>
                            <!-- <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="last-month">Last Month</option>
                            <option value="last-month">Last 2 Months</option>
                            <option value="last-month">This Year</option>
                          </select>  -->
                        </div>
                    </div>
                    <div class="">
                        <p class="text-slate-500 text-sm">Total # XX</p>
                        <p class="text-xl font-medium">883</p>
                    </div>
                    <div class="">
                        <p class="text-slate-500 text-sm">Total XXXX</p>
                        <p class="text-xl font-medium">43</p>
                    </div>
                    <div class="">
                        <p class="text-slate-500 text-sm">Total Billing</p>
                        <p class="text-xl font-medium">213,002</p>
                    </div>
                    <div class="">
                        <p class="text-slate-500 text-sm">Total Tax</p>
                        <p class="text-xl font-medium">50,000</p>
                    </div>
                </div>
            </div>


            <!--  Reporting  -->
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>

<!-- Specific javascript files for this page will be here -->
<script src="./../../resources/js/view-users.js"></script>
</body>

</html>
