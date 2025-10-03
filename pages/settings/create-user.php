<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/hr/staff/setStaffFormData.php'; // set staff data
$title = 'Create User Account - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./view-users.php">View users</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">Create User Account</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Create User Account</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <h4 class="box-title">New User Account</h4>
                                    <h6 class="box-subtitle">Create an new account for a user of the system along with
                                        their credentials, access roles
                                        and permissions. Existing staff members will be selected from staff dropdown.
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
                                <!-- /.box-header -->
                                <div class="box-body wizard-content" x-data="createuser" x-cloak>
                                    <form action="../../includes/sys-admin/users/createUser.php" method="post"
                                        class="validation-wizard wizard-circle">
                                        <!-- Step 1 -->
                                        <h6>User Data</h6>
                                        <section>
                                            <div class="d-flex justify-content-end">
                                                <div class="col-md-4 col-12">
                                                    <div class="form-group">
                                                        <label for="user-select" class="form-label"> Staff </label>
                                                        <select name="staff_id" id="user-select" class="form-control">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="first_name" class="form-label">First
                                                            Name <span class="text-danger">*</span></label>
                                                        <input type="text" id="first_name" @input="getUsername"
                                                            name="first_name" value="<?= old('first_name') ?>" required
                                                            autofocus autocomplete="off" class="form-control required"
                                                            minlength="2" placeholder="Enter First Name">
                                                        <?= error('first_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="last_name" class="form-label">Last Name
                                                            <span class="text-danger">*</span></label>
                                                        <input type="text" id="last_name" @input="getUsername"
                                                            name="last_name" value="<?= old('last_name') ?>" required
                                                            autocomplete="off" class="form-control required"
                                                            placeholder="Enter Last Name">
                                                        <?= error('last_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="other_names" class="form-label">Other
                                                            Names</label>
                                                        <input type="text" id="other_names" @input="getUsername"
                                                            name="other_names" value="<?= old('other_names') ?>"
                                                            autocomplete="off" class="form-control"
                                                            placeholder="Enter Other Names">
                                                        <?= error('other_names') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="phone" class="form-label"> Phone <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="tel" x-ref="phoneInput" name="phone" id="phone"
                                                            @input="validatePhoneNumber" value="<?= old('phone') ?>"
                                                            class="form-control required" id="phone" 
                                                            required />
                                                        <input type="hidden" name="country_code"
                                                            x-model="countryCode" />
                                                        <p class='text-danger mt-1' x-text="errorMessage"></p>
                                                        <?= error('phone') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div cl ass="form-group">
                                                        <label for="email" class="form-label">E-mail
                                                            <span class="text-danger">*</span></label>
                                                        <input type="email" id="email" name="email"
                                                            value="<?= old('email') ?>" autocomplete="off"
                                                            class="form-control required email" required
                                                            placeholder="Enter E-mail">
                                                        <?= error('email') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="usertype" class="form-label">User Type
                                                            <span class="text-danger">*</span> </label>
                                                        <select class="form-select required"
                                                            @change="userTypeSelected" id="usertype" name="userrole"
                                                            required>
                                                            <option value="">Select</option>
                                                            <option value="<?= STAFF ?>"
                                                                <?= old('userrole') === STAFF ? 'selected' : '' ?>>Staff
                                                            </option>
                                                            <option value="<?= NONSTAFF ?>"
                                                                <?= old('userrole') === NONSTAFF ? 'selected' : '' ?>>
                                                                Non-Staff
                                                            </option>
                                                        </select>
                                                        <?= error('userrole') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                        <!-- Step 2 -->
                                        <h6>Credentials & Role</h6>
                                        <section x-cloak>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="username" class="form-label">Username <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="username" name="username"
                                                            value="<?= old('username') ?>" required autocomplete="off"
                                                            class="form-control required"
                                                            placeholder="Enter username">
                                                        <?= error('username') ?>
                                                        <p class="text-muted mt-1">
                                                            Username will be sent along with auto generated password to
                                                            the user via email and SMS.
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="role_id" class="form-label"> Role <span
                                                                class="text-danger">*</span> </label>
                                                        <select class="form-select required" id="role_id"
                                                            name="role_id" required>
                                                            <option value="">Select</option>
                                                            <?php foreach($userRoles as $role): ?>
                                                            <option value="<?= $role['id'] ?>"
                                                                <?= old('role_id') == $role['id'] ? 'selected' : '' ?>>
                                                                <?= $role['name'] ?>
                                                            </option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <p class="text-muted mt-1">
                                                            User will have access rights/permissions of the role
                                                            selected.
                                                        </p>
                                                        <?= error('role_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4" x-show="deptRequired">
                                                    <div class="form-group">
                                                        <label for="department" class="form-label">Department <span
                                                                class="text-danger" x-show="deptRequired">*</span>
                                                        </label>
                                                        <select id="department" name="department_id"
                                                            class="form-select" :required="deptRequired">
                                                            <option value="">Select</option>
                                                            <?php foreach($departments as $depart): ?>
                                                            <option value="<?= $depart['id'] ?>"
                                                                <?= old('department_id') == $depart['id'] ? 'selected' : '' ?>>
                                                                <?= $depart['name'] ?>
                                                            </option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('department_id') ?>
                                                    </div>
                                                </div>
                                            </div>



                                        </section>


                                    </form>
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



    <!-- /.modal -->

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>
    <script src="./../../resources/assets/vendor_components/jquery-steps-master/build/jquery.steps.js"></script>
    <script src="./../../resources/assets/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js"></script>
    <!-- <script src="./../../resources/assets/js/pages/steps.js"></script>	 -->



    <script>
        var form = $(".validation-wizard").show();




        $(".validation-wizard").steps({
                headerTag: "h6",
                bodyTag: "section",
                autoFocus: true,
                titleTemplate: '<span class="step">#index#</span> #title#',
                labels: {
                    finish: "Create Account",
                },
                onStepChanging: function(event, currentIndex, newIndex) {



                        return currentIndex > newIndex || (
                            currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                                .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                            form
                            .validate().settings.ignore = ":disabled,:hidden", form.valid())



                    }

                    ,
                onFinished: function(event, currentIndex) {

                    if (!form.valid()) {
                        return false;
                    }

                    $(".validation-wizard").submit()

                    let buttons = $('ul[aria-label=Pagination]').children().find('a');

                    if (buttons[2].text === 'Create Account') {
                        let parentGenBill = buttons[2].parentElement
                        let childGenBill = buttons[2]

                        parentGenBill.remove()

                        $("<li>", {
                                "aria-disabled": "true"
                            })
                            .append($("<a>", {
                                href: "#finish",
                                role: "menuitem",
                                class: "bg-primary opacity50",
                                text: "Create Account"
                            }))
                            .appendTo("ul[aria-label=Pagination]");


                    } else {
                        alert('Please click on Create Account button')
                        return;
                    }






                }
            }),



            $(".validation-wizard").validate({
                ignore: "input[type=hidden]",
                errorClass: "text-danger",
                successClass: "text-success",
                highlight: function(element, errorClass) {
                    $(element).removeClass(errorClass)
                },
                unhighlight: function(element, errorClass) {
                    $(element).removeClass(errorClass)
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element)
                },
                rules: {
                    email: {
                        email: !0
                    },





                }
            })
    </script>

    <!-- Personal Tab -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createuser', () => ({
                phoneNumber: '<?= old('phone') ?>',
                countryCode: '<?= old('country_code') ?>',
                responseMessage: '',
                estatesFound: false,
                deptRequired: <?= old('userrole') === STAFF ? 'true' : 'false' ?>,
                errorMessage: '',
                client_id: null,
                estate_id: null,
                loading: false,
                billTypes: [],
                bill_type: null,
                ownerMessage: '',
                bill_year: '',
                billingSummary: {
                    client: null,
                    bill_type: null,
                    bill_fee: null,
                    sub_category: 'N/A',
                    phone: null,
                    account_no: null
                },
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

                    const userSelect = new Choices('#user-select', {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for staff',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });

                    // Load the first 10 users when the page loads
                    fetch('../../includes/sys-admin/hr/staff/api/getStaffDataLimitApi.php')
                        .then(response => response.json())
                        .then(data => {

                            data.data.forEach(user => {
                                userSelect.setChoices([{
                                    value: user.id,
                                    label: user.text
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
                        });




                    // Search function to fetch users
                    const searchUsers = (query) => {
                        fetch(
                                `../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`
                                )
                            .then(response => response.json())
                            .then(data => {
                                userSelect.clearChoices();
                                userSelect.setChoices(data, 'id', 'text', true);
                            });
                    };

                    // Debounce function to throttle search requests
                    const debounce = (func, delay) => {
                        let debounceTimer;
                        return function() {
                            const context = this;
                            const args = arguments;
                            clearTimeout(debounceTimer);
                            debounceTimer = setTimeout(() => func.apply(context, args), delay);
                        }
                    };

                    // Add event listener for searching users with debouncing
                    userSelect.passedElement.element.addEventListener('search', debounce(function(
                        event) {
                        if (event.detail.value.length >= 1) {
                            searchUsers(event.detail.value);
                        }
                    }, 500));


                    // Add event listener to get selected user
                    userSelect.passedElement.element.addEventListener('change', function(event) {
                        const id = userSelect.getValue(true)

                        fetch(
                                `../../includes/sys-admin/hr/staff/api/getStaffApi.php?id=${id}`
                                )
                            .then(response => response.json())
                            .then(data => {

                                let firstName = document.querySelector('#first_name')
                                let otherNames = document.querySelector('#other_names')
                                let lastName = document.querySelector('#last_name')
                                let email = document.querySelector('#email-address')
                                let username = document.querySelector('#username')

                                let address = document.querySelector('#residential-address')
                                let country = document.querySelector('#country')
                                let ghanaPost = document.querySelector('#ghana_post')
                                let notifyVia = document.querySelector('#notify_via')
                                let idType = document.querySelector('#id_type')
                                let idNumber = document.querySelector('#id_number')

                                firstName.value = data.first_name
                                otherNames.value = data.other_names
                                lastName.value = data.last_name
                                email.value = data.email
                                this.phoneNumber = data.phone
                                this.countryCode = data.country_code
                                self.iti.setNumber(this.phoneNumber);
                                address.value = data.address
                                countrySelect.setChoiceByValue(data.country)
                                ghanaPost.value = data.ghana_post
                                notifyVia.value = data.notify_via
                                idType.value = data.id_type
                                idNumber.value = data.id_number
                            })
                            .catch(error => {
                                console.log(error)
                            });
                    });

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
7
