<?php
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
$title = 'Print Bill Details - SHC Office Automation System'; // title in <head></head> tag

$bootstrapCss = file_get_contents('../../resources/assets/css/vendors_css.css');
$flowBiteCss = file_get_contents('../../resources/css/flowbite.min.css');
$tailwindCss = file_get_contents('../../resources/css/styles.css');

$combinedCss = $bootstrapCss . PHP_EOL . $tailwindCss . PHP_EOL . $flowBiteCss;

?>
<!DOCTYPE html>
<html lang="en">

<style type="text/css">
    <?=$combinedCss ?>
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
    }
</style>
  

<body>
    <div class="p-15">
        <div class="pt-8 px-12 bg-white">
            <div class="d-flex align-items-center">
                <div>
                    <img src="../../resources/images/shc.png-removebg-preview.png" style="width:240px; height:208px;"
                        alt="shc logo">
                </div>

                <div class="flex-grow-1 text-center">
                    <h1 style="color: #C81E1E;" class="display-3 fw-bold">
                        STATE HOUSING COMPANY LTD.</h1>
                    <div>
                        <p class="text-dark h4 fw-semibold">Ring Road West,
                            Adjacent To Barclays Bank</p>
                        <p class="text-dark h4 fw-semibold">P.O. Box 2753,
                            ACCRA Tel: 0302 221 422 / Fax: 221402 / 234749
                        </p>
                    </div>
                </div>
            </div>
            <?php if(isConsolidatedBill($billDetail)): ?>
            <div class="text-center bg-dark" style="height: 2px;"></div>

            <div class="table-responsive py-2">
                <table class="table table-md text-start text-dark">
                    <thead class="text-dark text-uppercase fw-semibold">
                        <tr >
                            <th scope="col" >
                                <?= $billDetail['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?></th>

                            <th scope="col" >
                                PROPERTY NO</th>
                            <th scope="col" >
                                CLASS</th>
                            <th scope="col" >
                                LOCATION</th>
                            <?php if($billDetail['type'] === ONETIME): ?>
                            <th scope="col"  class="text-left">PAYABLE (GHS)
                            </th>
                            <?php else: ?>
                            <th scope="col"  class="text-left">PAYABLE (GHS)
                            </th>
                            <?php endif ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="fw-bold text-dark">
                            <td class="text-uppercase">
                                <?= $billDetail['client'] ?></td>

                            <td class="text-left text-uppercase">
                                <?= $billDetail['account_no'] ?></td>
                            <td class="text-uppercase">
                                <?= $billDetail['class'] ?></td>
                            <td><?= $billDetail['estate_address'] ?></td>
                            <td><?= roundOff($totalOutStandConsolidatedAmt) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="table-responsive pB-2">
                <p class="h5 text-dark fw-medium text-center">BILL SUMMARY</p>
                <div class="text-center bg-dark" style="height: 2px;"></div>
                <table class="table table-md text-start text-dark">
                    <thead class="bg-light text-dark text-uppercase fw-semibold">
                        <tr style="background: #F9FAFB;">
                            <th scope="col" style="border-bottom-color: transparent;">
                                BILL ID</th>
                            <th scope="col" style="border-bottom-color: transparent;">
                                ITEM</th>

                            <th scope="col" style="border-bottom-color: transparent;">
                                BILL AMOUNT (GHS)</th>
                            <th scope="col" style="border-bottom-color: transparent;">
                                PAID AMOUNT (GHS)</th>
                            <th scope="col" style="border-bottom-color: transparent;">
                                OUTSTANDING AMOUNT (GHS)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($consolidatedBills as $bill): ?>
                        <tr class="fw-bold text-dark">
                            <td class="text-uppercase">
                                <p class="mb-0"><?= $bill['inv_no'] ?></p>
                            </td>
                            <td class="text-uppercase">
                                <p class="mb-0"><?= $bill['bill_type'] ?>
                                    <?= $bill['type'] === ONETIME ? ' FEES' : '' ?></p>
                            </td>
                            <td class="text-left text-uppercase">
                                <?= roundOff($bill['bill_amount']) ?></td>
                            <td class="text-uppercase">
                                <?= roundOff($bill['paid_amount']) ?></td>
                            <td><?= roundOff($bill['bill_outstanding']) ?></td>
                            <td></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold text-dark">
                            <td class="text-uppercase">

                            </td>
                            <td class="text-uppercase">
                                Total (GHS)
                            </td>
                            <td class="text-left text-uppercase">
                                <?= 0 ?>
                            </td>
                            <td class="text-uppercase">

                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <?php else: ?>
            <?php if($billDetail['type'] !== ONETIME): ?>
            <p class="mt-4 h5 text-dark fw-medium text-center">GROUND RENT
                DEMAND NOTE</p>
            <div class="text-center bg-dark" style="height: 2px;"></div>
            <p class="text-dark fw-medium mt-3">Please TAKE NOTE that
                ground rent in respect of the under-mentioned property for
                the year ending
                31-December-<?php onlyYear($billDetail['bill_generated_date']); ?> become due on
                01-January-<?php dueYear($billDetail['bill_generated_date']); ?>.</p>
            <?php else: ?>
            <p class="mt-4 h5 text-dark fw-medium text-center text-uppercase">
                <?= $billDetail['bill_type'] ?> FEES</p>
            <div class="text-center bg-dark" style="height: 2px;"></div>
            <?php endif ?>

            <div class="table-responsive py-5">
                <table class="table table-md text-start text-dark">
                    <thead class="bg-light text-dark text-uppercase fw-semibold">
                        <tr style="background: #F9FAFB;">
                            <th scope="col" style="border-bottom-color: transparent;">
                                <?= $billDetail['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?></th>

                            <th scope="col" style="border-bottom-color: transparent;">
                                PROPERTY NO</th>
                            <th scope="col" style="border-bottom-color: transparent;">
                                CLASS</th>
                            <th scope="col" style="border-bottom-color: transparent;">
                                LOCATION</th>
                            <?php if($billDetail['type'] === ONETIME): ?>
                            <th scope="col" style="border-bottom-color: transparent;" class="text-left">PAYABLE (GHS)
                            </th>
                            <?php else: ?>
                            <th scope="col" style="border-bottom-color: transparent;" class="text-left">GROUND RENT
                                PAYABLE (GHS)
                            </th>
                            <?php endif ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="fw-bold text-dark">
                            <td class="text-uppercase">
                                <?= $billDetail['client'] ?></td>

                            <td class="text-left text-uppercase">
                                <?= $billDetail['account_no'] ?></td>
                            <td class="text-uppercase">
                                <?= $billDetail['class'] ?></td>
                            <td><?= $billDetail['estate_address'] ?></td>
                            <td></td>
                        </tr>
                        <tr class="fw-bold text-dark">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>Current Bill</td>
                            <td><?php roundOff($billDetail['bill_amount']); ?></td>
                        </tr>
                        <tr class="fw-bold text-dark">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>Total Payments</td>
                            <td><?php roundOff($billDetail['paid_amount']); ?></td>
                        </tr>
                        <tr class="fw-bold text-dark">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>Total Arrears</td>
                            <td>0</td>
                        </tr>
                        <tr class="fw-bold text-dark">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>Total Amount Due</td>
                            <td>0</td>
                        </tr>
                        <tr class="fw-bold text-dark">
                            <?php if($billDetail['type'] !== ONETIME): ?>
                            <td>Lease Expiry Date:</td>
                            <td><?php echo is_null($billDetail['lease_expiry_date']) ? '' : convertDateReg($billDetail['lease_expiry_date']); ?></td>
                            <?php else: ?>
                            <td></td>
                            <td></td>
                            <?php endif ?>
                            <td></td>
                            <td>Total Amount Due <br> ( ) Credit Balance
                            </td>
                            <td>0</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <?php endif ?>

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
                                            <div style="width: 100%" class="mt-12">
                                                
                                                <div style="display: inline-block; width: 49%">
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

                                                        <div class="flex items-center w-96 text-left gap-1">
                                                            <img src="../../media/main/sig.png">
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

                                                <div style="display: inline-block; width: 49%; margin-top:-40px">
                                                    <!-- Receipient info -->
                                                    <div class="space-y-3 tracking-wide text-sm font-semibold">
                                                        <div class="flex items-center text-left gap-1" style="width: auto;">
                                                            <div class="py-1">RECEIPIENT:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center text-left gap-1" style="width: auto;">
                                                            <div class="py-1">NAME:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center text-left gap-1" style="width: auto;">
                                                            <div class="py-1 ">SERVICE DATE:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center text-left gap-1" style="width: auto;">
                                                            <div class="py-1 ">SIGNATURE:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

        </div>

    </div>

</body>

</html>
