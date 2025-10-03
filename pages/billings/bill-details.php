<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/getBill.php'; // get bill
$title = 'Bill Details - SHC Office Automation System'; // title in <head></head> tag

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
                                    <a class="nav-link" href="../billings/all-bills.php">All Bills</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link"><?= $billDetail['inv_no'] ?></div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">

                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Bill <?= $billDetail['inv_no'] ?></b>
                                    </span>
                                    </h6>



                            </div>


                            <div class="col-12">
                                <div class="box">
                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <!-- Nav tabs -->
                                        <ul class="nav nav-tabs customtab2 text-uppercase" role="tablist">
                                            <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab"
                                                    href="#bill" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-home"></i></span> <span
                                                        class="hidden-xs-down">Bill Document</span></a> </li>
                                            <?php if(can(PAYMENT_ON_BILLS)): ?>
                                            <?php if($billDetail['type'] === ONETIME): ?>
                                            <?php if(isConsolidatedBill($billDetail)): ?>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#consolidated" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-cash"></i></span> <span
                                                        class="hidden-xs-down">Make Payment</span></a> </li>
                                            <?php else: ?>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#single" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-cash"></i></span> <span
                                                        class="hidden-xs-down">Make Payment</span></a> </li>
                                            <?php endif ?>
                                            <?php else: ?>
                                            <?php if(isConsolidatedBill($billDetail)): ?>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#consolidated" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-cash"></i></span> <span
                                                        class="hidden-xs-down">Consolidated Payment</span></a> </li>
                                            <?php else: ?>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#single" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-cash"></i></span> <span
                                                        class="hidden-xs-down">Single Bill Payment</span></a> </li>
                                            <?php endif ?>
                                            <?php endif ?>
                                            <?php if($billDetail['type'] !== ONETIME): ?>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#account" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-cash"></i></span> <span
                                                        class="hidden-xs-down">Payment on Account</span></a> </li>
                                            <?php endif ?>
                                            <?php endif ?>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#payhistory" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-list"></i></span> <span
                                                        class="hidden-xs-down">Payment Details</span></a> </li>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#arrears" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-list"></i></span> <span
                                                        class="hidden-xs-down">Arrears History</span></a> </li>
                                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                    href="#adjustment" role="tab"><span class="hidden-sm-up"><i
                                                            class="ion-list"></i></span> <span
                                                        class="hidden-xs-down">Adjustment</span></a> </li>
                                        </ul>
                                        <!-- Tab panes -->
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="bill" role="tabpanel">
                                                <div class="p-15">
                                                    <div class="pt-8 px-12 bg-white">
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
                                                        <?php if(isConsolidatedBill($billDetail)): ?>
                                                        <div class="text-center bg-dark" style="height: 2px;"></div>

                                                        <div class="table-responsive py-2">
                                                            <table class="table table-md text-start text-dark">
                                                                <thead
                                                                    class="bg-light text-dark text-uppercase fw-semibold">
                                                                    <tr style="background: #F9FAFB;">
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            <?= $billDetail['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?>
                                                                        </th>

                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            PROPERTY NO</th>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            CLASS</th>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            LOCATION</th>
                                                                        <?php if($billDetail['type'] === ONETIME): ?>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;"
                                                                            class="text-left">PAYABLE (GHS)</th>
                                                                        <?php else: ?>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;"
                                                                            class="text-left">PAYABLE (GHS)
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
                                                                        <td><?= roundOff($totalOutStandConsolidatedAmt) ?>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="table-responsive pB-2">
                                                            <!-- <p class="h5 text-dark fw-medium text-center">BILL SUMMARY
                                                            </p> -->
                                                            <div
                                                            class="mt-4 d-flex align-items-center justify-content-between">
                                                            <p class="h5 text-dark fw-medium text-center">Bill No:
                                                                <?= $billDetail['inv_no'] ?></p>
                                                            <p class="h5 text-dark fw-medium text-center" style="text-transform: uppercase">BILL SUMMARY</p>
                                                            <p class="h5 text-dark fw-medium text-center"> Bill
                                                                Year:
                                                                    <?= $billDetail['bill_year'] ?>
                                                            </p>
                                                        </div>
                                                            <div class="text-center bg-dark" style="height: 2px;">
                                                            </div>
                                                            <table class="table table-md text-start text-dark">
                                                                <thead
                                                                    class="bg-light text-dark text-uppercase fw-semibold">
                                                                    <tr style="background: #F9FAFB;">
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            BILL ID</th>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            ITEM</th>

                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            BILL AMOUNT (GHS)</th>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            PAID AMOUNT (GHS)</th>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            OUTSTANDING AMOUNT (GHS)</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach($consolidatedBills as $bill): ?>
                                                                    <tr class="fw-bold text-dark">
                                                                        <td class="text-uppercase">
                                                                            <p class="mb-0"><?= $bill['inv_no'] ?>
                                                                            </p>
                                                                        </td>
                                                                        <td class="text-uppercase">
                                                                            <p class="mb-0"><?= $bill['bill_type'] ?>
                                                                                <?= $bill['type'] === ONETIME ? ' FEES' : '' ?>
                                                                            </p>
                                                                        </td>
                                                                        <td class="text-left text-uppercase">
                                                                            <?= roundOff($bill['bill_amount']) ?></td>
                                                                        <td class="text-uppercase">
                                                                            <?= roundOff($bill['paid_amount']) ?></td>
                                                                        <td><?= roundOff($bill['bill_outstanding']) ?>
                                                                        </td>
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
                                                                            <?= roundOff($totalConsolidatedBillAmount) ?>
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
                                                        <div
                                                            class="mt-4 d-flex align-items-center justify-content-between">
                                                            <p class="h5 text-dark fw-medium text-center">Bill No:
                                                                <?= $billDetail['inv_no'] ?></p>
                                                            <p class="h5 text-dark fw-medium text-center" style="text-transform: uppercase">GROUND RENT
                                                                DEMAND NOTE</p>
                                                            <p class="h5 text-dark fw-medium text-center"> Bill
                                                                Year:
                                                                    <?= $billDetail['bill_year'] ?>
                                                            </p>
                                                        </div>
                                                        <div class="text-center bg-dark" style="height: 2px;"></div>
                                                        <p class="text-dark fw-medium mt-3">Please TAKE NOTE that
                                                            ground rent in respect of the under-mentioned property for
                                                            the year ending
                                                            31-December-<?php onlyYear($billDetail['bill_generated_date']); ?> become due on
                                                            01-January-<?php dueYear($billDetail['bill_generated_date']); ?>.</p>
                                                        <?php else: ?>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="h5 text-dark fw-medium text-center">ID:
                                                                <?= $billDetail['inv_no'] ?></p>
                                                            <p
                                                                class="mt-1 h5 text-dark fw-medium text-center text-uppercase">
                                                                <?= $billDetail['bill_type'] ?> FEES</p>
                                                            <p class="h5 text-dark fw-medium text-center">Bill
                                                                Year:
                                                                    <?= $billDetail['bill_year'] ?>
                                                            </p>
                                                        </div>
                                                        <div class="text-center bg-dark" style="height: 2px;"></div>
                                                        <?php endif ?>
                                                        <div class="table-responsive py-5">
                                                            <table class="table table-md text-start text-dark">
                                                                <thead
                                                                    class="bg-light text-dark text-uppercase fw-semibold">
                                                                    <tr style="background: #F9FAFB;">
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            <?= $billDetail['type'] !== ONETIME ? 'LESSEE' : 'ISSUED TO' ?>
                                                                        </th>

                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            PROPERTY NO</th>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            CLASS</th>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;">
                                                                            LOCATION</th>
                                                                        <?php if($billDetail['type'] === ONETIME): ?>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;"
                                                                            class="text-left">PAYABLE (GHS)</th>
                                                                        <?php else: ?>
                                                                        <th scope="col"
                                                                            style="border-bottom-color: transparent;"
                                                                            class="text-left">GROUND RENT PAYABLE (GHS)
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
                                                                        <td><?php roundOff($totalAmountToBePaid); ?></td>
                                                                    </tr>
                                                                    <tr class="fw-bold text-dark">
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td>Current Bill
                                                                        </td>
                                                                        <td><?php roundOff($billDetail['bill_amount']); ?></td>
                                                                    </tr>
                                                                    <tr class="fw-bold text-dark">
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td>Total Discount</td>
                                                                        <td><?php roundOff($billDetail['discount']); ?></td>
                                                                    </tr>
                                                                    <tr class="fw-bold text-dark">
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td>Total Penalty</td>
                                                                        <td><?php roundOff($billDetail['penalty']); ?></td>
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
                                                                        <td><?php roundOff($totalArrearsOnBill['arrears']); ?></td>
                                                                    </tr>
                                                                    <?php if ($accountBal > 0):?>
                                                                    <tr class="fw-bold text-dark">
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td>Total Amount Due</td>
                                                                        <td><?php roundOff($totalAmountToBePaid); ?></td>
                                                                    </tr>
                                                                    <tr class="fw-bold text-dark">
                                                                        <?php if($billDetail['type'] !== ONETIME): ?>
                                                                        <td>Lease Expiry Date:</td>
                                                                        <td><?php echo is_null($billDetail['lease_expiry_date']) ? '' : (new Date($billDetail['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                                        <?php else: ?>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <?php endif ?>
                                                                        <td></td>
                                                                        <td>Total Amount Due <br> ( ) Credit 
                                                                        </td>
                                                                        <td><?= roundOff(0) ?></td>
                                                                    </tr>
                                                                    <?php else: ?>
                                                                     <tr class="fw-bold text-dark">
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td>Total Amount Due</td>
                                                                        <td><?php roundOff(0) ?></td>
                                                                    </tr>
                                                                    <tr class="fw-bold text-dark">
                                                                        <?php if($billDetail['type'] !== ONETIME): ?>
                                                                        <td>Lease Expiry Date:</td>
                                                                        <td><?php echo is_null($billDetail['lease_expiry_date']) ? '' : (new Date($billDetail['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                                        <?php else: ?>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <?php endif ?>
                                                                        <td></td>
                                                                        <td>Total Amount Due <br> ( ) Credit 
                                                                        </td>
                                                                        <td><?php $billDetail['credit_bal_paymethod'] === CASH ? roundOff($billDetail['credit_balance']) : roundOff(0) ?></td>
                                                                    </tr>
                                                                    <?php endif ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <?php endif ?>

                                                        <div class="mt-6 d-flex justify-content-end gap-3 me-4">
                                                            <button type="button" class="btn btn-success"
                                                                data-bs-toggle="modal" data-bs-target=".sendbill"><i
                                                                    class="ti-receipt"></i> Send Bill</button>
                                                            <a href="print-bill-details.php?id=<?= $billDetail['inv_no'] ?>"
                                                                target="_blank" class="btn btn-primary">
                                                                <i class="ti-printer"></i>
                                                                save as pdf / print
                                                            </a>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>
                                            <?php if(can(PAYMENT_ON_BILLS)): ?>
                                            <div class="tab-pane" id="single" role="tabpanel">
                                                <div class="p-15">
                                                    <div x-data="payment">
                                                        <form
                                                            @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                            action="../../includes/sys-admin/billings/payments/makeSingleBillPayment.php?id=<?= $billDetail['id'] ?>&estate_owner_id=<?= $billDetail['estate_owner_id'] ?>"
                                                            method="post">
                                                            <input type="hidden" name="billId" id="billId"
                                                                value="<?= $billDetail['id'] ?>" />
                                                            <input type="hidden" name="billInvNo" id="billInvNo"
                                                                value="<?= $billDetail['inv_no'] ?>" />
                                                            <input type="hidden" name="estOwnerId" id="estOwnerId"
                                                                value="<?= $billDetail['estate_owner_id'] ?>" />
                                                            <div class="box-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Bill No <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" name="inv_no"
                                                                                value="<?= $billDetail['inv_no'] ?>"
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="inv_amt" class="form-label">
                                                                                Bill Amount <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="inv_no"
                                                                                name="inv_amt"
                                                                                value="<?= roundOff($billDetail['bill_amount']) ?>"
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <?php if(($totalAmountToBePaid) > 0): ?>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="out_amtoay"
                                                                                class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="out_amtpay"
                                                                                style="background-color: #ea4335; color:white;"
                                                                                value="<?= roundOff($totalAmountToBePaid) ?>"
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <?php else: ?>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="out_amt" class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" id="out_amt"
                                                                                style="background-color: #3ec476; color:white;"
                                                                                value="0.00" class="form-control"
                                                                                readonly />
                                                                        </div>
                                                                    </div>
                                                                    <?php endif ?>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="paymentType"
                                                                                class="form-label">Payment Type<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="paymentType"
                                                                                name="payment_type"
                                                                                @change="paymentTypeSelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select Payment
                                                                                    Type</option>
                                                                                <option value="Part Payment">
                                                                                    Part Payment
                                                                                </option>
                                                                                <option value="Full Payment">
                                                                                    Full Payment
                                                                                </option>
                                                                                <option value="Further Payment">
                                                                                    Further Payment
                                                                                </option>
                                                                                <option value="Final Payment">
                                                                                    Final Payment
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="Amt" class="form-label">
                                                                                Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="amount"
                                                                                x-model="amountPaidInput"
                                                                                id="Amt"
                                                                                placeholder="Enter Amount"
                                                                                class="form-control" required />
                                                                            <p class='text-danger' x-text="message">
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="paymentSource"
                                                                                class="form-label">Payment Source<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="paymentSource"
                                                                                name="payment_source"
                                                                                @change="paymentSourceSelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select Payment
                                                                                    Source</option>
                                                                                <option value="Cash">Cash</option>
                                                                                <option value="Cheque">Cheque</option>
                                                                                <option value="Momo">MoMo</option>
                                                                                <option value="Bank Direct">Bank Direct
                                                                                </option>
                                                                                <option value="GhanaPay">GhanaPay/Ghana
                                                                                    QR</option>
                                                                                <option value="Visa">Visa</option>
                                                                                <option value="Bank Draft">Bank Draft
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="cheqNo" class="form-label">
                                                                                Cheque Number <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="cheque_no"
                                                                                id="cheqNo" x-model="chequeNo"
                                                                                autocomplete="off"
                                                                                :required="paymentSourceInputCheque"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="bank-select"
                                                                                class="form-label">
                                                                                Bank <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select @change="bankSelected"
                                                                                name="bank_name" x-model="bank_name"
                                                                                id="bank-select" class="form-control"
                                                                                :required="paymentSourceInputCheque">
                                                                                <option value="">Select</option>
                                                                                <option value="<?= OTHERS ?>">
                                                                                    <?= OTHERS ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4"
                                                                        x-show="paymentSourceInputCheque && showBankPayInput">
                                                                        <div class="form-group">
                                                                            <label for="bank_name_input"
                                                                                class="form-label">
                                                                                Other Bank <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text"
                                                                                x-model="bank_name_input"
                                                                                name="bank_name_input"
                                                                                id="bank_name_input" maxlength="255"
                                                                                autocomplete="off" autocapitalize="on"
                                                                                placeholder="Enter other bank name"
                                                                                :required="paymentSourceInputCheque &&
                                                                                    showBankPayInput"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="bank_branch"
                                                                                class="form-label">
                                                                                Bank Branch <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text"
                                                                                x-model="bank_branch"
                                                                                name="bank_branch" id="bank_branch"
                                                                                placeholder="Enter bank branch"
                                                                                maxlength="255" autocomplete="off"
                                                                                autocapitalize="on"
                                                                                :required="paymentSourceInputCheque"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4"
                                                                        x-show="paymentSourceInputMomo">
                                                                        <div class="form-group">
                                                                            <label for="mobileOperator"
                                                                                class="form-label">Mobile Operator<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="mobileOperator"
                                                                                name="mobile_operator"
                                                                                :required="paymentSourceInputMomo"
                                                                                class="form-control">
                                                                                <option value="">Select Mobile
                                                                                    Operator</option>
                                                                                <option value="MTN">MTN</option>
                                                                                <option value="Telecel">Telecel
                                                                                </option>
                                                                                <option value="AirtelTigo">AirtelTigo
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="paidBy"
                                                                                class="form-label">Paid By<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="paidBy" name="paid_by"
                                                                                @change="paidBySelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select</option>
                                                                                <option value="Self">
                                                                                    Self (owner of property)
                                                                                </option>
                                                                                <option value="<?= OTHERS ?>">
                                                                                    <?= OTHERS ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4" x-show="paidByInput">
                                                                        <div class="form-group">
                                                                            <label for="payerContact"
                                                                                class="form-label">Enter Phone Number
                                                                                of Payer <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="tel" type="phone"
                                                                                x-ref="phoneInput" id="payerContact"
                                                                                @input="validatePhoneNumber"
                                                                                :required="paidByInput"
                                                                                autocomplete="off"
                                                                                value="<?= old('payer_contact') ?>"
                                                                                required class="form-control">
                                                                            <input type="hidden" name="payer_contact"
                                                                                x-model="phoneNumber" />
                                                                            <input type="hidden" name="country_code"
                                                                                x-model="countryCode" />
                                                                            <p class='text-danger mt-1'
                                                                                x-text="errorMessage"></p>
                                                                            <?= error('payer_contact') ?>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4" x-show="paidByInput">
                                                                        <div class="form-group">
                                                                            <label for="ghana_post"
                                                                                class="form-label">Enter Name of
                                                                                Payer<span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" name="payer_name"
                                                                                x-model="form.payer_name"
                                                                                id="payerName" autocomplete="off"
                                                                                placeholder="Enter name of payer"
                                                                                :required="paidByInput"
                                                                                class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4" x-show="otpSent">
                                                                        <div class="form-group">
                                                                            <label for="otpcode"
                                                                                class="form-label">OTP Code <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" type="number"
                                                                                name="code" id="otpcode"
                                                                                max="999999"
                                                                                placeholder="Enter OTP code"
                                                                                autocomplete="off" autocomplete="off"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div
                                                                            class="d-flex align-items-center mt-2 justify-content-between">
                                                                            <button x-show="!otpSent"
                                                                                @click.prevent="sendOTP"
                                                                                type="button"
                                                                                class="btn btn-sm btn-primary">Send
                                                                                OTP</button>
                                                                            <button x-show="otpSent"
                                                                                @click.prevent="sendOTP"
                                                                                :disabled="isOtpLoading" type="button"
                                                                                class="btn btn-sm btn-primary">Resend
                                                                                OTP</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer">
                                                                <div
                                                                    class="d-flex justify-content-end align-items-center">
                                                                    <div x-show="isOtpLoading" class="mr-1">
                                                                        <p class='text-info'>Sending OTP... </p>
                                                                    </div>
                                                                    <p class='text-success' style="margin-right: 5px;"
                                                                        x-text="otpSuccessMsg"></p>
                                                                    <p class='text-danger mr-1'
                                                                        style="margin-right: 5px;"
                                                                        x-text="otpErrorMsg"></p>
                                                                    <a href="javascript:history.go(-1)" type="button"
                                                                        class="btn btn-warning me-1">
                                                                        Cancel
                                                                    </a>
                                                                    <button type="button"
                                                                        :disabled="isOtpLoading || message.length > 0"
                                                                        @click.prevent="sendOTP" x-show="!otpSent"
                                                                        class="btn btn-primary">
                                                                        Process Payment
                                                                    </button>
                                                                    <button type="submit" x-show="otpSent"
                                                                        :class="{ 'opacity50': disableButton }"
                                                                        :disabled="message.length > 0 || errorMessage.length > 0 ||
                                                                            disableButton || otpErrorMsg.length > 0"
                                                                        class="btn btn-primary">
                                                                        Finish Payment
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if(isConsolidatedBill($billDetail)): ?>
                                            <div class="tab-pane" id="consolidated" role="tabpanel">
                                                <div class="p-15">
                                                    <div x-data="consolidated"
                                                        @item.window="getClientEstates($event.detail)">
                                                        <form
                                                            @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                            action="../../includes/sys-admin/billings/payments/makeConsolidatedPayment.php"
                                                            method="post">
                                                            <input type="hidden" name="billInvNo"
                                                                value="<?= $billDetail['inv_no'] ?>" />
                                                            <div class="box-body">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="user-select"
                                                                                class="form-label">Client <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select name="estate_owner_id"
                                                                                id="userons-select"
                                                                                class=" form-select">
                                                                                <option value="">Select</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="inv_amt" class="form-label">
                                                                                Bill Amount <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="inv_no"
                                                                                name="inv_amt"
                                                                                value="<?= roundOff($billDetail['bill_amount']) ?>"
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div x-show="totalOutStand > 0 && !outStandProcessing"
                                                                        class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="out_amtacc"
                                                                                class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" id="out_amtacc"
                                                                                style="background-color: #ea4335; color:white;"
                                                                                :value="totalOutStand"
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="outStandProcessing">
                                                                        <div class="form-group">
                                                                            <label for="out_amtpayacc"
                                                                                class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="out_amtpayacc"
                                                                                style="background-color: #003E99; color:white;"
                                                                                value="Processing..."
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div x-show="totalOutStand <= 0 && !outStandProcessing"
                                                                        class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="out_amt" class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" id="out_amt"
                                                                                style="background-color: #3ec476; color:white;"
                                                                                value="0.00" class="form-control"
                                                                                readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="billAmt" class="form-label">
                                                                                Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="amountPaid"
                                                                                min="1" x-model="amount"
                                                                                @input="validatePaymentAmount"
                                                                                id="billAmt"
                                                                                placeholder="Enter Amount"
                                                                                class="form-control" required />
                                                                            <p class="text-success"
                                                                                x-text="advanceMsg"></p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="paymentSourceacc"
                                                                                class="form-label">Payment Source<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="paymentSourceacc"
                                                                                name="payment_source"
                                                                                x-model="payment_source"
                                                                                @change="paymentSourceSelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select Payment
                                                                                    Source</option>
                                                                                <option value="Cash">Cash</option>
                                                                                <option value="Cheque">Cheque</option>
                                                                                <option value="Momo">MoMo</option>
                                                                                <option value="Bank Direct">Bank Direct
                                                                                </option>
                                                                                <option value="GhanaPay">GhanaPay/Ghana
                                                                                    QR</option>
                                                                                <option value="Visa">Visa</option>
                                                                                <option value="Bank Draft">Bank Draft
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="cheqNoacc" class="form-label">
                                                                                Cheque Number <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="cheque_no"
                                                                                id="cheqNoacc" x-model="chequeNo"
                                                                                autocomplete="off"
                                                                                :required="paymentSourceInputCheque"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="bankacc-select"
                                                                                class="form-label">
                                                                                Bank <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select name="bank_name"
                                                                                x-model="bank_name"
                                                                                id="bankaccons-select"
                                                                                class="form-control"
                                                                                :required="paymentSourceInputCheque">
                                                                                <option value="">Select</option>
                                                                                <option value="Other">Other</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque && showBankInput">
                                                                        <div class="form-group">
                                                                            <label for="bankacc_name_input"
                                                                                class="form-label">
                                                                                Other Bank <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text"
                                                                                x-model="bank_name_input"
                                                                                name="bank_name_input"
                                                                                id="bankacc_name_input"
                                                                                maxlength="255"
                                                                                placeholder="Enter other bank name"
                                                                                autocomplete="off" autocapitalize="on"
                                                                                :required="paymentSourceInputCheque &&
                                                                                    showBankInput"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="bankacc_branch"
                                                                                class="form-label">
                                                                                Bank Branch <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text"
                                                                                x-model="bank_branch"
                                                                                name="bank_branch" id="bankacc_branch"
                                                                                placeholder="Enter bank branch"
                                                                                maxlength="255" autocomplete="off"
                                                                                autocapitalize="on"
                                                                                :required="paymentSourceInputCheque"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputMomo">
                                                                        <div class="form-group">
                                                                            <label for="mobileOperatoracc"
                                                                                class="form-label">Mobile Operator<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="mobileOperatoracc"
                                                                                name="mobile_operator"
                                                                                :required="paymentSourceInputMomo"
                                                                                class="form-control">
                                                                                <option value="">Select Mobile
                                                                                    Operator</option>
                                                                                <option value="MTN">MTN</option>
                                                                                <option value="Telecel">Telecel
                                                                                </option>
                                                                                <option value="AirtelTigo">AirtelTigo
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="paidByacc"
                                                                                class="form-label">Paid By<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="paidByacc" name="paid_by"
                                                                                x-model="form.paid_by"
                                                                                @change="paidBySelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select</option>
                                                                                <option value="Self">
                                                                                    Self (owner of property)
                                                                                </option>
                                                                                <option value="<?= OTHERS ?>">
                                                                                    <?= OTHERS ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="paidByInput">
                                                                        <div class="form-group">
                                                                            <label for="payerContactacc"
                                                                                class="form-label">Enter Phone Number
                                                                                of Payer <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="tel" type="phone"
                                                                                x-ref="phoneInput"
                                                                                id="payerContactacc"
                                                                                @input="validatePhoneNumber"
                                                                                :required="paidByInput"
                                                                                autocomplete="off"
                                                                                value="<?= old('payer_contact') ?>"
                                                                                required class="form-control">
                                                                            <input type="hidden" name="payer_contact"
                                                                                x-model="phoneNumber" />
                                                                            <input type="hidden" name="country_code"
                                                                                x-model="countryCode" />
                                                                            <p class='text-danger mt-1'
                                                                                x-text="errorMessage"></p>
                                                                            <?= error('payer_contact') ?>
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" name="consolidated_batchid"
                                                                        value="<?= $billDetail['consolidated_batchid'] ?>" />
                                                                    <div class="col-md-6" x-show="paidByInput">
                                                                        <div class="form-group">
                                                                            <label for="payerNameacc"
                                                                                class="form-label">Enter Name of
                                                                                Payer<span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" name="payer_name"
                                                                                x-model="form.payer_name"
                                                                                id="payerNameacc" autocomplete="off"
                                                                                placeholder="Enter name of payer"
                                                                                :required="paidByInput"
                                                                                class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12"
                                                                        x-show="breakdownSummary.length > 0">
                                                                        <h3 class="font-weight-bold">Payment Breakdown
                                                                            of amount GHS <span x-text="amount"></span>
                                                                            on bills</h3>

                                                                        <div class="table-responsive">
                                                                            <table
                                                                                class="table table-bordered table-striped">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Bill</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Year</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Outstanding (GHS)</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Amount (GHS)</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Arrears (GHS)</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <template
                                                                                        x-for="bill,i in breakdownSummary"
                                                                                        :key="i">
                                                                                        <tr>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="'BILL ' + bill.id">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.year">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.outstanding_amount">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.amount">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.current_outstand">
                                                                                            </td>
                                                                                        </tr>
                                                                                    </template>
                                                                                    <tr
                                                                                        x-show="errorMessage.length > 0">
                                                                                        <td colspan="5"
                                                                                            class="text-center"
                                                                                            x-text="errorMessage"></td>
                                                                                    </tr>
                                                                                    <tr x-show="amtLeft > 0">
                                                                                        <td colspan="5"
                                                                                            class="text-center"
                                                                                            x-text="advMsg"></td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4" x-show="otpSent">
                                                                        <div class="form-group">
                                                                            <label for="otp"
                                                                                class="form-label">OTP Code <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" type="number"
                                                                                name="code" id="otp"
                                                                                max="999999"
                                                                                placeholder="Enter OTP code"
                                                                                autocomplete="off" required
                                                                                autocomplete="off"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div
                                                                            class="d-flex align-items-center mt-2 justify-content-between">
                                                                            <button x-show="!otpSent"
                                                                                @click.prevent="sendOTP"
                                                                                :class="{ 'opacity50': isOtpLoading }"
                                                                                type="button"
                                                                                class="btn btn-sm btn-primary">Send
                                                                                OTP</button>
                                                                            <button x-show="otpSent"
                                                                                @click.prevent="sendOTP"
                                                                                :disabled="isOtpLoading"
                                                                                :class="{ 'opacity50': isOtpLoading }"
                                                                                type="button"
                                                                                class="btn btn-sm btn-primary">Resend
                                                                                OTP</button>
                                                                        </div>
                                                                        <p class='text-success'
                                                                            style="margin-right: 5px;"
                                                                            x-text="otpSuccessMsg"></p>
                                                                        <p class='text-danger mr-1'
                                                                            style="margin-right: 5px;"
                                                                            x-text="otpErrorMsg"></p>

                                                                    </div>
                                                                    <p class='text-danger d-flex justify-content-end'
                                                                        x-text="consSystemError"></p>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer">
                                                                <div
                                                                    class="d-flex justify-content-end align-items-center">
                                                                    <div x-show="isOtpLoading" class="mr-1">
                                                                        <p class='text-info'>Sending OTP... </p>
                                                                    </div>
                                                                    <p class='text-success' style="margin-right: 5px;"
                                                                        x-text="otpSuccessMsg"></p>
                                                                    <p class='text-danger mr-1'
                                                                        style="margin-right: 5px;"
                                                                        x-text="otpErrorMsg"></p>
                                                                    <a href="javascript:history.go(-1)" type="button"
                                                                        class="btn btn-warning me-1">
                                                                        Cancel
                                                                    </a>
                                                                    <button type="button"
                                                                        x-show="showBreakdownButton"
                                                                        @click="getPaymentBreakdown"
                                                                        class="btn btn-primary me-1">
                                                                        <span x-show="isLoading">Processing...</span>
                                                                        <span x-show="!isLoading">Show payment
                                                                            breakdown</span>
                                                                    </button>
                                                                    <button type="button" :disabled="isOtpLoading"
                                                                        @click.prevent="sendOTP" x-show="!otpSent"
                                                                        class="btn btn-primary me-1">
                                                                        Process Payment
                                                                    </button>
                                                                    <button type="submit" x-show="otpSent"
                                                                        :class="{ 'opacity50': disableButton }"
                                                                        :disabled="message.length > 0 || errorMessage.length > 0 ||
                                                                            disableButton || otpErrorMsg.length > 0"
                                                                        class="btn btn-primary">
                                                                        Finish Payment
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif ?>
                                            <div class="tab-pane" id="account" role="tabpanel">
                                                <div class="p-15">
                                                    <div x-data="account"
                                                        @item.window="getClientEstates($event.detail)">
                                                        <form
                                                            @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                            action="../../includes/sys-admin/billings/payments/makePaymentOnAccount.php"
                                                            method="post">
                                                            <input type="hidden" name="billInvNo"
                                                                value="<?= $billDetail['inv_no'] ?>" />
                                                            <div class="box-body">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="user-select"
                                                                                class="form-label">Client <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select name="estate_owner_id"
                                                                                id="user-select" class=" form-select">
                                                                                <option value="">Select</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="estate-select"
                                                                                class="form-label"> Estate Account
                                                                                Number <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select name="estates[]"
                                                                                id="estate-select" multiple
                                                                                class=" form-select">
                                                                                <option value="">Select</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="accpaymentType"
                                                                                class="form-label">Payment Type<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="accpaymentType"
                                                                                name="payment_type"
                                                                                @change="paymentTypeSelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select Payment
                                                                                    Type</option>
                                                                                <option value="Part Payment">
                                                                                    Part Payment
                                                                                </option>
                                                                                <option value="Full Payment">
                                                                                    Full Payment
                                                                                </option>
                                                                                <option value="Further Payment">
                                                                                    Further Payment
                                                                                </option>
                                                                                <option value="Final Payment">
                                                                                    Final Payment
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div> -->
                                                                    <div x-show="totalOutStand > 0 && !outStandProcessing"
                                                                        class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="out_amtacc"
                                                                                class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" id="out_amtacc"
                                                                                style="background-color: #ea4335; color:white;"
                                                                                :value="totalOutStand"
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="outStandProcessing">
                                                                        <div class="form-group">
                                                                            <label for="out_amtpayacc"
                                                                                class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="out_amtpayacc"
                                                                                style="background-color: #003E99; color:white;"
                                                                                value="Processing..."
                                                                                class="form-control" readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div x-show="totalOutStand <= 0 && !outStandProcessing"
                                                                        class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="out_amt" class="form-label">
                                                                                Outstanding Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" id="out_amt"
                                                                                style="background-color: #3ec476; color:white;"
                                                                                value="0.00" class="form-control"
                                                                                readonly />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="billAmt" class="form-label">
                                                                                Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="amountPaid"
                                                                                min="1" x-model="amount"
                                                                                @input="validatePaymentAmount"
                                                                                id="billAmt"
                                                                                placeholder="Enter Amount"
                                                                                class="form-control" required />
                                                                            <p class="text-success"
                                                                                x-text="advanceMsg"></p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="paymentSourceacc"
                                                                                class="form-label">Payment Source<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="paymentSourceacc"
                                                                                name="payment_source"
                                                                                x-model="payment_source"
                                                                                @change="paymentSourceSelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select Payment
                                                                                    Source</option>
                                                                                <option value="Cash">Cash</option>
                                                                                <option value="Cheque">Cheque</option>
                                                                                <option value="Momo">MoMo</option>
                                                                                <option value="Bank Direct">Bank Direct
                                                                                </option>
                                                                                <option value="GhanaPay">GhanaPay/Ghana
                                                                                    QR</option>
                                                                                <option value="Visa">Visa</option>
                                                                                <option value="Bank Draft">Bank Draft
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="cheqNoacc" class="form-label">
                                                                                Cheque Number <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="cheque_no"
                                                                                id="cheqNoacc" x-model="chequeNo"
                                                                                autocomplete="off"
                                                                                :required="paymentSourceInputCheque"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="bankacc-select"
                                                                                class="form-label">
                                                                                Bank <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select name="bank_name"
                                                                                x-model="bank_name"
                                                                                id="bankacc-select"
                                                                                class="form-control"
                                                                                :required="paymentSourceInputCheque">
                                                                                <option value="">Select</option>
                                                                                <option value="Other">Other</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque && showBankInput">
                                                                        <div class="form-group">
                                                                            <label for="bankacc_name_input"
                                                                                class="form-label">
                                                                                Other Bank <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text"
                                                                                x-model="bank_name_input"
                                                                                name="bank_name_input"
                                                                                id="bankacc_name_input"
                                                                                maxlength="255"
                                                                                placeholder="Enter other bank name"
                                                                                autocomplete="off" autocapitalize="on"
                                                                                :required="paymentSourceInputCheque &&
                                                                                    showBankInput"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputCheque">
                                                                        <div class="form-group">
                                                                            <label for="bankacc_branch"
                                                                                class="form-label">
                                                                                Bank Branch <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text"
                                                                                x-model="bank_branch"
                                                                                name="bank_branch" id="bankacc_branch"
                                                                                placeholder="Enter bank branch"
                                                                                maxlength="255" autocomplete="off"
                                                                                autocapitalize="on"
                                                                                :required="paymentSourceInputCheque"
                                                                                class="form-control" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="paymentSourceInputMomo">
                                                                        <div class="form-group">
                                                                            <label for="mobileOperatoracc"
                                                                                class="form-label">Mobile Operator<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="mobileOperatoracc"
                                                                                name="mobile_operator"
                                                                                :required="paymentSourceInputMomo"
                                                                                class="form-control">
                                                                                <option value="">Select Mobile
                                                                                    Operator</option>
                                                                                <option value="MTN">MTN</option>
                                                                                <option value="Telecel">Telecel
                                                                                </option>
                                                                                <option value="AirtelTigo">AirtelTigo
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="paidByacc"
                                                                                class="form-label">Paid By<span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="paidByacc" name="paid_by"
                                                                                x-model="form.paid_by"
                                                                                @change="paidBySelected"
                                                                                class="form-control" required>
                                                                                <option value="">Select</option>
                                                                                <option value="Self">
                                                                                    Self (owner of property)
                                                                                </option>
                                                                                <option value="<?= OTHERS ?>">
                                                                                    <?= OTHERS ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="paidByInput">
                                                                        <div class="form-group">
                                                                            <label for="payerContactacc"
                                                                                class="form-label">Enter Phone Number
                                                                                of Payer <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="tel" type="phone"
                                                                                x-ref="phoneInput"
                                                                                id="payerContactacc"
                                                                                @input="validatePhoneNumber"
                                                                                :required="paidByInput"
                                                                                autocomplete="off"
                                                                                value="<?= old('payer_contact') ?>"
                                                                                required class="form-control">
                                                                            <input type="hidden" name="payer_contact"
                                                                                x-model="phoneNumber" />
                                                                            <input type="hidden" name="country_code"
                                                                                x-model="countryCode" />
                                                                            <p class='text-danger mt-1'
                                                                                x-text="errorMessage"></p>
                                                                            <?= error('payer_contact') ?>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="paidByInput">
                                                                        <div class="form-group">
                                                                            <label for="payerNameacc"
                                                                                class="form-label">Enter Name of
                                                                                Payer<span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" name="payer_name"
                                                                                x-model="form.payer_name"
                                                                                id="payerNameacc" autocomplete="off"
                                                                                placeholder="Enter name of payer"
                                                                                :required="paidByInput"
                                                                                class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12"
                                                                        x-show="breakdownSummary.length > 0">
                                                                        <h3 class="font-weight-bold">Payment Breakdown
                                                                            of amount GHS <span
                                                                                x-text="amount"></span>
                                                                            on bills</h3>

                                                                        <div class="table-responsive">
                                                                            <table
                                                                                class="table table-bordered table-striped">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Bill</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Year</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Outstanding (GHS)</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Amount (GHS)</th>
                                                                                        <th
                                                                                            style="white-space: nowrap">
                                                                                            Arrears (GHS)</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <template
                                                                                        x-for="bill,i in breakdownSummary"
                                                                                        :key="i">
                                                                                        <tr>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="'BILL ' + bill.id">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.year">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.outstanding_amount">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.amount">
                                                                                            </td>
                                                                                            <td style="white-space: nowrap;"
                                                                                                x-text="bill.current_outstand">
                                                                                            </td>
                                                                                        </tr>
                                                                                    </template>
                                                                                    <tr
                                                                                        x-show="errorMessage.length > 0">
                                                                                        <td colspan="5"
                                                                                            class="text-center"
                                                                                            x-text="errorMessage">
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr x-show="amtLeft > 0">
                                                                                        <td colspan="5"
                                                                                            class="text-center"
                                                                                            x-text="advMsg"></td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4" x-show="otpSent">
                                                                        <div class="form-group">
                                                                            <label for="otp"
                                                                                class="form-label">OTP Code <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" type="number"
                                                                                name="code" id="otp"
                                                                                max="999999"
                                                                                placeholder="Enter OTP code"
                                                                                autocomplete="off" required
                                                                                autocomplete="off"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div
                                                                            class="d-flex align-items-center mt-2 justify-content-between">
                                                                            <button x-show="!otpSent"
                                                                                @click.prevent="sendOTP"
                                                                                :class="{ 'opacity50': isOtpLoading }"
                                                                                type="button"
                                                                                class="btn btn-sm btn-primary">Send
                                                                                OTP</button>
                                                                            <button x-show="otpSent"
                                                                                @click.prevent="sendOTP"
                                                                                :disabled="isOtpLoading"
                                                                                :class="{ 'opacity50': isOtpLoading }"
                                                                                type="button"
                                                                                class="btn btn-sm btn-primary">Resend
                                                                                OTP</button>
                                                                        </div>
                                                                        <p class='text-success'
                                                                            style="margin-right: 5px;"
                                                                            x-text="otpSuccessMsg"></p>
                                                                        <p class='text-danger mr-1'
                                                                            style="margin-right: 5px;"
                                                                            x-text="otpErrorMsg"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer">
                                                                <div
                                                                    class="d-flex justify-content-end align-items-center">
                                                                    <div x-show="isOtpLoading" class="mr-1">
                                                                        <p class='text-info'>Sending OTP... </p>
                                                                    </div>
                                                                    <p class='text-success'
                                                                        style="margin-right: 5px;"
                                                                        x-text="otpSuccessMsg"></p>
                                                                    <p class='text-danger mr-1'
                                                                        style="margin-right: 5px;"
                                                                        x-text="otpErrorMsg"></p>
                                                                    <a href="javascript:history.go(-1)"
                                                                        type="button" class="btn btn-warning me-1">
                                                                        Cancel
                                                                    </a>
                                                                    <button type="button"
                                                                        x-show="showBreakdownButton"
                                                                        @click="getPaymentBreakdown"
                                                                        class="btn btn-primary me-1">
                                                                        <span x-show="isLoading">Processing...</span>
                                                                        <span x-show="!isLoading">Show payment
                                                                            breakdown</span>
                                                                    </button>
                                                                    <button type="button" :disabled="isOtpLoading"
                                                                        @click.prevent="sendOTP" x-show="!otpSent"
                                                                        class="btn btn-primary me-1">
                                                                        Process Payment
                                                                    </button>
                                                                    <button type="submit" x-show="otpSent"
                                                                        :class="{ 'opacity50': disableButton }"
                                                                        :disabled="message.length > 0 || errorMessage.length > 0 ||
                                                                            disableButton || otpErrorMsg.length > 0"
                                                                        class="btn btn-primary">
                                                                        Finish Payment
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif ?>
                                            <div class="tab-pane" id="payhistory" role="tabpanel">
                                                <div class="pt-15">
                                                    <div class="table-responsive">
                                                        <table id="paymentdetails"
                                                            class="table table-bordered table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th style="white-space: nowrap">Action</th>
                                                                    <th style="white-space: nowrap">Receipt No</th>
                                                                    <th style="white-space: nowrap">Account No</th>
                                                                    <th style="white-space: nowrap">Paid Amount (GHS)
                                                                    </th>
                                                                    <th style="white-space: nowrap">Payer Name</th>
                                                                    <th style="white-space: nowrap">Payer Contact</th>
                                                                    <th style="white-space: nowrap">Transaction Id
                                                                    </th>
                                                                    <th style="white-space: nowrap">Payment Mode</th>
                                                                    <th style="white-space: nowrap">Payment Type</th>
                                                                    <th style="white-space: nowrap">Receipient</th>
                                                                    <th style="white-space: nowrap">Payment Source
                                                                    </th>
                                                                    <th style="white-space: nowrap">Status</th>
                                                                    <th style="white-space: nowrap">Bank</th>
                                                                    <th style="white-space: nowrap">Bank Branch</th>
                                                                    <th style="white-space: nowrap">Date & Time <i
                                                                            class="fa fa-clock-o"></i></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($payments as $payment):?>
                                                                <tr>

                                                                    <td style="white-space: nowrap;">
                                                                        <div class="d-flex gap-3 me-4">
                                                                            <a href="./../transactions/receipt.php?id=<?= $payment['id'] ?>"
                                                                                class="btn btn-primary-light btn-sm">
                                                                                View Receipt
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['id'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['account_no'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= roundOff($payment['amount']) ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['payer_name'] ?>
                                                                    </td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['payer_contact'] ?>
                                                                    </td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['transaction_id'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['payment_mode'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['payment_type'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['cashier'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['payment_source'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?php if($payment['payment_status'] === SUCCESS): ?>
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
                                                                        <?= $payment['bank_name'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= $payment['bank_branch'] ?></td>
                                                                    <td style="white-space: nowrap;">
                                                                        <?= convertDateReg($payment['payment_date']) ?>
                                                                    </td>
                                                                </tr>
                                                                <?php endforeach;?>
                                                            </tbody>
                                                            <tfoot>
                                                                <th colspan="3" style=" font-size: 20px;">Total
                                                                    Amount Paid</th>
                                                                <th colspan="8"
                                                                    style=" text-decoration-line: underline;text-decoration-style: double; font-size: 20px;">
                                                                    GHS <?= roundOff($totalAmount['amt']) ?></th>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>

                                            </div>
                                             <div class="tab-pane" id="arrears" role="tabpanel">
                                                <div class="pt-15">
                                                    <div class="box">
                                                        <div class="box-header bg-primary">
                                                            <h4 class="box-title text-white">Bill Summary</h4>
                                                        </div>

                                                        <div class="box-body">
                                                            <div class="table-responsive">
                                                                <table class="table simple mb-0">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>Bill Year</td>
                                                                            <td class="text-end fw-700">
                                                                                <?= $billDetail['bill_year'] ?>
                                                                               
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Current Bill Amount</td>
                                                                            <td class="text-end fw-700">GHS
                                                                                <?= roundOff($billDetail['bill_amount']) ?>
                                                                            </td>
                                                                        </tr>
                                                                        <?php foreach($previousBills as $bill): ?>
                                                                        
                                                                        <tr>
                                                                            <td><?= $bill['bill_year'] ?> Arrears</td>
                                                                            <td class="text-end fw-700">GHS
                                                                                <?= roundOff($bill['out_amount']) ?>
                                                                            </td>
                                                                        </tr>
                                                                        <?php endforeach ?>
                                                                        <tr>
                                                                            <td>Total Outstanding Amount</td>
                                                                            <td class="text-end fw-700">GHS
                                                                                <?= roundOff($totalAmountToBePaid) ?>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="tab-pane" id="adjustment" role="tabpanel">
                                                <div class="p-15">
                                                    <form
                                                        action="./../../includes/sys-admin/estate/createEstateOwner.php"
                                                        method="post">
                                                        <div class="box-body">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="bill_no"
                                                                            class="form-label">Bill
                                                                            Number <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text" id="bill_no"
                                                                            name="bill_no" required autofocus
                                                                            autocomplete="off" class="form-control"
                                                                            placeholder="Bill Number here...">
                                                                        <?= error('bill_no') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="bill_amt"
                                                                            class="form-label">Bill
                                                                            Amount (GHS) <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="number" id="bill_amt"
                                                                            name="bill_amt" required autofocus
                                                                            autocomplete="off"
                                                                            class="form-control" />
                                                                        <?= error('bill_amt') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="other_names"
                                                                            class="form-label">Adjustment Amount (GHS)
                                                                            <span class="text-danger">*</span></label>
                                                                        <input type="number" id="adj_amt"
                                                                            name="adj_amt" required autofocus
                                                                            autocomplete="off"
                                                                            class="form-control" />
                                                                        <?= error('adj_amt') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="notify_via"
                                                                            class="form-label">Adjustment Type <span
                                                                                class="text-danger">*</span></label>
                                                                        <select id="notify_via" name="notify_via"
                                                                            value="<?= old('notify_via') ?>"
                                                                            class="form-control" required>
                                                                            <option value="">Select</option>
                                                                            <option value="Downward">Downward</option>
                                                                            <option value="Upward">Upward</option>
                                                                        </select>
                                                                        <?= error('notify_via') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="doc"
                                                                            class="form-label">Document <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="file" type="doc"
                                                                            id="doc" name="doc"
                                                                            value="<?= old('doc') ?>" autofocus
                                                                            autocomplete="off" class="form-control">
                                                                        <?= error('doc') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="reason"
                                                                            class="form-label">Adjustment Reason <span
                                                                                class="text-danger">*</span></label>
                                                                        <textarea name="reason" class="form-control" id="reason"></textarea>
                                                                        <?= error('reason') ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- /.box-body -->
                                                        <div class="box-footer">
                                                            <a href="javascript:history.go(-1)" type="button"
                                                                class="btn btn-warning me-1">
                                                                Cancel
                                                            </a>
                                                            <input type="submit" class="btn btn-primary"
                                                                :disabled="errorMessage.length > 0" value="Submit" />
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.box-body -->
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



    <div class="modal fade sendbill" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="{
                    iti: null,
                    openModal: false,
                    via: true,
                    sendVia: '<?= EMAIL ?>',
                    countryCode: '',
                    phoneNumber: '<?= $billDetail['phone'] ?>',
                    email: '<?= $billDetail['email'] ?>',
                    errorMessage: '',
                    disableButton: false,
                    init() {
                        this.iti = intlTelInput(this.$refs.phoneInput, {
                            utilsScript: `./../../resources/js/utils.js`,
                            initialCountry: 'gh',
                            nationalMode: true,
                
                        });
                
                        this.$refs.phoneInput.addEventListener('countrychange', () => {
                            this.validatePhoneNumber();
                
                            const countryData = this.iti.getSelectedCountryData();
                            this.countryCode = countryData.iso2;
                
                        });
                    },
                    msgTypeSelected(e) {
                        if (e.target.value === '<?= SMS ?>') {
                            this.iti.setNumber(this.phoneNumber);
                        }
                    },
                    validatePhoneNumber() {
                        const countryData = this.iti.getSelectedCountryData();
                        if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
                
                            this.phoneNumber = this.iti.getNumber()
                
                
                            this.errorMessage = '';
                
                        } else {
                
                
                            let errorMaps = [
                                'Invalid number',
                                'Invalid country code',
                                'Too short',
                                'Too long',
                                'Invalid number'
                            ];
                            const errorCode = this.iti.getValidationError()
                            this.phoneNumber = '';
                            this.errorMessage = errorMaps[errorCode] || 'Invalid number'
                
                        }
                
                
                        if (countryData && countryData.dialCode) {
                
                            if (countryData.iso2 === 'gh') {
                                const dialCode = countryData.dialCode;
                                this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                
                            }
                
                        }
                    }
                }">
                    <form @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }" method="post"
                        action="../../includes/sys-admin/billings/sendBillToEstateOwnerViaEmailOrSMS.php">
                        <input type="hidden" name="name" value="<?= $billDetail['client'] ?>" />
                        <input type="hidden" name="billId" value="<?= $billDetail['inv_no'] ?>" />
                        <input type="hidden" name="credit_balance" value="<?= $billDetail['credit_balance'] ?>" />
                        <input type="hidden" name="credit_bal_paymethod" value="<?= $billDetail['credit_bal_paymethod'] ?>" />
                        <input type="hidden" name="consolidated_batchid"
                            value="<?= $billDetail['consolidated_batchid'] ?>" />
                        <input type="hidden" name="account_no" value="<?= $billDetail['account_no'] ?>" />
                        <?php if(isConsolidatedBill($billDetail)): ?>
                        <input type="hidden" name="amount" value="<?= $totalOutStandConsolidatedAmt ?>" />
                        <?php else: ?>
                        <input type="hidden" name="arrears" value="<?= $totalArrearsOnBill['arrears'] ?>" />
                        <input type="hidden" name="amount" value="<?= $totalAmountToBePaid ?>" />
                        <?php endif ?>
                        <div class="box-body">
                            <h4 class="box-title  mb-0">
                                <i class="ti-receipt me-15"></i> <b>SEND BILL TO CLIENT</b>
                            </h4>
                            <hr class="my-15">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="notify_viabill" class="form-label">Select Message Type</label>
                                        <select name="notify_via" x-model="sendVia" id="notify_viabill"
                                            class="form-select" @change="msgTypeSelected" required>
                                            <option value="">Select</option>
                                            <option value="<?= EMAIL ?>"><?= EMAIL ?></option>
                                            <option value="<?= SMS ?>"><?= SMS ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6" x-show="sendVia !== '<?= EMAIL ?>'">
                                    <div class="form-group">
                                        <label for="payerContact" class="form-label"> Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input type="tel" x-ref="phoneInput" placeholder="Enter phone number"
                                            @input="validatePhoneNumber" :required="sendVia !== '<?= EMAIL ?>'"
                                            class="form-control">
                                        <input type="hidden" name="payer_contact" x-model="phoneNumber" />
                                        <input type="hidden" name="country_code" x-model="countryCode" />
                                        <p class='text-danger mt-1' x-text="errorMessage"></p>
                                    </div>
                                </div>

                                <div class="col-md-6" x-show="sendVia === '<?= EMAIL ?>'">
                                    <div class="form-group">
                                        <label for="mail" class="form-label"> Client E-mail <span
                                                class="text-danger">*</span></label>
                                        <input type="email" x-model="email" name="email" id="mail"
                                            placeholder="Enter email" autocomplete="off"
                                            :required="sendVia === '<?= EMAIL ?>'" class="form-control">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <a type="button" class="btn btn-danger float-end" data-bs-dismiss="modal"
                                aria-label="Close">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary me-1 float-end" :disabled="disableButton"
                                :class="{ 'opacity50': disableButton }">
                                <i class="ti-save-alt"></i> Submit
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
                    <form class="form" id="updatestatus"
                        @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }" method="post"
                        action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="ti-angle-double-up me-15"></i> <b>Receipt Status: <span
                                        id="receiptstatus"></span>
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
                                        <label for="status" class="form-label">Update status to <span
                                                class="text-danger">*</span></label>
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

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>


    <script>
        $(document).ready(function() {
            $('#paymentdetails').DataTable({
                "order": [
                    [1, "desc"]
                ]
            });
        });
    </script>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>

    <?php if(can(PAYMENT_ON_BILLS)): ?>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('payment', () => ({
                iti: null,
                errors: {},
                message: '',
                isOtpLoading: false,
                amountPaidInput: null,
                disableButton: false,
                otpSent: false,
                paymentSourceInput: false,
                paidByInput: false,
                paymentSourceInputCheque: false,
                paymentSourceInputMomo: false,
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                errorMessage: '',
                otpSuccessMsg: '',
                otpErrorMsg: '',
                singleSystemError: '',
                showBankPayInput: false,
                bank_name: '',
                bank_name_input: '',
                chequeNo: '',
                bank_branch: '',
                form: {
                    estate_owner_id: <?= $billDetail['estate_owner_id'] ?>,
                    payer_contact: '<?= $billDetail['phone'] ?>',
                    paid_by_contact: '',
                    paid_by: '',
                    payment_source: '',
                    payment_type: '',
                    paid_amount: null,
                    billnumber: '<?= $billDetail['inv_no'] ?>',
                    bill_type: '<?= $billDetail['bill_type'] ?>',
                    account_no: '<?= $billDetail['account_no'] ?>'
                },
                iti: null,
                init() {
                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });


                    const bankSelect = new Choices('#bank-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for bank',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });



                    // Load the first 10 banks when the page loads
                    fetch('../../includes/sys-admin/settings/banks/getBanksLimitApi.php')
                        .then(response => response.json())
                        .then(data => {

                            data.data.forEach(bank => {
                                bankSelect.setChoices([{
                                    value: bank.name,
                                    label: bank.name
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
                        });



                    // Debounce function to throttle search requests
                    const debounce = (func, delay) => {
                        let debounceTimer;
                        return function() {
                            const context = this;
                            const args = arguments;
                            clearTimeout(debounceTimer);
                            debounceTimer = setTimeout(() => func.apply(context, args), delay);
                        }
                    };


                    // Search function to fetch banks
                    const searchBanks = (query) => {
                        fetch(
                                `../../includes/sys-admin/settings/banks/searchBanksApi.php?q=${query}`
                            )
                            .then(response => response.json())
                            .then(data => {
                                bankSelect.clearChoices();

                                data.data.forEach(bank => {
                                    bankSelect.setChoices([{
                                        value: bank.name,
                                        label: bank.name
                                    }], 'value', 'label', false);
                                });
                            });
                    };



                    // Add event listener for searching users with debouncing
                    bankSelect.passedElement.element.addEventListener('search', debounce(function(
                        event) {
                        if (event.detail.value.length >= 1) {
                            searchBanks(event.detail.value);
                        }
                    }, 500));


                },

                bankSelected(e) {
                    if (e.target.value === '<?= OTHERS ?>') {
                        this.showBankPayInput = true
                    } else {
                        this.showBankPayInput = false
                        this.bank_name_input = ''
                    }
                },
                validatePhoneNumber() {
                    const countryData = this.iti.getSelectedCountryData();
                    if (this.iti.isValidNumber() && countryData && countryData.dialCode) {

                        this.phoneNumber = this.iti.getNumber()
                        this.errorMessage = '';

                    } else {


                        let errorMaps = [
                            'Invalid number',
                            'Invalid country code',
                            'Too short',
                            'Too long',
                            'Invalid number'
                        ];
                        const errorCode = this.iti.getValidationError()
                        this.phoneNumber = '';
                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'

                    }


                    if (countryData && countryData.dialCode) {

                        if (countryData.iso2 === 'gh') {
                            const dialCode = countryData.dialCode;
                            this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(
                                countryData.dialCode, '0')
                            this.form.payer_contact = this.form.paid_by_contact = this.phoneNumber
                        }

                    }
                },
                hasError(field) {

                    if (this.errors[field] && this.errors[field].length > 0) {

                        return this.errors[field][0]
                    } else {
                        return ''
                    }


                },
                paymentTypeSelected(e) {

                    const amountPaid = document.querySelector('#amountPaidContainer')
                    this.validatePaymentAmount
                    this.form.payment_type = e.target.value

                    if (e.target.value === 'Full Payment') {

                        this.amountPaidInput = this.form.paid_amount = <?= $totalAmountToBePaid ?>


                    } else {

                        this.amountPaidInput = null
                    }


                },
                paymentSourceSelected(e) {

                    this.form.payment_source = e.target.value

                    if (e.target.value === 'Momo') {

                        this.paymentSourceInputMomo = true
                        this.paymentSourceInputCheque = false

                    } else if (e.target.value === 'Cheque') {

                        this.paymentSourceInputCheque = true
                        this.paymentSourceInputMomo = false

                    } else if (e.target.value === 'Cash') {
                        this.paymentSourceInputCheque = false
                        this.paymentSourceInputMomo = false
                    }

                },
                paymentSourceMomoSelected(e) {

                    if (e.target.value === 'Momo') {

                        this.paymentSourceInputMomo = true
                    } else {

                        this.paymentSourceInputMomo = false
                    }


                },
                paymentSourceChequeSelected(e) {

                    if (e.target.value === 'Cheque') {

                        this.paymentSourceInputCheque = true
                    } else {

                        this.paymentSourceInputCheque = false
                    }


                },
                paidBySelected(e) {

                    this.form.paid_by = e.target.value

                    if (e.target.value === '<?= OTHERS ?>') {

                        this.paidByInput = true

                    } else {

                        this.paidByInput = false

                    }


                },


                async sendOTP() {
                    if (this.form.paid_by === '') {
                        alert('Select Paid By to choose who to receive OTP')
                        return;
                    }

                    if (this.form.payment_source === '') {
                        alert('Payment source is required')
                        return
                    }
                    if (this.form.payment_type === '') {
                        alert('Payment type is required')
                        return
                    }

                    if (this.form.payment_source === '<?= CHEQUE ?>') {

                        if (this.chequeNo === '' || this.chequeNo === null) {
                            alert('Cheque number is required')
                            return;
                        } else if (this.bank_name === '' || this.bank_name === null) {
                            alert('Bank name is required')
                            return;
                        } else if (this.showBankInput && (this.bank_name_input === '' || this
                                .bank_name_input === null)) {
                            alert('Other Bank name is required')
                            return;
                        } else if (this.bank_branch === '' || this.bank_branch === null) {
                            alert('Bank branch name is required')
                            return;
                        }
                    }

                    if (this.form.paid_by == 'Self' && this.form.payer_contact === '') {
                        alert('Enter estate owner phone')
                        return;
                    }

                    if (this.form.paid_by === '<?= OTHERS ?>' && this.form.paid_by_contact === '') {
                        alert('Enter phone number of person paying for estate owner ')
                        return;
                    }




                    let enteredAmt = this.amountPaidInput

                    if (enteredAmt === '' || enteredAmt === null) {
                        alert('Please enter amount')
                        return;
                    }





                    let amtEntered = this.amountPaidInput
                    this.form.paid_amount = amtEntered
                    let amt = Number(amtEntered)

                    // totalAmountToBePaid is the same as outstanding amount 

                    if (<?= $billDetail['bill_amount'] ?> < <?= $totalAmountToBePaid ?> && amt <= <?= $billDetail['bill_amount'] ?>) {

                        alert('Kindly use payment on account page to manage this payment.')
                        return;

                    } else if (amt <= <?= $totalAmountToBePaid ?> && amt > <?= $billDetail['bill_amount'] ?>) {

                        alert('Kindly use payment on account page to manage this payment.')
                        return;

                    } else if (amt > <?= $totalAmountToBePaid ?>) {

                        alert('Amount must be less than or equal to outstanding amount. Kindly use advance payment instead.')
                        return;

                    } 

                    


                    this.isOtpLoading = true
                    this.message = ''
                    this.otpSuccessMsg = ''
                    this.otpErrorMsg = ''

                    await fetch('../../includes/sys-admin/billings/payments/sendPaymentOTP.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(this.form)
                        })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                this.otpSuccessMsg = data.message
                                this.otpErrorMsg = ''
                                this.otpSent = true
                                setTimeout(() => this.otpSuccessMsg = '', 1000)
                                setTimeout(function() {
                                    document.querySelector('#otp').focus()
                                }, 1000)


                            } else {
                                this.otpSuccessMsg = ''
                                this.otpErrorMsg = data.error
                                setTimeout(() => this.otpSuccessMsg = '', 1000)


                            }
                        })
                        .catch(error => {
                            console.log(error)
                            console.error('Error:', error)
                        })
                        .finally(() => this.isOtpLoading = false);
                }

            }))
        })
    </script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('account', () => ({
                iti: null,
                outStandProcessing: false,
                breakdownSummary: [],
                amount: null,
                estate_id: null,
                payment_source: null,
                errors: {},
                disableButton: false,
                message: '',
                otpSent: false,
                errorMessage: '',
                totalOutStand: null,
                amtLeft: 0,
                advanceMsg: '',
                advMsg: '',
                noBills: false,
                isLoading: false,
                isOtpLoading: false,
                advanceMsg: '',
                otpSuccessMsg: '',
                otpErrorMsg: '',
                payAccSystemError: '',
                showBankInput: false,
                bank_name: '',
                bank_name_input: '',
                chequeNo: '',
                bank_branch: '',
                form: {
                    estate_owner_id: '',
                    payer_contact: '<?= $billDetail['phone'] ?>',
                    paid_by_contact: '',
                    paid_by: '',
                    account: true,
                    payment_source: '',
                    billnumber: '<?= $billDetail['inv_no'] ?>',
                    payment_type: '<?= PAYMENT_ON_ACCOUNT ?>',
                    account_no: '',
                    paid_amount: null,
                    bill_type: '<?= $billDetail['bill_type'] ?>'
                },
                amountPaidInput: false,
                paymentSourceInput: false,
                paidByInput: false,
                paymentSourceInputCheque: false,
                paymentSourceInputMomo: false,
                estates: [],
                billTypes: [],
                client_id: null,
                estate_id: null,
                bill_type: null,
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                errorMsg: '',
                iti: null,
                billingSummary: {
                    client: null,
                    estate_name: null,
                    bill_type: null,
                    prop_class_rate: null,
                    rate_multiplier: null,
                    prop_class: null,
                    plot_size: null,
                    num_of_years: null,
                    bill_total: null
                },
                init() {

                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });


                    const self = this;
                    const userSelect = new Choices('#user-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for estate owner',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });


                    const estateSelect = new Choices('#estate-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for account no',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });


                    const bankAccSelect = new Choices('#bankacc-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for bank',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });


                    // Get client bill
                    const id = '<?= $billDetail['estate_owner_id'] ?>'


                    self.form.estate_owner_id = id
                    estateSelect.clearStore()

                    fetch(`../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`)
                        .then(response => response.json())
                        .then(data => {


                            userSelect.setChoices([{
                                value: data.id,
                                label: `${data.owner_title} ${data.first_name} ${data.other_names} ${data.last_name}`
                            }], 'value', 'label', false);


                            userSelect.setChoiceByValue(data.id)
                        })
                        .catch(error => {
                            console.log(error)
                        });


                    // get client estates

                    const estOwn = id
                    fetch(
                            `../../includes/sys-admin/estate/api/getClientEstatesWithBillsApi.php?id=${estOwn}`
                            )
                        .then(response => response.json())
                        .then(data => {




                            estateSelect.clearStore()

                            data.forEach(est => {
                                estateSelect.setChoices([{
                                    value: est.id,
                                    label: `${est.account_no}`
                                }], 'value', 'label', false);
                            });

                        })
                        .catch(error => {
                            console.log(error)
                        });









                    // Add event listener to get the selected mutiple estate account numbers
                    estateSelect.passedElement.element.addEventListener('change', function(event) {
                        if (event.target.hasAttribute('multiple')) {

                            const obj = estateSelect.getValue()

                            const selectedAccNos = Array.from(event.target.options)
                                .filter(option => option.selected)
                                .map(option => option.value);

                            if (obj != []) {

                                let items = obj.map(item => item.label);
                                self.form.account_no = items.slice(0, -1).join(', ') + (items
                                    .length > 1 ? ' and ' : '') + items.slice(-1)

                            } else {
                                self.form.account_no = ''
                            }


                            self.estate_id = selectedAccNos
                            self.estateSelected(selectedAccNos)

                        }


                    });


                    // Load the first 10 banks when the page loads
                    fetch('../../includes/sys-admin/settings/banks/getBanksLimitApi.php')
                        .then(response => response.json())
                        .then(data => {

                            data.data.forEach(bank => {
                                bankAccSelect.setChoices([{
                                    value: bank.name,
                                    label: bank.name
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
                        });




                    // Search function to fetch banks
                    const searchBanks = (query) => {
                        fetch(
                                `../../includes/sys-admin/settings/banks/searchBanksApi.php?q=${query}`
                            )
                            .then(response => response.json())
                            .then(data => {
                                bankAccSelect.clearChoices();

                                data.data.forEach(bank => {
                                    bankAccSelect.setChoices([{
                                        value: bank.name,
                                        label: bank.name
                                    }], 'value', 'label', false);
                                });
                            });
                    };

                    // Debounce function to throttle search requests
                    const debounce = (func, delay) => {
                        let debounceTimer;
                        return function() {
                            const context = this;
                            const args = arguments;
                            clearTimeout(debounceTimer);
                            debounceTimer = setTimeout(() => func.apply(context, args), delay);
                        }
                    };


                    // Add event listener for searching users with debouncing
                    bankAccSelect.passedElement.element.addEventListener('search', debounce(function(
                        event) {
                        if (event.detail.value.length >= 1) {
                            searchBanks(event.detail.value);
                        }
                    }, 500));


                    // Add event listener when bank name is selected
                    bankAccSelect.passedElement.element.addEventListener('change', function(event) {
                        if (event.detail.value === '<?= OTHERS ?>') {
                            self.showBankInput = true
                        } else {
                            self.showBankInput = false
                            self.bank_name_input = ''
                        }
                    });

                },



                validatePaymentAmount(e) {

                    if (this.totalOutStand == 0) {
                        alert('Select any estate account number')
                        return;
                    }

                    this.form.paid_amount = e.target.value

                },


                async sendOTP() {
                    if (this.form.paid_by === '') {
                        alert('Select Paid By to choose who to receive OTP')
                        return;
                    }

                    if (this.form.payment_source === '') {
                        alert('Payment source is required')
                        return
                    }

                    if (this.form.paid_by === '<?= OTHERS ?>' && this.form.paid_by_contact === '') {
                        alert('Enter phone number of person paying for estate owner ')
                        return;
                    }

                    let estsCount = this.estate_id


                    if (estsCount === null) {
                        alert('Select any estate account number');
                        return;
                    }

                    let amtEntered = this.form.paid_amount

                    if (amtEntered === '' || amtEntered === null) {
                        alert('Please enter amount')
                        return;
                    }



                    if (this.form.payment_source === '<?= CHEQUE ?>') {

                        if (this.chequeNo === '' || this.chequeNo === null) {
                            alert('Cheque number is required')
                            return;
                        } else if (this.bank_name === '' || this.bank_name === null) {
                            alert('Bank name is required')
                            return;
                        } else if (this.showBankInput && (this.bank_name_input === '' || this
                                .bank_name_input === null)) {
                            alert('Other Bank name is required')
                            return;
                        } else if (this.bank_branch === '' || this.bank_branch === null) {
                            alert('Bank branch name is required')
                            return;
                        }
                    }



                    this.isOtpLoading = true
                    this.message = ''
                    this.otpSuccessMsg = ''
                    this.otpErrorMsg = ''

                    await fetch('../../includes/sys-admin/billings/payments/sendPaymentOTP.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(this.form)
                        })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                this.otpSuccessMsg = data.message
                                this.otpErrorMsg = ''
                                this.otpSent = true
                                setTimeout(() => this.otpSuccessMsg = '', 1000)
                                setTimeout(function() {
                                    document.querySelector('#otp').focus()
                                }, 1000)
                            } else {
                                this.otpSuccessMsg = ''
                                this.otpErrorMsg = data.error
                                setTimeout(() => this.otpSuccessMsg = '', 1000)


                            }
                        })
                        .catch(error => {
                            console.log(error)
                            console.error('Error:', error)
                        })
                        .finally(() => this.isOtpLoading = false);
                },
                validatePhoneNumber() {
                    const countryData = this.iti.getSelectedCountryData();
                    if (this.iti.isValidNumber() && countryData && countryData.dialCode) {

                        this.phoneNumber = this.iti.getNumber()


                        this.errorMessage = '';

                    } else {


                        let errorMaps = [
                            'Invalid number',
                            'Invalid country code',
                            'Too short',
                            'Too long',
                            'Invalid number'
                        ];
                        const errorCode = this.iti.getValidationError()
                        this.phoneNumber = '';
                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'

                    }


                    if (countryData && countryData.dialCode) {

                        if (countryData.iso2 === 'gh') {
                            const dialCode = countryData.dialCode;
                            this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(
                                countryData.dialCode, '0')
                            this.form.payer_contact = this.form.paid_by_contact = this.phoneNumber
                        }

                    }
                },
                async estateSelected(ids) {

                    this.outStandProcessing = true

                    await fetch(
                            `../../includes/sys-admin/billings/payments/getTotalOutstandingAmountForAccount.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    ids: ids
                                })
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                this.totalOutStand = data.data

                            }

                        })
                        .catch(error => {

                            console.log(error)
                        })
                        .finally(() => this.outStandProcessing = false)
                },
                hasError(field) {

                    if (this.errors[field] && this.errors[field].length > 0) {

                        return this.errors[field][0]
                    } else {
                        return ''
                    }


                },
                showBreakdownButton() {

                    let amt = this.amount ?? this.totalOutStand
                    let ests = this.estate_id;



                    return (amt !== null && ests != null && this.payment_source != null)
                },
                async getPaymentBreakdown() {



                    let enteredAmt = this.form.paid_amount

                    if (enteredAmt === '' || enteredAmt === null) {
                        alert('Please enter amount')
                        return;
                    }

                    if (this.form.payment_type === '' || this.form.payment_type === null) {
                        alert('Payment type is required')
                        return;
                    }

                    let estsCount = this.estate_id


                    if (estsCount === null) {
                        alert('Select any estate account number');
                        return;
                    }




                    if (!this.showBreakdownButton()) {
                        alert('Estate Account Number, Amount and payment source is required.')
                        return;
                    }


                    let amt = this.amount ?? this.totalOutStand



                    const data = {
                        estate_ids: this.estate_id,
                        amount: amt,
                        payment_source: this.payment_source
                    }




                    this.isLoading = false
                    await fetch(
                            `../../includes/sys-admin/billings/payments/getPaymentOnAccountSummary.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(data)
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {


                                this.breakdownSummary = data.data

                                this.errorMessage = ''
                                this.advMsg = data.message
                                this.amtLeft = data.amount


                            } else {
                                this.breakdownSummary = []
                                this.errorMessage = data.error
                                this.advMsg = ''
                                this.amtLeft = 0
                            }


                        })
                        .catch(error => {
                            this.breakdownSummary = []
                            this.message = ''
                            this.error = ''

                            console.log(error)
                        })
                        .finally(() => this.isLoading = false);
                },
                paymentTypeSelected(e) {

                    let estsCount = this.estate_id


                    if (estsCount === null) {


                        alert('Select any estate account number');
                        document.querySelector('#accpaymentType').value = ''
                        return;
                    }

                    this.form.payment_type = e.target.value

                    if (e.target.value === 'Full Payment') {

                        this.amount = this.form.paid_amount = this.totalOutStand

                        this.form.paid_amount = this.totalOutStand
                        this.advanceMsg = ''

                    } else {

                        this.form.paid_amount = null
                        this.amount = null
                        this.advanceMsg = ''
                    }


                },
                paymentSourceSelected(e) {

                    this.form.payment_source = e.target.value

                    if (e.target.value === 'Momo') {

                        this.paymentSourceInputMomo = true
                        this.paymentSourceInputCheque = false


                    } else if (e.target.value === 'Cheque') {

                        this.paymentSourceInputCheque = true
                        this.paymentSourceInputMomo = false

                    } else if (e.target.value === 'Cash') {
                        this.paymentSourceInputCheque = false
                        this.paymentSourceInputMomo = false
                    }

                },
                paymentSourceMomoSelected(e) {

                    if (e.target.value === 'Momo') {

                        this.paymentSourceInputMomo = true
                    } else {

                        this.paymentSourceInputMomo = false
                    }


                },
                paymentSourceChequeSelected(e) {

                    if (e.target.value === 'Cheque') {

                        this.paymentSourceInputCheque = true
                    } else {

                        this.paymentSourceInputCheque = false
                    }


                },
                paidBySelected(e) {


                    if (e.target.value === '<?= OTHERS ?>') {

                        this.paidByInput = true
                    } else {

                        this.paidByInput = false
                    }


                },
                userSelected() {

                },

                getClientEstates(id) {

                    fetch(`../../includes/sys-admin/estate/api/getClientEstatesApi.php?id=${id}`)
                        .then(response => response.json())
                        .then(data => {



                            this.estate_id = id


                            data.forEach(est => {
                                estateSelect.setChoices([{
                                    value: est.id,
                                    label: est.account_no
                                }], 'value', 'label', false);
                            });

                        })
                        .catch(error => {
                            console.log(error)
                        });

                }

            }))
        })
    </script>

    <?php if(isConsolidatedBill($billDetail)): ?>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('consolidated', () => ({
                iti: null,
                outStandProcessing: false,
                breakdownSummary: [],
                amount: null,
                estate_id: null,
                payment_source: null,
                errors: {},
                disableButton: false,
                message: '',
                otpSent: false,
                errorMessage: '',
                totalOutStand: <?= $totalOutStandConsolidatedAmt ?>,
                amtLeft: 0,
                advanceMsg: '',
                advMsg: '',
                noBills: false,
                isLoading: false,
                isOtpLoading: false,
                advanceMsg: '',
                otpSuccessMsg: '',
                otpErrorMsg: '',
                consSystemError: '',
                showBankInput: false,
                bank_name: '',
                bank_name_input: '',
                chequeNo: '',
                bank_branch: '',
                form: {
                    estate_owner_id: '',
                    payer_contact: '<?= $billDetail['phone'] ?>',
                    paid_by_contact: '',
                    paid_by: '',
                    account: true,
                    payment_source: '',
                    payment_type: '<?= CONSOLIDATED_PAYMENT ?>',
                    account_no: '<?= $billDetail['account_no'] ?>',
                    billnumber: '<?= $billDetail['inv_no'] ?>',
                    paid_amount: null,
                    bill_type: '<?= $billDetail['bill_type'] ?>'
                },
                amountPaidInput: false,
                paymentSourceInput: false,
                paidByInput: false,
                paymentSourceInputCheque: false,
                paymentSourceInputMomo: false,
                estates: [],
                billTypes: [],
                client_id: null,
                estate_id: '<?= $billDetail['account_no'] ?>',
                bill_type: null,
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                errorMsg: '',
                iti: null,
                billingSummary: {
                    client: null,
                    estate_name: null,
                    bill_type: null,
                    prop_class_rate: null,
                    rate_multiplier: null,
                    prop_class: null,
                    plot_size: null,
                    num_of_years: null,
                    bill_total: null
                },
                init() {

                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });


                    const self = this;
                    const userSelect = new Choices('#userons-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for estate owner',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });




                    const bankAccSelect = new Choices('#bankaccons-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for bank',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });


                    // Get client bill
                    const id = '<?= $billDetail['estate_owner_id'] ?>'


                    self.form.estate_owner_id = id


                    fetch(`../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`)
                        .then(response => response.json())
                        .then(data => {


                            userSelect.setChoices([{
                                value: data.id,
                                label: `${data.first_name} ${data.other_names} ${data.last_name}`
                            }], 'value', 'label', false);


                            userSelect.setChoiceByValue(data.id)
                        })
                        .catch(error => {
                            console.log(error)
                        });










                    // Load the first 10 banks when the page loads
                    fetch('../../includes/sys-admin/settings/banks/getBanksLimitApi.php')
                        .then(response => response.json())
                        .then(data => {

                            data.data.forEach(bank => {
                                bankAccSelect.setChoices([{
                                    value: bank.name,
                                    label: bank.name
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
                        });




                    // Search function to fetch banks
                    const searchBanks = (query) => {
                        fetch(
                                `../../includes/sys-admin/settings/banks/searchBanksApi.php?q=${query}`
                            )
                            .then(response => response.json())
                            .then(data => {
                                bankAccSelect.clearChoices();

                                data.data.forEach(bank => {
                                    bankAccSelect.setChoices([{
                                        value: bank.name,
                                        label: bank.name
                                    }], 'value', 'label', false);
                                });
                            });
                    };

                    // Debounce function to throttle search requests
                    const debounce = (func, delay) => {
                        let debounceTimer;
                        return function() {
                            const context = this;
                            const args = arguments;
                            clearTimeout(debounceTimer);
                            debounceTimer = setTimeout(() => func.apply(context, args), delay);
                        }
                    };


                    // Add event listener for searching users with debouncing
                    bankAccSelect.passedElement.element.addEventListener('search', debounce(function(
                        event) {
                        if (event.detail.value.length >= 1) {
                            searchBanks(event.detail.value);
                        }
                    }, 500));


                    // Add event listener when bank name is selected
                    bankAccSelect.passedElement.element.addEventListener('change', function(event) {
                        if (event.detail.value === '<?= OTHERS ?>') {
                            self.showBankInput = true
                        } else {
                            self.showBankInput = false
                            self.bank_name_input = ''
                        }
                    });

                },



                validatePaymentAmount(e) {

                    if (this.totalOutStand == 0) {
                        alert('No outstanding bills')
                        return;
                    }

                    this.form.paid_amount = e.target.value

                },


                async sendOTP() {

                    this.otpErrorMsg = '';
                    this.consSystemError = '';

                    if (this.form.paid_by === '') {
                        alert('Select Paid By to choose who to receive OTP')
                        return;
                    }

                    if (this.form.payment_source === '') {
                        alert('Payment source is required')
                        return
                    }

                    if (this.form.paid_by === '<?= OTHERS ?>' && this.form.paid_by_contact === '') {
                        alert('Enter phone number of person paying for estate owner ')
                        return;
                    }

                    let estsCount = this.estate_id


                    if (estsCount === null) {
                        alert('Select any estate account number');
                        return;
                    }

                    let amtEntered = this.form.paid_amount

                    if (amtEntered === '' || amtEntered === null) {
                        alert('Please enter amount')
                        return;
                    }

                    let outStand = this.totalOutStand

                    if (amtEntered > this.totalOutStand) {
                        this.consSystemError =
                            `Amount entered must be less than or equal to outstanding amount.`
                        return;
                    }



                    if (this.form.payment_source === '<?= CHEQUE ?>') {

                        if (this.chequeNo === '' || this.chequeNo === null) {
                            alert('Cheque number is required')
                            return;
                        } else if (this.bank_name === '' || this.bank_name === null) {
                            alert('Bank name is required')
                            return;
                        } else if (this.showBankInput && (this.bank_name_input === '' || this
                                .bank_name_input === null)) {
                            alert('Other Bank name is required')
                            return;
                        } else if (this.bank_branch === '' || this.bank_branch === null) {
                            alert('Bank branch name is required')
                            return;
                        }
                    }



                    this.isOtpLoading = true
                    this.message = ''
                    this.otpSuccessMsg = ''
                    this.otpErrorMsg = ''

                    await fetch('../../includes/sys-admin/billings/payments/sendPaymentOTP.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(this.form)
                        })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                this.otpSuccessMsg = data.message
                                this.otpErrorMsg = ''
                                this.otpSent = true
                                setTimeout(() => this.otpSuccessMsg = '', 1000)
                                setTimeout(function() {
                                    document.querySelector('#otp').focus()
                                }, 1000)
                            } else {
                                this.otpSuccessMsg = ''
                                this.otpErrorMsg = data.error
                                setTimeout(() => this.otpSuccessMsg = '', 1000)


                            }
                        })
                        .catch(error => {
                            console.log(error)
                            console.error('Error:', error)
                        })
                        .finally(() => this.isOtpLoading = false);
                },
                validatePhoneNumber() {
                    const countryData = this.iti.getSelectedCountryData();
                    if (this.iti.isValidNumber() && countryData && countryData.dialCode) {

                        this.phoneNumber = this.iti.getNumber()


                        this.errorMessage = '';

                    } else {


                        let errorMaps = [
                            'Invalid number',
                            'Invalid country code',
                            'Too short',
                            'Too long',
                            'Invalid number'
                        ];
                        const errorCode = this.iti.getValidationError()
                        this.phoneNumber = '';
                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'

                    }


                    if (countryData && countryData.dialCode) {

                        if (countryData.iso2 === 'gh') {
                            const dialCode = countryData.dialCode;
                            this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(
                                countryData.dialCode, '0')
                            this.form.payer_contact = this.form.paid_by_contact = this.phoneNumber
                        }

                    }
                },

                hasError(field) {

                    if (this.errors[field] && this.errors[field].length > 0) {

                        return this.errors[field][0]
                    } else {
                        return ''
                    }


                },
                showBreakdownButton() {

                    let amt = this.amount ?? this.totalOutStand

                    return (amt !== null && this.payment_source != null)
                },
                async getPaymentBreakdown() {


                    this.otpErrorMsg = '';
                    this.consSystemError = '';
                    let enteredAmt = this.form.paid_amount

                    if (enteredAmt === '' || enteredAmt === null) {
                        alert('Please enter amount')
                        return;
                    }

                    if (this.form.payment_type === '' || this.form.payment_type === null) {
                        alert('Payment type is required')
                        return;
                    }



                    if (!this.showBreakdownButton()) {
                        alert('Amount and payment source is required.')
                        return;
                    }


                    let amt = this.amount ?? this.totalOutStand



                    const data = {
                        consolidated: '<?= $billDetail['consolidated_batchid'] ?>',
                        amount: amt,
                        payment_source: this.payment_source
                    }




                    this.isLoading = false
                    await fetch(
                            `../../includes/sys-admin/billings/payments/getConsolidatedPaymentSummary.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(data)
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {


                                this.breakdownSummary = data.data

                                this.errorMessage = ''
                                this.advMsg = data.message
                                this.amtLeft = data.amount


                            } else {
                                this.breakdownSummary = []
                                this.consSystemError = data.error
                                this.errorMessage = data.error
                                this.advMsg = ''
                                this.amtLeft = 0
                            }


                        })
                        .catch(error => {
                            this.breakdownSummary = []
                            this.errorMessage = data.error
                            this.message = ''
                            this.error = ''

                            console.log(error)
                        })
                        .finally(() => this.isLoading = false);
                },
                paymentTypeSelected(e) {

                    let estsCount = this.estate_id


                    if (estsCount === null) {


                        alert('Select any estate account number');
                        document.querySelector('#accpaymentType').value = ''
                        return;
                    }

                    this.form.payment_type = e.target.value

                    if (e.target.value === 'Full Payment') {

                        this.amount = this.form.paid_amount = this.totalOutStand

                        this.form.paid_amount = this.totalOutStand
                        this.advanceMsg = ''


                    } else {

                        this.form.paid_amount = null
                        this.amount = null
                        this.advanceMsg = ''
                    }


                },
                paymentSourceSelected(e) {

                    this.form.payment_source = e.target.value

                    if (e.target.value === 'Momo') {

                        this.paymentSourceInputMomo = true
                        this.paymentSourceInputCheque = false


                    } else if (e.target.value === 'Cheque') {

                        this.paymentSourceInputCheque = true
                        this.paymentSourceInputMomo = false

                    } else if (e.target.value === 'Cash') {
                        this.paymentSourceInputCheque = false
                        this.paymentSourceInputMomo = false
                    }

                },
                paymentSourceMomoSelected(e) {

                    if (e.target.value === 'Momo') {

                        this.paymentSourceInputMomo = true
                    } else {

                        this.paymentSourceInputMomo = false
                    }


                },
                paymentSourceChequeSelected(e) {

                    if (e.target.value === 'Cheque') {

                        this.paymentSourceInputCheque = true
                    } else {

                        this.paymentSourceInputCheque = false
                    }


                },
                paidBySelected(e) {


                    if (e.target.value === '<?= OTHERS ?>') {

                        this.paidByInput = true
                    } else {

                        this.paidByInput = false
                    }


                },
                userSelected() {

                },



            }))
        })
    </script>
    <?php endif ?>
    <?php endif ?>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('doc', () => ({
                openModal: false,
                viaEmail: true,
                sendVia: '<?= EMAIL ?>',
                countryCode: '',
                phoneNumber: "<?= $billDetail['client_contact'] ?>",
                email: "<?= $billDetail['email'] ?>",
                errorMessage: '',
                disableButton: false,
                init() {
                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });
                },
                msgTypeSelected(e) {
                    if (e.target.value === '<?= SMS ?>') {
                        this.iti.setNumber(this.phoneNumber);
                    }
                },
                validatePhoneNumber() {
                    const countryData = this.iti.getSelectedCountryData();
                    if (this.iti.isValidNumber() && countryData && countryData.dialCode) {

                        this.phoneNumber = this.iti.getNumber()


                        this.errorMessage = '';

                    } else {


                        let errorMaps = [
                            'Invalid number',
                            'Invalid country code',
                            'Too short',
                            'Too long',
                            'Invalid number'
                        ];
                        const errorCode = this.iti.getValidationError()
                        this.phoneNumber = '';
                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'

                    }


                    if (countryData && countryData.dialCode) {

                        if (countryData.iso2 === 'gh') {
                            const dialCode = countryData.dialCode;
                            this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(
                                countryData.dialCode, '0')

                        }

                    }
                }
            }))
        })
    </script>
</body>

</html>
