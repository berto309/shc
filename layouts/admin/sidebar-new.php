<aside class="main-sidebar">
    <!-- sidebar-->
    <section class="sidebar position-relative">
        <div class="multinav">
            <div class="multinav-scroll" style="height: 100%;">
                <!-- sidebar menu-->
                <ul class="sidebar-menu" data-widget="tree">
                    <li>
                        <a href="../dashboards/admin_dashboard.php">
                            <i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="treeview">
                        <?php if(hasMenu(REPORT)): ?>
                        <a href="#">
                            <i class="ti-file"><span class="path1"></span><span class="path2"></span></i>
                            <span>Reports</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <?php endif ?>
                        <ul class="treeview-menu">
                            <?php if(can(DATA_REPORT)): ?>
                            <li>
                                <a href="../reports/data-report.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Data Report</a>
                            </li>
                            <?php endif ?>
                            <?php if(can(FINANCE_REPORT)): ?>
                            <li>
                                <a href="../reports/finance-report.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Finance Report</a>
                            </li>
                            <?php endif ?>
                            <?php if(can(SCANNED_FILES_REPORT)): ?>
                            <li>
                                <a href="../reports/scanned-files-report.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Scanned Files Report</a>
                            </li>
                            <?php endif ?>
                        </ul>
                    </li>


                    <?php if(hasParentMenu([ESTATE_MANAGEMENT,  BILLING_MANAGEMENT, ACCOUNT_MANAGEMENT, HR_MANAGEMENT, SERVICE_MANAGEMENT, BUSINESS_MANAGEMENT])): ?>
                    <li class="header">General Management </li>
                    <?php endif ?>
                    <?php if(hasMenu(ESTATE_MANAGEMENT)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-home"><span class="path1"></span><span class="path2"></span></i>
                            <span>Estate Management</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>

                        <ul class="treeview-menu">
                            <?php if(can(ESTATE_DASHBOARD)): ?>
                            <li><a href="../estates/estate-dashboard.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Estate Dashboard</a>
                            </li>
                            <?php endif ?>
                            <?php if(can(CREATE_ESTATE_PROPERTY)): ?>
                            <li><a href="../estates/create-estate.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Create Estate</a></li>
                            <?php endif ?>
                            <?php if(can(ALL_ESTATE_PROPERTIES)): ?>
                            <li><a href="../estates/estates.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Estates</a></li>
                            <?php endif ?>
                            <?php if(can(ALL_PROPERTY_OWNERS)): ?>
                            <li><a href="../estates/property-owners.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Property Owners</a>
                            </li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if(hasMenu(BILLING_MANAGEMENT)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-desktop"><span class="path1"></span><span class="path2"></span></i>
                            <span>Billing Management</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>

                        <ul class="treeview-menu">
                            <?php  if(can(BILL_DASHBOARD)): ?>
                            <li><a href="../billings/billing-dashboard.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Bill Dashboard</a>
                            </li>
                            <?php endif ?>
                            <?php if(can(ALL_BILLS)): ?>
                            <li><a href="../billings/all-bills.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>All Bills</a></li>
                            <?php endif ?>
                            <?php if(can(BATCH_BILL_GENERATION)): ?>
                            <li><a href="../billings/batch-bill-generation.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Batch Bill
                                    Generation</a></li>
                            <?php endif ?>
                            <?php if(can(ONETIME_BILL_GENERATION)): ?>
                            <li><a href="../billings/onetime-bill-generation.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Onetime Bill
                                    Generation</a></li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>



                    <?php if(hasMenu(ACCOUNT_MANAGEMENT)): ?>
                    <li class="treeview">

                        <a href="#">
                            <i class="ti-bookmark"><span class="path1"></span><span class="path2"></span></i>
                            <span>Account Manag't</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <?php if(can(TRANSACTION_DASHBOARD)): ?>
                            <li><a href="../transactions/transactions-dashboard.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Transaction
                                    Dashboard</a></li>
                            <?php endif ?>

                            <?php if(can(ADVANCE_PAYMENT)): ?>
                            <li><a href="../transactions/advance-payment.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Advance Payment</a>
                            </li>
                            <?php endif ?>

                            <?php if(can(ALL_PAYMENT_DETAILS)): ?>
                            <li><a href="../transactions/all-payments.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>All Payment
                                    Details</a></li>
                            <?php endif ?>

                            <?php if(can(ALL_PAYMENT_HISTORIES)): ?>
                            <li><a href="../transactions/all-payment-history.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>All Payment
                                    History</a></li>
                            <?php endif ?>

                            <?php if(can(DEFAULTERS)): ?>
                            <li><a href="../transactions/all-defaulters.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Defaulters</a></li>
                            <?php endif ?>

                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if(hasMenu(HR_MANAGEMENT)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-user"><span class="path1"></span><span class="path2"></span></i>
                            <span>HR Management</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="../hr/all-staffs.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Staffs</a></li>
                            <?php if(can(DEPARTMENTS)): ?>
                            <li><a href="../hr/departments.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Departments</a></li>
                            <?php endif ?>
                            <li><a href="../hr/leave-system.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Leave System</a>
                            </li>
                            <li><a href="../hr/provident-fund-request.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Provident Fund</a>
                            </li>
                            <li><a href="../hr/salaries.php"><i class="icon-Commit"><span class="path1"></span><span
                                            class="path2"></span></i>Salaries</a></li>
                            <li><a href="../hr/welfare.php"><i class="icon-Commit"><span class="path1"></span><span
                                            class="path2"></span></i>Welfare</a></li>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if(hasMenu(SERVICE_MANAGEMENT)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-headphone-alt"><span class="path1"></span><span class="path2"></span></i>
                            <span>Service Management</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <?php if(can(SERVICE_DASHBOARD)): ?>
                            <li><a href="../service/service-dashboard.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Service
                                    Dashboard</a></li>
                            <?php endif ?>

                            <?php if(can(ALL_SERVICES)): ?>
                            <li><a href="../service/all-services.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>All Services</a>
                            </li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if(hasMenu(BUSINESS_MANAGEMENT)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-bag"><span class="path1"></span><span class="path2"></span></i>
                            <span>Business Management</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <?php if(can(ALL_BUSINESSES)): ?>
                            <li><a href="../business/view-business-development.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>All Businesses</a>
                            </li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>
                    <?php if(hasParentMenu([USER_ACCOUNT_MANAGEMENT, SYSTEM_CONFIG, AUDIT_TRAIL])): ?>
                    <li class="header">Config Management </li>
                    <?php endif ?>

                    <?php if(hasMenu(USER_ACCOUNT_MANAGEMENT)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-settings"><span class="path1"></span><span class="path2"></span></i>
                            <span>User Accounts</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <?php if(can(VIEW_USERS)): ?>
                            <li><a href="../settings/view-users.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>View Users</a></li>
                            <?php endif ?>
                            <?php if(can(ROLES)): ?>
                            <li><a href="../settings/roles.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Roles</a></li>
                            <?php endif ?>
                            <?php if(can(ACCESS_RIGHTS)): ?>
                            <li><a href="../settings/access-rights.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Access Rights</a>
                            </li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if(hasMenu(SYSTEM_CONFIG)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-settings"><span class="path1"></span><span class="path2"></span></i>
                            <span>System Config</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <?php if(can(GENERAL_SETTINGS)): ?>
                            <li><a href="../settings/general-settings.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>General Settings</a>
                            </li>
                            <?php endif ?>
                            <?php if(can(OTPS_GENERATED)): ?>
                            <li><a href="../settings/all-otps.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>OTPs Generated</a>
                            </li>
                            <?php endif ?>

                            <?php if(can(PROPERTY_CLASSES)): ?>
                            <li><a href="../settings/property-classes.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Property Classes</a>
                            </li>
                            <?php endif ?>

                            <?php if(can(REGIONS)): ?>
                            <li><a href="../settings/regions.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Regions</a>
                            </li>
                            <?php endif ?>

                            <?php if(can(ESTATE_LOCATIONS)): ?>
                            <li><a href="../settings/estate-locations.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Estate Locations</a>
                            </li>
                            <?php endif ?>

                            <?php if(can(PLOT_BLOCK_NUMBERS)): ?>
                            <li><a href="../settings/plot-block-numbers.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Plot/Block
                                    Numbers</a></li>
                            <?php endif ?>

                            <?php if(can(BILL_RATES)): ?>
                            <li><a href="../settings/bill-rates.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Bill Rates </a>
                            </li>
                            <?php endif ?>

                            <?php if(can(MESSAGE_TEMPLATES)): ?>
                            <li><a href="../settings/message-templates.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Message
                                    Templates</a></li>
                            <?php endif ?>
                            <?php if(can(BANKS)): ?>
                            <li><a href="../settings/all-banks.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Banks</a></li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>

                    <?php if(hasMenu(AUDIT_TRAIL)): ?>
                    <li class="treeview">
                        <a href="#">
                            <i class="ti-settings"><span class="path1"></span><span class="path2"></span></i>
                            <span>Audit Trails</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <?php if(can(USER_ACTIVITY_LOGS)): ?>
                            <li><a href="../audits/user-activity-logs.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>User activity</a>
                            </li>
                            <?php endif ?>
                            <?php if(can(SYSTEM_LEVEL_LOGS)): ?>
                            <li><a href="../audits/system-logs.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>System-level</a>
                            </li>
                            <?php endif ?>
                            <?php if(can(TRANSACTION_LOGS)): ?>
                            <li><a href="../audits/transaction-logs.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Transaction</a></li>
                            <?php endif ?>
                            <?php if(can(NETWORK_AUDIT_LOGS)): ?>
                            <li><a href="../audits/network-audit-logs.php"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Network Audit
                                    Logs</a></li>
                            <?php endif ?>
                        </ul>
                    </li>
                    <?php endif ?>
                </ul>
            </div>
        </div>
    </section>
    <!-- <div class="sidebar-footer">
     <a href="javascript:void(0)" class="link" data-bs-toggle="tooltip" title="Settings"><span class="icon-Settings-2"></span></a>
     <a href="mailbox.html" class="link" data-bs-toggle="tooltip" title="Email"><span class="icon-Mail"></span></a>
     <a href="../index.php" class="link" data-bs-toggle="tooltip" title="Logout"><span class="icon-Lock-overturning"><span class="path1"></span><span class="path2"></span></span></a>
    </div> -->
</aside>

<!-- Reset password -->

<div class="modal fade firstlogin" tabindex="-1"  role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel"></h4>
            </div>
            <div class="modal-body" x-data="firsttimepassword">
                <form class="form" method="post" id="saveest"
                    action="../../includes/sys-admin/users/resetPassword.php?id=<?= $login_userid ?>">
                    <div class="box-body">
                        <h4 class="box-title text-dark text-uppercase mb-0">
                            <i class="fa fa-lock me-15"></i> <b>Reset Password</b>
                        </h4>
                        <p class="text-dark mt-2">Change <span id="est_name"></span> password?</p>
                        <hr class="my-15">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password" class="form-label">New Password <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group mb-3">
                                        <input :type="hideNewPassword ? 'password' : 'text'" id="password"
                                            name="password" value="<?= old('password') ?>" required
                                            x-model="password" class="form-control" placeholder="Enter new password"
                                            minlength="3" />
                                        <span x-show="hideNewPassword" class="input-group-text" title="Click to Show password"
                                            style="cursor: pointer;" @click="hideNewPassword = !hideNewPassword"><i
                                                class="ti-lock"></i></span>
                                        <span x-show="!hideNewPassword" class="input-group-text"
                                            title="Click to Hide password" style="cursor: pointer;"
                                            @click="hideNewPassword = !hideNewPassword"><i
                                                class="ti-unlock"></i></span>
                                    </div>
                                    <?= error('password') ?>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">Confirm Password
                                        <span class="text-danger">*</span></label>
                                    <div class="input-group mb-3">
                                        <input :type="hideConfirmPassword ? 'password' : 'text'"
                                            id="password_confirmation" name="password_confirmation"
                                            value="<?= old('password_confirmation') ?>" x-model="confirm_password"
                                            required class="form-control" placeholder="Confirm password"
                                            minlength="3" />
                                        <span x-show="hideConfirmPassword" class="input-group-text"
                                            title="Click to Show password" style="cursor: pointer;"
                                            @click="hideConfirmPassword = !hideConfirmPassword"><i
                                                class="ti-lock"></i></span>
                                        <span x-show="!hideConfirmPassword" class="input-group-text"
                                            title="Click to Hide password" style="cursor: pointer;"
                                            @click="hideConfirmPassword = !hideConfirmPassword"><i
                                                class="ti-unlock"></i></span>
                                    </div>
                                    <?= error('password_confirmation') ?>
                                    <p class="text-danger" x-show="hasError">New password and confirm password
                                        do not match.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer pull-right" style="width: 100%;">
                        <button type="submit" class="btn btn-primary float-end" style="margin-right: 8px;"
                            :class="{ 'opacity-50': hasError }" :disabled="hasError">Change password</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <!-- /.modal-dialog -->
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {

        const firstLogin = <?= $firstTimeLogin ?>

        

        if (firstLogin) {


            window.onload = () => {
                $('.firstlogin').modal({
                    backdrop: 'static',
                    keyboard: false
                })
                $('.firstlogin').modal('show');
            }
        }
    })
</script>



<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('firsttimepassword', () => ({
            hideConfirmPassword: true,
            hidePassword: true,
            hideNewPassword: true,
            hideConfirmPassword: true,
            error: false,
            password: null,
            confirm_password: null,
            hasError() {

                return this.error = this.password !== this.confirm_password
            }
        }))
    })
</script>
