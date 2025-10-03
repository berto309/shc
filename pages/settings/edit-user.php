<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/users/showUser.php'; // show user
require_once '../../includes/sys-admin/hr/staff/setStaffFormData.php'; // set staff data
$title = 'Edit User Account - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./view-users.php">View Users</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="./view-user.php?id=<?= $user['id'] ?>"><?= $user['first_name'] ?> Account</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">Edit <?= $user['first_name'] ?> Account</a>
                                </li>
                            </ul>
                        </div>


                        <div class="col-12">

                            <div class="col-xl-12 col-12">
                                <div class="box box-body">
                                    <h4>
                                        <span class="text-uppercase">
                                            <b>Edit User Account</b>
                                        </span>
                                    </h4>
                                    <h6 class="box-title">Update user account details
                                    </h6>

                                    <?php if(isset($_SESSION['errors'])) :?>
                                    <p class="text-primary mt-4">Please Check form for errors</p>
                                    <?php foreach($_SESSION['errors'] as $key => $error): ?>
                                    <?php foreach($error as $key => $err): ?>
                                    <ul class="mt-1">
                                        <li class="text-danger"><?= $err ?></li>
                                    </ul>
                                    <?php endforeach ?>
                                    <?php endforeach ?>
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="box">

                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <div class="col-12">

                                            <div x-data="edituser">
                                                <form
                                                    @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                    action="../../includes/sys-admin/users/updateUser.php?id=<?= $user['id'] ?>"
                                                    method="post">
                                                    <div class="box-body">

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="first_name" class="form-label">First
                                                                        Name <span class="text-danger">*</span></label>
                                                                    <input type="text" id="first_name"
                                                                        @input="getUsername" name="first_name"
                                                                        value="<?= old('first_name', $user['first_name']) ?>" required
                                                                        autofocus autocomplete="off"
                                                                        class="form-control" minlength="2"
                                                                        placeholder="First Name">
                                                                    <?= error('first_name') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="last_name" class="form-label">Last Name
                                                                        <span class="text-danger">*</span></label>
                                                                    <input type="text" id="last_name"
                                                                        @input="getUsername" name="last_name"
                                                                        value="<?= old('last_name', $user['last_name']) ?>" required
                                                                        autocomplete="off" class="form-control"
                                                                        placeholder="Last Name">
                                                                    <?= error('last_name') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="other_names" class="form-label">Other
                                                                        Names</label>
                                                                    <input type="text" id="other_names"
                                                                        @input="getUsername" name="other_names"
                                                                        value="<?= old('other_names', $user['other_names']) ?>"
                                                                        autocomplete="off" class="form-control"
                                                                        placeholder="Other Names">
                                                                    <?= error('other_names') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="phone" class="form-label">Phone <span
                                                                            class="text-danger">*</span></label>
                                                                    <input type="tel" type="phone" id="phone"
                                                                        x-ref="phoneInput" id="phone"
                                                                        @input="validatePhoneNumber" name="phone"
                                                                        value="<?= old('phone', $user['phone']) ?>" class="form-control"
                                                                        required>
                                                                    <input type="hidden" name="phone"
                                                                        x-model="phoneNumber" />
                                                                    <input type="hidden" name="country_code"
                                                                        x-model="countryCode" />
                                                                    <p class='text-danger mt-1' x-text="errorMessage">
                                                                    </p>
                                                                    <?= error('phone') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div cl ass="form-group">
                                                                    <label for="email" class="form-label">E-mail
                                                                        <span class="text-danger">*</span></label>
                                                                    <input type="email" id="email"
                                                                        name="email" value="<?= old('email', $user['email']) ?>"
                                                                        autocomplete="off" class="form-control email"
                                                                        required placeholder="E-mail">
                                                                    <?= error('email') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="username" class="form-label">Username
                                                                        <span class="text-danger">*</span></label>
                                                                    <input type="text" id="username"
                                                                        name="username" value="<?= old('username', $user['username']) ?>"
                                                                        required autofocus autocomplete="off"
                                                                        class="form-control"
                                                                        placeholder="Enter username">
                                                                    <?= error('username') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="usertype" class="form-label">User Type
                                                                        <span class="text-danger">*</span> </label>
                                                                    <select class="form-select"
                                                                        id="usertype"
                                                                        name="userrole" @change="userTypeSelected" required>
                                                                        <option value="">Select</option>
                                                                        <option value="<?= STAFF ?>" <?= old('userrole', $user['userrole']) === STAFF ? 'selected' : '' ?>>Staff
                                                                        </option>
                                                                        <option value="<?= NONSTAFF ?>" <?= old('userrole', $user['userrole']) === NONSTAFF ? 'selected' : '' ?>>Non-Staff
                                                                        </option>
                                                                    </select>
                                                                    <?= error('userrole') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="department" class="form-label">Department <span
                                                                    class="text-danger" x-show="deptRequired">*</span> </label>
                                                                    <select id="department" name="department_id"
                                                                        class="form-select"
                                                                        :required="deptRequired">
                                                                        <option value="">Select</option>
                                                                        <?php foreach($departments as $depart): ?>
                                                                        <option value="<?= $depart['id'] ?>" <?= old('department_id', $user['department_id']) == $depart['id'] ? 'selected' : '' ?>><?= $depart['name'] ?>
                                                                        </option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <?= error('department_id') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="role_id" class="form-label"> Role
                                                                        <span class="text-danger">*</span> </label>
                                                                    <select class="form-select required"
                                                                        id="role_id" name="role_id" required>
                                                                        <option value="">Select</option>
                                                                        <?php foreach($userRoles as $role): ?>
                                                                        <option value="<?= $role['id'] ?>"
                                                                            <?= old('role_id', $userRole['id']) == $role['id'] ? 'selected' : '' ?>>
                                                                            <?= $role['name'] ?>
                                                                        </option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <p class="text-muted mt-1">
                                                                        User will have access rights/permissions of the
                                                                        role selected.
                                                                    </p>
                                                                    <?= error('role_id') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="access-select" class="form-label">
                                                                        Extra Access
                                                                        Rights/Permissions (Optional)
                                                                    </label>
                                                                    <select class="form-select form-control"
                                                                        id="access-select" name="permissions[]"
                                                                        multiple>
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
                                                                        User will have extra access rights/permissions
                                                                        that the selected role may not have.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- /.box-body -->
                                                    <div class="box-footer">
                                                        <div class="d-flex justify-content-end align-items-center">

                                                            <a href="javascript:history.go(-1)" type="button"
                                                                class="btn btn-warning me-1">
                                                                Cancel
                                                            </a>
                                                            <button type="submit"
                                                                :class="{ 'opacity50': disableButton }"
                                                                :disabled="errorMessage.length > 0 ||
                                                                    disableButton"
                                                                class="btn btn-primary">
                                                                Update Account
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.box -->
                                </div>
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



 

    <!-- Page Content overlay -->

    <!-- Vendor JS -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('edituser', () => ({
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                disableButton: false,
                deptRequired: <?= old('userrole', $user['userrole']) === STAFF ? 'true' : 'false' ?>,
                estatesFound: false,
                errorMessage: '',
                loading: false,
                billTypes: [],
                bill_type: null,
                first_name: null,
                other_names: null,
                last_name: null,
                ownerMessage: '',
                positions: [],
                hideConfirmPassword: true,
                phoneNumber: '<?= old('phone', $user['phone']) ?>',
                countryCode: '<?= old('country_code', $user['country_code']) ?>',
                errorMessage: '',
                iti: null,
                hideNewPassword: true,
                hideConfirmPassword: true,
                error: false,
                password: null,
                confirm_password: null,
                currentDate: '<?= (new DateTime())->format('d-m-Y') ?>',
                iti: null,
                init() {
                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    const countryData = this.iti.getSelectedCountryData();
                    this.countryCode = countryData.iso2;
                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });


                    const self = this;
                  

                    const accessSelect = new Choices('#access-select', {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for bill type',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });



                   let ids =  <?= json_encode(old('permissions', $permissionIds)) ?>

                    accessSelect.setChoiceByValue(ids.map(String))
                  

                    let firstName = document.querySelector('#first_name')
                    let otherNames = document.querySelector('#other_names')
                    let lastName = document.querySelector('#last_name')
                    let userName = document.querySelector('#username')



                },


                getUsername() {


                    let firstName = document.querySelector('#first_name')
                    let otherNames = document.querySelector('#other_names')
                    let lastName = document.querySelector('#last_name')
                    let userName = document.querySelector('#username')

                    let username = '';
                    if (firstName.value.length > 0) {
                        let char1 = firstName.value.split('')[0].toLowerCase()

                        username += char1
                    }

                    if (otherNames.value.length > 0) {
                        let char2 = otherNames.value.split('')[0].toLowerCase()

                        username += char2
                    }

                    if (lastName.value.length > 0) {

                        username += lastName.value.toLowerCase()
                    }


                    userName.value = username

                },


                
                userTypeSelected(e) {
                    if (e.target.value === '<?= STAFF ?>') {
                        this.deptRequired = true
                    } else {
                        this.deptRequired = false
                        document.querySelector('#department').value = ''    
                    }
                },

                validatePhoneNumber() {
                    const countryData = this.iti.getSelectedCountryData();
                    if (this.iti.isValidNumber() && countryData && countryData.dialCode) {

                        this.phoneNumber = this.iti.getNumber()


                        this.errorMessage = '';

                    } else {


                        let errorMaps = [
                            'Invalid number',
                            'Invalid country code',
                            'Too short',
                            'Too long',
                            'Invalid number'
                        ];
                        const errorCode = this.iti.getValidationError()
                        this.phoneNumber = '';
                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'

                    }


                    if (countryData && countryData.dialCode) {
                        if (countryData.iso2 === 'gh') {
                            const dialCode = countryData.dialCode;
                            this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(
                                countryData.dialCode, '0')

                        }
                    }
                }

            }))
        })
    </script>


</body>

</html>
