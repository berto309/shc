<?php
include '../../../includes/links/config.php'; // Includes Login Script
require_once '../../../includes/function/functions.php'; // Includes functions
require_once '../../../includes/class/Date.php'; // get date
require_once '../../../includes/class/Builder.php'; // get date
$title = 'Bill Range PDF Template - SHC Office Automation System'; // title in <head></head> tag

    

$bootstrapCss = file_get_contents('../../../resources/assets/css/vendors_css.css');
$flowBiteCss = file_get_contents('../../../resources/css/flowbite.min.css');
$tailwindCss = file_get_contents('../../../resources/css/styles.css');

$combinedCss = $bootstrapCss . PHP_EOL . $tailwindCss . PHP_EOL . $flowBiteCss;

$logoPath = "../../../resources/images/shc.png-removebg-preview.png";
$signaturePath = '../../../media/' . SIGNATURE_IMAGES . '/'. getSetting('bill_doc_sign');
$logoImageBase64 = "data:image/png;base64," . base64_encode(file_get_contents($logoPath));
$signatureBase64 = "data:image/png;base64," . base64_encode(file_get_contents($signaturePath));

?>
<!DOCTYPE html>
<html lang="en">

<style type="text/css">
    <?= $combinedCss ?>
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
                    <div class="bg-white pb-4" id="styled-billDocument"
                        role="tabpanel" aria-labelledby="billDocument-tab">
                        <div>
                            <div class="w-full">
                                <div class="p-15">
                                    <div class="flex flex-col pt-8 px-12 bg-white">
                                        <div style="width: 100%;">
                                            <div style="display: inline-block; width: 30%;">
                                                <img class="w-60 h-30" src="<?= $logoImageBase64; ?>" style="width: 120px;; height: 62px;">
                                            </div>

                                            <div class="flex-1 text-center leading-3 space-y-5" style="margin-top: -90px; margin-left: 100px;">
                                                <h1 class="text-red-700 text-5xl font-bold tracking-wider content0"><b>STATE
                                                        HOUSING COMPANY LTD.</b></h1>
                                                <div>
                                                    <p class="text-gray-800 text-xl font-semibold content1">
                                                        <b>Ring Road West, Adjacent To Barclays Bank</b>
                                                    </p>
                                                    <p class="text-gray-800 text-xl font-semibold content6" style="margin-top: -5px">
                                                        <b>P.O. Box 2753, ACCRA Tel: 0302 221 422 / Fax: 221402 / 234749</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                      
                                            <div class="flex items-center justify-between content2 text-uppercase text-lg text-gray-800 font-medium">
                                                <p style="text-align: left; font-family: 'Times New Roman', Times, serif;">
                                                    <b style="font-size: 14px; font-family: 'Times New Roman', Times, serif;">Bill No: <?= $data['is_multiple'] ? 'Multiple' : $data['bill_detail']['inv_no'] ?></b> 
                                                    <b style="padding-left: 40px; font-size: 14px;">GROUND RENT DEMAND NOTE</b>
                                                    <b style="padding-left: 95px; font-size: 14px;">Bill Year: <?= $data['year_range'] ?></b>
                                                </p>
                                            </div>
                                            
                                            <hr style="height: 1px; background-color: black;">
                                            <p class="text-dark fw-medium mt-3 content3">Please TAKE NOTE that
                                                ground rent in respect of the under-mentioned property for
                                                the year ending
                                                31-December-<?php onlyYear($data['bill_detail']['bill_generated_date']); ?> become due on
                                                01-January-<?php dueYear($data['bill_detail']['bill_generated_date']); ?>.
                                            </p>
                                       

                                            <div class="table-responsive py-5">
                                                <table class="w-full table-auto border-collapse text-sm text-left rtl:text-right text-gray-600 content7">
                                                    <thead class="text-dark text-uppercase fw-semibold bg-gray">
                                                        <tr>
                                                            <th class="text-left">
                                                               LESSEE</th>
                                                            <th class="text-left">
                                                                PROPERTY NO</th>
                                                            <th class="text-left">
                                                                CLASS</th>
                                                            <th class="text-left">
                                                                LOCATION
                                                            </th>
                                                            <th class="text-left">
                                                                GROUND RENT PAYABLE
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="border-b text-gray-600 font-bold">
                                                            <td class="text-uppercase">
                                                                <?= $data['bill_detail']['client'] ?>  
                                                            </td>

                                                            <td class="text-left text-uppercase">
                                                                <?= $data['bill_detail']['account_no'] ?></td>
                                                            <td class="text-left text-uppercase">
                                                                <?= $data['bill_detail']['class'] ?></td>
                                                            <td class="text-left">
                                                                <?= $data['bill_detail']['estate_address'] ?>
                                                            </td>
                                                            <td class="text-left">
                                                                <?= roundOff($data['amount_tobe_paid']) ?>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <!-- <td></td> -->
                                                            <!-- <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td>Total Bills (GHS)</td>
                                                            <td><?php roundOff($data['total_bills']); ?></td>
                                                        </tr>
                                                        <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <!-- <td></td> -->
                                                            <!-- <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td>Total Discount (GHS)</td>
                                                            <td><?= roundOff($data['total_discount']) ?></td>
                                                        </tr>
                                                        <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <!-- <td></td> -->
                                                            <!-- <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td>Total Penalty (GHS)</td>
                                                            <td><?= roundOff($data['total_penalty']) ?></td>
                                                        </tr>
                                                        <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <!-- <td></td> -->
                                                            <!-- <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td>Total Payments (GHS)</td>
                                                            <td><?= roundOff($data['total_paid']) ?></td>
                                                        </tr>
                                                        <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <!-- <td></td> -->
                                                            <!-- <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td>Total Arrears (GHS)</td>
                                                            <td><?= roundOff($data['total_arrears']) ?></td>
                                                        </tr>
                                                        <?php if ($data['account_balance'] > 0):?>
                                                         <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <!-- <td></td> -->
                                                            <!-- <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td>Total Amount Due (GHS)</td>
                                                            <td><?= roundOff($data['amount_tobe_paid']) ?></td>
                                                        </tr>
                                                        <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td>Lease Expiry Date:</td>
                                                            <td><?php echo is_null($data['bill_detail']['lease_expiry_date']) ? '' : (new Date($data['bill_detail']['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                            <td></td>
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td> Total Amount Due <br/> () Credit  (GHS)</td>
                                                            <td><?= roundOff(0) ?>
                                                            </td>
                                                        </tr>
                                                        <?php else: ?>
                                                             <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <!-- <td></td> -->
                                                            <!-- <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td>Total Amount Due (GHS)</td>
                                                            <td><?= roundOff(0) ?></td>
                                                        </tr>
                                                        <tr class="border-b text-gray-600 font-bold border-collapse">
                                                            <td>Lease Expiry Date:</td>
                                                            <td><?php echo is_null($data['bill_detail']['lease_expiry_date']) ? '' : (new Date($data['bill_detail']['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                            <td></td>
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <td> Total Amount Due <br/> () Credit  (GHS)</td>
                                                            <td><?= roundOff($data['total_cash_credits'])  ?>
                                                            </td>
                                                        </tr>
                                                        <?php endif ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        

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