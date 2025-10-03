<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // Includes date class
require_once '../../includes/sys-admin/billings/payments/getPaymentHistoryBreakdown.php'; // get payment history breakdown
$title = 'Print Payment History Receipt - SHC Office Automation System'; // title in <head></head> tag

// dd($paymentDetails);
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head-new.php'; // sidebar content ?>

<body>
    <div id="loader"></div>
    <!-- Content Wrapper. Contains page content -->
    <section>
            <div class="row">
                <div class="col-12">
                    <?php foreach($paymentDetails as $receipt): ?>
                        <div class="box box-body mb-0">
                            <div class="container">
                                <div class="d-flex justify-content-between mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="text-center">
                                            <img src="../../resources/images/shc.png-removebg-preview.png"
                                                class="img-fluid" style="width: 120px; height: 89px;"
                                                alt="" />
                                            <div class="text-uppercase fw-bold text-teal"
                                                style="color: #377771;">THE NATION'S NO1.
                                                BUILDER</div>
                                        </div>
                                        <div class="mx-2"
                                            style="width: 4px; min-height: 100%; background: #377771"></div>
                                        <div>
                                            <div class="fw-bold text-teal fs-4" style="color: #377771;">STATE
                                            </div>
                                            <div class="fw-bold text-teal fs-4" style="color: #377771;">HOUSING
                                            </div>
                                            <div class="fw-bold text-teal fs-4" style="color: #377771;">COMPANY
                                            </div>
                                            <div class="fw-bold text-teal fs-4" style="color: #377771;">LTD.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="">
                                        <h1 class="text-teal fw-bold fs-4" style="color: #377771;">STATE HOUSING
                                            COMPANY LTD.</h1>
                                        <p class="text-teal fw-bold" style="color: #377771;">Ring Road West,
                                            Adjacent To Barclays
                                            Bank</p>
                                        <p class="text-teal fw-bold" style="color: #377771;">P.O. Box 2753,
                                            ACCRA Tel: 0302 221 422
                                            / Fax: 221402 / 234749</p>
                                        <p class="text-teal fw-bold" style="color: #377771;">
                                            www.statehousing.gov.gh / email:
                                            info@statehousing.gov.gh</p>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-4 text-teal fw-semibold">
                                        <p><strong>Date:</strong>
                                            <?= convertDateReg($receipt['payment_date']); ?></p>
                                        <p><strong>Estate:</strong> <?= $receipt['estate_name'];?></p>
                                        <p><strong>Street/Project:</strong></p>
                                        <p><strong>Hse/Plot No:</strong> <?= $receipt['plot_no'];?></p>
                                        <p><strong>Payment Source:</strong> <?= $receipt['payment_source'] ?></p>
                                    </div>
                                    <div class="col-md-4 text-teal fw-semibold">
                                        <p class=""><strong>Receipt No:</strong> <?= $receipt['id'];?></p>
                                        <p class=""><strong>File No:</strong> <?= $receipt['file_no'];?></p>
                                        <p class=""><strong>Received From:</strong> <?= $receipt['payer_name'] ?></p>
                                        <p class=""><strong>Contact:</strong> <?= $receipt['payer_contact'] ?></p>
                                        <p class=""><strong>Cheque No:</strong> <?= $receipt['cheque_no'] ?></p>
                                    </div>
                                    <div class="col-md-4 text-teal fw-semibold">
                                        <p class=""><strong>Bank Details:</strong> <?= $receipt['bank_name'] ?> <?= !is_null($receipt['bank_name']) ? ', ' : '' ?> <?= $receipt['bank_branch'] ?></p>
                                        <p class=""><strong>Prepared by:</strong> <?= $receipt['cashier'] ?></p>
                                        <p class=""><strong>Payment Mode:</strong> <?= $receipt['payment_mode'] ?></p>
                                        <p class=""><strong>Account No:</strong> <?= $receipt['account_no'] ?></p>
                                        <p class=""><strong>Bill No:</strong> <?= $receipt['inv_no'] ?></p>
                                    </div>
                                </div>
                                <hr>

                                <div class="row mt-4">
                                    <div class="col-md-4 text-teal fw-semibold">
                                        <p class="mb-1"><strong>ITEM</strong></p>
                                        <p class="mb-1 text-uppercase"><?= $receipt['bill_type'] ?></p>
                                        <p class="mb-1 text-uppercase">Total Amount in figures :</p>
                                        <p class="mb-1 text-uppercase">Total Amount (words) :</p>
                                    </div>
                                    <div class="col-md-4 text-teal fw-semibold">
                                        <p class="mb-1"><strong>AMOUNT (GHS)</strong></p>
                                        <p class="mb-1">(GHS) <?=roundOff($receipt['amount']);?></p>
                                        <p class="mb-1">(GHS) <?=roundOff($receipt['amount']);?></p>
                                        <p style="text-transform: capitalize;">
                                            <?= getFormattedNumber(locale: 'en_GH', value: $receipt['amount'], style: NumberFormatter::SPELLOUT)?> Ghana Cedis Only
                                        </p>    
                                    </div>
                                    <div class="col-md-4 text-teal fw-semibold">
                                        <p class="mb-1"><strong>PAYMENT TYPE</strong></p>
                                        <p class="mb-1"><?= strtoupper($receipt['payment_type']) ?></p>
                                    </div>
                                </div>

                                <hr>
                            </div>
                        <!-- /.box-body -->
                    </div>
                    <?php endforeach ?>
                    <!-- /.box -->
                </div>
            </div>
        </section>
    <!-- /.content-wrapper -->
    <!-- Page Content overlay -->

    <!-- Vendor JS -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
</body>

</html>
