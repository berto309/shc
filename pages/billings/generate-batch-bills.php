<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Generate Batch Bills - SHC Office Automation System'; // title in <head></head> tag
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
                                    <div class="nav-link">Billing Managementt</div>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./../billings/batch-bill-generation.php">Batch Bill
                                        Generation</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Generate Batch Bills</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Generate Batch Bill</b>
                                    </span>
                                </h4>
                                <h6 class="box-title">Bills will be generated in a batch for Active
                                    properties in a selected year.</h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box" x-data="genbatchbills">
                                <form @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                    class="form"action="../../includes/sys-admin/billings/generateBatchBills.php"
                                    method="post">
                                    <div class="box-body">
                                        <div class="col">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="bill-select" class="form-label">Bill Type <span
                                                            class="text-danger">*</span></label>
                                                    <select id="bill-select" name="bill_type_id"
                                                        value="<?= old('bill_type_id') ?>" class="form-control"
                                                        required>
                                                        <option value="">Select</option>
                                                    </select>
                                                    <?= error('bill_type_id') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="year" class="form-label">Bill Year <span
                                                            class="text-danger">*</span></label>
                                                    <select id="year" name="year" value="<?= old('year') ?>"
                                                        class="form-control" required>
                                                        <option value="">Select</option>
                                                        <?php generateBillYears() ?>
                                                    </select>
                                                    <?= error('year') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="estate-select" class="form-label">Estate <span
                                                            class="text-danger">*</span></label>
                                                    <select id="estate-select" name="estate_code_id"
                                                        value="<?= old('bill_type_id') ?>" class="form-control"
                                                        required>
                                                        <option value="">Select</option>
                                                    </select>
                                                    <?= error('estate_code_id') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.box-body -->
                                    <div class="box-footer">
                                        <a href="javascript:history.go(-1)" type="button" class="btn btn-warning me-1"
                                            :disabled="disableButton" :class="{ 'opacity50': disableButton }"
                                            class="btn btn-primary float-end" style="margin-right: 8px;">
                                            Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary">Generate Batch</button>
                                    </div>
                                </form>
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

    <!-- /.modal -->

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="../../resources/js/choices.min.js"></script>
    <script src="../../resources/js/components/genbatchbills.js"></script>

</body>

</html>
