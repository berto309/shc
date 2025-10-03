<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/payments/getPayments.php'; // get  payments
$title = 'Advance Payment - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./transactions-dashboard.php">Transactions Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">Advance Payment</a>
                                </li>
                            </ul>
                        </div>


                        <div class="col-12">

                            <div class="col-xl-12 col-12">
                                <div class="box box-body">
                                    <h4>
                                        <span class="text-uppercase">
                                            <b>Advance Payment</b>
                                        </span>
                                    </h4>
                                    <h6 class="box-title">All Outstanding bills of an estate owner will be paid here.
                                    </h6>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="box">

                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <div class="col-12">
                                            <div x-data="account" @item.window="getClientEstates($event.detail)">
                                                <form
                                                    @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                    action="../../includes/sys-admin/billings/payments/makeAdvancePayment.php"
                                                    method="post">
                                                    <div class="box-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="user-select" class="form-label">Client
                                                                        <span class="text-danger">*</span></label>
                                                                    <select name="estate_owner_id" id="user-select"
                                                                        class=" form-select">
                                                                        <option value="">Select</option>
                                                                    </select>
                                                                    <?= error('estate_owner_id') ?>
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
                                                                    <label for="out_amt" class="form-label">
                                                                        Outstanding Amount (GHS) <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="text" id="out_amt"
                                                                        style="background-color: #003E99; color:white;"
                                                                        value="Processing..." class="form-control"
                                                                        readonly />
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
                                                                        value="0.00" class="form-control" readonly />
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
                                                                        placeholder="Enter Amount" class="form-control"
                                                                        required />
                                                                    <p style="color: #EA4335;" x-text="advanceMsg"></p>
                                                                    <p style="color: #3EC476;" x-text="advanceSuccessMsg"></p>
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
                                                                        id="cheqNo" autocomplete="off"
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
                                                                                    Year</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Outstanding (GHS)</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Amount (GHS)</th>
                                                                                <th style="white-space: nowrap">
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
                                                                            <tr x-show="errorMessage.length > 0">
                                                                                <td colspan="5" class="text-center"
                                                                                    x-text="errorMessage"></td>
                                                                            </tr>
                                                                            <tr x-show="amtLeft > 0">
                                                                                <td colspan="5" class="text-center"
                                                                                    x-text="advMsg"></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" x-show="otpSent">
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

    <!-- Vendor JS -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>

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
                advanceSuccessMsg: '',
                advMsg: '',
                noBills: false,
                isLoading: false,
                isOtpLoading: false,
                otpSuccessMsg: '',
                otpErrorMsg: '',
                form: {
                    estate_owner_id: '',
                    payer_contact: '',
                    paid_by_contact: '',
                    paid_by: '',
                    account: true,
                    payment_source: '',
                    payment_type: 'Advance Payment',
                    account_no: '',
                    paid_amount: null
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
                advanceAmt: null,
                hasEstates: false,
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







                    // Load the first 10 users when the page loads
                    fetch('../../includes/sys-admin/estate/api/getEstateOwnersLimitApi.php')
                        .then(response => response.json())
                        .then(data => {

                            data.forEach(user => {
                                userSelect.setChoices([{
                                    value: user.id,
                                    label: user.text
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
                        });




                    // Search function to fetch users
                    const searchUsers = (query) => {
                        fetch(
                                `../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`
                            )
                            .then(response => response.json())
                            .then(data => {
                                userSelect.clearChoices();
                                userSelect.setChoices(data, 'id', 'text', true);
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
                    userSelect.passedElement.element.addEventListener('search', debounce(function(
                        event) {
                        if (event.detail.value.length >= 1) {
                            searchUsers(event.detail.value);
                        }
                    }, 500));

                    // Add event listener to get selected user
                    userSelect.passedElement.element.addEventListener('change', function(event) {
                        const id = userSelect.getValue(true)
                        self.advanceMsg = ''
                        self.advanceSuccessMsg = ''
                        self.amount = null
                        self.form.estate_owner_id = id
                        self.getTotalOutstandingAmount(id)
                    });


                },



                validatePaymentAmount(e) {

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

                    if (this.form.paid_by === 'Others' && this.form.paid_by_contact === '') {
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
                    

                    let amtEntered = this.amount

                    if (amtEntered === '' || amtEntered === null) {
                        alert('Please enter amount')
                        return;
                    }




                    this.advanceMsg = ''


                    if (this.advanceAmt == 0 && this.form.paid_amount <= this.totalOutStand) {

                        alert('Please enter an amount greater than outstanding amount.')
                        return;

                    } else {
                        this.advanceMsg = ''
                    }



                    if (this.advanceAmt != 0) {
                        if (this.advanceAmt != this.form.paid_amount) {
                            alert(
                                'Amount entered is not equal to Advance amount in estate owner name.');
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
                async getTotalOutstandingAmount(ownerId) {

                    this.outStandProcessing = true

                    await fetch(
                            `../../includes/sys-admin/billings/payments/getTotalOutstandingAmountForAdvancePayment.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    id: ownerId
                                })
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                this.totalOutStand = data.data

                            }

                        })
                        .then(data => {
                            this.getUserWalletBalance(ownerId)
                        })
                        .catch(error => {

                            console.log(error)
                        })
                        .finally(() => this.outStandProcessing = false)
                },
                async getUserWalletBalance(ownerId) {

                    this.advanceMsg = ''

                    await fetch(
                            `../../includes/sys-admin/billings/payments/getUserWalletBalance.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    id: ownerId
                                })
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                this.advanceAmt = data.data
                                this.hasEstates = data.has_estates
                              

                                if (!this.hasEstates) {
                                    alert('No estate account numbers for this selected owner.')
                                    return;
                                }

                                if (this.advanceAmt == 0) {

                                     this.advanceMsg = 'Please enter an amount greater than outstanding amount.'

                                } else {

                                    this.form.paid_amount = this.advanceAmt
                                    this.amount = this.advanceAmt
                                    this.advanceMsg = ''

                                    this.advanceSuccessMsg =
                                        'This advance amount can be used for future payment of bills.'


                                }

                            }

                        })
                        .catch(error => {

                            console.log(error)
                        })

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


                    if (!this.hasEstates) {
                        alert('No estate account numbers for this selected owner.')
                        return;
                    }


                    if (this.advanceAmt == 0 && this.form.paid_amount <= this.totalOutStand) {

                        alert(
                            'Please enter an amount greater than outstanding amount.'
                            )
                        return;

                    }

                    if (this.advanceAmt != 0) {

                        if (this.advanceAmt != this.amount) {
                            alert(
                                'Amount entered is not equal to Advance amount in estate owner name.');
                            return;
                        }
                    }


                    if (!this.showBreakdownButton()) {
                        alert('Amount and payment source is required')
                        return;
                    }


                    let amt = this.amount ?? this.totalOutStand

                    let estOwner = this.form.estate_owner_id


                    const data = {
                        id: estOwner,
                        amount: amt,
                        payment_source: this.payment_source
                    }




                    this.isLoading = false
                    await fetch(
                            `../../includes/sys-admin/billings/payments/getAdvancePaymentSummary.php`, {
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


                    if (e.target.value === 'Others') {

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
