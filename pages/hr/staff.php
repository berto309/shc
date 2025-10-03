<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/hr/staff/showStaff.php'; // get staff data
$title = 'Staff Information - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="">Staff Management</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./../hr/all-staffs.php">All Staffs</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./../hr/create-leave.php">Staff Information</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Staff Information</b>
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
                                    <h3 class="widget-user-username text-white"><?= $staff['first_name'] . ' ' . $staff['other_names'] . ' ' . $staff['last_name'] ?></h3>
                                </div>
                                <div class="widget-user-image">
                                    <img class="rounded-circle" src="../../resources/images/user3-128x128.jpg"
                                        alt="User Avatar">
                                </div>
                                <div class="box-footer">
                                    <div class="row">

                                        <!-- /.col -->

                                        <!-- /.col -->
                                        <div class="col-sm-4" style="margin: 0 auto;">
                                            <div class="description-block">
                                                <h5 class="description-header"></h5>
                                                <span class="description-text"><?= convertRole($staff['userrole']) ?></span>
                                            </div>
                                            <!-- /.description-block -->
                                        </div>

                                        <!-- /.col -->
                                    </div>
                                    <!-- /.row -->
                                </div>
                            </div>
                            <div class="box">
                                <div class="box-body box-profile">
                                    <div class="row">
                                        <div class="col-12">
                                            <div>
                                                <p>
                                                    <b>Leave Usage In <?= date('Y') ?></b>
                                                </p>
                                                <p style="color: red;">
                                                    <b>Used</b><span class="text-gray ps-10">0</span>
                                                </p>
                                                <p style="color: green;">
                                                    <b>Available</b><span class="text-gray ps-10">0</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.box-body -->
                            </div>
                        </div>

                        <div class="col-12 col-lg-8 col-xl-8">

                            <div class="nav-tabs-custom">
                                <ul class="nav nav-tabs">
                                    <li><a class="active" href="#info" data-bs-toggle="tab">Staff Data</a></li>
                                    <li><a href="#leaves" data-bs-toggle="tab">Leave Requests</a></li>
                                    <li><a href="#estates" data-bs-toggle="tab">Salaries</a></li>
                                    <li><a href="#settings" data-bs-toggle="tab">Update Staff</a></li>
                                </ul>

                                <div class="tab-content">

                                    <div class="tab-pane active" id="info">
                                        <div class="media bb-1">
                                            <img class="avatar avatar-lg"
                                                src="../../resources/images/shc.png-removebg-preview.png"
                                                alt="...">
                                            <div class="media-body">
                                                <p class="text-xl">
                                                    <strong><?= $staff['first_name'] . ' ' . $staff['other_names'] . ' ' . $staff['last_name'] ?></strong>
                                                </p>
                                                <p><small><?= $staff['staff_no'] ?></small></p>
                                                <p><small class="text-infor"><?= convertRole($staff['userrole']) ?></small></p>
                                            </div>
                                        </div>

                                        <div class="mt-4">

                                            <div>
                                                <h5 class="box-title  text-dark mb-0">Personal Information</h5>
                                                <hr class="my-6">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Phone</strong></p>
                                                            <p class="text-fade"><?= $staff['phone'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>E-mail</strong></p>
                                                            <p class="text-fade"><?= $staff['email'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Date of Birth</strong></p>
                                                            <p class="text-fade"><?= (new Date($staff['birth_date']))->format('d-F-Y') ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Appointment Date</strong></p>
                                                            <p class="text-fade"><?= (new Date($staff['appoint_date']))->format('d-F-Y') ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="mt-4">

                                            <div>
                                                <h5 class="box-title  text-dark mb-0">Employment Information</h5>
                                                <hr class="my-6">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Staff Number</strong></p>
                                                            <p class="text-fade"><?= $staff['staff_no'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Department</strong></p>
                                                            <p class="text-fade"><?= $staff['department'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Position</strong></p>
                                                            <p class="text-fade"><?= $staff['position'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Highest Education Level</strong></p>
                                                            <p class="text-fade"><?= $staff['edu_level'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Employee Type</strong></p>
                                                            <p class="text-fade"><?= $staff['employee_type'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                        <div class="media-body fw-500">
                                                            <p><strong>Employment Type</strong></p>
                                                            <p class="text-fade"><?= $staff['employment_type'] ?></p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-pane" id="leaves">
                                        <div class="box no-shadow">
                                            <a href="../estates/edit-property-owner.php?id=<?= $owner['id'] ?>"
                                                class="btn btn-primary btn-md col-3" style="margin-left: auto;">Create a Request</a>
                                        </div>

                                        <div class="box no-shadow">
                                            <!-- Post -->
                                            <!-- /.box-header -->
                                            <div class="box-body">
                                                <div class="table-responsive">
                                                    <table id="example1" class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Actions</th>
                                                                <th>Type</th>
                                                                <th>Creation date</th>
                                                                <th>Status</th>
                                                                <th>Period</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($leaves as $leave):?>
                                                            <tr>
                                                                <td>
                                                                    <button
                                                                    class="btn btn-primary-light btn-sm">
                                                                    View 
                                                                    </button>
                                                                </td>
                                                                <td><?= $leave['leave_type'] ?></td>
                                                                <td><?= $leave['created_at'] ?></td>
                                                                <td>
                                                                    <?php if($leave['status'] === APPROVED): ?>
                                                                    <span class="badge badge-success"><?= $leave['status'] ?></span>
                                                                    <?php elseif($leave['status'] === PENDING): ?>
                                                                        <span class="badge badge-info"><?= $leave['status'] ?></span>
                                                                    <?php else: ?>
                                                                        <span class="badge badge-danger"><?= $leave['status'] ?></span>
                                                                    <?php endif ?>
                                                                </td>
                                                                <td><?= $leave['commence_dat'] ?> - <?= $leave['resume_date'] ?></td>
                                                            </tr>
                                                            <?php endforeach;?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="tab-pane" id="estates">
                                        <div class="box no-shadow">
                                            <a href="../estates/edit-property-owner.php?id=<?= $owner['id'] ?>"
                                                class="btn btn-primary btn-md col-3" style="margin-left: auto;">Click
                                                To
                                                Update</a>
                                        </div>

                                        <div class="box no-shadow">
                                            <!-- Post -->
                                            <!-- /.box-header -->
                                            <div class="box-body">
                                              salaries here
                                            </div>

                                        </div>

                                    </div>

                                    <div class="tab-pane" id="settings">

                                        <div class="box no-shadow">
                                            <a href="../estates/edit-property-owner.php?id=<?= $owner['id'] ?>"
                                                class="btn btn-primary btn-md col-3">Click To Update</a>
                                        </div>
                                    </div>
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
    <script src="../../resources/assets/js/pages/echart-pie-doghnut.js"></script>

</body>

</html>
