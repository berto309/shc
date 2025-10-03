<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/hr/staff/getDepartments.php'; // get all departments
$title = 'Departments - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="">Staff Management</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="">Departments</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Departments</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                              <?php if(can(CREATE_DEPARTMENT)): ?>
                                <div class="box-header with-border">

                                <button class="btn btn-primary btn-md btn-bold col-2 float-end"
                                    data-bs-toggle="modal" id="locbtn" data-bs-target=".newestate"
                                    type="button">
                                    Create Department
                                </button>
                                </div>

                                <?php endif ?>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th> ID</th>
                                                    <th>Department</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($depts as $dept): ?>
                                                <tr>
                                                    <td>
                                                        <?= $dept['id'] ?>
                                                    </td>
                                                    <td><?= $dept['name'] ?></td>
                                                    <td>
                                                        <a href="" class="btn btn-primary btn-sm">View</a>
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

    <!-- Create plot block -->
    <div class="modal fade newestate" tabindex="-1" id="newloc" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="createdept">
                    <form class="form" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                        method="post" action="./../../includes/sys-admin/hr/staff/createDepartment.php">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-home me-15"></i> <b>Create Department</b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Department name<span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="name" name="name"
                                            value="<?= old('name') ?>" required maxlength="255" autocomplete="off"
                                            class="form-control" placeholder="Enter Department name" />
                                        <?= createModalError('name') ?>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="position" class="form-label">Positions <span
                                                class="text-danger">*</span></label>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Department Position</th>
                                                        <th>Department Head</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template x-for="pos,i in positions" :key="i">
                                                        <tr>
                                                            <td>
                                                                <input type="text" :id="`name${i}`"  :name="`positions[${i}][name]`"
                                                                    x-model="pos.name"
                                                                    required  autocomplete="off"
                                                                    class="form-control"
                                                                    maxlength="255"
                                                                    placeholder="Enter position name" />
                                                            </td>
                                                            <td>
                                                                <select class="form-select" :id="`head{$i}`"
                                                                :name="`positions[${i}][is_head]`" x-model="pos.is_head"
                                                                    required>
                                                                    <option value="">Select</option>
                                                                    <option value="1">Yes</option>
                                                                    <option value="0">No</option>
                                                                </select>
                                                            </td>
                                                            <td>

                                                                <button type="button" @click="removePosition(i)"
                                                                    title="Delete" role="button"
                                                                    class="btn btn-danger-light btn-sm"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target=".delestate">
                                                                    <i class="fa fa-trash-o"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right" style="width: 100%;">
                            <button type="button" class="btn btn-warning-light float-end" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </button>
                            <button type="button" @click="addPosition" class="btn btn-primary"
                                style="margin-right: 8px;">Add position</button>
                            <button type="submit" class="btn btn-primary float-end"
                                style="margin-right: 8px;">Submit</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Page Content overlay -->
    <script src="../../resources/js/components/createdept.js"></script>
    <?php include '../../layouts/admin/scripts-new.php'; ?>

</body>

</html>
