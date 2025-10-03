<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // Includes Date
require_once '../../includes/sys-admin/estate/property-classes/getPropertyClasses.php'; // get all estates
$title = 'Property Classes - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link">User Account</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="" target="_blank">View Users</a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Property Classes</b>
                                    </span>
                                </h4>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <!-- <h4 class="box-title">Visa Applications</h4> -->
                                    <butto data-bs-toggle="modal" id="locbtn" data-bs-target=".newestate"
                                        type="button" class="btn btn-primary btn-md btn-bold col-2 float-end">
                                        Create Prop Class
                                    </butto>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table id="pclasses" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Property class</th>
                                                    <th>Rate (GHS)</th>
                                                    <th>Date Created</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                <?php foreach ($propertyClasses as $pclass):?>
                                                <tr>
                                                    <td><?= $pclass['name'] ?></td>
                                                    <td><?= roundOff($pclass['rate']) ?></td>
                                                    <td><?= (new Date($pclass['created_at']))->format('d-M-Y') ?></td>
                                                    <td>
                                                        <button class="btn btn-warning-light btn-sm"
                                                            id="edit<?= $pclass['id'] ?>" data-bs-toggle="modal"
                                                            data-name="<?= $pclass['name'] ?>"
                                                            data-rate="<?= $pclass['rate'] ?>"
                                                            data-id=<?= $pclass['id'] ?>
                                                            onclick="savePropClass('<?= $pclass['id'] ?>')"
                                                            data-bs-target=".editestate" title="View"><i
                                                                class="fa fa-pencil"></i></button>
                                                        <button title="Delete" role="button"
                                                            onclick="delPropClass('<?= $pclass['id'] ?>')"
                                                            id="del<?= $pclass['id'] ?>"
                                                            data-name="<?= $pclass['name'] ?>"
                                                            class="btn btn-danger-light btn-sm"
                                                            data-id="<?= $pclass['id'] ?>" data-bs-toggle="modal"
                                                            data-bs-target=".delestate">
                                                            <i class="fa fa-trash-o"></i>
                                                        </button>
                                                        </a>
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

    <!-- Create location -->
    <div class="modal fade newestate" tabindex="-1" id="newloc" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-md">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="{ disableButton: false }">
                    <form class="form" method="post" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                        action="./../../includes/sys-admin/estate/property-classes/createPropertyClass.php">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-location me-15"></i> <b>Create Property Class </b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Property Class <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="name" name="name" maxlength="255"
                                            value="<?= oldCreate('name') ?>" required autofocus autocomplete="off"
                                            class="form-control" placeholder="Enter property class name">
                                        <?= createModalError('name') ?>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="rate" class="form-label">Rate (GHS) <span
                                                class="text-danger">*</span></label>
                                        <input type="number" id="rate" name="rate"
                                            value="<?= oldCreate('rate') ?>" required autocomplete="off"
                                            class="form-control" placeholder="Enter rate">
                                        <?= createModalError('rate') ?>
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
                            <button type="submit" :class="{'opacity50' : disableButton }" :disabled="disableButton" class="btn btn-primary float-end"
                                style="margin-right: 8px;">Submit</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- /.modal -->
    <div class="modal fade editestate" tabindex="-1" id="editloc" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-md">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="{disableButton: false}">
                    <form class="form" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }" method="post" id="updateprop" action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-location me-15"></i> <b> Property Class </b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Property Class <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="editname" name="name" maxlength="255"
                                            value="<?= oldUpdate('name') ?>" required autofocus autocomplete="off"
                                            class="form-control" placeholder="Enter property class name">
                                        <?= editModalError('name') ?>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="rate" class="form-label">Rate (GHS) <span
                                                class="text-danger">*</span></label>
                                        <input type="number" id="editrate" name="rate"
                                            value="<?= oldUpdate('rate') ?>" required autocomplete="off"
                                            class="form-control" placeholder="Enter rate">
                                        <?= editModalError('rate') ?>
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
                            <button type="submit" :class="{'opacity50' : disableButton }" :disabled="disableButton" class="btn btn-primary float-end"
                                style="margin-right: 8px;">Save</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade delestate" id="del" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="{disableButton: false }">
                    <form class="form" method="post" id="delestform" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }" action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-trash-o me-15"></i> <b>Delete <span id="del_est_name"></span></b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <p>This action can't be reverted.</p>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right">
                            <a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </a>
                            <button type="submit" :class="{'opacity50' : disableButton }" :disabled="disableButton" class="btn btn-danger">Yes, Delete </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- Page Content overlay -->

    <!-- Vendor JS -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>


    <script>
        function savePropClass(id) {
            let element = '#edit' + id
            let item = document.querySelector(element);
           
            let editName = document.querySelector('#editname')
            let editRate = document.querySelector('#editrate')

            editName.value = item.dataset.name
            editRate.value = item.dataset.rate


           
            document.querySelector('#updateprop').setAttribute('action',
                '../../includes/sys-admin/estate/property-classes/updatePropertyClass.php?id=' + item.dataset.id);
        }


        function delPropClass(id) {
            let element = '#del' + id
            let item = document.querySelector(element);
            document.querySelector('#del_est_name').innerHTML = item.dataset.name;

            document.querySelector('#delestform').setAttribute('action',
                '../../includes/sys-admin/estate/property-classes/deletePropertyClass.php?id=' + item.dataset.id);
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#pclasses').DataTable({
                "order": [
                    [2, "desc"]
                ]
            });
        });
    </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const createError = document.querySelectorAll('#create-error')
                const updateError = document.querySelectorAll('#edit-error')
            
                if (createError.length > 0) {

                    window.onload = () => {
                        $('#newloc').modal('show');
                    }
                }

                if (updateError.length > 0) {

                
                    window.onload = () => {
                        $('#editloc').modal('show');
                    }
                }

            })
        </script>


   


</body>

</html>
