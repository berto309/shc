<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/estate/showEstateBulkBillsRange.php'; // get estate bulk range invoice
$title = 'Estate Bulk Bills Range - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head-new.php'; // sidebar content ?>

<body class="light-skin" onload="window.print();">

    <!-- Content Wrapper. Contains page content -->
    <div class="">
        <div class="">
            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="box">
                            <!-- /.box-header -->
                            <div class="box-body">
                                <div class="bg-white">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <img src="../../resources/images/shc.png-removebg-preview.png"
                                                style="width:240px; height:208px;" alt="shc logo">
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
                                    <div class="mt-4 d-flex align-items-center justify-content-between">
                                        <p class="h5 text-dark fw-medium text-center">Bill No:
                                            <?= $isBillMultiple ? 'Multiple' : $estProp['inv_no'] ?> </p>

                                        <p class="h5 text-dark fw-medium text-center" style="text-transform: uppercase">
                                            GROUND RENT DEMAND NOTE
                                        </p>
                                        <?php if(isset($yearTo)): ?>
                                        <p class="h5 text-dark fw-medium text-center"> Bill
                                            Year:
                                            <?= $yearFrom ?> - <?= $yearTo ?>
                                        </p>
                                        <?php else: ?>
                                        <p class="h5 text-dark fw-medium text-center"> Bill
                                            Year:
                                            <?= $yearFrom ?>
                                        </p>
                                        <?php endif ?>
                                    </div>
                                    <div class="text-center bg-dark" style="height: 2px;"></div>
                                    <p class="text-dark fw-medium mt-3">Please TAKE NOTE that
                                        ground rent in respect of the under-mentioned property for the year ending
                                        31-December-<?php echo date('Y'); ?> become due on
                                        01-January-<?php echo date('Y') + 1; ?>.
                                    </p>
                                    <div class="table-responsive py-2">
                                        <table class="table table-md text-start text-dark">
                                            <thead class="bg-light text-dark text-uppercase fw-semibold">
                                                <tr style="background: #F9FAFB;">
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        BILLS ISSUED TO</th>

                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        PROPERTY NO</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        CLASS</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        LOCATION
                                                    </th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        GROUND RENT PAYABLE
                                                        (GHS)
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="fw-bold text-dark">
                                                    <td class="text-uppercase"> <?= $estProp['client'] ?> </td>
                                                    <td class="text-left text-uppercase">
                                                        <?= $estProp['account_no'] ?> </td>
                                                    <td class="text-left text-uppercase">
                                                        <?= $estProp['class'] ?> </td>
                                                    <td><?= $estProp['estate_address'] ?></td>
                                                    <td> <?= roundOff($totalOutstandingAmount) ?></td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="table-responsive pB-2">
                                        

                                        <div class="table-responsive py-5">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="white-space: nowrap">Bill Generated Date</th>
                                                        <th style="white-space: nowrap">Bill No</th>
                                                        <th style="white-space: nowrap">Bill Year</th>
                                                        <th style="white-space: nowrap">Bill Type</th>
                                                        <th style="white-space: nowrap">Bill Amount</th>
                                                        <th style="white-space: nowrap">Discount</th>
                                                        <th style="white-space: nowrap">Penalty</th>
                                                        <th style="white-space: nowrap">Paid Amount </th>
                                                        <th style="white-space: nowrap">Outstanding Amount</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($invoices as $invoice):?>
                                                    <tr>
                                                        <td style="white-space: nowrap;">
                                                            <?= (new Date($invoice['bill_generated_date']))->format('d-M-Y') ?>
                                                        </td>
                                                        <td style="white-space: nowrap;"> <?= $invoice['inv_no'] ?></td>
                                                        <td style="white-space: nowrap;"> <?= $invoice['bill_year'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;"> <?= $invoice['bill_type'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= roundOff($invoice['bill_amount']) ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= roundOff($invoice['discount']) ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= roundOff($invoice['penalty']) ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= roundOff($invoice['paid_amount']) ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= roundOff($invoice['out_amt']) ?></td>
                                                    </tr>
                                                    <?php endforeach;?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="4" class="text-right">TOTAL
                                                        </th>
                                                        <th style="white-space: nowrap;">GHS
                                                            <?= roundOff($totalBillAmount) ?></th>
                                                        <th style="white-space: nowrap;">GHS
                                                            <?= roundOff($totalDiscountAmount) ?></th>
                                                        <th style="white-space: nowrap;">GHS
                                                            <?= roundOff($totalPenaltyAmount) ?></th>
                                                        <th style="white-space: nowrap;">GHS
                                                            <?= roundOff($totalPaidAmount) ?></th>
                                                        <th style="white-space: nowrap;">GHS
                                                            <?= roundOff($totalOutstandingAmount) ?></th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="4" class="text-right">TOTAL ARREARS
                                                        </th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;">GHS
                                                            <?= roundOff($totalArrears) ?></th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="4" class="text-right">GROUND RENT PAYABLE
                                                        </th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;"></th>
                                                        <th style="white-space: nowrap;">GHS
                                                            <?= roundOff($totalAmountToBePaid) ?></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- /.box -->
                        </div>
                        <!-- /.box -->
                    </div>
            </section>
            <!-- /.content -->
        </div>

        <!-- Page Content overlay -->

        <!-- Vendor JS -->
        <?php include '../../layouts/admin/scripts-new.php'; ?>

</body>

</html>
