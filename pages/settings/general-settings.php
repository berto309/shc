<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/sys-admin/settings/general-settings/listGeneralSettings.php'; // list general settings
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'General Settings - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link">General Settings</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>General Settings</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12 responsive-box">
                            <div class="box" x-data="settings">
                                <form class="form"
                                    @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                    action="./../../includes/sys-admin/settings/general-settings/updateGeneralSettings.php"
                                    method="post" enctype="multipart/form-data">
                                    <?php foreach($groupedSettings as $gr => $settings): ?>
                                    <div class="box-body">
                                        <h4 class="box-title text-info mb-0"><?= $gr ?>
                                        </h4>
                                        <hr />
                                        <?php foreach($settings  as $index => $s): ?>

                                        <div
                                            class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center">
                                            <div class="form-group">
                                                <i class="ti-move mr-1" style="margin-right: 4px;"></i> <label
                                                    for="setting<?= $index ?>"
                                                    class="form-label"><?= $s['description'] ?> </label>
                                                    <?php if($s['setting_key'] === 'bill_doc_sign'): ?>
                                                     <p class="text-muted">Accepted file types:
                                                                .PNG,.JPEG,.JPG</p>
                                                    <p class="text-muted">Recommended: 107 x 77 pixels</p>
                                                    <?php endif ?>
                                            </div>
                                            <div class="form-group">
                                                <?php if($s['input_type'] === NUMBER_INPUT): ?>
                                                <input type="number" name="settings[<?= $s['setting_key'] ?>]"
                                                    id="setting<?= $index ?>"
                                                    value="<?= old('setting_key', $s['setting_value']) ?>"
                                                    autocomplete="off" class="form-control" required />
                                                <?php elseif($s['input_type'] === IMAGE_INPUT):?>
                                                <?php if(!is_null($s['setting_value'])): ?>
                                                     <a target="_blank" href="<?= '../../media/' . SIGNATURE_IMAGES . '/' . $s['setting_value'] ?>">
                                                         <img class="image-to-view h-96 w-96 mb-4 mx-auto" style="width: 107px; height: 77px;"
                                                        src="<?= '../../media/' . SIGNATURE_IMAGES . '/' . $s['setting_value'] ?>" alt="<?= $s['description'] ?>" title="<?= $s['description'] ?>" />
                                                     </a>
                                                <?php endif ?>
                                                <input type="file" name="file_uploads[<?= $s['setting_key'] ?>]"
                                                    id="setting<?= $index ?>"
                                                    value="<?= old('setting_key', $s['setting_value']) ?>"
                                                    accept=".png,.jpeg,.jpg"  class="form-control" />
                                                <?php elseif($s['input_type'] === 
                                                SELECT_INPUT): ?>
                                                <select class="form-select required"
                                                    name="settings[<?= $s['setting_key'] ?>]" required>
                                                    <option value="">Select</option>
                                                    <?php foreach(explode(',', $s['options']) ?? [] as $option): ?>
                                                    <option value="<?= $option ?>"
                                                        <?= old('setting_key', $s['setting_value']) === $option ? 'selected' : '' ?>>
                                                        <?= $option ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?php endif ?>
                                            </div>
                                        </div>
                                        <?php endforeach ?>
                                    </div>
                                    <?php endforeach ?>
                                    <!-- /.box-body -->
                                    <div class="box-footer" style="display: block !important;">
                                        <div class="d-flex justify-content-end">
                                            <a href="javascript:history.go(-1)" type="button"
                                                class="btn btn-warning me-1">
                                                Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary"
                                                :class="{ 'opacity50': disableButton }" :disabled="disableButton">
                                                Save
                                            </button>
                                        </div>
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
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="../../resources/js/int-tel-input.min.js"></script>


    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('settings', () => ({
                disableButton: false,
            }))
        })
    </script>
</body>

</html>
