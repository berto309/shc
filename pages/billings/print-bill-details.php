<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/getBill.php'; // get bill
$title = 'Print Bill Details - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>
<style type="text/css">
    /* Set A4 size */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    @page {
        size: A4;
        margin: 0;
    }

    /* Set content to fill the entire A4 page */
    html,
    body {
        width: 390mm;
        height: 397mm;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Style content with shaded background */
    .content {
        width: 100%;
        /* Adjust the width as needed */
        height: 100%;
        /* Adjust the height as needed*/
        padding: 15px;
        box-sizing: border-box;
        font-family: Times New Roman, sans-serif;
        /*            background-color: #f0f0f0;*/
        /* Light gray shade */
    }

    .content0 {
        font-family: Times New Roman, sans-serif;
        /* Light gray shade */
        font-size: 36px;
    }

    .content1 {
        font-family: Times New Roman, sans-serif;
        /* Light gray shade */
        font-size: 30px;
    }

    .content2 {
        font-family: Times New Roman, sans-serif;
        /* Light gray shade */
        font-size: 27px;
    }

    .content3 {
        font-family: Times New Roman, sans-serif;
        /* Light gray shade */
        font-size: 20px;
    }

    .content4 {
        font-family: Times New Roman, sans-serif;
        /* Light gray shade */
        font-size: 20px;
        font-style: italic;
    }

    .content5 {
        font-family: Times New Roman, sans-serif;
        /* Light gray shade */
        font-size: 18px;
    }

    table,
    th,
    thead,
    td {
        border: 1px solid black;
        border-collapse: collapse;
        padding: 1px;
    }
</style>

<body onload="window.print();">
    <div class="content">
        <div class="p-1 mt-1">
            <div class="pt-1">
                <div id="default-styled-tab-content">
                    <div class="bg-white pb-4" id="styled-billDocument" role="tabpanel"
                        aria-labelledby="billDocument-tab">
                        <div>
                            <div class="w-full">
                                <div class="flex flex-col pt-8 px-12 bg-white dark:bg-neutral-800">
                                    <div class="flex items-center">
                                        <div>
                                            <img src="../../resources/images/shc.png-removebg-preview.png"
                                                class="w-60 h-30" alt="" />
                                        </div>

                                        <div class="flex-1 text-center leading-3 space-y-5">
                                            <h1 class="text-red-700 text-5xl font-bold tracking-wider content0"><b>STATE
                                                    HOUSING COMPANY LTD.</b></h1>
                                            <div>
                                                <p class="text-gray-800 text-xl font-semibold content1 mt-1"><b>Ring
                                                        Road West, Adjacent To Barclays Bank</b></p>
                                                <p class="text-gray-800 text-xl font-semibold content2 mt-2"><b>P.O. Box
                                                        2753, ACCRA Tel: 0302 221 422 / Fax: 221402 / 234749</b></p>
                                            </div>
                                        </div>

                                    </div>
                                    <?php if(isConsolidatedBill($billDetail)): ?>

                                    <div class="relative overflow-x-auto py-4">
                                        <table
                                            class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600 content3">
                                            <thead
                                                class="text-sm bg-gray-50 font-semibold text-gray-900 uppercase content3">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        <?= $billDetail['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?>
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        PROPERTY NO
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-nowrap">
                                                        CLASS
                                                    </th>
                                                    <th scope="col" class="px-6 py-3">
                                                        LOCATION
                                                    </th>
                                                    <?php if($billDetail['type'] === ONETIME): ?>
                                                    <th rowspan="2" class="px-6 py-3 max-w-[25%]  text-left">
                                                        PAYABLE
                                                        (GHS)
                                                    </th>
                                                    <?php else: ?>
                                                    <th rowspan="2" class="px-6 py-3 max-w-[25%]text-left">
                                                        PAYABLE
                                                        (GHS)
                                                    </th>
                                                    <?php endif ?>
                                                </tr>
                                            </thead>

                                            <tr class=" border-b text-gray-600 font-bold">
                                                <td class="px-6 py-4 text-sm w-[15%] content3">
                                                    <span style="text-transform: uppercase;">
                                                        <?= $billDetail['client'] ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-left content3" style="width: 20%;">
                                                    <span style="text-transform: uppercase;">
                                                        <?= $billDetail['account_no'] ?>
                                                    </span>
                                                </td>
                                                <th scope="row"
                                                    class="px-6 py-4 w-[15%] font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm content3">
                                                    <span style="text-transform: uppercase;">
                                                        <?= $billDetail['class'] ?>
                                                    </span>
                                                </th>
                                                <td class="px-6 py-4 w-[15%]  text-sm content3">
                                                    <?= $billDetail['estate_address'] ?>
                                                </td>
                                                <td class="px-6 py-4 text-sm content3">
                                                    <?= roundOff($totalOutStandConsolidatedAmt) ?>
                                                </td>
                                            </tr>



                                        </table>


                                        
                                                        
                                        <div   style="text-transform: uppercase;" class="flex mt-8 items-center  justify-between content2 text-uppercase text-lg text-gray-800 font-medium">
                                              <p><b>Bill No:
                                                <?= $billDetail['inv_no'] ?></b></p>
                                        <p><b>BILL SUMMARY</b></p>
                                        <p><b>Current Bill
                                                Year:                                         
                                                <?= $billDetail['bill_year'] ?>
                                            </p>
                                  
                                        </div>
                                        <hr>
                                        <div class="text-center h-0.5 bg-gray-800"></div>
                                        <div class="relative overflow-x-auto py-10">
                                            <table
                                                class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600 content3">
                                                <thead
                                                    class="text-sm bg-gray-50 font-semibold text-gray-900 uppercase content3">
                                                    <tr>
                                                        <th scope="col" class="px-6 py-3 text-nowrap">
                                                            BILL ID
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-nowrap">
                                                            ITEM
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-nowrap">
                                                            BILL AMOUNT <br /> (GHS)
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-nowrap">
                                                            PAID AMOUNT <br /> (GHS)
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-nowrap">
                                                            OUTSTANDING <br /> (GHS)
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <?php foreach($consolidatedBills as $bill): ?>
                                                <tr class="border-b text-gray-600 font-bold">
                                                    <td class="px-6 py-4 text-sm text-left content3">
                                                        <span style="text-transform: uppercase;">
                                                            <?= $bill['inv_no'] ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-6 max-w-[25%]  py-4 text-sm text-left content3">
                                                        <span style="text-transform: uppercase;">
                                                            <?= $bill['bill_type'] ?>
                                                            <?= $bill['type'] === ONETIME ? ' FEES' : '' ?>
                                                        </span>
                                                    </td>
                                                    <th scope="row" class="px-6 py-4 text-sm content3">
                                                        <?= roundOff($bill['bill_amount']) ?>
                                                    </th>
                                                    <th class="px-6 py-4 text-sm content3">
                                                        <?= roundOff($bill['paid_amount']) ?>
                                                    </th>
                                                    <th class="px-6 py-4 text-sm content3">
                                                        <?= roundOff($bill['bill_outstanding']) ?>
                                                    </th>
                                                </tr>
                                                <?php endforeach?>
                                                <tfoot>
                                                    <tr class="fw-bold text-dark">
                                                        <td class="px-6 py-4 text-sm content3">

                                                        </td>
                                                        <th class="px-6 py-4 text-sm content3">
                                                            TOTAL (GHS)
                                                        </th>
                                                        <th class="px-6 py-4 text-sm content3">
                                                            <?= roundOff($totalOutStandConsolidatedAmt) ?>
                                                        </th>
                                                        <td class="px-6 py-4 text-sm content3">

                                                        </td>
                                                        <td class="px-6 py-4 text-sm content3"> </td>
                                                    </tr>

                                                </tfoot>
                                            </table>
                                        </div>

                                        <?php else: ?>
                                        <?php if($billDetail['type'] !== ONETIME): ?>
                                         <div class="flex items-center justify-between content2 text-uppercase text-lg text-gray-800 font-medium">
                                              <p><b>Bill No:
                                                <?= $billDetail['inv_no'] ?></b></p>
                                        <p><b>GROUND
                                                RENT
                                                DEMAND NOTE</b></p>
                                        <p><b> Bill
                                                Year:
                                                <?= $billDetail['bill_year'] ?>
                                            </p>
                                    </div>
                                        <hr>
                                        <div class="text-center h-0.5 bg-gray-800"></div>
                                        <p class="text-gray-800 font-medium text-base mt-3 content3">Please TAKE NOTE
                                            that
                                            ground rent in respect of the under-mentioned property for the year ending
                                            31-December-<?php onlyYear($billDetail['bill_generated_date']); ?> become due on
                                            01-January-<?php dueYear($billDetail['bill_generated_date']); ?>.
                                        </p>
                                        <?php else: ?>
                                        <div class="flex items-center justify-between content2 text-uppercase text-lg text-gray-800 font-medium">
                                            <p><b>ID:
                                                <?= $billDetail['inv_no'] ?></b></p>
                                            <p
                                                style="text-transform: uppercase;"><b><?= $billDetail['bill_type'] ?>
                                                    FEES</b>
                                            </p>
                                            <p><b>Current Bill
                                                Year:
                                                <?= $billDetail['bill_year'] ?>
                                                </b>
                                            </p>
                                        </div>

                                        <hr>
                                        <div class="text-center h-0.5 bg-gray-800"></div>
                                        <?php endif ?>
                                        <div class="relative overflow-x-auto py-10">
                                            <table
                                                class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600 content3">
                                                <thead
                                                    class="text-sm bg-gray-50 font-semibold text-gray-900 uppercase content3">
                                                    <tr>
                                                        <th scope="col" class="px-6 py-3 text-nowrap">
                                                            <?= $billDetail['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?>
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
                                                        <?php if($billDetail['type'] === ONETIME): ?>
                                                        <th rowspan="2" class="px-6 py-3 max-w-[25%]  text-left">
                                                            PAYABLE
                                                            <br /> (GHS)
                                                        </th>
                                                        <?php else: ?>
                                                        <th rowspan="2" class="px-6 py-3 max-w-[25%]  text-left">
                                                            GROUND RENT PAYABLE
                                                            <br /> (GHS)
                                                        </th>
                                                        <?php endif ?>
                                                    </tr>
                                                </thead>

                                                <tr class=" border-b text-gray-600 font-bold">
                                                    <td class="px-6 py-4 text-sm w-[15%] content3">
                                                        <span style="text-transform: uppercase;">
                                                            <?= $billDetail['client'] ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-sm text-left content3">
                                                        <span style="text-transform: uppercase;">
                                                            <?= $billDetail['account_no'] ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-sm text-left content3">
                                                        <span style="text-transform: uppercase;">
                                                            <?= $billDetail['class'] ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?= $billDetail['estate_address'] ?>
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff($totalAmountToBePaid); ?>
                                                    </td>
                                                </tr>
                                                <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Current Bill
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff($billDetail['bill_amount']); ?>
                                                    </td>
                                                </tr>
                                                <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Discount
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff($billDetail['discount']); ?>
                                                    </td>
                                                </tr>
                                                <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Penalty
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff($billDetail['penalty']); ?>
                                                    </td>
                                                </tr>
                                                <tr class=" border-b text-gray-600 font-bold border-collapse">
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Payments
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff($billDetail['paid_amount']); ?>
                                                    </td>
                                                </tr>


                                                <tr class=" border-b text-gray-600 font-bold border-collapse">
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Arrears
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff($totalArrearsOnBill['arrears']); ?>
                                                    </td>
                                                </tr>
                                            <?php if ($accountBal > 0):?>
                                                <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Amount Due
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff($totalAmountToBePaid);  ?>
                                                    </td>
                                                </tr>

                                                <tr class="border-b text-gray-600 font-bold border-collapse">

                                                    <?php if($billDetail['type'] !== ONETIME): ?>
                                                    <th scope="row"
                                                        class="px-6 text-left py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm content3">
                                                        Lease Expiry Date:
                                                    </th>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php echo (new Date($billDetail['lease_expiry_date']))->format('d-m-Y'); ?>
                                                    </td>
                                                    <?php else: ?>
                                                    <th scope="row"
                                                        class="px-6 text-left py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm content3">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm content3">

                                                    </td>
                                                    <?php endif ?>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Amount Due <br /> ( ) Credit 
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff(0); ?>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                   <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Amount Due
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php roundOff(0);  ?>
                                                    </td>
                                                </tr>

                                                <tr class="border-b text-gray-600 font-bold border-collapse">

                                                    <?php if($billDetail['type'] !== ONETIME): ?>
                                                    <th scope="row"
                                                        class="px-6 text-left py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm content3">
                                                        Lease Expiry Date:
                                                    </th>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php echo (new Date($billDetail['lease_expiry_date']))->format('d-m-Y'); ?>
                                                    </td>
                                                    <?php else: ?>
                                                    <th scope="row"
                                                        class="px-6 text-left py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm content3">

                                                    </th>
                                                    <td class="px-6 py-4 text-sm content3">

                                                    </td>
                                                    <?php endif ?>
                                                    <td class="px-6 py-4 text-sm">

                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        Total Amount Due <br /> ( ) Credit 
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content3">
                                                        <?php $billDetail['credit_bal_paymethod'] === CASH ? roundOff($billDetail['credit_balance']) : roundOff(0) ?>
                                                    </td>
                                                </tr>
                                            <?php endif ?>

                                            </table>
                                            <?php endif ?>

                                            <!-- bill details -->

                                            <!-- Note -->
                                            <p class="my-4 text-lg text-gray-800 font-medium mx-auto"><b>NOTE:</b></p>

                                            <div class="space-y-6">
                                                <div class="flex gap-2">

                                                    <div>
                                                        <p class="text-sm text-gray-700 font-semibold content4">(a)
                                                            Ground Rents are payable to an accredited official of the
                                                            State
                                                            Housing Company Limited or and FIRST ATLANTIC BANK branch.
                                                            Clients who pay through the bank should pick up their
                                                            receipt
                                                            later from our Head Office.
                                                        </p>
                                                        <p class="mt-2 text-sm text-gray-700 font-semibold content4">
                                                            Alternatively, you may wish to settle the Total Amount Due
                                                            at
                                                            the Head office of SHC, opposite Awudome Cemetery, Ring Road
                                                            West.
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex gap-2">

                                                    <div>
                                                        <p class="text-sm text-gray-700 font-semibold content4">
                                                            (b) The company reserves the right to take any action
                                                            including
                                                            law courts to recover all ground rent, one month after it
                                                            became
                                                            due together with costs without further notice.
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex gap-2">

                                                    <div>
                                                        <p class="text-sm text-gray-700 font-semibold content4">
                                                            (c) In accordance with the lease non-payments of the ground
                                                            rent
                                                            reserved constitutes a breach of convenant whereby the
                                                            company
                                                            is entitled forthwith to re-enter and terminate the lease
                                                            without any right of compensation to you.
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex gap-2">
                                                    <div>
                                                        <p class="text-sm text-gray-700 font-semibold content4">
                                                            (d) Please note that ground rent shall be reviewed yearly
                                                            and
                                                            any arrears shall be paid at current rate/value.
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Thank you -->

                                                <div class="flex  justify-start mt-1">
                                                    <!-- Receipient info -->
                                                    <div class="space-y-3 tracking-wide text-sm font-semibold">

                                                        <div
                                                            class="mt-4 text-sm text-gray-800 font-medium mx-auto content4">
                                                            Thank You.
                                                        </div>
                                                        <div
                                                            class=" text-sm text-gray-800 font-medium mx-auto content4">
                                                            Yours faithfully,
                                                        </div>

                                                        <div class="flex items-center  text-left gap-1">
                                                            <img class="image-to-view h-96 w-96 mb-4 mx-auto" style="width: 107px; height: 77px;" src="<?= '../../media/' . SIGNATURE_IMAGES . '/' . getSetting('bill_doc_sign') ?>" />
                                                        </div>

                                                        <div
                                                            class="mt-4 text-sm text-gray-800 font-medium mx-auto content4">
                                                            Operational Manager
                                                        </div>
                                                        <div
                                                            class=" text-sm text-gray-800 font-medium mx-auto content4">
                                                            For Managing Director
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="flex  justify-end" style="margin-top: -150px;">
                                                    <!-- Receipient info -->
                                                    <div class="space-y-3 tracking-wide text-sm font-semibold">
                                                        <div class="self-end w-96 text-left">
                                                            <div class="border-b border-gray-700 p-1">RECEIPIENT</div>
                                                        </div>
                                                        <div class="flex items-center w-96 text-left gap-1">
                                                            <div class="py-1">NAME:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center w-96 text-left gap-1">
                                                            <div class="py-1 ">SERVICE DATE:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center w-96 text-left gap-1">
                                                            <div class="py-1 ">SIGNATURE:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Office use -->
                                                <!-- <div class="w-full  border-gray-700 border-dashed border-2 h-1 mt-20 font-semibold"></div>

                                            <div class="text-left">
                                            <p class="mt-1 mb-5 text-lg text-gray-800 w-full font-medium mx-auto">OFFICE USE</p>
                                            </div>

                                            <table class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600" style="width: 70%;">
                                                <thead class="text-sm bg-gray-50 font-semibold text-gray-900 uppercase">
                                                    <tr>
                                                        <th scope="col" class="px-6 py-3 text-left text-nowrap content5">
                                                            LESSEE
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-left text-nowrap content5">
                                                            CLASS
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-left text-nowrap content5">
                                                            FILE NO
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-left text-nowrap content5">
                                                            PROPERTY NO
                                                        </th>
                                                        
                                                        <th scope="col" class="px-6 py-3 text-nowrap content5 text-left">
                                                            LOCATION
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-nowrap content5 text-left">
                                                            CURRENT CHARGE <br/> (GHS)
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-nowrap content5 text-left">
                                                            ARREARS (GHS) <br/>
                                                            01/01/2006-31/12/
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-left text-nowrap content5">
                                                            TOTAL <br/> AMOUNT DUE <br/> (GHS)
                                                        </th>
                                                      
                                                      
                                                       
                                                    </tr>
                                                </thead>
                                               
                                                <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                    <th scope="row" class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm content5">
                                                    MRS. SALLAH <br/> FRANCIS <br/> DOE
                                                    </th>
                                                    <td class="px-6 py-4 text-sm text-left content5">
                                                    SECOND
                                                    </td>
                                                    <td class="px-6 py-4 text-sm text-left content5">
                                                    EST 1829
                                                    </td>
                                                    <td class="px-6 py-4 text-sm text-left content5">
                                                    2
                                                    </td>
                                                    <th scope="row"
                                                        class="px-6 py-4 font-medium text-gray-900 text-left dark:text-white text-sm content5">
                                                    KANESHIE ESTATE
                                                    </th>
                                                    <td class="px-6 py-4 text-sm border-none content5">
                                                        200
                                                    </td>
                                                
                                                    <td class="px-6 py-4 text-sm content5">
                                                        2600.00
                                                    </td>
                                                    <td class="px-6 py-4 text-sm content5">
                                                        2800.00
                                                    </td>
                                                </tr>
                                               
                                                <tr class=" border-b text-gray-600 font-bold border-collapse">

                                                    <th scope="row"
                                                        class="px-6  py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-sm content5">
                                                    STREET NAME
                                                    </th>
                                                    <td colspan="8" class="px-6 py-4 text-sm text-left">
                                                
                                                    </td>
                                                   
                                                </tr>
                                            </table>

                                            <div class="flex  justify-between mt-12">
                                             Receipient  info -->
                                                <!-- <div class="space-y-3 tracking-wide text-sm font-semibold">
                                                    <div class="self-end w-96 text-left">
                                                        <div class="border-b border-gray-700 p-1">RECEIPIENT</div>
                                                    </div>
                                                    <div class="flex items-center w-96 text-left gap-1">
                                                        <div class="py-1">NAME:</div>
                                                        <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                    </div>
                                                   <div class="flex items-center gap-1">
                                                   <div class="flex items-center w-48 text-left gap-1">
                                                        <div class="py-1 ">SERVICE DATE:</div>
                                                        <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                    </div>
                                                   <div class="flex items-center w-48 text-left gap-1">
                                                        <div class="py-1 ">CONTACT:</div>
                                                        <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                    </div>
                                                   </div>
                                                    <div class="flex items-center w-96 text-left gap-1">
                                                        <div class="py-1 ">SIGNATURE:</div>
                                                        <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                    </div>
                                                </div> -->
                                                <!-- Official  info -->
                                                <!-- <div class="space-y-3 tracking-wide text-sm font-semibold">
                                                    <div class="self-end w-96 text-left">
                                                        <div class="border-b border-gray-700 p-1">OFFICIAL</div>
                                                    </div>
                                                    <div class="flex items-center w-96 text-left gap-1">
                                                        <div class="py-1">NAME:</div>
                                                        <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                    </div>
                                                    <div class="flex items-center w-96 text-left gap-1">
                                                        <div class="py-1 ">SERVICE DATE:</div>
                                                        <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                    </div>
                                                    <div class="flex items-center w-96 text-left gap-1">
                                                        <div class="py-1 ">SIGNATURE:</div>
                                                        <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                    </div>
                                                </div> -->
                                                <!-- </div> -->

                                            </div>
                                            <!-- Note -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include '../../layouts/admin/scripts.php'; ?>
            <!-- Specific javascript files for this page will be here -->
            <script src="./../../resources/js/payment-logic.js"></script>
            <script src="./../../resources/js/payment-history-table.js"></script>
            <script src="./../../resources/js/arrears-history-table.js"></script>
</body>

</html>
