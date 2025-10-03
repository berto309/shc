<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/users/roles/editRole.php'; // show role
require_once '../../includes/sys-admin/users/access-rights/listAccessRights.php'; // list access rights
$title = 'Edit Role - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../settings/roles.php">Roles</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Edit Role</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Edit Role</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box" x-data="editrole">
                                <form class="form"
                                    @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                    action="./../../includes/sys-admin/users/roles/updateRole.php?id=<?= $role['id'] ?>"
                                    method="post">
                                    <div class="box-body">
                                        <h4 class="box-title text-info mb-0"><i class="ti-user me-15"></i>Role Info</h4>
                                        <hr class="my-15">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="name" class="form-label">Role Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="name" name="name"
                                                        value="<?= old('name', $role['name']) ?>" required autofocus
                                                        autocomplete="off" class="form-control"
                                                        placeholder="Enter Role Name">
                                                    <?= error('name') ?>
                                                </div>
                                            </div>
                                            <?php if($role['name'] === SYSTEM_ADMIN): ?>
                                                <p> <strong>SYSTEM ADMIN</strong> has access to every where in the
                                                system.</p>
                                            <?php else: ?>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="module-select" class="form-label">
                                                        Module/Grouped Under
                                                    </label>
                                                    <select class="form-select form-control" id="module-select"
                                                        name="modules[]" multiple>
                                                        <option value="">Select</option>
                                                        <option value="All">All</option>
                                                        <?php foreach($uniqueGroups as $ug): ?>
                                                        <option value="<?= $ug ?>">
                                                            <?= $ug ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?= error('modules') ?>
                                                    <p class="text-muted mt-1">
                                                        Select module you want this role to have access
                                                        rights/permissions of.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="name" class="form-label"> Access
                                                        Rights/Permissions <span class="text-danger">*</span></label>
                                                    <select class="form-select form-control" id="access-select"
                                                        name="permissions[]" required multiple>
                                                        <option value="">Select</option>
                                                        <?php foreach($groupedRights as  $gr => $permissions): ?>
                                                        <optgroup label="<?= $gr ?>">
                                                            <?php foreach($permissions as $index => $p): ?>
                                                            <option value="<?= $p['id'] ?>">
                                                                <?= $p['name'] ?></option>
                                                            <?php endforeach ?>
                                                        </optgroup>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?= error('permissions') ?>
                                                </div>
                                            </div>
                                            <?php endif ?>
                                        </div>

                                    </div>
                                    <!-- /.box-body -->
                                    <div class="box-footer">
                                        <div class="d-flex justify-content-end">
                                            <?php if($role['name'] !== SYSTEM_ADMIN): ?>
                                                <button type="submit" class="btn btn-primary me-1"
                                                :class="{ 'opacity50': disableButton }"
                                                :disabled="disableButton"
                                                style="display: flex; justify-content:end;">Submit</button>
                                            <?php endif ?>
                                            <a href="javascript:history.go(-1)" type="button" class="btn btn-warning">
                                                Cancel
                                            </a>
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
            Alpine.data('editrole', () => ({
                disableButton: false,
                grAccessRights: <?php echo json_encode($groupedRights); ?>,
                groups: <?php echo json_encode($uniqueGroups); ?>,
                init() {

                    const self = this;

                    const moduleSelect = new Choices('#module-select', {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for Module/Grouped under',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });

                    const accessSelect = new Choices('#access-select', {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for Access rights/permissions',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });


                    let modules = Object.values(<?= json_encode(old('modules', $selectedModules)) ?>);
                    let ids = <?= json_encode(old('permissions', $permissionIds)) ?>;

                    
                    moduleSelect.setChoiceByValue(modules.map(String))
                    accessSelect.setChoiceByValue(ids.map(String))

                       // Add event listener to get the selected modules
                       moduleSelect.passedElement.element.addEventListener('change', function(event) {
                        if (event.target.hasAttribute('multiple')) {

                            const allSelected = moduleSelect.getValue(true).includes('All');
                            const selectedModules =  allSelected ? Object.values(self.groups) :  moduleSelect.getValue(true)
                            const selectedPermissions = accessSelect.getValue(true)

                            moduleSelect.removeActiveItems()
                            accessSelect.removeActiveItems()

                            if (selectedModules != []) {

                                let moduleRights = <?php echo json_encode($groupedRights); ?>;
                                let selectedPerm = selectedModules.map(key => moduleRights[
                                    key] || []).flat()
                                let selectedMergedPermissions = selectedPerm.map(item => item
                                    .id);

                                moduleSelect.setValue(new Set(selectedModules))

                                let accessGroups = Object.values(self.groups)

                                accessGroups.unshift('All')

                                let formatGroups = accessGroups.map(item => ({
                                    value: item,
                                    label: item
                                }))
                                moduleSelect.clearChoices()
                                moduleSelect.setChoices(formatGroups);


                                accessSelect.setChoiceByValue(selectedMergedPermissions.map(
                                    String))



                            }


                        }


                    });

                    // Add event listener to get the selected access rights
                    accessSelect.passedElement.element.addEventListener('change', function(event) {

                        if (event.target.hasAttribute('multiple')) {

                            const selectedPermissions = accessSelect.getValue(true)
                            const selectedModules = moduleSelect.getValue(true)

                            let moduleRights = self.grAccessRights

                            const filteredData = {}

                            for (const key in moduleRights) {
                                const matchedItems = moduleRights[key]
                                    .filter(item => selectedPermissions.includes(item.id
                                        .toString()))
                                if (matchedItems.length > 0) {
                                    filteredData[key] = matchedItems
                                }
                            }

                            let accessGroups = Object.values(self.groups)

                            let filteredModules = Object.keys(filteredData)

                            moduleSelect.removeActiveItems()
                            accessSelect.removeActiveItems()

                            let formatGroups = accessGroups.map(item => ({
                                value: item,
                                label: item
                            }))

                            moduleSelect.clearChoices()
                            moduleSelect.setChoices(formatGroups);

                            let selectArray = new Set(filteredModules)

                            moduleSelect.setValue(selectArray);
                            accessSelect.setChoiceByValue(selectedPermissions.map(String))

                        }

                    });

                },





            }))
        })
    </script>

</body>

</html>
