<?php
include '../../../includes/links/config.php'; // Includes Login Script
require_once '../../../includes/function/functions.php'; // Includes functions
require_once '../../../includes/class/Date.php'; // get date
require_once '../../../includes/class/Builder.php'; // 
$title = 'Bill PDF Template - SHC Office Automation System'; // title in <head></head> tag

$bootstrapCss = file_get_contents('../../../resources/assets/css/vendors_css.css');
$flowBiteCss = file_get_contents('../../../resources/css/flowbite.min.css');
$tailwindCss = file_get_contents('../../../resources/css/styles.css');

$combinedCss = $bootstrapCss . PHP_EOL . $tailwindCss . PHP_EOL . $flowBiteCss;

$logoPath = '../../../resources/images/shc.png-removebg-preview.png';
$signaturePath = '../../../media/' . SIGNATURE_IMAGES . '/'. getSetting('bill_doc_sign');
$logoImageBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
$signatureBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($signaturePath));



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
        font-family: "Times New Roman", Times, serif;
        /*            background-color: #f0f0f0;*/
        /* Light gray shade */
    }

    .content0 {
        font-family: "Times New Roman", Times, serif;
        /* Light gray shade */
        font-size: 26px;
    }

    .content1 {
        font-family: "Times New Roman", Times, serif;
        /* Light gray shade */
        font-size: 20px;
    }

    .content6 {
        font-family: "Times New Roman", Times, serif;
        /* Light gray shade */
        font-size: 17px;
    }

    .content3 {
        font-family: "Times New Roman", Times, serif;
        /* Light gray shade */
        font-size: 10px;
    }

    .content4 {
        font-family: "Times New Roman", Times, serif;
        /* Light gray shade */
        font-size: 12px;
        font-style: italic;
        font-weight: bold;
    }

    .content5 {
        font-family: "Times New Roman", Times, serif;
        /* Light gray shade */
        font-size: 18px;
    }

    .content7 {
        font-family: "Times New Roman", Times, serif;
        /* Light gray shade */
        font-size: 12px;
    }

    table,
    th,
    thead,
    td {
        border: 1px solid black;
        border-collapse: collapse;
        padding-left: 10px;
        padding-right: 10px;
    }
</style>


<body>
    <div class="content">
        <div class="p-1 mt-1">
            <div class="pt-1">
                <div id="default-styled-tab-content">
                    <div class="bg-white pb-4" id="styled-billDocument" role="tabpanel"
                        aria-labelledby="billDocument-tab">
                        <div>
                            <div class="w-full">
                                <div class="p-15">
                                    <div class="flex flex-col pt-8 px-12 bg-white">
                                        <div style="width: 100%;">
                                            <div style="display: inline-block; width: 30%;">
                                                <img class="w-60 h-30" src="<?= $logoImageBase64 ?>"
                                                    style="width: 120px;; height: 62px;">
                                            </div>

                                            <div class="flex-1 text-center leading-3 space-y-5"
                                                style="margin-top: -90px; margin-left: 100px;">
                                                <h1 class="text-red-700 text-5xl font-bold tracking-wider content0">
                                                    <b>STATE
                                                        HOUSING COMPANY LTD.</b></h1>
                                                <div>
                                                    <p class="text-gray-800 text-xl font-semibold content1">
                                                        <b>Ring Road West, Adjacent To Barclays Bank</b>
                                                    </p>
                                                    <p class="text-gray-800 text-xl font-semibold content6"
                                                        style="margin-top: -5px">
                                                        <b>P.O. Box 2753, ACCRA Tel: 0302 221 422 / Fax: 221402 /
                                                            234749</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if(isConsolidatedBill($data['bill_detail'])): ?>
                                        <div class="text-center" style="height: 2px;"></div>

                                        <div class="table-responsive py-5">
                                            <table
                                                class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600 content3"
                                                style="width: 100%;">
                                                <thead class="text-dark bg-white text-uppercase fw-semibold">
                                                    <tr>
                                                        <th scope="col">
                                                            <?= $data['bill_detail']['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?>
                                                        </th>
                                                        <th scope="col">
                                                            PROPERTY NO</th>
                                                        <th scope="col">
                                                            CLASS</th>
                                                        <th scope="col">
                                                            LOCATION</th>
                                                        <?php if($data['bill_detail']['type'] === ONETIME): ?>
                                                        <th  scope="col">
                                                            PAYABLE (GHS)
                                                        </th>
                                                        <?php else: ?>
                                                        <th scope="col">
                                                            PAYABLE (GHS)
                                                        </th>
                                                        <?php endif ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="fw-bold text-dark">
                                                        <td class="text-uppercase">
                                                            <?= $data['bill_detail']['client'] ?></td>
                                                        <td class="text-left text-uppercase">
                                                            <?= $data['bill_detail']['account_no'] ?></td>
                                                        <td class="text-left text-uppercase">
                                                            <?= $data['bill_detail']['class'] ?></td>
                                                        <td class="text-left">
                                                            <?= $data['bill_detail']['estate_address'] ?></td>
                                                        <td><?= roundOff($data['outstand_consolidated_bill_amount']) ?>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="table-responsive pb-2">
                                            <p class="h5 text-dark fw-medium text-center">BILL SUMMARY</p>
                                            <div class="text-center bg-dark" style="height: 2px;"></div>
                                            <table style="width: 100%;" class="table table-md text-start text-dark">
                                                <thead class="text-dark bg-white text-uppercase fw-semibold">
                                                    <tr>
                                                        <th scope="col">
                                                            BILL ID</th>
                                                        <th scope="col">
                                                            ITEM</th>

                                                        <th scope="col">
                                                            BILL AMOUNT (GHS)</th>
                                                        <th scope="col">
                                                            PAID AMOUNT (GHS)</th>
                                                        <th scope="col">
                                                            OUTSTANDING (GHS)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($data['consolidated_bills'] as $bill): ?>
                                                    <tr class="fw-bold text-dark">
                                                        <td class="text-uppercase">
                                                            <p class="mb-0"><?= $bill['inv_no'] ?></p>
                                                        </td>
                                                        <td class="text-uppercase">
                                                            <p class="mb-0"><?= $bill['bill_type'] ?>
                                                                <?= $bill['type'] === ONETIME ? ' FEES' : '' ?></p>
                                                        </td>
                                                        <td class="text-center text-uppercase">
                                                            <?= roundOff($bill['bill_amount']) ?></td>
                                                        <td class="text-center text-uppercase">
                                                            <?= roundOff($bill['paid_amount']) ?></td>
                                                        <td class="text-center text-uppercase">
                                                            <?= roundOff($bill['bill_outstanding']) ?></td>
                                                       
                                                    </tr>
                                                    <?php endforeach ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr class="fw-bold text-dark">
                                                        <!-- <td class="text-uppercase">

                                                        </td> -->
                                                        <td class="text-uppercase">

                                                        </td>
                                                        <td class="text-uppercase">
                                                            Total (GHS)
                                                        </td>
                                                        <td class="text-center text-uppercase">
                                                            <?= roundOff($data['outstand_consolidated_bill_amount']) ?>
                                                        </td>
                                                        <td class="text-uppercase">

                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                        <?php else: ?>
                                        <?php if($data['bill_detail']['type'] !== ONETIME ): ?>
                                        <div
                                            class="flex items-center justify-between content2 text-uppercase text-lg text-gray-800 font-medium">
                                            <p style="text-align: left; font-family: 'Times New Roman', Times, serif;">
                                                <b
                                                    style="font-size: 14px; font-family: 'Times New Roman', Times, serif;">Bill
                                                    No: <?= $data['bill_detail']['inv_no'] ?></b>
                                                <b style="padding-left: 60px; font-size: 14px;">GROUND RENT DEMAND
                                                    NOTE</b>
                                                <b style="padding-left: 120px; font-size: 14px;">Bill Year:
                                                    <?= $data['bill_detail']['bill_year'] ?></b>
                                            </p>
                                        </div>

                                        <hr style="height: 1px; background-color: black;">
                                        <p class="text-dark fw-medium mt-3 content3">Please TAKE NOTE that
                                            ground rent in respect of the under-mentioned property for
                                            the year ending
                                            31-December-<?php onlyYear($data['bill_detail']['bill_generated_date']); ?> become due on
                                            01-January-<?php dueYear($data['bill_detail']['bill_generated_date']); ?>.
                                        </p>
                                        <?php else: ?>
                                        <p class="mt-4 h5 text-dark fw-medium text-center text-uppercase">
                                            <?= $data['bill_detail']['bill_type'] ?> FEES</p>
                                        <div class="text-center bg-dark" style="height: 2px;"></div>
                                        <?php endif ?>

                                        <div class="table-responsive py-5">
                                            <table
                                                class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600 content7">
                                                <thead class="text-dark text-uppercase fw-semibold bg-gray">
                                                    <tr>
                                                        <th class="text-left">
                                                            <?= $data['bill_detail']['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?>
                                                        </th>
                                                        <th class="text-left">
                                                            PROPERTY NO</th>
                                                        <th class="text-left">
                                                            CLASS</th>
                                                        <th>
                                                            LOCATION
                                                        </th>
                                                        <?php if($data['bill_detail']['type'] === ONETIME): ?>
                                                        <th class="text-left">PAYABLE (GHS)
                                                        </th>
                                                        <?php else: ?>
                                                        <th class="text-left">GROUND RENT
                                                            PAYABLE (GHS)
                                                        </th>
                                                        <?php endif ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="border-b text-gray-600 font-bold">
                                                        <td class="text-uppercase">
                                                            <?= $data['bill_detail']['client'] ?>
                                                        </td>

                                                        <td class="text-left text-uppercase">
                                                            <?= $data['bill_detail']['account_no'] ?></td>
                                                        <td class="text-uppercase text-center">
                                                            <?= $data['bill_detail']['class'] ?></td>
                                                        <td class="text-left">
                                                            <?= $data['bill_detail']['estate_address'] ?>

                                                        </td>
                                                        <td><?= roundOff($data['amount_tobe_paid']) ?></td>
                                                    </tr>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Current Bill</td>
                                                        <td><?php roundOff($data['bill_detail']['bill_amount']); ?></td>
                                                    </tr>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Discount</td>
                                                        <td><?php roundOff($data['bill_detail']['discount']); ?></td>
                                                    </tr>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Penalty</td>
                                                        <td><?php roundOff($data['bill_detail']['penalty']); ?></td>
                                                    </tr>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Payments</td>
                                                        <td><?php roundOff($data['bill_detail']['paid_amount']); ?></td>
                                                    </tr>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Arrears</td>
                                                        <td><?= roundOff($data['arrears_on_bill']) ?></td>
                                                    </tr>
                                                    <?php if ($data['account_balance'] > 0):?>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Amount Due</td>
                                                        <td><?= roundOff($data['amount_tobe_paid']) ?></td>
                                                    </tr>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <?php if($data['bill_detail']['type'] !== ONETIME): ?>
                                                        <td>Lease Expiry Date:</td>
                                                        <td><?php echo is_null($data['bill_detail']['lease_expiry_date']) ? '' : (new Date($data['bill_detail']['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                        <?php else: ?>
                                                        <td></td>
                                                        <td></td>
                                                        <?php endif ?>
                                                        <td></td>
                                                        <td>Total Amount Due <br> ( ) Credit Balance
                                                        </td>
                                                        <td><?= roundOff(0) ?></td>
                                                    </tr>
                                                    <?php else: ?>
                                                         <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Amount Due</td>
                                                        <td><?= roundOff(0) ?></td>
                                                    </tr>
                                                    <tr class="border-b text-gray-600 font-bold border-collapse">
                                                        <?php if($data['bill_detail']['type'] !== ONETIME): ?>
                                                        <td>Lease Expiry Date:</td>
                                                        <td><?php echo is_null($data['bill_detail']['lease_expiry_date']) ? '' : (new Date($data['bill_detail']['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                        <?php else: ?>
                                                        <td></td>
                                                        <td></td>
                                                        <?php endif ?>
                                                        <td></td>
                                                        <td>Total Amount Due <br> ( ) Credit Balance
                                                        </td>
                                                        <td><?php $data['bill_detail']['credit_bal_paymethod'] === CASH ? roundOff($billDetail['bill_detail']['credit_balance']) : roundOff(0) ?></td>
                                                    </tr>
                                                    <?php endif ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php endif ?>

                                        <p><b>NOTE:</b></p>

                                        <div class="space-y-6">
                                            <div class="flex gap-2 mt-4">

                                                <div>
                                                    <p class="text-sm text-gray-700 font-semibold content4">(a)
                                                        Ground Rents are payable to an accredited official of the
                                                        State
                                                        Housing Company Limited or and FIRST ATLANTIC BANK branch.
                                                        Clients who pay through the bank should pick up their
                                                        receipt
                                                        later from our Head Office. Alternatively, you may wish to
                                                        settle the Total Amount Due
                                                        at
                                                        the Head office of SHC, opposite Awudome Cemetery, Ring Road
                                                        West.
                                                    </p>

                                                </div>
                                            </div>

                                            <div class="flex gap-2 mt-4">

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

                                            <div class="flex gap-2 mt-4">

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

                                                        <div class="flex items-center text-left gap-1">
                                                            <img class="image-to-view h-96 w-96 mb-4 mx-auto" style="width: 107px; height: 77px;" src="<?= $signatureBase64 ?>">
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

                                                <div
                                                    style="display: inline-block; width: 49%; margin-top:-40px; font-size: 10px;">
                                                    <!-- Receipient info -->
                                                    <div class="space-y-3 tracking-wide">
                                                        <div class="flex items-center text-left gap-1"
                                                            style="width: auto;">
                                                            <div class="py-1">RECEIPIENT:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center text-left gap-1"
                                                            style="width: auto;">
                                                            <div class="py-1">NAME:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center text-left gap-1"
                                                            style="width: auto;">
                                                            <div class="py-1 ">SERVICE DATE:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                        <div class="flex items-center text-left gap-1"
                                                            style="width: auto;">
                                                            <div class="py-1 ">SIGNATURE:</div>
                                                            <div class="flex-1 border-b border-gray-700 p-1"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
