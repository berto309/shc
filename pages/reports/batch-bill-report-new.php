<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/billings/getBatchGeneratedBills.php';  // get batch generated bills
$title = 'Ground Rent Report - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="./../../resources/images/shc.png-removebg-preview.png">
    <title><?= isset($title) ? $title : 'Admin - SHC Office Automation System' ?></title>
    
    <!-- Vendors Style-->
    <link rel="stylesheet" href="../../resources/assets/css/vendors_css.css">
      
    <!-- Style-->  
    <link rel="stylesheet" href="../../resources/assets/css/style.css">
    <link rel="stylesheet" href="../../resources/assets/css/skin_color.css">
    <link rel="stylesheet" href="../../resources/assets/css/custom.css">
    <link rel="stylesheet" href="./../../resources/css/flowbite.min.css" />
   <style>
     [x-cloak] > * {
        display: none;
    }
    .choices {
      width: 100%;
      margin-bottom: 0;
    }
    .iti--inline-dropdown {
      width: 100%;
    }
   </style>
</head>

<body>
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

<div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <h2 class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
               Bills Generated for 
            </h2>
            <div class="pt-6">
            <div class="w-full relative overflow-x-auto  p-4 bg-white border border-gray-200 rounded-lg  sm:p-6">
                <div class="w-full md:px-2">
                     
                                    <!-- Grid -->
                                    <div class="flex items-center md:px-8">
                                        <div>
                                            <img src="../../resources/images/shc.png-removebg-preview.png"
                                                class="w-40 h-30" alt="" />
                                        </div>

                                        <div class="flex-1 text-center leading-3 space-y-5">
                                            <h1 class="text-red-700 text-4xl font-bold tracking-wider"> 
                                                STATE HOUSING COMPANY LTD. 
                                            </h1>
                                            <div>
                                                <p class="text-gray-800 text-lg font-bold">Ring Road West, Adjacent
                                                    To Barclays Bank</p>
                                                <p class="text-gray-800 text-lg font-bold">P.O. Box 2753, ACCRA Tel:
                                                    0302 221 422 / Fax: 221402 / 234749</p>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="mt-24 w-full text-center">
                                    <p class="text-lg text-gray-800 font-[400] mx-auto font-bold">
                                        STATE HOUSING COMPANY LIMITED
                                    </p>
                                    </div>
                                    <div class="text-center font-thin h-0.5 bg-gray-600"></div>
                                    <div class=" w-full text-center">
                                    <p class="text-lg text-gray-800 py-1 font-[400] mx-auto" style="text-transform: uppercase; font-weight: bolder;">
                                       <?= $batch['bill_type'];?> REPORT FOR YYYY
                                    </p>
                                    </div>

                                    <div class="text-center font-thin h-0.5 bg-gray-600"></div>
                                    <div class="flex justify-between items-center">
                                    <p>
                                        <span  class="font-bold">DATE:</span> <?= $batch['created_at'];?>
                                    </p>
                                    <p>
                                        <span  class="font-bold">TOTAL BILLS COUNT:</span> <?=$invoices1['numberBil'];?>
                                    </p>
                                    </div>

                                   <div class="mt-5 overflow-x-auto text-sm">
                                        <div class="whitespace-nowrap flex">
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-t text-center border-l  w-[18%]">
                                                <span>Account No</span> 
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-t text-center border-l  w-[18%]">
                                                <span>File No</span> 
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center  w-[18%]">
                                                <span>Client</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center  w-[18%]">
                                                <span>Bill Type</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center  w-[18%]">
                                                <span>Plot Size</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center   w-[18%]">
                                                <span>Rate</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2 border-l border-t text-center border-r  w-[18%]">
                                                <span>No of Years</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center   w-[18%]">
                                                <span>Bill Amount</span>
                                            </div>
                                        </div>

                                        <?php foreach ($invoices as $invoice):?>
                                            <div class="whitespace-nowrap flex ">
                                                <div class="text-center flex-1 p-2 border-r border-t border-l border-b w-[18%]">
                                                    <span><?= $invoice['account_no'] ?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-r border-t border-l border-b w-[18%]">
                                                    <span><?= $invoice['file_no'] ?></span>
                                                </div>
                                                <div class="text-center flex-1 border-r p-2 border-t border-b w-[18%]">
                                                    <span><?= $invoice['client'];?></span>
                                                </div>
                                                <div class="text-center flex-1 border-r p-2 border-t border-b w-[18%]">
                                                    <span><?= $invoice['code'];?></span>
                                                </div>

                                                <div class="text-center flex-1 border-r p-2 border-t border-b w-[18%]">
                                                    <span><?= $invoice['plot_size'];?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-t border-r border-b w-[18%]">
                                                    <span><?= $invoice['rate'];?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-t border-r border-b w-[18%]">
                                                    <span><?= $invoice['no_of_years'];?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-t border-r border-b w-[18%]">
                                                    <span><?php roundOff($invoice['bill_amount']);?></span>
                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                        <?php if(empty($invoices)): ?>
                                            <td colspan="12" class="text-center py-4">No data</td>
                                        <?php endif ?>
                                   </div>

                                   <div class="mt-5  text-sm w-1/2">
                                        <div class="whitespace-nowrap flex ">
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-l text-center border-b w-1/6">
                                                <span>TOTAL AMOUNT</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-x text-center  border-b w-1/6">
                                                <span><?php roundOff($invoices1['sumBill']);?></span>
                                            </div>
                                           
                                        </div>
                                      
                                   </div>

                                     <!-- Buttons -->
                                        <div class="mt-6 flex justify-end gap-x-3 mr-4">
                                            <a class="py-2 px-3 inline-flex justify-center items-center gap-2 rounded-lg border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-transparent focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm dark:bg-neutral-800 dark:hover:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-white dark:focus:ring-offset-gray-800"
                                                href="./download-bill-report-pdf.php?id=<?= $batch['id'] ?>">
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
                                                href="./print-batch-bill-report.php?id=<?= $batch['id'] ?>">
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