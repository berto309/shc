<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // Includes Date
require_once '../../includes/sys-admin/settings/audit_trails/getTransactionLogs.php';
$title = 'Transaction Logs - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link">Audit Trails</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Transactions</div>
                                </li>
                            </ul>
                        </div>

                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Transaction Logs</b>
                                    </span>
                                </h4>
                            </div>
                        </div>

                        <div class="col-xl-8 col-12">
                            <div class="box box-body">
                                <h6>
                                    <span class="text-uppercase">Total Transaction Logs</span>
                                </h6>
                                <br>
                                <p class="fs-26"><?= $count_transactinaudit ?></p>

                                <div class="progress progress-xxs mt-0 mb-10">
                                    <div class="progress-bar bg-danger" role="progressbar"
                                        style="width: 0%; height: 4px;" aria-valuenow="35" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <div class="fs-12"><i class="ion-arrow-graph-down-right text-success me-1"></i> Total
                                    Count of all Transaction Logs Recorded</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <!-- <h4 class="box-title">Visa Applications</h4> -->
                                    <!-- <a class="btn btn-primary btn-md btn-bold col-2 float-end" href="../estates/create-estate.php">
         Create New Estate
         </a> -->
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">

                                    <div class="table-responsive">
                                        <table id="transaclogs" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Date Created</th>
                                                    <th>ip_address</th>
                                                    <th>User(Fullname)</th>
                                                    <th>User(Role)</th>
                                                    <th>Module</th>
                                                    <th>Status</th>
                                                    <th>Activity(Type)</th>
                                                    <th>Channel</th>
                                                    <th>Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($resultTransactionAudit as $audit):?>
                                                <tr>
                                                    <td style="white-space: nowrap;">
                                                        <?= convertDateGMT($audit['created_at']) ?></td>
                                                    <td style="white-space: nowrap;"><?= $audit['ip_address'] ?></td>
                                                    <td style="white-space: nowrap;"><?= $audit['first_name'] ?>
                                                        <?= $audit['other_names'] ?> <?= $audit['last_name'] ?></td>
                                                    <td style="white-space: nowrap;">
                                                        <?= $audit['role_name'] ?>
                                                    </td>
                                                    <td style="white-space: nowrap;"><?= $audit['module'] ?></td>
                                                    <td style="white-space: nowrap;">
                                                        <?php if ($audit['status'] == 'Success'):?>
                                                        <span class="btn btn-sm btn-success-light">
                                                            <?= $audit['status'] ?>
                                                        </span>
                                                        <?php else:?>
                                                        <span class="btn btn-sm btn-danger-light">
                                                            <?= $audit['status'] ?>
                                                        </span>
                                                        <?php endif;?>
                                                    </td>
                                                    <td style="white-space: nowrap;"><?= $audit['action'] ?></td>
                                                    <td style="white-space: nowrap;"><?= $audit['channel'] ?></td>
                                                    <td style="white-space: nowrap;"><?= $audit['description'] ?></td>
                                                </tr>
                                                <?php endforeach;?>
                                            </tbody>
                                        </table>

                   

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



    <!-- Specific javascript files for this page will be here -->
    <script src="../../resources/js/components/estates.js"></script>
    <script src="./../../resources/js/choices.min.js"></script>
    <?php include '../../layouts/admin/scripts-new.php'; ?>


    <script>
        $(document).ready(function() {
            $('#transaclogs').DataTable({
                "ordering": false
            });
        });
    </script>
</body>

</html>
