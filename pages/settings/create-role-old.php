<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Role Access Constants
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/users/access-rights/listAccessRights.php'; // list access rights
$title = 'Create Role - SHC Office Automation System'; // title in <head></head> tag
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
                                    <div class="nav-link">Create Role</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Create Role</b>
                                    </span>
                                    </h6>
                            </div>

                        </div>

                        <div class="col-12">
                            <div class="box" x-data="createrole">
                                <form @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                    class="form" action="./../../includes/sys-admin/users/roles/createRole.php"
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
                                                        value="<?= old('name') ?>" required autofocus autocomplete="off"
                                                        class="form-control" placeholder="Enter Role Name">
                                                    <?= error('name') ?>
                                                </div>
                                            </div>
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
                                                   <!-- <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="checkbox">
                                                                <input type="checkbox" @change="selectAll" name="select-all" x-model="selectAll"
                                                                    id="select-all">
                                                                <label for="select-all">Select all access rights/modules</label>
                                                            </div>
                                                        </div>
                                                    </div> -->
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="access-select" class="form-label">
                                                        Access
                                                        Rights/Permissions
                                                        <span class="text-danger"> *</span>
                                                    </label>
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
                                                    <?php error('permissions'); ?>
                                                    <p class="text-muted mt-1">
                                                        Select acces rights/permissions
                                                        for this role.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.box-body -->
                                    <div class="box-footer" style="display: flex; justify-content: end;">
                                        <button type="submit" class="btn btn-primary me-1"
                                            :class="{ 'opacity50': disableButton }"
                                            :disabled="disableButton">Submit</button>
                                        <a href="javascript:history.go(-1)" type="button" class="btn btn-warning">
                                            Cancel
                                        </a>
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
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createrole', () => ({
                disableButton: false,
                selected: [],
                grAccessRights: <?php echo json_encode($groupedRights); ?>,
                groups: <?php echo json_encode($uniqueGroups); ?>,
                moduleChoiceSelect: null,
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


                    let modules = <?= json_encode(old('modules', [])) ?>;
                    let ids = <?= json_encode(old('permissions', [])) ?>;

                    this.moduleChoiceSelect = moduleSelect

                    moduleSelect.setChoiceByValue(modules.map(String))
                    accessSelect.setChoiceByValue(ids.map(String))
                    
                    // Add event listener to get the selected modules
                    moduleSelect.passedElement.element.addEventListener('change', function(event) {
                         if(event.target.checked){
                            console.log('yes');
                         } else if(event.target.unchecked){
                            console.log('no')
                         } else if (event.target.hasAttribute('multiple')) {

                            const selectedModules = moduleSelect.getValue(true)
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

                 allSelected() {
                    return this.selected.length === this.groups.length
                },

                selectAll(e){
                        console.log(e)
                        this.moduleChoiceSelect.passedElement.element.dispatchEvent(new Event('change'))
                
                }
                
            }))
        })
    </script>

</body>

</html>
