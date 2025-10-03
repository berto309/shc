<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/payments/getPaymentHistoryBreakdown.php'; // get  payment breakdown
$title = 'Detailed Payments - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../dashboards/admin_dashboard.php">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./all-payment-histories.php">All Payment Histories</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">Breakdown of Payments</a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-12">

                            <div class="col-xl-12 col-12">
                                <div class="box box-body">
                                    <h4>
                                        <span class="text-uppercase">
                                            <b>Break-Down of payment (<?=$id?>)</b>
                                        </span>
                                        </h6>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="box">

                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <div class="table-responsive">
                                            <table id="allpayments" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="white-space:nowrap">
                                                            Date
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Receipt No
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Bill
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Transaction Id
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Bill Type
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Amount (GHS)
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Status
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Payer Name
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Payer Contact
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Cashier
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Payment source
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Bank
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Bank Branch
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Payment mode
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Payment type
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Transaction Channel
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($paymentDetails as $payment):?>
                                                    <tr>
                                                        <td style="white-space: nowrap;">
                                                            <?= (new Date($payment['payment_date']))->format('d-M-Y H:i:s') ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <a target="_blank" href="./../transactions/receipt.php?id=<?= $payment['id'] ?>">
                                                                <?= $payment['id'] ?>
                                                            </a>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <a href="./../billings/bill-details.php?id=<?= $payment['inv_no'] ?>"
                                                                class="text-primary underline">
                                                                <?= $payment['inv_no'] ?>
                                                            </a>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['transaction_id'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;"><?= $payment['bill_type'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;"><?= roundOff($payment['amount']);?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?php if($payment['payment_status'] === 'success'): ?>
                                                            <span
                                                                class="badge badge-success"><?= $payment['payment_status'] ?></span>
                                                            <?php elseif($payment['payment_status'] === 'pending'): ?>
                                                            <span
                                                                class="badge badge-warning"><?= $payment['payment_status'] ?></span>
                                                            <?php else: ?>
                                                            <span
                                                                class="badge badge-info"><?= $payment['payment_status'] ?></span>
                                                            <?php endif ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['paid_by'] === 'Self' ? $payment['client'] : $payment['payer_name'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['paid_by'] === 'Self' ? $payment['phone'] : $payment['payer_contact'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;"><?= $payment['cashier'] ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['payment_source'] ?></td>
                                                        <td style="white-space: nowrap;"><?= $payment['payment_mode'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;"><?= $payment['payment_type'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['transaction_channel'] ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach;?>
                                                </tbody>
                                                <?php if($payHistoryTotal['payment_source'] === CHEQUE && $payHistoryTotal['payment_type'] === ADVANCE_PAYMENT): ?>
                                                    <tfoot>
													  <tr>
                                                        <th colspan="3" style=" font-size: 15px;">Cheque Amount</th>
                                                        <th colspan="8" style=" text-decoration-line: underline;text-decoration-style: double; font-size: 15px;">GHS <?=roundOff($payHistoryTotal['amount']);?></th>
                                                      </tr>
													  <tr>
                                                        <th colspan="3" style=" font-size: 15px;">Total Amount Paid</th>
                                                        <th colspan="8" style=" text-decoration-line: underline;text-decoration-style: double; font-size: 15px;">GHS <?=roundOff($totalBreakdownAmount);?></th>
                                                      </tr>
                                                      <?php if($payment['status'] === SUCCESS): ?>
													  <tr>
                                                        <th colspan="3" style=" font-size: 15px;"><p>Estate Owner Balance after Bank withdrawal at</p>
                                                        <span><?= (new Date($payHistoryTotal['updated_at']))->format('d-M-Y H:i:s') ?></span>
                                                     </th>
                                                        <th colspan="8" style=" text-decoration-line: underline;text-decoration-style: double; font-size: 15px;">GHS <?=roundOff($balanceToAddToWallet);?></th>
                                                      </tr>
                                                      <?php elseif($payment['status'] === PENDING): ?>
                                                        <tr>
                                                        <th colspan="3" style=" font-size: 15px;"><p>Balance to be added to estate owner wallet after Bank withdrawal at</p>
                                                     </th>
                                                        <th colspan="8" style=" text-decoration-line: underline;text-decoration-style: double; font-size: 15px;">GHS <?=roundOff($balanceToAddToWallet);?></th>
                                                      </tr>
                                                      <?php endif ?>
												    </tfoot>
                                                <?php endif ?>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- /.box-body -->
                                </div>
                                <!-- /.box -->
                            </div>
                        </div>
                        <!-- /.box -->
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

    <div class="modal fade visa_type_input" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body">
                    <form class="form">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-envelope me-15"></i> <b>Send Message Now</b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Year</label>
                                        <select class="form-select" name="year" id="year">
                                            <option>Interested in</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Bill Type</label>
                                        <select class="form-select" name="Bill Type" id="Bill Type">
                                            <option>Ghana</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right">
                            <a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-envelope"></i> Send SMS
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Page Content overlay -->

	
    <div class="modal fade newestate" tabindex="-1" id="newloc" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-xs">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="{
                    isSubmitting: false,
                    disableButton: false,
                    init() {
                
                        const self = this;
                
                    },
                }" x-cloak>
                    <form class="form" id="updatestatus" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                        method="post" action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="ti-angle-double-up me-15"></i> <b>Receipt Status: <span id="receiptstatus"></span>
                                </b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="receiptno" class="form-label">Receipt No</label>
                                        <p id="receiptno"></p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="status" class="form-label">Update status to <span class="text-danger">*</span></label>
                                        <select name="status" required class="form-control">
                                            <option value="">Select</option>
                                            <option value="<?= SUCCESS ?>"><?= SUCCESS ?></option>
                                            <option value="<?= CANCELLED ?>"><?= CANCELLED ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right" style="width: 100%;">
                            <button type="button" class="btn btn-warning-light float-end" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </button>
                            <button type="submit" :disabled="disableButton" :class="{ 'opacity50': disableButton }"
                                class="btn btn-primary float-end" style="margin-right: 8px;">Submit</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>
<!-- Vendor JS -->
<?php include '../../layouts/admin/scripts-new.php'; ?>
<script>
    $(document).ready(function() {
        $('#allpayments').DataTable({
            "order": [
                [0, "desc"]
            ]
        });
    });
</script>
</body>

</html>
