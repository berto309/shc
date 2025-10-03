<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/estate/showTotalBillRangeSummary.php'; // get estate bulk range invoice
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
                                                style="width:240px; height:208px;">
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
                                    <div class="text-center bg-dark" style="height: 2px;"></div>

                                    <div class="table-responsive py-2">
                                        <table class="table table-md text-start text-dark">
                                            <thead class="bg-light text-dark text-uppercase fw-semibold">
                                                <tr style="background: #F9FAFB;">
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        BILLS ISSUED TO</th>

                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        PROPERTY NO</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        CONTACT</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        LOCATION
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="fw-bold text-dark">
                                                    <td class="text-uppercase">
                                                        <?= $display_invoices['client'] ?> </td>
                                                    <td class="text-left text-uppercase">
                                                        <?= $display_invoices['account_no'] ?> </td>
                                                    <td class="text-left text-uppercase">
                                                        <?= $display_invoices['client_contact'] ?> </td>
                                                    <td><?= $display_invoices['estate_address'] ?></td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="table-responsive pB-2">
                                        <div class="mt-4 d-flex align-items-center justify-content-between">
                                            <p class="h5 te xt-dark fw-medium text-center">
                                            </p>
                                            <p class="h5 text-dark fw-medium text-center"
                                                style="text-transform: uppercase">BILL SUMMARY</p>
                                            <p class="h5 text-dark fw-medium text-center"> Bill
                                                Year:
                                                <?php if(isset($yearTo)): ?>
                                                <?= $yearFrom ?> - <?= $yearTo ?>
                                                <?php else: ?>
                                                <?= $yearFrom ?>
                                                <?php endif ?>
                                            </p>
                                        </div>
                                        <div class="text-center bg-dark" style="height: 2px;">
                                        </div>
                                        <table class="table table-md text-start text-dark">
                                            <thead class="bg-light text-dark text-uppercase fw-semibold">
                                                <tr style="background: #F9FAFB;">
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        BILL AMOUNT (GHS)</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        DISCOUNT AMOUNT (GHS)</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        PENALTY AMOUNT (GHS)</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        PAID AMOUNT (GHS)</th>
                                                    <th scope="col" style="border-bottom-color: transparent;">
                                                        OUTSTANDING AMOUNT (GHS)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="fw-bold text-dark">

                                                    <td class="text-left text-uppercase">
                                                        <?= roundOff($totalBillAmount) ?></td>
                                                    <td class="text-left text-uppercase">
                                                        <?= roundOff($totalDiscountAmount) ?></td>
                                                    <td class="text-left text-uppercase">
                                                        <?= roundOff($totalPenaltyAmount) ?></td>
                                                    <td class="text-uppercase">
                                                        <?= roundOff($totalPaidAmount) ?></td>
                                                    <td><?= roundOff($totalOutstandingAmount) ?>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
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
