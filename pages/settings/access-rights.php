<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/users/access-rights/listAccessRights.php'; // list access rights
$title = 'Access Rights - SHC Office Automation System'; // title in <head></head> tag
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
                                    <div class="nav-link">Access Rights</div>
                                </li>
                            </ul>
                        </div>

                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Access Rights</b>
                                    </span>
                                </h4>
                            </div>

                        </div>

                        <div class="col-12">
                            <?php if(can(CREATE_ACCESS_RIGHT)): ?>
                            <div class="box">
                                <div class="box-header with-border">

                                    <button data-bs-toggle="modal" id="locbtn" data-bs-target=".newestate"
                                        type="button" class="btn btn-primary btn-md btn-bold col-2 float-end">
                                        Create
                                    </button>
                                </div>

                            </div>
                            <?php endif ?>

                            <div class="box">
                                <div class="box-body">

                                    <div id="navpills-2" class="tab-pane">
                                        <!-- Categroy 2 -->
                                        <div class="tab-pane animation-fade" id="category-2" role="tabpanel">
                                            <div class="panel-group panel-group-simple panel-group-continuous"
                                                id="accordion" aria-multiselectable="true" role="tablist">
                                                <!-- Question 6 -->
                                                <?php foreach($groupedRights as $gr => $permissions): ?>

                                                <div class="panel">
                                                    <div class="panel-heading"
                                                        id="question-<?=  substr(implode('', explode(' ', $gr)), 0, 3) ?>"
                                                        role="tab">
                                                        <a class="panel-title text-uppercase fw-bold"
                                                            aria-controls="answer-<?= substr(implode('', explode(' ', $gr)), 0, 3) ?>"
                                                            aria-expanded="false" data-bs-toggle="collapse"
                                                            href="#answer-<?= substr(implode('', explode(' ', $gr)), 0, 3) ?>"
                                                            data-parent="#accordion">
                                                            <h5 class="fw-bold"><?= $gr ?></h5>
                                                        </a>
                                                    </div>
                                                    <div class="panel-collapse collapse"
                                                        id="answer-<?= substr(implode('', explode(' ', $gr)), 0, 3) ?>"
                                                        aria-labelledby="question-<?= substr(implode('', explode(' ', $gr)), 0, 3) ?>"
                                                        role="tabpanel" data-bs-parent="#category-2">
                                                        <div class="panel-body">
                                                            <div class="row col-12">
                                                                <?php foreach($permissions as $p): ?>
                                                                <div class="col-md-6 d-flex align-items-center py-3">
                                                                    <div class="me-15">
                                                                        <i class="ti-move"></i>
                                                                    </div>
                                                                    <div class="d-flex flex-column flex-grow-1  fw-500">
                                                                        <span class="text-mute"><?= $p['name'] ?></span>
                                                                    </div>
                                                                    <div class="dropdown">
                                                                        <a class="px-10 pt-5" href="#"
                                                                            title="Actions" data-bs-toggle="dropdown"><i
                                                                                class="ti-more-alt"></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-end">
                                                                            <?php if(can(EDIT_ACCESS_RIGHT)): ?>
                                                                            <a class="dropdown-item"
                                                                                style="cursor: pointer;"
                                                                                id="edit<?= $p['id'] ?>"
                                                                                data-name="<?= $p['name'] ?>"
                                                                                data-id="<?= $p['id'] ?>"
                                                                                data-group="<?= $p['grouped_under'] ?>"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target=".editaccess"
                                                                                onclick="editAccess('<?= $p['id'] ?>')">Edit</a>
                                                                            <?php endif ?>
                                                                            <?php if(can(DELETE_ACCESS_RIGHT)): ?>
                                                                            <a class="dropdown-item"
                                                                                style="cursor: pointer;"
                                                                                id="del<?= $p['id'] ?>"
                                                                                data-name="<?= $p['name'] ?>"
                                                                                data-id="<?= $p['id'] ?>"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target=".delaccess"
                                                                                onclick="delAccess('<?= $p['id'] ?>')"><span
                                                                                    class="text-danger">Delete</span></a>
                                                                            <?php endif ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php endforeach ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach ?>
                                            </div>
                                        </div>
                                        <!-- End Categroy 2 -->
                                    </div>

                                </div>
                                <!-- /.box-body -->
                            </div>
                        </div>
                        <!-- Create access right modal -->
                        <div class="modal fade newestate" tabindex="-1" id="newloc" role="dialog"
                            aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content" style="border-radius: 10px;">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></a>
                                    </div>
                                    <div class="modal-body" x-data="{
                                        isSubmitting: false,
                                        newGroup: false,
                                        access_name: '',
                                        init() {
                                    
                                            const self = this;
                                            const accessSelect = new Choices('#access-select', {
                                                removeItemButton: true,
                                                searchResultLimit: 10,
                                                duplicateItemsAllowed: false,
                                                noResultsText: 'No results found',
                                                noChoicesText: 'No choices to choose from',
                                                itemSelectText: 'Select',
                                                searchPlaceholderValue: 'Search for access group',
                                                placeholder: true,
                                                placeholderValue: 'Select',
                                                shouldSort: false,
                                                searchFloor: 1,
                                                allowHTML: true
                                            });
                                    
                                    
                                    
                                        },
                                    }">
                                        <form class="form" method="post"
                                            action="./../../includes/sys-admin/users/access-rights/createAccessRight.php">
                                            <div class="box-body">
                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                    <i class="fa fa-unlock me-15"></i> <b>Create Access
                                                        Right/Permission
                                                    </b>
                                                </h4>
                                                <hr class="my-15">
                                                <div class="alert alert-danger alert-dismissible">
                                                    <h4><i class="icon fa fa-ban"></i> Warning!</h4>
                                                    New permissions aftter created will have to be configured in the
                                                    system to get expected behaviour in the system.
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="access_name" class="form-label">Access Right
                                                                <span class="text-danger">*</span></label>
                                                            <input type="text" id="name" name="name"
                                                                x-model="access_name" value="<?= old('name') ?>"
                                                                required autofocus autocomplete="off"
                                                                class="form-control" placeholder="eg. View Estate">
                                                            <?= createModalError('name') ?>
                                                        </div>
                                                    </div>
                                                   
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="checkbox">
                                                                <input type="checkbox" name="new_group" x-model="newGroup"
                                                                    id="Remember">
                                                                <label for="Remember">New Access Group</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div x-show="newGroup" class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="new_grouped_under" class="form-label">Access Group
                                                                <span class="text-danger">*</span></label>
                                                            <input type="text" id="new_grouped_under"
                                                                name="new_grouped_under"
                                                                value="<?= old('new_grouped_under') ?>" required autofocus
                                                                autocomplete="off" class="form-control"
                                                                placeholder="Enter new access group. eg Billing Management"
                                                                :required="newGroup">
                                                            <?= createModalError('new_grouped_under') ?>
                                                        </div>
                                                    </div>
                                                    <div x-show="!newGroup" class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="access-select" class="form-label"> Access
                                                                Group
                                                                <span class="text-danger">*</span></label>
                                                            <select name="grouped_under" id="access-select"
                                                                class="form-control" :required="!newGroup">
                                                                <option value="">Select</option>
                                                                <?php foreach($uniqueGroups as $r): ?>
                                                                <option value="<?= $r ?>">
                                                                    <?= $r ?></option>
                                                                <?php endforeach ?>
                                                            </select>
                                                            <?= createModalError('grouped_under') ?>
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
                                                <button type="submit" class="btn btn-primary float-end"
                                                    style="margin-right: 8px;">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                            <!-- /.modal-dialog -->
                        </div>


                        <!-- Edit access right modal -->
                        <div class="modal fade editaccess" tabindex="-1" id="newloc" role="dialog"
                            aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content" style="border-radius: 10px;">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></a>
                                    </div>
                                    <div class="modal-body" x-data="{
                                        isSubmitting: false,
                                        dropSelect: null,
                                        access_name: '',
                                        init() {
                                    
                                            const self = this;
                                            const accessSelect = new Choices('#eaccess-select', {
                                                removeItemButton: true,
                                                searchResultLimit: 10,
                                                duplicateItemsAllowed: false,
                                                noResultsText: 'No results found',
                                                noChoicesText: 'No choices to choose from',
                                                itemSelectText: 'Select',
                                                searchPlaceholderValue: 'Search for access group',
                                                placeholder: true,
                                                placeholderValue: 'Select',
                                                shouldSort: false,
                                                searchFloor: 1,
                                                allowHTML: true
                                            });
                                    
                                            this.dropSelect = accessSelect
                                        },
                                        selectAction(e) {
                                            this.dropSelect.setChoiceByValue(e.detail)
                                        }
                                    }" x-cloak
                                        @access.window="selectAction($event)">
                                        <form class="form" id="edit" method="post"
                                            action="./../../includes/sys-admin/users/access-rights/createAccessRight.php">
                                            <div class="box-body">
                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                    <i class="fa fa-unlock me-15"></i> <b>Edit Access Right/Permission
                                                    </b>
                                                </h4>
                                                <hr class="my-15">
                                                <div class="alert alert-danger alert-dismissible">

                                                    <h4><i class="icon fa fa-ban"></i> Warning!</h4>
                                                    Make changes to already access right/permission with caution as they
                                                    can bring unexpected behaviour in the system.
                                                    Updated permissions will have to be implemented in the system to get
                                                    expected behaviour of the system.
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="access_name" class="form-label">Access Right
                                                                <span class="text-danger">*</span></label>
                                                            <input type="text" id="editname" name="name"
                                                                value="<?= old('name') ?>" required autofocus
                                                                autocomplete="off" class="form-control"
                                                                placeholder="eg. View Estate">
                                                            <?= createModalError('name') ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="eaccess-select" class="form-label"> Access
                                                                Group
                                                                <span class="text-danger">*</span></label>
                                                            <select name="grouped_under" id="eaccess-select"
                                                                class="form-control">
                                                                <option value="">Select</option>
                                                                <?php foreach($uniqueGroups as $r): ?>
                                                                <option value="<?= $r ?>">
                                                                    <?= $r ?></option>
                                                                <?php endforeach ?>
                                                            </select>
                                                            <?= createModalError('grouped_under') ?>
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
                                                <button type="submit" class="btn btn-primary float-end"
                                                    style="margin-right: 8px;">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                            <!-- /.modal-dialog -->
                        </div>



                        <!-- Delete location -->
                        <div class="modal fade delaccess" id="del" tabindex="-1" role="dialog"
                            aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content" style="border-radius: 10px;">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></a>
                                    </div>
                                    <div class="modal-body">
                                        <form class="form" method="post" id="delestform" action="">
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
                                                <input type="submit" class="btn btn-danger" value="Yes, Delete" />
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                            <!-- /.modal-dialog -->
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
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="../../resources/js/components/pltblk.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const error = document.querySelectorAll('#<?= CREATE_MODAL_ERROR_ID ?>')

            if (error.length > 0) {

                window.onload = () => {
                    $('#newloc').modal('show');
                }
            }
        })


        function editAccess(id) {
            let element = '#edit' + id

            let item = document.querySelector(element);

            let editName = document.querySelector('#editname')
            let editGroup = document.querySelector('#eaccess-select')

            editName.value = item.dataset.name



            for (let index = 0; index < editGroup.options.length; index++) {
                if (editGroup.options[index].value == item.dataset.group) {
                    editGroup.options[index].selected = true
                }
            }


            document.querySelector('#edit').setAttribute('action',
                '../../includes/sys-admin/users/access-rights/updateAccessRight.php?id=' + item.dataset.id);

            const event = new CustomEvent('access', {
                detail: item.dataset.group
            })
            window.dispatchEvent(event)
        }


        function delAccess(id) {
            let element = '#del' + id
            let item = document.querySelector(element);
            document.querySelector('#del_est_name').innerHTML = item.dataset.name;

            document.querySelector('#delestform').setAttribute('action',
                '../../includes/sys-admin/users/access-rights/deleteAccessRight.php?id=' + item.dataset.id);
        }
    </script>







</body>

</html>
