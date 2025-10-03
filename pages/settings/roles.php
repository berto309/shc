<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Role Access Constants
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/users/roles/listRoles.php'; // list roles
$title = 'Roles - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link">Settings</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Roles</div>
                                </li>
                            </ul>
                        </div>

                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Roles</b>
                                    </span>
                                </h4>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">

                                    <?php if(can(CREATE_USER_ROLE)): ?>
                                    <a href="./create-role.php" type="button"
                                        class="btn btn-primary btn-md btn-bold col-2 float-end">
                                        Create Role
                                    </a>
                                    <?php endif ?>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body" x-data="access"
                                    @roleselected.window="getAccessRights(event.detail)">

                                    <div class="table-responsive">
                                        <table id="userroles" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Role Name</th>
                                                    <th>Label</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($roles as $role):?>
                                                <tr>
                                                    <td><?= $role['name'] ?></td>
                                                    <td><?= $role['slug'] ?></td>
                                                    <td>
                                                        <?php if(can(EDIT_USER_ROLE)): ?>
                                                        <a href="./edit-role.php?label=<?= $role['slug'] ?>"
                                                            title="edit user role" class="btn btn-warning-light btn-sm"
                                                            title="View"><i class="fa fa-pencil"></i></a>
                                                        <?php if($role['name'] !== SYSTEM_ADMIN): ?>
                                                        <button role="button"
                                                            onclick="selectRole('<?= $role['id'] ?>')"
                                                            id="del<?= $role['id'] ?>" data-name="<?= $role['name'] ?>"
                                                            class="btn btn-primary-light btn-sm"
                                                            title="View access rights" data-id="<?= $role['id'] ?>"
                                                            data-bs-toggle="modal" data-bs-target=".accessrights">
                                                            <i class="fa fa-key"></i>
                                                        </button>
                                                        <?php endif ?>
                                                        <?php endif ?>
                                                        <?php if(can(DELETE_USER_ROLE)): ?>
                                                        <?php if($role['name'] !== SYSTEM_ADMIN): ?>
                                                        <button role="button" onclick="delRole('<?= $role['id'] ?>')"
                                                            id="del<?= $role['id'] ?>" data-name="<?= $role['name'] ?>"
                                                            class="btn btn-danger-light btn-sm" title="Delete user role"
                                                            data-id="<?= $role['id'] ?>" data-bs-toggle="modal"
                                                            data-bs-target=".delrole">
                                                            <i class="fa fa-trash-o"></i>
                                                        </button>
                                                        <?php endif ?>
                                                        <?php endif ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach;?>
                                            </tbody>

                                            <!-- Access rights -->
                                            <div class="modal fade accessrights" tabindex="-1" role="dialog"
                                                aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                                style="display: none;">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content" style="border-radius: 10px;">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                            <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></a>
                                                        </div>
                                                        <div class="modal-body">

                                                            <div class="box-body">
                                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                                    <i class="fa fa-key me-15"></i> <b> <span
                                                                            id="access_name"></span> Access rights</b>
                                                                </h4>
                                                                <hr class="my-15">

                                                                <div class="row">
                                                                    <p class="text-muted" x-show="loading">Loading...
                                                                    </p>
                                                                    <p class="text-muted"
                                                                        x-show="!loading && accessRights.length == 0">No
                                                                        access rights.</p>
                                                                    <template x-for="acc in accessRights">
                                                                        <div
                                                                            class="col-md-6 d-flex align-items-center py-3">
                                                                            <div class="me-15">
                                                                                <i class="ti-move"></i>
                                                                            </div>
                                                                            <div
                                                                                class="d-flex flex-column flex-grow-1  fw-500">
                                                                                <span class="text-muted"
                                                                                    x-text="acc"></span>
                                                                            </div>
                                                                        </div>
                                                                    </template>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer pull-right">
                                                                <a type="button" class="btn btn-danger-light me-1"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    Close
                                                                </a>

                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- /.modal-dialog -->
                                            </div>
                                        </table>




                                        <!-- Create role modal -->
                                        <div class="modal fade newestate" tabindex="-1" id="newloc"
                                            role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form class="form" method="post"
                                                            action="./../../includes/sys-admin/users/roles/createRole.php">
                                                            <div class="box-body">
                                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                                    <i class="fa fa-vcard me-15"></i> <b>Create Role
                                                                    </b>
                                                                </h4>
                                                                <hr class="my-15">

                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label for="name"
                                                                                class="form-label">Role name
                                                                                <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="name"
                                                                                name="name"
                                                                                value="<?= old('name') ?>" required
                                                                                autofocus autocomplete="off"
                                                                                class="form-control"
                                                                                placeholder="eg. Auditor"
                                                                                placeholder="Enter role name">
                                                                            <?= createModalError('name') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer pull-right" style="width: 100%;">
                                                                <button type="button"
                                                                    class="btn btn-warning-light float-end"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    Close
                                                                </button>
                                                                <button type="submit"
                                                                    class="btn btn-primary float-end"
                                                                    style="margin-right: 8px;">Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div>



                                        <!-- Delete location -->
                                        <div class="modal fade delrole" id="del" tabindex="-1" role="dialog"
                                            aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form class="form" method="post" id="delestform"
                                                            action="">
                                                            <div class="box-body">
                                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                                    <i class="fa fa-trash-o me-15"></i> <b>Delete <span
                                                                            id="del_est_name"></span></b>
                                                                </h4>
                                                                <hr class="my-15">

                                                                <div class="row">
                                                                    <p>This action can't be reverted.</p>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer pull-right">
                                                                <a type="button" class="btn btn-danger-light me-1"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    Close
                                                                </a>
                                                                <input type="submit" class="btn btn-danger"
                                                                    value="Yes, Delete" />
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                            <!-- /.modal-dialog -->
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
    <?php include '../../layouts/admin/scripts-new.php'; ?>





    <script>
        $(document).ready(function() {
            $('#userroles').DataTable({
                "ordering": false
            });
        });

        function delRole(id) {
            let element = '#del' + id
            let item = document.querySelector(element);
            document.querySelector('#del_est_name').innerHTML = item.dataset.name;

            document.querySelector('#delestform').setAttribute('action',
                '../../includes/sys-admin/users/roles/deleteRole.php?id=' + item.dataset.id);
        }

        function selectRole(id) {
            let element = '#del' + id
            let item = document.querySelector(element);
            document.querySelector('#access_name').innerHTML = item.dataset.name;

            let event = new CustomEvent('roleselected', {
                detail: id
            })
            window.dispatchEvent(event);
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('access', () => ({
                loading: false,
                accessRights: [],
                async getAccessRights(id) {
                    this.accessRights = []
                    this.loading = true

                    await fetch(
                            `../../includes/sys-admin/users/roles/getRoleAccessRights.php?id=${id}`, {
                                headers: {
                                    'Content-Type': 'application/json'
                                }
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                this.accessRights = data.data

                            }

                        })
                        .catch(error => {
                            console.log(error)
                            console.error('Error:', error)
                        })
                        .finally(() => this.loading = false);
                }
            }))
        })
    </script>






</body>

</html>
