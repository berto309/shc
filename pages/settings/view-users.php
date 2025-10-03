<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/users/getUserAccounts.php'; // get all users
$title = 'User Accounts - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="javascript:void(0)">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">User Accounts</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">View Users</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>User Accounts</b>
                                    </span>
                                    </h6>
                            </div>

                        </div>
                        <div class="col-xl-6 col-12">

                            <div class="box box-body">
                                <h6>
                                    <span class="text-uppercase">Active Users</span>
                                    <span class="float-end"><a class="btn btn-xs btn-primary-light"
                                            href="./active-users.php">View</a></span>
                                </h6>
                                <br>
                                <p class="fs-26"><?= $userAccountStats['active_users'] ?></p>


                                <div class="fs-12"><i class="ion-arrow-graph-down-right text-success me-1"></i>Active
                                    users available</div>
                            </div>
                        </div>

                        <div class="col-xl-6 col-12">
                            <div class="box box-body">
                                <h6>
                                    <span class="text-uppercase">Inactive Users</span>
                                    <span class="float-end"><a class="btn btn-xs btn-primary-light"
                                            href="./inactive-users.php">View</a></span>
                                </h6>
                                <br>
                                <p class="fs-26"><?= $userAccountStats['inactive_users'] ?></p>


                                <div class="fs-12"><i class="ion-arrow-graph-down-right text-success me-1"></i>
                                    Inactive users available</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">

                                <div class="box-header with-border">
                                    <h4 class="box-title">All Users</h4>
                                    <a class="btn btn-primary btn-md btn-bold col-2 float-end" href="./create-user.php">
                                        Create Account
                                    </a>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table id="users" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th> Name</th>
                                                    <th>Username</th>
                                                    <th>Role</th>
                                                    <th>User Type</th>
                                                    <th>Status</th>
                                                    <th>Date Created</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($users as $index => $user): ?>
                                                <tr>
                                                    <td><?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?>
                                                    </td>
                                                    <td><?= $user['username'] ?></td>
                                                    <td><?= $roles[$index]['name'] ?></td>
                                                    <td>
                                                        <span
                                                            class="badge <?php if ($user['userrole'] === STAFF) {
                                                                // code...
                                                                echo 'badge-info';
                                                            } else {
                                                                echo 'badge-secondary';
                                                            }
                                                            ?>"><?= $user['userrole'] === STAFF ? 'Staff' : 'Non-Staff' ?></span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge <?php if ($user['status'] === ACTIVE) {
                                                                // code...
                                                                echo 'badge-success';
                                                            } else {
                                                                echo 'badge-danger';
                                                            }
                                                            ?>"><?= $user['status'] ?></span>
                                                    </td>
                                                    <td><?= convertDateGMT($user['created_at']) ?></td>
                                                    <td>
                                                        <?php if(can(EDIT_USER_ACCOUNT)): ?>
                                                        <a href="./../settings/view-user.php?id=<?= $user['id'] ?>"
                                                            class="btn btn-primary btn-sm">View Profile</a>
                                                        <?php endif ?>
                                                        <?php if(can(RESET_PASSWORD)): ?>
                                                        <button data-bs-toggle="modal" data-id=<?= $user['id'] ?>
                                                            data-name="<?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?>"
                                                            onclick="changePassword('<?= $user['id'] ?>')"
                                                            id="edit<?= $user['id'] ?>" data-bs-target=".editestate"
                                                            title="View" class="btn btn-danger btn-sm">Reset
                                                            password</button>
                                                        <?php endif ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            <!-- /.box -->
                        </div>
                    </div>
                </section>
                <!-- /.content -->
            </div>
        </div>

        <!-- Reset password -->
        <div class="modal fade editestate" tabindex="-1" id="editloc" role="dialog"
            aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-md">
                <div class="modal-content" style="border-radius: 10px;">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                        <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                    </div>
                    <div class="modal-body" x-data="password">
                        <form class="form" method="post" id="savepass" action="">
                            <div class="box-body">
                                <h4 class="box-title text-dark text-uppercase mb-0">
                                    <i class="fa fa-lock me-15"></i> <b>Reset Password</b>
                                </h4>
                                <p class="text-dark mt-2">Change <span id="pass_name"></span> password?</p>
                                <hr class="my-15">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="password" class="form-label">New Password <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group mb-3">
                                                <input :type="hideNewPassword ? 'password' : 'text'" id="1password"
                                                    name="password" value="<?= old('password') ?>" required
                                                    x-model="password" class="form-control"
                                                    placeholder="Enter new password" />
                                                <span x-show="hideNewPassword" class="input-group-text"
                                                    style="cursor: pointer;"
                                                    @click="hideNewPassword = !hideNewPassword"><i
                                                        class="ti-lock"></i></span>
                                                <span x-show="!hideNewPassword" class="input-group-text"
                                                    style="cursor: pointer;"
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
                                                    id="1password_confirmation" name="password_confirmation"
                                                    value="<?= old('password_confirmation') ?>"
                                                    x-model="confirm_password" required class="form-control"
                                                    placeholder="Confirm password" />
                                                <span x-show="hideConfirmPassword" class="input-group-text"
                                                    title="Hide password" style="cursor: pointer;"
                                                    @click="hideConfirmPassword = !hideConfirmPassword"><i
                                                        class="ti-lock"></i></span>
                                                <span x-show="!hideConfirmPassword" class="input-group-text"
                                                    title="Show password" style="cursor: pointer;"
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
                                <button type="button" class="btn btn-warning-light float-end"
                                    data-bs-dismiss="modal" aria-label="Close">
                                    Close
                                </button>
                                <button type="button" class="btn btn-info me-2" @click="generatePassword">
                                    Generate Password
                                </button>
                                <button type="submit" class="btn btn-primary float-end" style="margin-right: 8px;"
                                    :class="{ 'opacity-50': hasError }" :disabled="hasError">Save</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <!-- /.modal-dialog -->
        </div>

        <!-- Update role -->
        <div class="modal fade edituserrole" tabindex="-1" id="edituserrole" role="dialog"
            aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-md">
                <div class="modal-content" style="border-radius: 10px;">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                        <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                    </div>
                    <div class="modal-body" x-data="password">
                        <form class="form" method="post" id="roleform" action="">
                            <div class="box-body">
                                <h4 class="box-title text-dark text-uppercase mb-0">
                                    <i class="fa fa-user me-15"></i> <b>Update Role</b>
                                </h4>
                                <p class="text-dark mt-2">Change <span id="role_user"></span> role?</p>
                                <hr class="my-15">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="editroleselect" class="form-label">Role<span
                                                    class="text-danger">*</span></label>
                                            <select id="editroleselect" name="role_id" class="select-picker form-control" required>
                                                <option value="">Select</option>
                                                <?php foreach($allRoles as $role): ?>
                                                    <option value="<?= $role['id'] ?>" <?= $role['id'] == old('role_id') ? 'selected' : ''?>><?= $role['name'] ?></option>
                                                <?php endforeach ?>
                                            </select>
                                            <?= error('role_id') ?>
                                        </div>
                                    </div>
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer pull-right" style="width: 100%;">
                                <button type="button" class="btn btn-warning-light float-end"
                                    data-bs-dismiss="modal" aria-label="Close">
                                    Close
                                </button>
                               
                                <button type="submit" class="btn btn-primary float-end" style="margin-right: 8px;"
                                >Save</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <!-- /.modal-dialog -->
        </div>

        <!-- /.content-wrapper -->
        <?php include '../../layouts/admin/footer.php'; ?>

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

    >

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
                            <h4 class="box-title text-info mb-0">
                                <i class="ti-file me-15"></i> <b>NEW VISA TYPE</b>
                            </h4>
                            <hr class="my-15">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Visa Type Name</label>
                                        <input type="text" class="form-control" name="visa_type_name"
                                            id="visa_type_name" placeholder="Visa Type Name">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Citizenship (Country)</label>
                                        <select class="form-select" name="country_cit_id" id="country_cit_id">
                                            <option>Interested in</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Destination (Country)</label>
                                        <select class="form-select" name="country_des_id" id="country_des_id">
                                            <option>Ghana</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Cost($)</label>
                                        <input type="number" name="visa_type_cost" id="visa_type_cost"
                                            class="form-control" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Status</label>
                                        <input type="text" class="form-control" value="Active" readonly>
                                    </div>
                                </div>
                            </div>
                            <!-- <h4 class="box-title text-info mb-0 mt-20"><i class="ti-save me-15"></i> Requirements</h4>
        <hr class="my-15"> -->
                            <!-- <div class="form-group">
        <label class="form-label">Visa Type Cost($)</label>
        <input type="text" class="form-control" placeholder="Company Name">
        </div> -->
                            <div class="form-group">
                                <label class="form-label">Visa Type Descriptioin</label>
                                <textarea rows="5" name="visa_type_description" id="visa_type_description" class="form-control"
                                    placeholder="Enter requirement for the visa type...."></textarea>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal"
                                aria-label="Close">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-info-light">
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
    <!-- /.modal -->

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/components/password.js"></script>


    <script>
        $(document).ready(function() {
            $('#users').DataTable({
                "ordering": false
            });
        });

        function changePassword(id) {
            let element = '#edit' + id
            let item = document.querySelector(element);

            document.querySelector('#pass_name').innerHTML = item.dataset.name;
            document.querySelector('#savepass').setAttribute('action',
                '../../includes/sys-admin/users/resetPassword.php?id=' + item.dataset.id);
        }

    
    </script>
</body>

</html>
