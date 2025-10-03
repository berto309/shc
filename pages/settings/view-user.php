<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/users/showUser.php'; // get user account
$title = 'User Account Information - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./../settings/view-users.php">View Users</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">User Account</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>User Account</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4 col-xl-4">
                            <div class="box box-widget widget-user">
                                <!-- Add the bg color to the header using any of the bg-* classes -->
                                <div class="widget-user-header bg-img bbsr-0 bber-0"
                                    style="background: url('../../resources/images/gallery/full/10.jpg') center center;"
                                    data-overlay="5">
                                    <h3 class="widget-user-username text-white">
                                        <?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?>
                                    </h3>
                                </div>
                                <div class="widget-user-image">
                                    <img class="rounded-circle" src="../../resources/images/user3-128x128.jpg"
                                        alt="User Avatar">
                                </div>
                                <div class="box-footer">
                                    <div class="row">

                                        <!-- /.col -->

                                        <!-- /.col -->
                                        <div class="" style="margin: 0 auto;">
                                            <div class="description-block">
                                                <h5 class="description-header text-uppercase"><?= $userRole['name'] ?>
                                                </h5>
                                            </div>
                                            <div class="description-block">
                                                <h5
                                                    class="description-header <?= $user['status'] === ACTIVE ? 'text-success' : 'text-danger' ?> text-uppercase">
                                                    <?= $user['status'] ?>
                                                </h5>
                                            </div>
                                            <!-- /.description-block -->
                                        </div>

                                        <!-- /.col -->
                                    </div>
                                    <!-- /.row -->
                                </div>
                            </div>

                        </div>

                        <div class="col-12 col-lg-8 col-xl-8">

                            <div class="nav-tabs-custom">
                                <ul class="nav nav-tabs">
                                    <li><a class="active" href="#info" data-bs-toggle="tab">User Data</a></li>
                                    <li><a href="#audit" data-bs-toggle="tab">Audit Trails</a></li>
                                    <li><a href="#main" data-bs-toggle="tab"><?= $userRole['name'] ?> Access
                                            Rights</a></li>
                                    <li><a href="#access" data-bs-toggle="tab">Extra Access Rights</a></li>
                                    <?php if(can(EDIT_USER_ACCOUNT)): ?>
                                    <li><a href="#settings" data-bs-toggle="tab">Update User</a></li>
                                    <?php endif ?>
                                </ul>

                                <div class="tab-content">

                                    <div class="tab-pane active" id="info">
                                        <div class="media bb-1">
                                            <img class="avatar avatar-lg"
                                                src="../../resources/images/shc.png-removebg-preview.png"
                                                alt="...">
                                            <div class="media-body">
                                                <p class="text-xl">
                                                    <strong><?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?></strong>
                                                </p>
                                                <p>
                                                <h6 class="text-muted"><?= $user['username'] ?></h6>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-4">

                                            <div>
                                                <h5 class="box-title  text-dark mb-0">User Account Data</h5>
                                                <hr class="my-6">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="media-body fw-500">
                                                                <p><strong>Full Name</strong></p>
                                                                <p class="text-fade">
                                                                    <?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="media-body fw-500">
                                                                <p><strong>Username</strong></p>
                                                                <p class="text-fade"><?= $user['username'] ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="media-body fw-500">
                                                                <p><strong>Phone</strong></p>
                                                                <p class="text-fade"><?= $user['phone'] ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="media-body fw-500">
                                                                <p><strong>E-mail</strong></p>
                                                                <p class="text-fade"><?= $user['email'] ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="media-body fw-500">
                                                                <p><strong>User Type</strong></p>
                                                                <p class="text-fade">
                                                                    <?= $user['userrole'] === STAFF ? 'Staff' : 'Non-Staff' ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="media-body fw-500">
                                                                <p><strong>Department</strong></p>
                                                                <p class="text-fade">
                                                                    <?= $userDepartment['name'] ?? '' ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="media-body fw-500">
                                                                <p><strong>Date Created</strong></p>
                                                                <p class="text-fade">
                                                                    <?= convertDateGMT($user['created_at']) ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>


                                    </div>
                                    <div class="tab-pane" id="audit">


                                        <div class="table-responsive">
                                            <table id="useraudits" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Date Created</th>
                                                        <th>ip_address</th>
                                                        <th>User(Role)</th>
                                                        <th>Module</th>
                                                        <th>Status</th>
                                                        <th>Activity(Type)</th>
                                                        <th>Channel</th>
                                                        <th>Description</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($audits as $audit):?>
                                                    <tr>
                                                        <td style="white-space: nowrap;">
                                                            <?= convertDateGMT($audit['created_at']) ?></td>
                                                        <td style="white-space: nowrap;"><?= $audit['ip_address'] ?>
                                                        </td>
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
                                                        <td style="white-space: nowrap;"><?= $audit['description'] ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach;?>
                                                </tbody>
                                            </table>



                                        </div>

                                    </div>
                                    <div class="tab-pane" id="main">


                                        <div class="box no-shadow">
                                            <!-- Post -->
                                            <!-- /.box-header -->
                                            <div class="box-body">
                                                <?php if($userRole['name'] === SYSTEM_ADMIN) : ?>
                                                <p> User role is <strong
                                                        class="text-uppercase"><?= $userRole['name'] ?></strong> and
                                                    has access to every where in the system.</p>

                                                <?php else: ?>
                                            
                                                <div class="table-responsive">
                                                    <table id="mainperm" class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Access To</th>
                                                                <th>Module</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($roleAccessRights as $perm):?>
                                                            <tr>
                                                                <td><?= $perm['name'] ?></td>
                                                                <td><?= $perm['grouped_under'] ?></td>
                                                            </tr>
                                                            <?php endforeach;?>
                                                        </tbody>

                                                    </table>
                                                </div>
                                                <?php endif ?>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane" id="access">


                                        <div class="box no-shadow">
                                            <!-- Post -->
                                            <!-- /.box-header -->
                                            <div class="box-body">
                                                <?php if($userRole['name'] === SYSTEM_ADMIN) : ?>
                                                <p> User role is <strong
                                                        class="text-uppercase"><?= $userRole['name'] ?></strong> and
                                                    has access to every where in the system.</p>

                                                <?php else: ?>
                                                <div class="table-responsive">
                                                    <table id="extraperm" class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Access To</th>
                                                                <th>Module</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($userPermissions as $perm):?>
                                                            <tr>
                                                                <td><?= $perm['name'] ?></td>
                                                                <td><?= $perm['grouped_under'] ?></td>
                                                            </tr>
                                                            <?php endforeach;?>
                                                        </tbody>

                                                    </table>
                                                </div>
                                                <?php endif ?>
                                            </div>
                                        </div>

                                    </div>

                                    <?php if(can(EDIT_USER_ACCOUNT)): ?>
                                    <div class="tab-pane" id="settings">

                                        <div class="box no-shadow">
                                            <div class="d-flex me-2">
                                                <?php if($userRole['name'] !== SYSTEM_ADMIN): ?>

                                                <?php if($user['status'] === ACTIVE): ?>
                                                <button style="margin-right: 4px;" data-bs-toggle="modal"
                                                    data-id=<?= $user['id'] ?>
                                                    data-name="<?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?>"
                                                    onclick="disableAccount('<?= $user['id'] ?>')"
                                                    id="edit<?= $user['id'] ?>" data-bs-target=".disableacc"
                                                    title="View" class="btn btn-danger btn-md col-3 ml-1">Disable
                                                    account</button>
                                                <?php else: ?>
                                                <button style="margin-right: 4px;" data-bs-toggle="modal"
                                                    data-id=<?= $user['id'] ?>
                                                    data-name="<?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?>"
                                                    onclick="enableAccount('<?= $user['id'] ?>')"
                                                    id="edit<?= $user['id'] ?>" data-bs-target=".enableacc"
                                                    title="View" class="btn btn-success btn-md col-3 ml-1">Enable
                                                    account</button>
                                                <?php endif ?>
                                                <?php endif ?>
                                                <a href="../settings/edit-user.php?id=<?= $user['id'] ?>"
                                                    class="btn btn-primary btn-md col-3 ml-1">Click To Update</a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif ?>
                                    <!-- /.tab-pane -->
                                </div>
                                <!-- /.tab-content -->
                            </div>
                            <!-- /.nav-tabs-custom -->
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



    <!-- Enable account -->
    <div class="modal fade enableacc" tabindex="-1" id="editloc" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-md">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="{ disableButton: false }">
                    <form class="form" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                        method="post" id="ensavepass" action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-lock me-15"></i> <b>Enable User Account</b>
                            </h4>
                            <p class="text-dark mt-2">Enable <span id="enpass_name"></span> account?</p>

                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right" style="width: 100%;">
                            <button type="button" class="btn btn-warning-light float-end" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </button>
                            <button type="submit" class="btn btn-primary float-end" style="margin-right: 8px;"
                                :class="{ 'opacity-50': disableButton }" :disabled="disableButton">Yes, Enable
                                Account</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- Disable account -->
    <div class="modal fade disableacc" tabindex="-1" id="editloc" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-md">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="{ disableButton: false }">
                    <form class="form" method="post"
                        @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }" id="dissavepass"
                        action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-lock me-15"></i> <b>Disable User Account</b>
                            </h4>
                            <p class="text-dark mt-2">Disable <span id="dispass_name"></span> account?</p>

                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right" style="width: 100%;">
                            <button type="button" class="btn btn-warning-light float-end" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </button>
                            <button type="submit" class="btn btn-primary float-end" style="margin-right: 8px;"
                                :disabled="disableButton" :class="{ 'opacity-50': disableButton }">Yes, Disable
                                Account</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>



    <script>
        $(document).ready(function() {
            $('#useraudits').DataTable({
                ordering: false
            });

            $('#extraperm').DataTable({
                ordering: false
            });
            $('#mainperm').DataTable({
                ordering: false
            });

        });

        function enableAccount(id) {
            let element = '#edit' + id
            let item = document.querySelector(element);

            document.querySelector('#enpass_name').innerHTML = item.dataset.name;
            document.querySelector('#ensavepass').setAttribute('action',
                '../../includes/sys-admin/users/enableUserAccount.php?id=' + item.dataset.id);
        }

        function disableAccount(id) {
            let element = '#edit' + id
            let item = document.querySelector(element);

            document.querySelector('#dispass_name').innerHTML = item.dataset.name;
            document.querySelector('#dissavepass').setAttribute('action',
                '../../includes/sys-admin/users/disableUserAccount.php?id=' + item.dataset.id);
        }
    </script>

</body>

</html>
