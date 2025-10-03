<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Role Access Constants
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/billings/bill-types/showBillType.php'; // show bill type
$title = 'Edit Bill Rate - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="../dashboards/admin_dashboard.php">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./../settings/billing-types.php">Bill Rates</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Edit Bill Rate</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Edit Bill Rate</b>
                                    </span>
                                    </h6>
                            </div>

                        </div>

                        <div class="col-12">
                            <div class="box">
                                <form @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                    class="form"
                                    action="../../includes/sys-admin/billings/bill-types/updateBillType.php?id=<?= $billType['id'] ?>"
                                    method="post">
                                    <div class="box-body">
                                        <h4 class="box-title text-info mb-0"><i class="ti-file me-15"></i>Bill Rate
                                            Info</h4>
                                        <hr class="my-15">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name" class="form-label">Billing Name<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="name" name="name"
                                                        value="<?= old('name', $billType['name']) ?>" required autofocus
                                                        autocomplete="off" class="form-control"
                                                        placeholder="Enter Bill Type">
                                                    <?= error('name') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="code" class="form-label">Code<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="code" name="code"
                                                        value="<?= old('code', $billType['code']) ?>" required 
                                                        autocomplete="off" class="form-control"
                                                        placeholder="Enter code">
                                                    <?= error('code') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="glcode" class="form-label">GL Code<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="glcode" name="glcode"
                                                        value="<?= old('glcode', $billType['glcode']) ?>" required
                                                         autocomplete="off" class="form-control"
                                                        placeholder="Enter GL Code">
                                                    <?= error('glcode') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="fee" class="form-label">Fee (GHS)<span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" id="fee" name="fee"
                                                        value="<?= old('fee', $billType['fee']) ?>" required
                                                        autocomplete="off" class="form-control" placeholder="Enter fee">
                                                    <?= error('fee') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="frequency" class="form-label">Frequency<span
                                                            class="text-danger">*</span></label>
                                                    <select id="frequency" name="frequency" class="form-select"
                                                        required>
                                                        <option value="">Select</option>
                                                        <option value="<?= RECURRING ?>"
                                                            <?= old('frequency', $billType['frequency']) === RECURRING ? 'selected' : '' ?>>
                                                            <?= RECURRING ?></option>
                                                        <option value="<?= NON_RECURRING ?>"
                                                            <?= old('frequency', $billType['frequency']) === NON_RECURRING ? 'selected' : '' ?>>
                                                            <?= NON_RECURRING ?></option>
                                                    </select>
                                                    <?= error('frequency') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="unit_of_measure" class="form-label">Unit of Measure<span
                                                            class="text-danger">*</span></label>
                                                    <select id="unit_of_measure" name="unit_of_measure" class="form-select"
                                                        required>
                                                        <option value="">Select</option>
                                                        <option value="<?= PER_ANNUM ?>" <?= old('unit_of_measurre', $billType['unit_of_measure']) === PER_ANNUM ? 'selected' : '' ?>><?= PER_ANNUM ?></option>
                                                        <option value="<?= ONETIME_UOM ?>" <?= old('unit_of_measure', $billType['unit_of_measure']) === ONETIME_UOM ? 'selected' : '' ?>><?= ONETIME_UOM ?></option>
                                                    </select>
                                                    <?= error('unit_of_measure') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="default_amount" class="form-label">Default Amount (GHS)<span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" id="default_amount" name="default_amount"
                                                        value="<?= old('default_amount', $billType['default_amount']) ?>" required
                                                        autocomplete="off" class="form-control" placeholder="Enter default amount">
                                                    <?= error('default_amount') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.box-body -->
                                    <div class="box-footer" style="display: flex; justify-content: end;">
                                        <button type="submit" class="btn btn-primary me-1"
                                            :class="{ 'opacity50': disableButton }"
                                            :disabled="disableButton">Save</button>
                                        <a href="javascript:history.go(-1)" type="button" class="btn btn-warning">
                                            Cancel
                                        </a>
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
   
</body>

</html>
