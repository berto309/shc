<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/showOwner.php'; // show selected owner
$title = 'Edit Property Owner - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../estates/property-owners.php">Property Owners</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Edit Property Owner</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Edit Property Owner</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box" x-data="owner">
                                <form class="form"
                                    action="./../../includes/sys-admin/estate/updateEstateOwner.php?id=<?= $owner['id'] ?>"
                                    method="post">
                                    <div class="box-body">
                                        <h4 class="box-title text-info mb-0"><i class="ti-user me-15"></i>Owner Personal
                                            Info</h4>
                                        <hr class="my-15">
                                        <div class="row">
                                            <?php if(!in_array(old('owner_title', $owner['owner_title']), $ownerTitles)): ?>
											<div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="owner_title" class="form-label">Title <span
                                                            class="text-danger">*</span></label>
                                                    <select @change="otherNameSelected" class="form-select required" id="owner_title"
                                                        name="owner_title" required>
                                                        <option value="">Select</option>
                                                        <?php foreach($ownerTitles as $title): ?>
                                                        <option value="<?= $title ?>"
                                                            <?= $title === 'Others' ?  'selected' : '' ?>>
                                                            <?= $title ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?= error('owner_title') ?>
                                                </div>
                                            </div>
											<?php else: ?>
											<div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="owner_title" class="form-label">Title<span
                                                            class="text-danger">*</span></label>
                                                    <select @change="otherNameSelected" class="form-select required" id="owner_title"
                                                        name="owner_title" required>
                                                        <option value="">Select</option>
                                                         <?php foreach($ownerTitles as $title): ?>
                                                            <option value="<?= $title ?>"
                                                                <?= old('owner_title', $owner['owner_title']) === $title ? 'selected' : '' ?>>
                                                                <?= $title ?></option>
                                                            <?php endforeach ?>
                                                    </select>
                                                    <?= error('owner_title') ?>
                                                </div>
                                            </div>
											<?php endif ?>
                                            <div x-show="showOtherTitle" class="col-md-4">
                                                <div class="form-group">
                                                    <label for="other_title" class="form-label"> Other Title<span
                                                            class="text-danger">*</span> </label>
                                                    <input type="text" value="<?= old('other_title', $owner['owner_title']) ?>" autofocus
                                                        autocomplete="off" placeholder="Enter title"
                                                        class="form-control"
                                                        id="other_title" name="other_title" :required="showOtherTitle"/>
                                                    <?= error('owner_title') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="first_name" class="form-label">First Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="first_name" name="first_name"
                                                        value="<?= old('first_name', $owner['first_name']) ?>" required
                                                        autofocus autocomplete="off" class="form-control"
                                                        placeholder="First Name">
                                                    <?= error('first_name') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="last_name" class="form-label">Last Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="last_name" name="last_name"
                                                        value="<?= old('last_name', $owner['last_name']) ?>" required
                                                        autofocus autocomplete="off" class="form-control"
                                                        placeholder="Last Name">
                                                    <?= error('last_name') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="other_names" class="form-label">Other Names</label>
                                                    <input type="text" id="other_names" name="other_names"
                                                        value="<?= old('other_names', $owner['other_names']) ?>"
                                                        autofocus autocomplete="off" class="form-control"
                                                        placeholder="Other Names">
                                                    <?= error('other_names') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="email" class="form-label">E-mail <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" type="email" id="email"
                                                        name="email" value="<?= old('email', $owner['email']) ?>"
                                                        required autofocus autocomplete="off" class="form-control"
                                                        placeholder="E-mail">
                                                    <?= error('email') ?>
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
                                                <div class="form-group">
                                                    <label for="notify_via" class="form-label">Notify user via <span
                                                            class="text-danger">*</span></label>
                                                    <select id="notify_via" name="notify_via"
                                                        value="<?= old('notify_via') ?>" class="form-select" required>
                                                        <option value="">Select</option>
                                                        <option value="<?= EMAIL ?>"
                                                            <?= $owner['notify_via'] === EMAIL ? 'selected' : '' ?>>
                                                            <?= EMAIL ?></option>
                                                        <option value="<?= SMS ?>"
                                                            <?= $owner['notify_via'] === SMS ? 'selected' : '' ?>>
                                                            <?= SMS ?></option>
                                                        <option value="<?= BOTH ?>"
                                                            <?= $owner['notify_via'] === BOTH ? 'selected' : '' ?>>
                                                            <?= BOTH ?></option>
                                                    </select>
                                                    <?= error('notify_via') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="ghana_post" class="form-label">Ghana Post <span
                                                            class="text-danger">*</span></label>
                                                    <input type="tel" type="ghana_post" id="ghana_post"
                                                        name="ghana_post"
                                                        value="<?= old('ghana_post', $owner['ghana_post']) ?>"
                                                        autofocus autocomplete="off" class="form-control">
                                                    <?= error('ghana_post') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="address" class="form-label">Address <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" type="address" id="address"
                                                        name="address"
                                                        value="<?= old('address', $owner['address']) ?>"
                                                        autocomplete="off" class="form-control">
                                                    <?= error('address') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="country-select" class="form-label">Select Nationality
                                                        Country <span class="text-danger">*</span></label>
                                                    <select id="country-select" name="country"
                                                        value="<?= old('country', $owner['country']) ?>"
                                                        class="form-control" required>
                                                        <option value="">Select</option>
                                                    </select>
                                                    <?= error('country') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="id_type" class="form-label">ID Type</label>
                                                    <select id="country" name="id_type"
                                                        value="<?= old('id_type', $owner['id_type']) ?>"
                                                        class="form-select">
                                                        <option value="">Select</option>
                                                        <option value="Ghana Card"
                                                            <?= $owner['id_type'] === 'Ghana Card' ? 'selected' : '' ?>>
                                                            Ghana Card</option>
                                                        <option value="Passport"
                                                            <?= $owner['id_type'] === 'Passport' ? 'selected' : '' ?>>
                                                            Passport</option>
                                                    </select>
                                                    <?= error('id_type') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="id_number" class="form-label">ID Number </label>
                                                    <input type="text" type="id_number" id="id_number"
                                                        name="id_number"
                                                        value="<?= old('id_number', $owner['id_number']) ?>"
                                                        autocomplete="off" class="form-control">
                                                    <?= error('id_number') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.box-body -->
                                    <div class="box-footer">
                                        <a href="javascript:history.go(-1)" type="button"
                                            class="btn btn-warning me-1">
                                            Cancel
                                        </a>
                                        <input type="submit" class="btn btn-primary"
                                            :disabled="errorMessage.length > 0" value="Submit" />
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
            Alpine.data('owner', () => ({
                phoneNumber: '<?= old('phone', $owner['phone']) ?>',
                countryCode: '',
                responseMessage: '',
                showOtherTitle: <?= !in_array(old('owner_title', $owner['owner_title']), $ownerTitles) ? 'true' : 'false' ?>,
                errorMessage: '',
                iti: null,
                init() {
                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    // Set initial phone number after initializing intlTelInput



                    this.countryCode = '<?= old('country_code', $owner['country_code']) ?>'
                    this.iti.setNumber(this.phoneNumber);

                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });

                    const self = this

                    const countrySelect = new Choices('#country-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for country',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });

                    // Load  countries when the page load
                    fetch('../../includes/sys-admin/countries/getCountries.php')
                        .then(response => response.json())
                        .then(data => {

                            const countries = Object.values(data.data);

                            countries.forEach(country => {
                                countrySelect.setChoices([{
                                    value: country,
                                    label: country
                                }], 'value', 'label', false);
                            });

                            countrySelect.setChoiceByValue(
                                '<?= old('country', $owner['country']) ?>')
                        })
                        .catch(error => {
                            console.log(error)
                        });

                },

				otherNameSelected(e) {

                    if(e.target.value !== '' && e.target.value === 'Others') {
                        this.showOtherTitle = true
                    } else {
                        this.showOtherTitle = false 
                        let otherTitle = document.querySelector('#other_title')
                        otherTitle.value = ''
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
                },

                handleSubmit(event) {
                    if (!this.iti.isValidNumber()) {
                        event.preventDefault();
                        alert('Invalid phone number.');
                    }
                }
            }))
        })
    </script>

</body>

</html>
