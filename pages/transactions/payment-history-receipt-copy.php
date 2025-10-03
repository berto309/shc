<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // Includes date class
require_once '../../includes/sys-admin/billings/payments/getPaymentHistoryReceipt.php'; // get payment history receipt
$title = 'Payment History Receipt - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head-new.php'; // sidebar content ?>

<body class="hold-transition light-skin sidebar-mini theme-primary fixed">

    <div class="wrapper">
        <div id="loader"></div>
        <?php include '../../layouts/admin/header.php'; // sidebar content ?>
        <?php include '../../layouts/admin/sidebar-new.php'; // sidebar content ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <div class="container-full">
                <!-- Main content -->
                <section class="content">
                    <div class="row">

                        <div class="d-none d-sm-inline-block col-6">
                            <a href="javascript:history.go(-1)" class="btn btn-md btn-primary-light col-2 mb-2">
                                Return <i class="fa fa-arrow-left"></i>
                            </a>
                        </div>

                        <div class="pull-right d-none d-sm-inline-block col-6">
                            <ul
                                class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
                                <li class="nav-item">
                                    <a class="nav-link" href="javascript:void(0)">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="../transactions/all-payment-history.php">All Payment
                                        History</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Payment History Receipt</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">

                            <div class="d-flex align-items-center justify-content-between"
                                style="padding:1.5rem; border-radius:10px; position:relative; margin-bottom:1.5rem; width:100%; box-shadow: 0 0 30px 0 rgba(82, 63, 105, 0.05); background-color:white;">
                                <h4>
                                    <p class="text-uppercase">
                                        <strong>Receipt Status: </strong>
                                        <?php if($receipt['status'] === 'failed'): ?>
                                        <span
                                            class="text-uppercase badge badge-success"><?= $receipt['status'] ?></span>
                                        <?php elseif($receipt['status'] === 'pending'): ?>
                                        <span
                                            class="text-uppercase badge badge-warning"><?= $receipt['status'] ?></span>
                                        <?php elseif($receipt['status'] === 'pending otp'): ?>
                                        <span
                                            class="text-uppercase badge badge-warning"><?= $receipt['status'] ?></span>
                                        <?php elseif($receipt['status'] === 'success'): ?>
                                        <span
                                            class="text-uppercase badge badge-success"><?= $receipt['status'] ?></span>
                                        <?php elseif($receipt['status'] === 'refunded'): ?>
                                        <span
                                            class="text-uppercase badge badge-secondary"><?= $receipt['status'] ?></span>
                                        <?php endif ?>
                                        </span>
                                    </p>
                                </h4>
                                <a class="btn btn-primary btn-md btn-bold col-2 float-end"
                                    href="./../transactions/detail-payments.php?id=<?= $receipt['transaction_id'] ?>">
                                    View Breakdown
                                </a>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box box-body">
                                <!-- /.box-header -->
                                <div class="box-body">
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

                                        <div class="row mt-4 mb-4">
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p><strong>Date:</strong>
                                                    <?= convertDateGMT($receipt['payment_date']) ?></p>
                                                <p><strong>Estate:</strong> <?= $receipt['estate_name'] ?? null ;?></p>
                                                <p><strong>Street/Project:</strong></p>
                                                <p><strong>Hse/Plot No:</strong> <?= $receipt['plot_no'] ?? null ;?></p>
                                                <p><strong>Payment Source:</strong> <?= $receipt['payment_source'] ?>
                                                </p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class=""><strong>Receipt No:</strong> <?= $receipt['id'] ?></p>
                                                <p class=""><strong>File No:</strong> <?= $receipt['file_no'] ?? null;?></p>
                                                <p class=""><strong>Received From:</strong>
                                                    <?= $receipt['payer_name'] ?></p>
                                                <p class=""><strong>Contact:</strong>
                                                    <?= $receipt['payer_contact'] ?></p>
                                                <p class=""><strong>Cheque No:</strong>
                                                    <?= $receipt['cheque_no'] ?></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class=""><strong>Bank Details:</strong>
                                                    <?php if(isset($receipt['bank_name'])): ?>
                                                    <?= $receipt['bank_name'] ?>, <?= $receipt['bank_branch'] ?>
                                                    <?php endif ?>
                                                </p>
                                                <p class=""><strong>Prepared by:</strong>
                                                    <?= $receipt['cashier'] ?></p>
                                                <p class=""><strong>Payment Mode:</strong>
                                                    <?= $receipt['payment_mode'] ?>
                                                </p>
                                                <p class=""><strong>Account No:</strong>
                                                    <?= $receipt['account_no'] ?? 'Multiple' ?>
                                                </p>
                                                <p class=""><strong>Bill No:</strong>
                                                    <?= $receipt['inv_no'] ?? 'Multiple' ?>
                                                </p>
                                            </div>
                                        </div>

                                        <?php if(isConsolidatedPayment($receipt)): ?>
                                        <div class="row mt-2">
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="mb-0"><strong>ITEM</strong></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="mb-0"><strong>AMOUNT (GHS)</strong></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="mb-0"><strong>PAYMENT TYPE</strong></p>
                                            </div>
                                        </div>
                                             <hr>
                                        <?php foreach ($consolidatedBillPayments as $billPayment): ?>
                                        <div class="row mt-1">
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="text-uppercase"><?= $billPayment['bill_type'] ?> <?= $billPayment['onetime'] ?  '' : $billPayment['bill_year'] ?></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="text-uppercase"><?= roundOff($billPayment['amount']) ?></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="text-uppercase"><?= strtoupper($billPayment['payment_type']) ?></p>
                                            </div>
                                        </div>
                                        <?php endforeach ?>
                                        <hr>

                                        <?php else: ?>
                                        <?php if($paymentDetails !== []): ?>
                                        <div class="row mt-2">
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="mb-0"><strong>ITEM</strong></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="mb-0"><strong>AMOUNT (GHS)</strong></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="mb-0"><strong>PAYMENT TYPE</strong></p>
                                            </div>
                                        </div>
                                        <?php endif ?>

                                        <hr />

                                        <?php if($paymentDetails !== []): ?>
                                        <?php foreach ($paymentDetails as $payment): ?>
                                        <div class="row mt-1">
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="text-uppercase">BILL <?= $payment['inv_no'] ?></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="text-uppercase"><?= roundOff($payment['amount']) ?></p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="text-uppercase"><?= strtoupper($payment['payment_type']) ?></p>
                                            </div>
                                        </div>
                                        <?php endforeach ?>
                                        <hr>
                                        <?php endif ?>
                                        <?php endif ?>


                                        <div class="row mt-4">
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p>TRANSACTION ID -</p>
                                                <p class="text-uppercase">Total Amount in figures -</p>
                                                <p class="text-uppercase">Total Amount (words) -</p>
                                            </div>
                                            <div class="col-md-4 text-teal fw-semibold">
                                                <p class="text-uppercase"><?= $receipt['transaction_id'] ?></p>
                                                <p>(GHS) <?= roundOff($receipt['amount']) ?></p>
                                                <p style="text-transform: capitalize;">
                                                    <?= getFormattedNumber(locale: 'en_GH', value: $receipt['amount'], style: NumberFormatter::SPELLOUT) ?>
                                                    Ghana Cedis Only
                                                </p>
                                            </div>
                                        </div>

                                        <hr>
                                    </div>

                                </div>
                               
                            </div>
                            <!-- /.box -->
                        </div>

                        <div class="col-xl-12 col-12">

                            <div class="d-flex align-items-center justify-content-end"
                                style="padding:1.5rem; border-radius:10px; position:relative; margin-bottom:1.5rem; width:100%; box-shadow: 0 0 30px 0 rgba(82, 63, 105, 0.05); background-color:white;">
                                <div class="mt-6 d-flex justify-content-end gap-3 me-4">
                                    <a href="print-payment-history.php?id=<?= $receipt['transaction_id'] ?>"
                                        target="_blank" title="Print receipt" class="btn btn-primary">
                                        <i class="ti-printer"></i>
                                        Print
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- /.content -->
            </div>
        </div>
        <!-- /.content-wrapper -->
        <?php include '../../layouts/admin/footer.php'; ?>

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

    <div id="chat-box-body">
        <div id="chat-circle" class="waves-effect waves-circle btn btn-circle btn-lg btn-warning l-h-70">
            <div id="chat-overlay"></div>
            <span class="icon-Group-chat fs-30"><span class="path1"></span><span class="path2"></span></span>
        </div>

        <div class="chat-box">
            <div class="chat-box-header p-15 d-flex justify-content-between align-items-center">
                <div class="btn-group">
                    <button
                        class="waves-effect waves-circle btn btn-circle btn-primary-light h-40 w-40 rounded-circle l-h-45"
                        type="button" data-bs-toggle="dropdown">
                        <span class="icon-Add-user fs-22"><span class="path1"></span><span
                                class="path2"></span></span>
                    </button>
                    <div class="dropdown-menu min-w-200">
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Color me-15"></span>
                            New Group</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Clipboard me-15"><span class="path1"></span><span
                                    class="path2"></span><span class="path3"></span><span
                                    class="path4"></span></span>
                            Contacts</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Group me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Groups</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Active-call me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Calls</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Settings1 me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Settings</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Question-circle me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Help</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Notifications me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Privacy</a>
                    </div>
                </div>
                <div class="text-center flex-grow-1">
                    <div class="text-dark fs-18">Mayra Sibley</div>
                    <div>
                        <span class="badge badge-sm badge-dot badge-primary"></span>
                        <span class="text-muted fs-12">Active</span>
                    </div>
                </div>
                <div class="chat-box-toggle">
                    <a id="chat-box-toggle"
                        class="waves-effect waves-circle btn btn-circle btn-danger-light h-40 w-40 rounded-circle l-h-45"
                        href="#">
                        <span class="icon-Close fs-22"><span class="path1"></span><span
                                class="path2"></span></span>
                    </a>
                </div>
            </div>
            <div class="chat-box-body">
                <div class="chat-box-overlay">
                </div>
                <div class="chat-logs">
                    <div class="chat-msg user">
                        <div class="d-flex align-items-center">
                            <span class="msg-avatar">
                                <img src="../../resources/images/avatar/2.jpg" class="avatar avatar-lg">
                            </span>
                            <div class="mx-10">
                                <a href="#" class="text-dark hover-primary fw-bold">Mayra Sibley</a>
                                <p class="text-muted fs-12 mb-0">2 Hours</p>
                            </div>
                        </div>
                        <div class="cm-msg-text">
                            Hi there, I'm Jesse and you?
                        </div>
                    </div>
                    <div class="chat-msg self">
                        <div class="d-flex align-items-center justify-content-end">
                            <div class="mx-10">
                                <a href="#" class="text-dark hover-primary fw-bold">You</a>
                                <p class="text-muted fs-12 mb-0">3 minutes</p>
                            </div>
                            <span class="msg-avatar">
                                <img src="../../resources/images/avatar/3.jpg" class="avatar avatar-lg">
                            </span>
                        </div>
                        <div class="cm-msg-text">
                            My name is Anne Clarc.
                        </div>
                    </div>
                    <div class="chat-msg user">
                        <div class="d-flex align-items-center">
                            <span class="msg-avatar">
                                <img src="../../resources/images/avatar/2.jpg" class="avatar avatar-lg">
                            </span>
                            <div class="mx-10">
                                <a href="#" class="text-dark hover-primary fw-bold">Mayra Sibley</a>
                                <p class="text-muted fs-12 mb-0">40 seconds</p>
                            </div>
                        </div>
                        <div class="cm-msg-text">
                            Nice to meet you Anne.<br>How can i help you?
                        </div>
                    </div>
                </div><!--chat-log -->
            </div>
            <div class="chat-input">
                <form>
                    <input type="text" id="chat-input" placeholder="Send a message..." />
                    <button type="submit" class="chat-submit" id="chat-submit">
                        <span class="icon-Send fs-22"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>



    <!-- Page Content overlay -->

    <!-- Vendor JS -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>

</body>

</html>
