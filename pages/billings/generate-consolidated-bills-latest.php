<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/estate/showEstateConsolidated.php'; // get  estate consolidated
$title = 'Generate Consolidated Bills - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link">Billing Management</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">Generate Consolidated Bills</a>
                                </li>
                            </ul>
                        </div>


                        <div class="col-12">

                            <div class="col-xl-12 col-12">
                                <div class="box box-body">
                                    <h4>
                                        <span class="text-uppercase">
                                            <b>Consolidated Bills Generation For Property
                                                <?= $estate['account_no'] ?></b>
                                        </span>
                                    </h4>
                                    <h6 class="box-title">Generate all ground rent bills or service bills for an estate
                                        owner on an estate property
                                    </h6>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="box">

                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <div class="col-12">
                                            <div x-data="advance">
                                                <form
                                                    @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                    action="../../includes/sys-admin/billings/payments/makeConsolidatedPaymentOnEstateBills.php"
                                                    method="post">
                                                    <div class="box-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="billAmt" class="form-label">
                                                                        Client</label>
                                                                    <input type="text" class="form-control"
                                                                        value="<?= $estateOwnerInfo['client'] ?>"
                                                                        readonly />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="billAmt" class="form-label">
                                                                        Estate Account Number </label>
                                                                    <input type="text" class="form-control"
                                                                        name="amountPaid"
                                                                        value="<?= $estate['account_no'] ?>" readonly />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="bill_year" class="form-label">Bill Year
                                                                        <span class="text-danger">*</span></label>
                                                                    <select class="form-select" x-model="bill_year"
                                                                        name="bill_year" id="year">
                                                                        <option value="">Select</option>
                                                                        <?php generateBillYearRangeYears(); ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="bill-select" class="form-label">
                                                                        Service/Bill Types <span
                                                                            class="text-danger">*</span></label>
                                                                    <select name="billtypes[]" id="bill-select"
                                                                        class="form-control" multiple>
                                                                        <option value="">Select</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div x-show="totalOutStand > 0 && !outStandProcessing"
                                                                class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="out_amt" class="form-label">
                                                                        Outstanding Amount (GHS) <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="number" id="out_amt"
                                                                        style="background-color: #ea4335; color:white;"
                                                                        :value="totalOutStand" class="form-control"
                                                                        readonly />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" x-show="outStandProcessing">
                                                                <div class="form-group">
                                                                    <label for="sout_amt" class="form-label">
                                                                        Outstanding Amount (GHS) <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="text" id="sout_amt"
                                                                        style="background-color: #003E99; color:white;"
                                                                        value="Processing..." class="form-control"
                                                                        readonly />
                                                                </div>
                                                            </div>
                                                            <div x-show="totalOutStand <= 0 && !outStandProcessing"
                                                                class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="lout_amt" class="form-label">
                                                                        Outstanding Amount (GHS) <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="number" id="lout_amt"
                                                                        style="background-color: #3ec476; color:white;"
                                                                        value="0.00" class="form-control"
                                                                        readonly />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="paymentType"
                                                                        class="form-label">Payment Type<span
                                                                            class="text-danger">*</span></label>
                                                                    <select id="paymentType" name="payment_type"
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

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="billAmt" class="form-label">
                                                                        Amount (GHS) <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="number" name="amountPaid"
                                                                        min="1" x-model="amount"
                                                                        @input="validatePaymentAmount" id="billAmt"
                                                                        placeholder="Enter Amount"
                                                                        class="form-control" required />
                                                                    <p style="color: #EA4335;" x-text="advanceMsg">
                                                                    </p>
                                                                    <p style="color: #3EC476;"
                                                                        x-text="advanceSuccessMsg"></p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="paymentSource"
                                                                        class="form-label">Payment Source<span
                                                                            class="text-danger">*</span></label>
                                                                    <select id="paymentSource" name="payment_source"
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
                                                            <div class="col-md-6" x-show="paymentSourceInputCheque">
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
                                                            <div class="col-md-6" x-show="paymentSourceInputCheque">
                                                                <div class="form-group">
                                                                    <label for="bank-select" class="form-label">
                                                                        Bank <span class="text-danger">*</span></label>
                                                                    <select name="bank_name"x-model="bank_name"
                                                                        id="bank-select" class="form-control"
                                                                        :required="paymentSourceInputCheque">
                                                                        <option value="">Select</option>
                                                                        <option value="<?= OTHERS ?>"><?= OTHERS ?>
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6"
                                                                x-show="paymentSourceInputCheque && showBankInput">
                                                                <div class="form-group">
                                                                    <label for="bank_name_input" class="form-label">
                                                                        Other Bank <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="text" x-model="bank_name_input"
                                                                        name="bank_name_input" id="bank_name_input"
                                                                        maxlength="255" autocomplete="off"
                                                                        autocapitalize="on"
                                                                        placeholder="Enter other bank name"
                                                                        :required="paymentSourceInputCheque && showBankInput"
                                                                        class="form-control" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" x-show="paymentSourceInputCheque">
                                                                <div class="form-group">
                                                                    <label for="bank_branch" class="form-label">
                                                                        Bank Branch <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="text" x-model="bank_branch"
                                                                        name="bank_branch" id="bank_branch"
                                                                        placeholder="Enter bank branch"
                                                                        maxlength="255" autocomplete="off"
                                                                        autocapitalize="on"
                                                                        :required="paymentSourceInputCheque"
                                                                        class="form-control" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" x-show="paymentSourceInputMomo">
                                                                <div class="form-group">
                                                                    <label for="mobileOperator"
                                                                        class="form-label">Mobile Operator<span
                                                                            class="text-danger">*</span></label>
                                                                    <select id="mobileOperator" name="mobile_operator"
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
                                                                    <label for="paidBy" class="form-label">Paid
                                                                        By<span class="text-danger">*</span></label>
                                                                    <select id="paidBy" name="paid_by"
                                                                        x-model="form.paid_by"
                                                                        @change="paidBySelected" class="form-control"
                                                                        required>
                                                                        <option value="">Select</option>
                                                                        <option value="Self">
                                                                            Self (owner of property)
                                                                        </option>
                                                                        <option value="Others">Others</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" x-show="paidByInput">
                                                                <div class="form-group">
                                                                    <label for="payerContact" class="form-label">Enter
                                                                        Phone Number
                                                                        of Payer <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="tel" type="phone"
                                                                        x-ref="phoneInput" id="payerContact"
                                                                        @input="validatePhoneNumber"
                                                                        :required="paidByInput" autocomplete="off"
                                                                        value="<?= old('payer_contact') ?>" required
                                                                        class="form-control">
                                                                    <input type="hidden" name="payer_contact"
                                                                        x-model="phoneNumber" />
                                                                    <input type="hidden" name="country_code"
                                                                        x-model="countryCode" />
                                                                    <p class='text-danger mt-1' x-text="errorMessage">
                                                                    </p>
                                                                    <?= error('payer_contact') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" x-show="paidByInput">
                                                                <div class="form-group">
                                                                    <label for="payerName" class="form-label">Enter
                                                                        Name of
                                                                        Payer<span class="text-danger">*</span></label>
                                                                    <input type="text" name="payer_name"
                                                                        x-model="form.payer_name" id="payerName"
                                                                        autocomplete="off"
                                                                        placeholder="Enter name of payer"
                                                                        :required="paidByInput" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12"
                                                                x-show="consolidatedSummary.length > 0">
                                                                <h3 class="font-weight-bold">Consolidated Bills for
                                                                    Property: <?= $estate['account_no'] ?></h3>

                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-striped">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="white-space: nowrap">
                                                                                    No</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Year</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Amount (GHS)</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <template
                                                                                x-for="bill,i in consolidatedSummary"
                                                                                :key="bill.id">
                                                                                <tr>
                                                                                    <td style="white-space: nowrap; text-transform: uppercase"
                                                                                        x-text="i + 1">
                                                                                    </td>
                                                                                    <td style="white-space: nowrap; text-transform: uppercase"
                                                                                        x-text="bill.bill_type">
                                                                                    </td>
                                                                                    <td style="white-space: nowrap;">
                                                                                        <span x-show="bill.year_type === '<?= SINGLE_YEAR ?>'" x-text="bill.year"></span>
                                                                                        <span x-show="bill.year_type === '<?= YEAR_RANGE ?>'" x-text="`${bill.year_from} - ${bill.year_to}`"></span>
                                                                                    </td>
                                                                                    <td style="white-space: nowrap;"
                                                                                        x-text="formatAmount(bill.outstanding_amount)">
                                                                                    </td>

                                                                                    <td style="white-space: nowrap;">
                                                                                        <button
                                                                                            class="btn btn-info btn-sm"
                                                                                            type="button"
                                                                                            :id="`edit${i}`"
                                                                                            data-bs-toggle="modal"
                                                                                            :data-id="i"
                                                                                            :data-name="bill.bill_type"
                                                                                            :data-bill_year="bill.bill_year"
                                                                                            :data-yeartype="bill.year_type"
                                                                                            :data-billingtype="bill.billing_type"
                                                                                            data-bs-target=".editconsbill"
                                                                                            @click="showBill(bill, i)"
                                                                                            title="Configure"><i
                                                                                                class="fa fa-gear"></i></button>
                                                                                        <button title="Remove"
                                                                                            type="button"
                                                                                            :id="`del${i}`"
                                                                                            role="button"
                                                                                            :data-name="bill.bill_type"
                                                                                            @click="showDelBillModal(`${i}`)"
                                                                                            class="btn btn-danger btn-sm"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target=".delconsbill">
                                                                                            <i class="fa fa-trash"></i>
                                                                                        </button>
                                                                                    </td>
                                                                                </tr>
                                                                            </template>
                                                                            <tr
                                                                                x-show="consolidatedErrorMessage.length > 0">
                                                                                <td colspan="5" class="text-center"
                                                                                    x-text="consolidatedErrorMessage">
                                                                                </td>
                                                                            </tr>
                                                                            <tr x-show="consolidatedTotal > 0">
                                                                                <td colspan="3" class="text-end">
                                                                                    Total (GHS)</td>
                                                                                <th colspan="2"
                                                                                    x-text="formatAmount(consolidatedTotal)"></th>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12"
                                                                x-show="breakdownSummary.length > 0">
                                                                <h3 class="font-weight-bold">Payment Breakdown
                                                                    of amount GHS <span x-text="amount"></span>
                                                                    on bills</h3>

                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-striped">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Year</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Amount (GHS)</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Amount Paid (GHS)</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Payment Type</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Arrears (GHS)</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <template
                                                                                x-for="bill,i in breakdownSummary"
                                                                                :key="i">
                                                                                <tr>
                                                                                    <td style="white-space: nowrap; text-transform: uppercase"
                                                                                        x-text="bill.bill_type">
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
                                                                                        x-text="bill.payment_type">
                                                                                    </td>
                                                                                    <td style="white-space: nowrap;"
                                                                                        x-text="bill.current_outstand">
                                                                                    </td>
                                                                                </tr>
                                                                            </template>
                                                                            <tr x-show="errorMessage.length > 0">
                                                                                <td colspan="5" class="text-center"
                                                                                    x-text="errorMessage"></td>
                                                                            </tr>
                                                                            <tr x-show="amtLeft > 0">
                                                                                <td colspan="6" class="text-center"
                                                                                    x-text="advMsg"></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                            <!-- <div class="col-md-4" x-show="otpSent"> -->
                                                            <div class="col-md-4" x-show="!otpSent">
                                                                <div class="form-group">
                                                                    <label for="otp" class="form-label">OTP Code
                                                                        <span class="text-danger">*</span></label>

                                                                    <input type="text" type="number"
                                                                        name="code" id="otp" max="999999"
                                                                        placeholder="Enter OTP code"
                                                                        autocomplete="off" required autocomplete="off"
                                                                        class="form-control">
                                                                </div>
                                                                <div
                                                                    class="d-flex align-items-center mt-2 justify-content-between">
                                                                    <button x-show="!otpSent" @click.prevent="sendOTP"
                                                                        :class="{ 'opacity50': isOtpLoading }"
                                                                        type="button"
                                                                        class="btn btn-sm btn-primary">Send
                                                                        OTP</button>
                                                                    <button x-show="otpSent" @click.prevent="sendOTP"
                                                                        :disabled="isOtpLoading"
                                                                        :class="{ 'opacity50': isOtpLoading }"
                                                                        type="button"
                                                                        class="btn btn-sm btn-primary">Resend
                                                                        OTP</button>
                                                                </div>
                                                                <p class='text-success' style="margin-right: 5px;"
                                                                    x-text="otpSuccessMsg"></p>
                                                                <p class='text-danger mr-1' style="margin-right: 5px;"
                                                                    x-text="otpErrorMsg"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- /.box-body -->
                                                    <div class="box-footer">
                                                        <div class="d-flex justify-content-end align-items-center">
                                                            <div x-show="isOtpLoading" class="mr-1">
                                                                <p class='text-info'>Sending OTP... </p>
                                                            </div>
                                                            <p class='text-success' style="margin-right: 5px;"
                                                                x-text="otpSuccessMsg"></p>
                                                            <p class='text-danger mr-1' style="margin-right: 5px;"
                                                                x-text="otpErrorMsg"></p>
                                                            <a href="javascript:history.go(-1)" type="button"
                                                                class="btn btn-warning me-1">
                                                                Cancel
                                                            </a>
                                                            <button type="button" x-show="showBreakdownButton"
                                                                @click="getPaymentBreakdown"
                                                                class="btn btn-primary me-1">
                                                                <span x-show="isLoading">Processing...</span>
                                                                <span x-show="!isLoading">Show payment
                                                                    breakdown</span>
                                                            </button>
                                                            <button type="button" x-show="showConsolidatedBills"
                                                                @click="getConsolidatedBills"
                                                                class="btn btn-primary me-1">
                                                                <span x-show="isLoading">Processing...</span>
                                                                <span x-show="!isLoading">Show Consolidated
                                                                    Bills</span>
                                                            </button>
                                                            <button type="button" :disabled="isOtpLoading"
                                                                @click.prevent="sendOTP" x-show="!otpSent"
                                                                class="btn btn-primary me-1">
                                                                Process Payment
                                                            </button>
                                                            <!-- <button type="submit" x-show="otpSent" -->
                                                            <button type="submit" x-show="!otpSent"
                                                                :class="{ 'opacity50': disableButton }"
                                                                :disabled="message.length > 0 || errorMessage.length > 0 ||
                                                                    disableButton || otpErrorMsg.length > 0"
                                                                class="btn btn-primary">
                                                                Finish Payment
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="modal fade editconsbill" tabindex="-1" id="editloc"
                                                    role="dialog" aria-labelledby="myLargeModalLabel"
                                                    aria-hidden="true" style="display: none;">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content" style="border-radius: 10px;">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                                <a type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></a>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="form" method="post"  @submit.prevent="if(!disableEditButton) {disableEditButton = true; updateBill(modalForm.id); }" id="updateeest"
                                                                    >
                                                                    <div class="box-body">
                                                                        <h4
                                                                            class="box-title text-dark text-uppercase mb-0">
                                                                            <i class="fa fa-file me-15"></i> <b>
                                                                                  <span
                                                                                    id="btype"></span></b>
                                                                        </h4>
                                                                        <hr class="my-15">
                                                                         <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="year_type"
                                                                                class="form-label">Bill Year Type <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select @change="yearTypeSelected" class="form-select" x-model="modalForm.year_type"  name="year_type"
                                                                                id="year_type" required>
                                                                                <option value="">Select</option>
                                                                                <option value="<?= SINGLE_YEAR ?>"><?= SINGLE_YEAR ?></option>
                                                                                <option value="<?= YEAR_RANGE ?>"><?= YEAR_RANGE ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="singleYearSelected">
                                                                        <div class="form-group">
                                                                            <label for="year"
                                                                                class="form-label">Bill Year <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select" name="year"
                                                                                id="year" x-model="modalForm.bill_year"  :required="singleYearSelected">
                                                                                <option value="">Select</option>
                                                                                <?php generateBillYearRangeYears(); ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="yearRangeSelected">
                                                                        <div class="form-group">
                                                                            <label for="year_from"
                                                                                class="form-label">Bill Year From <span
                                                                                    class="text-danger">*</span></label>
                                                                                    <select class="form-select" 
                                                                                 x-model="modalForm.year_from" id="year_from" :required="yearRangeSelected">
                                                                                <option value="">Select</option>
                                                                                <?php generateBillYearRangeYears(); ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="yearRangeSelected">
                                                                        <div class="form-group">
                                                                            <label for="year_to"
                                                                                class="form-label">Bill Year To <span
                                                                                    class="text-danger">*</span></label>
                                                                                    <select class="form-select" 
                                                                                 x-model="modalForm.year_to"id="year_to"   :required="yearRangeSelected">
                                                                                <option value="">Select</option>
                                                                                <?php generateBillYearRangeYears(); ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"  x-show="yearRangeSelected">
                                                                        <div class="form-group">
                                                                            <label for="bill-select"
                                                                                class="form-label">Billing Type <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select"
                                                                                @change="billingTypeSelected"
                                                                                name="billing_type" id="billing_type"
                                                                                x-model="modalForm.billing_type"
                                                                                :required="yearRangeSelected" 
                                                                                required>
                                                                                <option value="">Select</option>
                                                                                <option value="<?= NORMAL_BILL ?>"><?= NORMAL_BILL ?></option>
                                                                                <option value="<?= FIXED_BILL ?>"><?= FIXED_BILL ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="yearRangeSelected && billing_type === '<?= FIXED_BILL ?>'">
                                                                        <div class="form-group">
                                                                            <label for="bill_amount"
                                                                                class="form-label">Bill Amount (GHS) <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="bill_amount" class="form-control" x-model="bill_amount" id="bill_amount" placeholder="Enter bill amount" :required="yearRangeSelected && billing_type === '<?= FIXED_BILL ?>'" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                    </div>
                                                                    <!-- /.box-body -->
                                                                    <div class="box-footer pull-right"
                                                                        style="width: 100%;">
                                                                        <button type="button"
                                                                            class="btn btn-warning-light float-end"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close">
                                                                            Close
                                                                        </button>
                                                                        <button type="submit"
                                                                            :disable="disableEditButton"
                                                                            :class="{'opacity50' : disableEditButton }"
                                                                            class="btn btn-primary float-end"
                                                                            style="margin-right: 8px;">Save</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <!-- /.modal-dialog -->
                                                </div>

                                                <div class="modal fade delconsbill" id="del" tabindex="-1"
                                                    role="dialog" aria-labelledby="myLargeModalLabel"
                                                    aria-hidden="true" style="display: none;">
                                                    <div class="modal-dialog modal-md">
                                                        <div class="modal-content" style="border-radius: 10px;">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                                <a type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></a>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="form"  @submit.prevent="if(!disableDelButton) {disableDelButton = true; deleteBill(billIndex); }" id="delestform">
                                                                    <div class="box-body">
                                                                        <h4
                                                                            class="box-title text-dark text-uppercase mb-0">
                                                                            <i class="fa fa-trash-o me-15"></i>
                                                                            <b>Delete <span
                                                                                    id="del_est_name"></span></b>
                                                                        </h4>
                                                                        <hr class="my-15">

                                                                        <div class="row">
                                                                            <p>This action can't be reverted.</p>
                                                                        </div>
                                                                    </div>
                                                                    <!-- /.box-body -->
                                                                    <div class="box-footer pull-right">
                                                                        <a type="button"
                                                                            class="btn btn-danger-light me-1"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close">
                                                                            Close
                                                                        </a>
                                                                        <button type="submit"
                                                                            :disable="disableDelButton"
                                                                            :class="{'opacity50' : disableDelButton }"
                                                                            class="btn btn-danger">Yes, Delete
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <!-- /.modal-dialog -->
                                                </div>

                                                <div class="modal fade delallconsbill" id="del" tabindex="-1"
                                                    role="dialog" aria-labelledby="myLargeModalLabel"
                                                    aria-hidden="true" style="display: none;">
                                                    <div class="modal-dialog modal-md">
                                                        <div class="modal-content" style="border-radius: 10px;">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                                <a type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></a>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="form"  @submit.prevent="if(!disableDelButton) {disableDelButton = true; deleteAll; }">
                                                                    <div class="box-body">
                                                                        <h4
                                                                            class="box-title text-dark text-uppercase mb-0">
                                                                            <i class="fa fa-trash-o me-15"></i>
                                                                            <b>Delete All Bills</b>
                                                                        </h4>
                                                                        <hr class="my-15">

                                                                        <div class="row">
                                                                            <p>Are your sure you want to delete all consolidated bill?. This action can't be reverted.</p>
                                                                        </div>
                                                                    </div>
                                                                    <!-- /.box-body -->
                                                                    <div class="box-footer pull-right">
                                                                        <a type="button"
                                                                            class="btn btn-danger-light me-1"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close">
                                                                            Close
                                                                        </a>
                                                                        <button type="submit"
                                                                            :disable="disableDelButton"
                                                                            :class="{'opacity50' : disableDelButton }"
                                                                            class="btn btn-danger">Yes, Delete
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <!-- /.modal-dialog -->
                                                </div>
                                            </div>
                                        </div>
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



    <!-- Vendor JS -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>

     <script>
        function openModal(index) {
            // console.log(index)
            let element = '#edit' + index
            
            // let event = new Event('edit', { detail: item.dataset})
            // window.dispatchEvent(event)
          
            
        }


    </script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('advance', () => ({
                iti: null,
                outStandProcessing: false,
                breakdownSummary: [],
                consolidatedSummary: [],
                amount: null,
                payment_source: null,
                bill_year: '',
                errors: {},
                disableButton: false,
                disableEditButton: false,
                disableDelButton: false,
                message: '',
                otpSent: false,
                errorMessage: '',
                consolidatedErrorMessage: '',
                consolidatedTotal: 0,
                singleYearSelected: false, 
                yearRangeSelected: false ,
                totalOutStand: null,
                amtLeft: 0,
                advanceMsg: '',
                advanceSuccessMsg: '',
                advMsg: '',
                noBills: false,
                isLoading: false,
                isBillsLoading: false,
                isOtpLoading: false,
                otpSuccessMsg: '',
                otpErrorMsg: '',
                showBankInput: false,
                bank_name: '',
                bank_name_input: '',
                chequeNo: '',
                bank_branch: '',
                form: {
                    estate_owner_id: <?= $estateOwnerInfo['id'] ?>,
                    payer_contact: '',
                    paid_by_contact: '',
                    paid_by: '',
                    account: true,
                    payment_source: '',
                    payment_type: 'Consolidated Payment',
                    account_no: '',
                    paid_amount: null,
                },
                amountPaidInput: false,
                paymentSourceInput: false,
                paidByInput: false,
                paymentSourceInputCheque: false,
                paymentSourceInputMomo: false,
                billChoiceSelect: null,
                estates: [],
                billTypes: [],
                validateConsolidatedBills: true,
                genBills: [],
                client_id: <?= $estateOwnerInfo['id'] ?>,
                estate_id: <?= $estate['id'] ?>,
                bill_type: null,
                advanceAmt: null,
                summary: [],
                billIndex: null,
                modalForm: {
                    id: null,
                    bill_year: '',
                    year_type: '',
                    billing_type: '',
                    bill_amt: null,
                    year_from: '',
                    year_to: ''
                },
                hasEstates: false,
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                errorMsg: '',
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


                    const self = this;


                    const billSelect = new Choices('#bill-select', {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for service/bill type',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });

                    self.billChoiceSelect = billSelect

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



                    // Add event listener to get the selected bill types
                    billSelect.passedElement.element.addEventListener('addItem', function(event) {


                        if (event.target.hasAttribute('multiple')) {

                            id = event.detail.value

                            const selectedBillTypes = billSelect.getValue(true)

                            self.billTypes = selectedBillTypes

                            self.summary.push({
                                id: id,
                                bill_year: self.bill_year,
                                year_type: '<?= SINGLE_YEAR ?? date('Y') ?>',
                                estate_owner_id: <?= $estateOwnerInfo['id'] ?>,
                                billing_type: null,
                                bill_amt: null,
                                year_from: null,
                                year_to: null,
                                client: '<?= $estateOwnerInfo['client'] ?>',
                                client_contact: '<?= $estateOwnerInfo['client_contact'] ?>',
                            })

                            self.getTotalOutstandingAmount()
                            self.getConsolidatedBills()

                        }


                    });

                    // Add event listener to get the selected bill types
                    billSelect.passedElement.element.addEventListener('removeItem', function(event) {
                        if (event.target.hasAttribute('multiple')) {

                            const selectedBillTypes = billSelect.getValue(true)

                            self.billTypes = selectedBillTypes

                            const index = self.summary.findIndex(item => item.id === event
                                .detail.value)
                            if (index !== -1) {
                                self.summary.splice(index, 1)
                            }


                            self.getTotalOutstandingAmount()

                        }


                    });
                   
                    window.addEventListener('bill-deleted', (e => {
                        
                        let activeItems = e.detail
                        let latest = activeItems.reverse()
                        self.billChoiceSelect.removeActiveItems()

                        latest.forEach((item,index) => {
                             billSelect.setValue([{value: item.value, label: item.label }])
                        })

                    
                    }));

                    window.addEventListener('allbills-deleted', (e => {
                        self.billChoiceSelect.removeActiveItems()
                    }));

                    // Add event listener when dropdown is selected 
                    billSelect.passedElement.element.addEventListener('showDropdown', function(event) {

                        if (self.bill_year === '' || self.bill_year === null) {
                            alert('Please select bill year');
                            return;
                        }
                    })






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






                    // Load the estate consolidated bill/service types when the page loads
                    fetch(
                            '../../includes/sys-admin/billings/bill-types/api/getConsolidatedBillTypesApi.php')
                        .then(response => response.json())
                        .then(data => {

                            data.data.forEach(bt => {
                                billSelect.setChoices([{
                                    value: bt.id,
                                    label: bt.name
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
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


                    // Add event listener when bank name is selected
                    bankSelect.passedElement.element.addEventListener('change', function(event) {
                        if (event.detail.value === '<?= OTHERS ?>') {
                            self.showBankInput = true
                        } else {
                            self.showBankInput = false
                            self.bank_name_input = ''
                        }
                    });
                },



                validatePaymentAmount(e) {

                    this.form.paid_amount = e.target.value


                },

                billingTypeSelected(e) {
                    if(e.target.value === '<?= NORMAL_BILL ?>') {
                        this.modalForm.bill_amt = null
                    }
                },

                 yearTypeSelected(e) {


                    if(e.target.value === '<?= SINGLE_YEAR ?>') {
                        this.singleYearSelected = true
                        this.yearRangeSelected = false
                        this.modalForm.bill_amt =  null,
                        this.modalForm.year_from = null
                        this.modalForm.year_to =  null
                        this.modalForm.bill_type = null

                
                    } else if(e.target.value === '<?= YEAR_RANGE ?>') {
                        this.singleYearSelected = false
                        this.yearRangeSelected = true 

                    } else {
                        this.singleYearSelected = false
                        this.modalForm.yearRangeSelected = false 
                        this.resetModalForm()
                        
                    }
                }, 

                showBill(bill, index) {
                  
                    this.disableEditButton = false
                    this.billIndex = index

                    if(bill.year_type === '<?= SINGLE_YEAR ?>') {
                        this.singleYearSelected = true
                        this.yearRangeSelected = false       

                    } else if(bill.year_type === '<?= YEAR_RANGE ?>') {
                        this.singleYearSelected = false
                        this.yearRangeSelected = true
                    } else {
                        this.singleYearSelected = false
                        this.yearRangeSelected = true
                    }

                   
                    let id = Number(index)
                    id++
            
            document.querySelector('#btype').innerHTML = id +  ' - ' + this.bill.bill_type ;

                    this.modalForm.id = bill.id,
                    this.modalForm.bill_year = bill.year
                    this.modalForm.year_type = bill.year_type,
                    this.modalForm.billing_type = bill.billing_type,
                    this.modalForm.bill_amt = bill.bill_amt
                    this.modalForm.year_from = bill.year_from
                    this.modalForm.year_to = bill.year_to
         
                },

                updateBill(id) {

                    this.disableEditButton = true

                    const modalId = this.modalForm.id
                    const index = this.billIndex

                    if (index != -1) {
                        this.summary[index].id = modalId
                        this.summary[index].bill_year = this.modalForm.bill_year
                        this.summary[index].year_type = this.modalForm.year_type
                        this.summary[index].billing_type = this.modalForm.billing_type
                        this.summary[index].bill_amt = this.modalForm.bill_amt
                        this.summary[index].year_from = this.modalForm.year_from
                        this.summary[index].year_to = this.modalForm.year_to
                    } else {
                        alert('Bill not found');
                        return;
                    }

                  
                    this.getConsolidatedBills()
                    this.resetModalForm()

                    $('.editconsbill').modal('hide'); // close consolidated bill modal
                },

               showDelBillModal(index) {
                    let element = '#del' + index
                    let item = document.querySelector(element);
                    this.billIndex = index;
                    this.disableDelButton = false

                    let id = Number(index)
                    id++

                    document.querySelector('#del_est_name').innerHTML =  id +  ' - ' + item.dataset.name ;
                    
                },

                deleteBill(i){
                    let bill = this.summary[i]; // get bill
                    let billId = bill.id // set bill id
                
                   
                    this.summary.splice(i,1) // remove bill from summary array
                    this.billTypes.splice(i,1); // remove bill from bill types array

                    this.disableDelButton = false
                    this.billIndex = null
                    this.validateConsolidatedBills = false // disable consolidated bill validating during deletion
                    this.getConsolidatedBills()
                     $('.delconsbill').modal('hide'); // close delete bill modal 
                    this.validateConsolidatedBills = true // disable consolidated bill validating during deletion

                    items = this.billChoiceSelect.getValue();
                    itemsLeft = items.filter(item => item.value != billId)
                  
                    let event = new CustomEvent('bill-deleted', {'detail' : itemsLeft })
                    window.dispatchEvent(event)
                }, 

                deleteAllBills() {
                    this.summary = []
                    this.billTypes = []
                    this.disableDelButton = false
                    this.validateConsolidatedBills = false
                    this.getConsolidatedBills()
                    this.validateConsolidatedBills = true
                    let event = new CustomEvent('allbills-deleted')
                    window.dispatchEvent(event)
                    
                },

                resetModalForm() {
                    this.modalForm.id = null,
                    this.modalForm.bill_year = '',
                    this.modalForm.year_type = '',
                    this.modalForm.billing_type = '',
                    this.modalForm.bill_amt = null
                    this.modalForm.year_from = ''
                    this.modalForm.year_to = ''

                    this.billIndex = null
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


                    if (this.form.estate_owner_id === '' || this.form.estate_owner_id === null) {
                        alert('Please select an estate owner')
                        return;
                    }

                    if (!this.hasEstates) {
                        alert('No estate account numbers for this selected owner.')
                        return;
                    }


                    if (this.bill_year === '' || this.bill_year === null) {
                        alert('Please select bill year')
                        return;
                    }

                    let amtEntered = this.amount

                    if (amtEntered === '' || amtEntered === null) {
                        alert('Please enter amount')
                        return;
                    }


                    this.advanceMsg = ''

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



                    let serviceTypes = this.billTypes


                    if (serviceTypes.length === 0) {

                        alert('Select any service or bill type');
                        return;

                    }


                    if (this.amount > this.totalOutStand) {

                        alert('Amount entered can not be greater than amount to be paid')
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
                async getTotalOutstandingAmount() {

                    this.outStandProcessing = true


                    let amt = this.amount ?? 0

                    let estOwner = this.client_id


                    const data = {
                        amount: amt,
                        total_outstand: this.totalOutStand,
                        billIds: this.billTypes,
                        estate_owner_id: this.client_id,
                        estate_id: this.estate_id,
                        payment_source: this.payment_source,
                        bill_year: this.bill_year,
                        summary: this.summary,
                        genBills: this.genBills
                    }


                    await fetch(
                            `../../includes/sys-admin/billings/payments/getTotalAmountForEstateConsolidatedBills.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(data)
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

                    let amt = this.amount

                    return (amt !== null && this.payment_source != null && this.totalOutStand > 0)

                },

                showConsolidatedBills() {

                    return (this.bill_year !== '' && this.billTypes.length > 0)

                },
                async getPaymentBreakdown() {

                    let enteredAmt = this.form.paid_amount

                    if (enteredAmt === '' || enteredAmt === null) {
                        alert('Please enter amount')
                        return;
                    }

                    if (this.form.estate_owner_id === '' || this.form.estate_owner_id === null) {
                        alert('Please select an estate owner')
                        return;
                    }

                    if (this.form.payment_type === '' || this.form.payment_type === null) {
                        alert('Payment type is required')
                        return;
                    }


                    this.advanceMsg = ''



                    if (this.billTypes.length === 0) {

                        alert('Select any service or bill type');
                        return;

                    }

                    if (this.bill_year === '' || this.bill_year === null) {
                        alert('Please select bill year')
                        return;
                    }


                    if (this.amount > this.totalOutStand) {

                        alert('Amount entered can not be greater than amount to be paid')
                        return;

                    }

                    if (!this.showBreakdownButton()) {
                        alert('Amount and payment source is required')
                        return;
                    }


                    let amt = this.amount ?? 0

                    let estOwner = this.client_id



                    const data = {
                        amount: amt,
                        total_outstand: this.totalOutStand,
                        billIds: this.billTypes,
                        estate_owner_id: this.client_id,
                        estate_id: this.estate_id,
                        payment_source: this.payment_source,
                        bill_year: this.bill_year,
                        summary: this.summary,
                        genBills: this.genBills
                    }


                    this.isLoading = false
                    await fetch(
                            `../../includes/sys-admin/billings/payments/getEstateConsolidatedBillsPaymentSummary.php`, {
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

                                this.consolidatedErrorMessage = ''
                                this.advMsg = data.message
                                this.amtLeft = data.amount


                            } else {
                                this.breakdownSummary = []
                                this.consolidatedErrorMessage = data.error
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


                async getConsolidatedBills() {


                   if(this.validateConsolidatedBills) {

                        if (this.billTypes.length === 0) {

                            alert('Select any service or bill type');
                            return;

                        }

                        if (this.bill_year === '' || this.bill_year === null) {
                            alert('Please select bill year')
                            return;
                        }
                   }


                    let amt = this.amount ?? 0

                    let estOwner = this.client_id



                    const data = {
                        amount: amt,
                        total_outstand: this.totalOutStand,
                        billIds: this.billTypes,
                        estate_owner_id: this.client_id,
                        estate_id: this.estate_id,
                        payment_source: this.payment_source,
                        bill_year: this.bill_year,
                        summary: this.summary,
                        genBills: this.genBills
                    }
          

                    this.isBillsLoading = false
                    await fetch(
                            `../../includes/sys-admin/billings/payments/getEstateConsolidatedBillsSummary.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(data)
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {


                                this.consolidatedSummary = data.data.consolidated_bills
                                this.errorMessage = ''
                                this.advMsg = data.message
                                this.consolidatedTotal = data.amount


                            } else {
                                this.consolidatedSummary = []
                                this.errorMessage = data.error
                                this.advMsg = ''
                                this.consolidatedTotal = 0
                            }


                        })
                        .catch(error => {
                            this.consolidatedSummary = []
                            this.message = ''
                            this.error = ''

                            console.log(error)
                        })
                        .finally(() => this.isBillsLoading = false);
                },

                paymentTypeSelected(e) {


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

                formatAmount(amount){
                    return Number(amount).toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })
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

</body>

</html>
