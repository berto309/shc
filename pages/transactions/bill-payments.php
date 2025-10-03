<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/payments/getBillPayments.php'; // get selected bill payments
$title = 'Payments on Bill - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link">Payments on Bill</a>
                                </li>
                            </ul>
                        </div>


                        <div class="col-12">

                            <div class="col-xl-12 col-12">
                                <div class="box box-body">
                                    <h4>
                                        <span class="text-uppercase">
                                            <b>All Payments on Bill <?= $id ?></b>
                                        </span>
                                        </h6>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="box">

                                    <!-- /.box-header -->
                                    <div class="box-body">

                                        <div class="row g-3 mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">From Date</label>
                                                <input type="date" id="minDate" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">To Date</label>
                                                <input type="date" id="maxDate" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Status</label>
                                                <select id="filterStatus" class="form-select">
                                                    <option value="">Select</option>
                                                    <option value="<?= PENDING ?>"><?= ucfirst(PENDING) ?></option>
                                                    <option value="<?= SUCCESS ?>"> <?= ucfirst(SUCCESS) ?></option>
                                                    <option value="<?= CANCELLED ?>"><?= ucfirst(CANCELLED) ?></option>
                                                </select>
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button id="resetFilters" class="btn btn-md btn-primary">Reset</button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="allpayments" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Date
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Receipt No
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Bill No
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Bill Type
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Amount (GHS)
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Status
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Payer Name
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Payer Contact
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Transaction Id
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Cashier
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Payment source
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Bank
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Bank Branch
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Payment mode
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Payment type
                                                        </th>
                                                        <th style="white-space:nowrap" class="exportable">
                                                            Transaction Channel
                                                        </th>
                                                        <th style="white-space:nowrap">
                                                            Action
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($billPayments as $payment):?>
                                                    <tr>
                                                        <td style="white-space: nowrap;">
                                                            <?= convertDateGMT($payment['payment_date']) ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <a target="_blank"
                                                                href="./../transactions/receipt.php?id=<?= $payment['id'] ?>">
                                                                <?= $payment['id'] ?>
                                                            </a>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <a href="./../billings/bill-details.php?id=<?= $payment['inv_no'] ?>"
                                                                class="text-primary underline">
                                                                <?= $payment['inv_no'] ?>
                                                            </a>
                                                        </td>
                                                        <td style="white-space: nowrap;"><?= $payment['bill_type'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= roundOff($payment['amount']) ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?php if($payment['payment_status'] === SUCCESS): ?>
                                                            <span
                                                                class="badge badge-success"><?= $payment['payment_status'] ?></span>
                                                            <?php elseif($payment['payment_status'] === PENDING): ?>
                                                            <span
                                                                class="badge badge-warning"><?= $payment['payment_status'] ?></span>
                                                            <?php else: ?>
                                                            <span
                                                                class="badge badge-info"><?= $payment['payment_status'] ?></span>
                                                            <?php endif ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['payer_name'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['payer_contact'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['transaction_id'] ?></td>
                                                        <td style="white-space: nowrap;"><?= $payment['cashier'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['payment_source'] ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['bank_name'] ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['bank_branch'] ?></td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['payment_mode'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['payment_type'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payment['transaction_channel'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <div class="d-flex gap-3 me-4">
                                                                <a href="./../transactions/receipt.php?id=<?= $payment['id'] ?>"
                                                                    class="btn btn-primary-light btn-sm">
                                                                    View Receipt
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach;?>
                                                </tbody>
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


    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script>
        $(document).ready(function() {

            function parseCustomDate(dateStr) {
                const parts = dateStr.split(/[\s:-]/); // split date time parts
                const months = {
                    Jan: '01',
                    Feb: '02',
                    Mar: '03',
                    Apr: '04',
                    May: '05',
                    Jun: '06',
                    Jul: '07',
                    Aug: '08',
                    Sep: '09',
                    Oct: '10',
                    Nov: '11',
                    Dec: '12'
                };

                const day = parts[0];
                const month = months[parts[1]];
                const year = parts[2];

                return `${year}-${month}-${day}`; // Format: YYYY-MM-DD
            }

            $.fn.dataTable.ext.search.push(function(settings, data) {
                const min = $('#minDate').val();
                const max = $('#maxDate').val();
                const date = parseCustomDate(data[0]); // Date column

                if ((!min && !max) || (!min && date <= max) || (min <= date && !max) || (min <= date &&
                        date <= max)) {
                    return true;
                }
                return false;
            });


            const table = $('#allpayments').DataTable({
                "ordering": false,
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'copy',
                        exportOptions: {
                            columns: '.exportable'
                        }
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: '.exportable'
                        },
                        format: {
                            body: function(data, row, column, node) {
                                // If the column contains a phone number or starts with 0 or +
                                if (/^\+?\d+$/.test(data)) {
                                    return '\t' + data; // Tab forces Excel to treat as text
                                }
                                return data;
                            }
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: '.exportable'
                        },
                        format: {
                            body: function(data, row, column, node) {
                                // Force text format for phone-like or numeric strings
                                if (/^\d{10,}$/.test(data)) {

                                    return '="' + data + '"';
                                }
                                return data;
                            }
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: '.exportable'
                        },
                    },
                    {
                        extend: 'print',
                        exportOptions: {
                            columns: '.exportable'
                        }
                    }
                ],

            });

            $('#minDate, #maxDate').on('change', function() {
                table.draw();
            });

            $('#filterStatus').on('change', function() {
                table.column(5).search(this.value).draw();
            });

            $('#resetFilters').on('click', function() {
                // Reset filter inputs
                $('#minDate').val('');
                $('#maxDate').val('');
                $('#filterStatus').val('');

                // Clear DataTable filters
                table.search('').columns().search('').draw();
            });

        });
    </script>
</body>

</html>
