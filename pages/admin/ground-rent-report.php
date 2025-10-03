<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Ground Rent Report - SHC Office Automation System'; // title in <head></head> tag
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
               Ground Rent Report
            </h2>
            <div class="pt-6">
            <div class="w-full relative overflow-x-auto  p-4 bg-white border border-gray-200 rounded-lg  sm:p-6">
                <div class="w-full md:px-16">
                     
                                    <!-- Grid -->
                                    <div class="flex items-center md:px-8">
                                        <div>
                                            <img src="../../resources/images/shc.png-removebg-preview.png"
                                                class="w-40 h-30" alt="" />
                                        </div>

                                        <div class="flex-1 text-center leading-3 space-y-5">
                                            <h1 class="text-red-700 text-4xl font-bold tracking-wider">STATE HOUSING
                                                COMPANY LTD.</h1>
                                            <div>
                                                <p class="text-gray-800 text-lg font-bold">Ring Road West, Adjacent
                                                    To Barclays Bank</p>
                                                <p class="text-gray-800 text-lg font-bold">P.O. Box 2753, ACCRA Tel:
                                                    0302 221 422 / Fax: 221402 / 234749</p>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="mt-24 w-full text-center">
                                    <p class="text-lg text-gray-800 font-[400] mx-auto">
                                        STATE HOUSING COMPANY LIMITED
                                    </p>
                                    </div>
                                    <div class="text-center font-thin h-0.5 bg-gray-600"></div>
                                    <div class=" w-full text-center">
                                    <p class="text-lg text-gray-800 py-1 font-[400] mx-auto">
                                       GROUND REPORT
                                    </p>
                                    </div>

                                    <div class="text-center font-thin h-0.5 bg-gray-600"></div>
                                    <div class="flex justify-between items-center">
                                        <p>DATE:   30/01/18</p>
                                        <p>PAGE:   1</p>
                                    </div>

                                   <div class="mt-12 overflow-x-auto">
                                        <div class="flex ">
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r border-l  w-1/6">
                                                <span>FILE NO.</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r  w-3/6">
                                                <span>EST 1829</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r  w-2/6">
                                                <span>HOUSE NO</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r w-1/6">
                                                <span>2</span>
                                            </div>
                                        </div>
                                        <div class="whitespace-nowrap flex ">
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-l border-r w-1/6">
                                                <span>LESSEE</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r w-3/6">
                                                <span>MRS SALLAH FRANCIS DOE</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r w-2/6">
                                                <span>RENT BAL</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r w-1/6">
                                                <span>2600.00</span>
                                            </div>
                                        </div>
                                        <div class="whitespace-nowrap flex ">
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r border-l  w-1/6">
                                                <span>ESTATE</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r  w-3/6">
                                                <span>KANESHIE</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r  w-2/6">
                                                <span>PERIOD</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r  w-1/6">
                                                <span>2006-2018</span>
                                            </div>
                                        </div>
                                        <div class="whitespace-nowrap flex ">
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-l border-b w-1/6">
                                                <span>STREET</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-b w-3/6">
                                                <span></span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-b w-2/6">
                                                <span></span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-r border-b w-1/6">
                                                <span></span>
                                            </div>
                                        </div>
                                   </div>

                                   <div class="mt-5 overflow-x-auto">
                                        <div class="whitespace-nowrap flex ">
                                            <div class="whitespace-nowrap flex-1 p-2  border-t text-center border-l  w-1/6">
                                                <span>RECEIPT NO.</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2  border-l border-t text-center  w-1/6">
                                                <span>DATE</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2  border-l border-t text-center  w-1/6">
                                                <span>AMOUNT (GHS)</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2  border-l border-t text-center   w-1/6">
                                                <span>PAID BY</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2  border-l border-t text-center   w-1/6">
                                                <span>CHEQUE NO</span>
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-l border-t text-center border-r  w-1/6">
                                                <span>PERIOD</span>
                                            </div>
                                        </div>
                                        <div class="whitespace-nowrap flex ">
                                            <div class="text-center flex-1 p-2 border-r border-t border-l border-b w-1/6">
                                                <span>2784</span> 
                                            </div>
                                            <div class="text-center flex-1 border-r p-2 border-t border-b w-1/6">
                                                <span>26 Jul 12</span>
                                            </div>
                                            <div class="text-center flex-1 border-r p-2 border-t border-b w-1/6">
                                                <span>200.00</span>
                                            </div>
                                            <div class="text-center flex-1 p-2 border-t border-r border-b w-1/6">
                                                <span>Cash</span>
                                            </div>
                                            <div class="text-center flex-1 p-2 border-t border-r border-b w-1/6">
                                                <span>Cash</span>
                                            </div>
                                            <div class="text-center flex-1 p-2 border-t border-r border-b w-1/6">
                                                <span>2004-2005</span>
                                            </div>
                                        </div>
                                   </div>

                                   <div class="mt-5   w-1/2">
                                        <div class="whitespace-nowrap flex ">
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-l text-center border-b w-1/6">
                                                <span>TOTAL PAYMENTS</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-x text-center  border-b w-1/6">
                                                <span>200.00</span>
                                            </div>
                                           
                                        </div>
                                      
                                   </div>

                                     <!-- Buttons -->
                                <div class="mt-6 flex justify-end gap-x-3 mr-4">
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
                                <!-- End Buttons -->
                </div>
            </div>
            </div>
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>

</body>

</html>
