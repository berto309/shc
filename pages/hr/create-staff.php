<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/hr/staff/setStaffFormData.php'; // set staff data
$title = 'Create Staff - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../hr/all-staffs.php">All Staffs</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Create Staff</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Create Staff</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <h4 class="box-title">New Staff</h4>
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
                                <div class="box-body wizard-content" x-data="createstaff" x-cloak>
                                    <form action="../../includes/sys-admin/billings/createstaffBill.php" method="post"
                                        class="validation-wizard wizard-circle">
                                        <!-- Step 1 -->
                                        <h6>Bio Info</h6>
                                        <section>
                                            <i class="mb-5" style="color: #608acf;">Complete this form with the bio data of staff</i class="mb-5">			
                                            <div class="row mt-4">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="first_name" class="form-label">First Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="first_name" name="first_name"
                                                            value="<?= old('first_name') ?>" required autofocus
                                                            autocomplete="off" class="form-control"
                                                            placeholder="First Name">
                                                        <?= error('first_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="last_name" class="form-label">Last Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="last_name" name="last_name"
                                                            value="<?= old('last_name') ?>" required autofocus
                                                            autocomplete="off" class="form-control"
                                                            placeholder="Last Name">
                                                        <?= error('last_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="other_names" class="form-label">Other Names</label>
                                                        <input type="text" id="other_names" name="other_names"
                                                            value="<?= old('other_names') ?>" autofocus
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
                                                            value="<?= old('phone') ?>" required class="form-control">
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
                                                            value="<?= old('email') ?>" required autocomplete="off"
                                                            class="form-control" placeholder="E-mail">
                                                        <?= error('email') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div cl ass="form-group">
                                                        <label for="email" class="form-label">Digital Address <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="digital_address" name="digital_address"
                                                            value="<?= old('email') ?>" required autocomplete="off"
                                                            class="form-control" placeholder="Enter address">
                                                        <?= error('email') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="staff_no" class="form-label">Staff Number </label>
                                                        <input type="number" type="staff_no" id="staff_no"
                                                            name="staff_no" required
                                                            autocomplete="off" class="form-control">
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="edu_level" class="form-label">Highest
                                                            Education Level <span class="text-danger">*</span></label>
                                                        <select id="edu_level" name="edu_level" class="form-select"
                                                            required>
                                                            <option value="">Select</option>
                                                            <?php foreach($eduLevels as $level): ?>
                                                            <option value="<?= $level ?>"
                                                                <?= old('edu_level') === $level ? 'selected' : '' ?>>
                                                                <?= $level ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('edu_level') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="birth_date" class="form-label">Date of Birth <span
                                                                class="text-danger">*</span></label>
                                                        <input type="date" type="birth_date" id="birth_date"
                                                            name="birth_date" value="<?= old('birth_date') ?>"
                                                            required class="form-control">
                                                        <?= error('birth_date') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                        <!-- Step 2 -->
                                        <h6>Employment Details</h6>
                                        <section x-cloak>  
                                            <i class="mb-5" style="color: #608acf;">Complete this form with the employment data of staff</i class="mb-5">         
                                            <div class="row mt-4">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="department" class="form-label">Department <span
                                                                class="text-danger">*</span></label>
                                                        <select id="department" name="department_id"
                                                            @change="getDepartmentPositions" class="form-select"
                                                            required>
                                                            <option value="">Select</option>
                                                            <?php foreach($departments as $depart): ?>
                                                            <option value="<?= $depart['id'] ?>"><?= $depart['name'] ?>
                                                            </option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('department_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="position" class="form-label">Position <span
                                                                class="text-danger">*</span></label>
                                                        <select id="position" name="position_id" class="form-select"
                                                            required>
                                                            <option value="">Select</option>
                                                            <template x-for="post in positions">
                                                                <option :value="post.id" x-text="post.name">
                                                                </option>
                                                            </template>
                                                        </select>
                                                        <?= error('position_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="employee_type_id" class="form-label">Employee type
                                                            <span class="text-danger">*</span></label>
                                                        <select id="employee_type_id" name="employee_type_id"
                                                            class="form-select" required>
                                                            <option value="">Select</option>
                                                            <?php foreach($employeeTypes as $employeeType): ?>
                                                            <option value="<?= $employeeType['id'] ?>"
                                                                <?= old('employee_type_id') == $employeeType['id'] ? 'selected' : '' ?>>
                                                                <?= $employeeType['name'] ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('employee_type_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="employment_type_id" class="form-label">Employment
                                                            type
                                                            <span class="text-danger">*</span></label>
                                                        <select id="employment_type_id" name="employment_type_id"
                                                            class="form-select" required>
                                                            <option value="">Select</option>
                                                            <?php foreach($employmentTypes as $empType): ?>
                                                            <option value="<?= $empType['id'] ?>"
                                                                <?= old('employment_type_id') == $empType['id'] ? 'selected' : '' ?>>
                                                                <?= $empType['name'] ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('employment_type_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="appoint_date" class="form-label">Date of
                                                            Appointment
                                                            <span class="text-danger">*</span></label>
                                                        <input type="date" type="appoint_date" id="appoint_date"
                                                            name="appoint_date" value="<?= old('appoint_date') ?>"
                                                            required class="form-control">
                                                        <?= error('appoint_date') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                        <!-- Step 3 -->
                                        <h6>Emergency Contact</h6>
                                        <section x-cloak>
                                        <i class="mb-5" style="color: #608acf;">Complete this form with the emergency contact data of staff</i class="mb-5">			
                                            <div class="row mt-4">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="first_name" class="form-label">First Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="first_name" name="first_name"
                                                            value="<?= old('first_name') ?>" required autofocus
                                                            autocomplete="off" class="form-control"
                                                            placeholder="First Name">
                                                        <?= error('first_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="last_name" class="form-label">Last Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="last_name" name="last_name"
                                                            value="<?= old('last_name') ?>" required autofocus
                                                            autocomplete="off" class="form-control"
                                                            placeholder="Last Name">
                                                        <?= error('last_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="other_names" class="form-label">Phone Number</label>
                                                        <input type="text" id="other_names" name="other_names"
                                                            value="<?= old('other_names') ?>" autofocus
                                                            autocomplete="off" class="form-control"
                                                            placeholder="Other Names">
                                                        <?= error('other_names') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="email_address" class="form-label">Email Address</label>
                                                        <input type="email" id="email_address" name="email_address"
                                                            value="<?= old('other_names') ?>" autofocus
                                                            autocomplete="off" class="form-control"
                                                            placeholder="Email Address">
                                                        <?= error('email_address') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="role" class="form-label"> Relationship <span
                                                                class="text-danger">*</span> </label>
                                                        <select class="form-select required"
                                                            value="<?= old('role') ?>" id="relationship" name="relationship"
                                                            required>
                                                            <option value="">Select</option>
                                                            <option value="Wife">Wife</option>
                                                            <option value="Husband">Husband</option>
                                                            <option value="Mother">Mother</option>
                                                            <option value="Father">Father</option>
                                                            <option value="Sibling">Sibling</option>
                                                        </select>
                                                        <?= error('relationship') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="other_names" class="form-label">Digital Address</label>
                                                        <input type="text" id="other_names" name="other_names"
                                                            value="<?= old('other_names') ?>" autofocus
                                                            autocomplete="off" class="form-control"
                                                            placeholder="Digital Address">
                                                        <?= error('other_names') ?>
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

        $.validator.addMethod("ghanaCardFormat", function(value, element) {
            let ghanaCardRegex = /^GHA-\d{9}-\d$/;
            let idType = document.querySelector('#id_type').value

            if (idType === 'Ghana Card') {

                return ghanaCardRegex.test(value)
            } else {
                return true
            }

        }, "Invalid Ghana Card format! Eg: GHA-123456789-0");



        $(".validation-wizard").steps({
                headerTag: "h6",
                bodyTag: "section",
                autoFocus: true,
                titleTemplate: '<span class="step">#index#</span> #title#',
                labels: {
                    finish: "Create Staff",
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



                    let billType = document.querySelector('#bill-select').value
                   

                        if (billType.length == 0) {
                            $("#billTypeError").show(); // Show error message
                        
                            // Prevent step change
                        } else {
                            $("#billTypeError").hide(); // Hide error message
                            // Allow step change
                        }
            

                    let buttons = $('ul[aria-label=Pagination]').children().find('a');

                    if (buttons[2].text === 'Generate Bill') {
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
                                text: "Generate Bill"
                            }))
                            .appendTo("ul[aria-label=Pagination]");


                    } else {
                        alert('Please click on Generate Bill button')
                        return;
                    }



                    $(".validation-wizard").submit()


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
                    id_number: {
                        ghanaCardFormat: true
                    },
                    countryselect: {
                        required: true
                    }




                }
            })
    </script>

    <!-- Personal Tab -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createstaff', () => ({
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                estatesFound: false,
                errorMessage: '',
                client_id: null,
                estate_id: null,
                loading: false,
                billTypes: [],
                bill_type: null,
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

                    const billSelect = new Choices('#bill-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search',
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
							userSelect.setChoices([{ value: user.id, label: user.text }], 'value', 'label', false);
						});
					})
					.catch(error => {
						console.log(error)
					});
		
				
		
				
				// Search function to fetch users
				const searchUsers = (query) => {
					fetch(`../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`)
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
				userSelect.passedElement.element.addEventListener('search', debounce(function(event) {
					if (event.detail.value.length >= 1) {
						searchUsers(event.detail.value);
					}
				}, 500));
		
		
				// Add event listener to get selected user
				userSelect.passedElement.element.addEventListener('change', function(event) {
					const id = userSelect.getValue(true)
		
					fetch(`../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`)
						.then(response => response.json())
						.then(data => {
		
							let firstName = document.querySelector('#first_name')
							let otherNames = document.querySelector('#other_names')
							let lastName = document.querySelector('#last_name')
							let email = document.querySelector('#email-address')
							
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

                    // Add event listener to get the selected bill type 
                    billSelect.passedElement.element.addEventListener('change', function(event) {

                        const btype = billSelect.getValue()
                        const id = btype.value



                        self.billTypeSelected(id)

                    });

                },

          

                getDepartmentPositions(e) {
                    const id = e.target.value

                    fetch(
                            `../../includes/sys-admin/hr/staff/api/getPositionsByDepartmentApi.php?id=${id}`)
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


                billTypeSelected(id) {
                    let owner = document.querySelector('#user-select')
                    // let billType = e.target.value
                    let billType = id
                    let client = owner.value
                    let estate = this.estate_id


                    // get bill summary data
                    this.loading = true
                    this.billingSummary = {}

                    if (owner && estate) {

                        fetch(
                                `../../includes/sys-admin/billings/api/getBillingSummaryApi.php?client_id=${client}&estate_id=${estate}&bill_type=${billType}`
                            )
                            .then(response => response.json())
                            .then(data => {

                                let firstName = document.querySelector('#first_name')
                                let otherNames = document.querySelector('#other_names')
                                let lastName = document.querySelector('#last_name')
                                let email = document.querySelector('#email-address')
                                let phone = document.querySelector('#phone')

                                let address = document.querySelector('#residential-address')
                                let country = document.querySelector('#country')
                                let ghanaPost = document.querySelector('#ghana_post')
                                let notifyVia = document.querySelector('#notify_via')
                                let idType = document.querySelector('#id_type')
                                let idNumber = document.querySelector('#id_number')

                                this.billingSummary = data
                                let billYear = document.querySelector('#bill_year')
                                this.billingSummary.bill_year = billYear.value

                            })
                            .catch(error => {
                                console.log(error)
                            })
                            .finally(error => this.loading = false)

                    } else {
                        // get bill type
                        fetch(
                                `../../includes/sys-admin/billings/bill-types/api/showBillTypeApi.php?id=${billType}`
                            )
                            .then(response => response.json())
                            .then(data => {

                                let firstName = document.querySelector('#first_name')
                                let otherNames = document.querySelector('#other_names')
                                let lastName = document.querySelector('#last_name')
                                let email = document.querySelector('#email-address')

                                let address = document.querySelector('#residential-address')
                                let country = document.querySelector('#country')
                                let ghanaPost = document.querySelector('#ghana_post')
                                let notifyVia = document.querySelector('#notify_via')
                                let idType = document.querySelector('#id_type')
                                let idNumber = document.querySelector('#id_number')

                                let fullName =
                                    `${firstName.value} ${otherNames.value} ${lastName.value}`
                                this.billingSummary.client = fullName
                                this.billingSummary.bill_type = data.data.name
                                this.billingSummary.bill_fee = data.data.fee
                                let billYear = document.querySelector('#bill_year')
                                this.billingSummary.bill_year = billYear.value



                            })
                            .catch(error => {
                                console.log(error)
                            })
                            .finally(error => this.loading = false)
                    }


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
