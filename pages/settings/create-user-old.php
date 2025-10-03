<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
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


                        <div class="col-12">

                            <div class="col-xl-12 col-12">
                                <div class="box box-body">
                                    <h4>
                                        <span class="text-uppercase">
                                            <b>New User Account</b>
                                        </span>
                                    </h4>
                                    <h6 class="box-title">Create an new account for a user of the system along with
                                        their credentials, access roles
                                        and permissions.
                                    </h6>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="box">

                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <div class="col-12">
                        
                                            <div x-data="createuser">
                                                <form
                                                    @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                    action="../../includes/sys-admin/users/createUser.php"
                                                    method="post">
                                                    <div class="box-body">
                                                    <div class="d-flex justify-content-end">
                                                            <div class="col-md-4 col-12">
                                                                <div class="form-group">
                                                        <label for="user-select" class="form-label"> Staff </label>
                                                        <select name="staff_id"  id="user-select"
                                                            class="form-control">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="first_name" class="form-label">First Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="first_name" @input="getUsername" name="first_name"
                                                            value="<?= old('first_name') ?>" required autofocus
                                                            autocomplete="off" class="form-control" minlength="2"
                                                            placeholder="First Name">
                                                        <?= error('first_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="last_name" class="form-label">Last Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="last_name" @input="getUsername"  name="last_name"
                                                            value="<?= old('last_name') ?>" required 
                                                            autocomplete="off" class="form-control"
                                                            placeholder="Last Name">
                                                        <?= error('last_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="other_names" class="form-label">Other Names</label>
                                                        <input type="text" id="other_names" @input="getUsername" name="other_names"
                                                            value="<?= old('other_names') ?>" 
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
                                                            value="<?= old('phone') ?>" class="form-control" required>
                                                        <input type="hidden" name="phone" x-model="phoneNumber" />
                                                        <input type="hidden" name="country_code"
                                                            x-model="countryCode" />
                                                        <p class='text-danger mt-1' x-text="errorMessage"></p>
                                                        <?= error('phone') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div cl ass="form-group">
                                                        <label for="email" class="form-label">E-mail <span
                                                                class="text-danger">*</span></label>
                                                        <input type="email" id="email" name="email"
                                                            value="<?= old('email') ?>" autocomplete="off"
                                                            class="form-control email" required placeholder="E-mail">
                                                        <?= error('email') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="username" class="form-label">Username <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="username" name="username"
                                                            value="<?= old('username') ?>" required 
                                                            autocomplete="off" class="form-control"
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
                                                        <label for="status" class="form-label">Status <span
                                                                class="text-danger">*</span> </label>
                                                        <select class="form-select"
                                                            value="<?= old('status') ?>" id="status"
                                                            name="status" required>
                                                            <option value="">Select</option>
                                                            <option value="<?= ACTIVE ?>"><?= ACTIVE ?></option>
                                                            <option value="<?= INACTIVE ?>"><?= INACTIVE ?></option>
                                                        </select>
                                                        <p class="mt-1 text-muted">
                                                            Inactive users will not be able to login into the system
                                                        </p>
                                                        <?= error('status') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="role_id" class="form-label"> Role <span
                                                                class="text-danger">*</span> </label>
                                                        <select class="form-select required"
                                                            id="role_id" name="role_id"
                                                            required>
                                                            <option value="">Select</option>
                                                            <?php foreach($userRoles as $role): ?>
                                                            <option value="<?= $role['id'] ?>" <?= old('role_id') == $role['id'] ? 'selected' : '' ?>><?= $role['name'] ?>
                                                            </option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <p class="text-muted mt-1">
                                                            User will have access rights/permissions of the role selected.
                                                        </p>
                                                        <?= error('role_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="access-select" class="form-label"> Access
                                                            Rights/Permissions (Optional)
                                                        </label>
                                                        <select  class="form-select form-control" id="access-select"
                                                            name="permissions[]" multiple >
                                                            <option value="">Select</option>
                                                           <?php foreach($groupedRights as  $gr => $permissions): ?>
                                                             <optgroup label="<?= $gr ?>">
                                                                <?php foreach($permissions as $index => $p): ?>
                                                                    <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
                                                                <?php endforeach ?>
                                                             </optgroup>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?php error('permissions'); ?>
                                                        <p class="text-muted mt-1">
                                                            User will have extra access rights/permissions that the selected role may not have.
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
                                                                Create Account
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
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-envelope me-15"></i> <b>Send Message Now</b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Year</label>
                                        <select class="form-select" name="year" id="year">
                                            <option>Interested in</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Bill Type</label>
                                        <select class="form-select" name="Bill Type" id="Bill Type">
                                            <option>Ghana</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right">
                            <a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-envelope"></i> Send SMS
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

    <!-- Vendor JS -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createuser', () => ({
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                disableButton: false,
                estatesFound: false,
                errorMessage: '',
                client_id: null,
                estate_id: null,
                loading: false,
                billTypes: [],
                bill_type: null,
                first_name: null,
                other_names: null,
                last_name: null,
                ownerMessage: '',
                positions: [],
                hideConfirmPassword: true,
                phoneNumber: '',
                countryCode: '',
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
                                `../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`)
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
                                `../../includes/sys-admin/hr/staff/api/getStaffApi.php?id=${id}`)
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
                    if(firstName.value.length > 0) {
                        let char1 = firstName.value.split('')[0].toLowerCase()

                        username += char1
                    }

                    if(otherNames.value.length > 0) {
                        let char2 = otherNames.value.split('')[0].toLowerCase()

                        username += char2
                    }

                    if(lastName.value.length > 0) {
                      
                        username += lastName.value.toLowerCase()
                    }

                   
                    userName.value = username

                },  

                getDepartmentPositions(e) {
                    const id = e.target.value

                    fetch(
                            `../../includes/sys-admin/hr/staff/api/getPositionsByDepartmentApi.php?id=${id}`
                            )
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {
                                this.positions = data.data
                            }
                        })
                        .catch(error => {
                            console.log(error)
                        });
                },


           


                idTypeSelected(e) {
                    let idNumber = document.querySelector('#id_number')

                    if (e.target.value === 'Ghana Card') {
                        idNumber.value = 'GHA-'

                    } else {
                        idNumber.value = ''
                    }

                    idNumber.focus()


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
