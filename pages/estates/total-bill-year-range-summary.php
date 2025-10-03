<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/estate/showTotalBillRangeSummary.php'; // get estate bulk range invoice
$title = 'Estate Total Bill Year Range Summary - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../estates/estates.php">Estates</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./../estates/view-estate.php?id=<?= $acc_no ?>">View
                                        <?= $acc_no ?></a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Estate Total Bill Year Range Summary</div>
                                </li>
                            </ul>
                        </div>



                        <div class="col-12">

                            <div class="col-12">
                                <div class="box">
                                    <div class="box-header with-border">
                                        <?php if(isset($yearTo)): ?>
                                        <h4 class="box-title text-uppercase"><?= $acc_no ?> Bulk Bills from
                                            <?= $yearFrom ?> to <?= $yearTo ?></h4>
                                        <?php else: ?>
                                        <h4 class="box-title text-uppercase"><?= $acc_no ?> Bulk Bills from
                                            <?= $yearFrom ?></h4>
                                        <?php endif ?>
                                    </div>
                                    <!-- /.box-header -->
                                    <div class="box-body">


                                        <?php if(count($invoices) > 0): ?>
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
                                            <div
                                                class="mt-4 d-flex align-items-center justify-content-between">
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
                                                    ground rent in respect of the under-mentioned property for the year ending 31-December-<?php echo date('Y'); ?> become due on
                                                    01-January-<?php echo date('Y') + 1; ?>.
                                                </p>

                                                <div class="table-responsive pt-2 pb-0">
                                                    <table class="table table-md text-start text-dark mb-0">
                                                        <thead class="bg-light text-dark text-uppercase fw-semibold">
                                                            <tr style="background: #F9FAFB;">
                                                                <th scope="col"
                                                                    style="border-bottom-color: transparent;">
                                                                    BILLS ISSUED TO</th>

                                                                <th scope="col"
                                                                    style="border-bottom-color: transparent;">
                                                                    PROPERTY NO</th>
                                                                <th scope="col"
                                                                    style="border-bottom-color: transparent;">
                                                                    CLASS</th>
                                                                <th scope="col"
                                                                    style="border-bottom-color: transparent;">
                                                                    LOCATION
                                                                </th>
                                                                 <th scope="col"
                                                                    style="border-bottom-color: transparent;"
                                                                    class="text-left">GROUND RENT PAYABLE (GHS)
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="fw-bold text-dark">
                                                                <td class="text-uppercase">
                                                                    <?= $estProp['client'] ?> </td>
                                                                <td class="text-left text-uppercase">
                                                                    <?= $estProp['account_no'] ?> </td>
                                                                <td class="text-left text-uppercase">
                                                                    <?= $estProp['class'] ?> </td>
                                                                <td><?= $estProp['estate_address'] ?></td>
                                                                <td><span><?= roundOff($totalAmountToBePaid) ?></span></td>
                                                            </tr>
                                                                
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <div class="table-responsive mb-0">

                                                    <div class="table-responsive p-0">
                                                        <table class="table table-md text-start text-dark">
                                                            <tbody>
                                                                <tr class="fw-bold text-dark">
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Bills (GHS)</td>
                                                                    <td><?= roundOff($totalBillAmount) ?></td>
                                                                </tr>
                                                                <tr class="fw-bold text-dark">
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Discount (GHS)</td>
                                                                    <td><?= roundOff($totalDiscountAmount) ?></td>
                                                                </tr>
                                                                <tr class="fw-bold text-dark">
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Penalty (GHS)</td>
                                                                    <td><?= roundOff($totalPenaltyAmount) ?></td>
                                                                </tr>
                                                                <tr class="fw-bold text-dark">
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Payments (GHS) </td>
                                                                    <td><?= roundOff($totalPaidAmount) ?></td>
                                                                </tr>
                                                                <tr class="fw-bold text-dark">
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Arrears (GHS) </td>
                                                                    <td><?= roundOff($totalArrears) ?></td>
                                                                </tr>
                                                            <?php if ($accountBal > 0):?>
                                                                <tr class="fw-bold text-dark">
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Amount Due (GHS) </td>
                                                                    <td><?= roundOff($totalAmountToBePaid) ?></td>
                                                                </tr>
                                                                <tr class="fw-bold text-dark">
                                                                    <td>Lease Expiry Date:</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td><?php echo is_null($estProp['lease_expiry_date'] ) ? '' : (new Date($estProp['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Amount Due <br> ( ) Credit (GHS) </td>
                                                                    <td><?= roundOff(0) ?></td>
                                                                </tr>
                                                            <?php else: ?>
                                                                 <tr class="fw-bold text-dark">
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Amount Due (GHS) </td>
                                                                    <td><?= roundOff(0) ?></td>
                                                                </tr>
                                                                <tr class="fw-bold text-dark">
                                                                    <td>Lease Expiry Date:</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td><?php echo is_null($estProp['lease_expiry_date'] ) ? '' : (new Date($estProp['lease_expiry_date']))->format('d-m-Y'); ?></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td>Total Amount Due <br> ( ) Credit (GHS) </td>
                                                                    <td> <?php roundOff($totalCashCredits) ?></td>
                                                                </tr>
                                                            <?php endif ?>
                                                            </tbody>
                                                        </table>

                                                        <div class="mt-6 d-flex justify-content-end gap-3 me-4">
                                                            <button type="button" class="btn btn-success"
                                                                    data-bs-toggle="modal" data-bs-target=".sendbill"><i
                                                                        class="ti-receipt"></i> Send Bill</button>
                                                            <?php if(isset($yearTo)): ?>
                                                            <a href="./show-estate-bulk-bills.php?id=<?= $estProp['account_no'] ?>&from=<?= $yearFrom ?>&to=<?= $yearTo ?>"
                                                                class="btn btn-primary">
                                                                <i class="ti-bar-chart-alt"></i>
                                                                view breakdown
                                                            </a>
                                                            <?php else: ?>
                                                            <a href="./show-estate-bulk-bills.php?id=<?= $estProp['account_no'] ?>&from=<?= $yearFrom ?>"
                                                                class="btn btn-primary">
                                                                <i class="ti-bar-chart-alt"></i>
                                                                view breakdown
                                                            </a>
                                                            <?php endif ?>

                                                            <?php if(isset($yearTo)): ?>
                                                            <a href="print-total-bill-range-summary.php?id=<?= $estProp['account_no'] ?>&from=<?= $yearFrom ?>&to=<?= $yearTo ?>"
                                                                target="_blank" class="btn btn-primary">
                                                                <i class="ti-printer"></i>
                                                                save as pdf / print
                                                            </a>
                                                            <?php else: ?>
                                                            <a href="print-total-bill-range-summary.php?id=<?= $estProp['account_no'] ?>&from=<?= $yearFrom ?>"
                                                                target="_blank" class="btn btn-primary">
                                                                <i class="ti-printer"></i>
                                                                save as pdf / print
                                                            </a>
                                                            <?php endif ?>

                                                        </div>


                                                    </div>
                                                </div>
                                                <?php else: ?>
                                                <?php if(isset($yearTo)): ?>
                                                <h5 class="text-danger">No bills for this estate from <?= $yearFrom ?> to
                                                    <?= $yearTo ?>.</h5>
                                                <?php else: ?>
                                                <h5 class="text-danger">No bills for this estate from <?= $yearFrom ?> .
                                                </h5>
                                                <?php endif ?>
                                                <?php endif ?>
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
                    countryCode: '<?= $estProp['country_code'] ?>',
                    phoneNumber: '<?= $estProp['phone'] ?>',
                    email: '<?= $estProp['email'] ?>',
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
                        action="../../includes/sys-admin/billings/sendBillYearRangeToEstateOwnerViaEmailOrSMS.php">
                        <input type="hidden" name="name" value="<?= $estProp['client'] ?>" />
                        <input type="hidden" name="account_no" value="<?= $acc_no ?>" />
                        <input type="hidden" name="year_from" value="<?= $yearFrom ?>" />
                        <input type="hidden" name="year_to" value="<?= $yearTo ?>" />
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
     <script src="./../../resources/js/int-tel-input.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#bills').DataTable({
                "ordering": false
            });
        });
    </script>

</body>

</html>
