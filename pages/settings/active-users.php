<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/users/getActiveUsers.php'; // get all All Active Users
$title = 'All Active Users - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="../settings/view-users.php">View Users</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="">All Active Users</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>All Active Users</b>
                                    </span>
                                    </h6>
                            </div>

                        </div>
              

                        <div class="col-12">
                            <div class="box">

                               
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table id="activeusers" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th> Name</th>
                                                    <th>Username</th>
                                                    <th>User Type</th>
                                                    <th>Status</th>
                                                    <th>Date Created</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($users as $user): ?>
                                                <tr>
                                                    <td><?= $user['first_name'] . ' ' . $user['other_names'] . ' ' . $user['last_name'] ?>
                                                    </td>
                                                    <td><?= $user['username'] ?></td>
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
                                                    <td><?= (new Date($user['created_at']))->format('d-F-Y H:i A') ?></td>
                                                    <td>
                                                        <a href="./../settings/view-user.php?id=<?= $user['id'] ?>"
                                                            class="btn btn-primary btn-sm">View Profile</a>
                                                       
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

       
        <!-- /.content-wrapper -->
        <?php include '../../layouts/admin/footer.php'; ?>

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

   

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
            $('#activeusers').DataTable({
                "order": [
                    [4, "desc"]
                ]
            });
        });
     
    </script>
</body>

</html>
