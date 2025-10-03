<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/setEstateFormData.php';
require_once '../../includes/sys-admin/estate/showEstate.php';
$title = 'Edit Estate - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>


<body class="">
    <?php include '../../layouts/admin/navbar.php'; // navbar content ?>
    <?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <div class="flex justify-between items-center">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Estate - <?= $estateOwnerInfo['account_no'] ?>
                </h2>

                <a href="./estates.php"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Estates
                </a>

            </div>
            <?php if(isset($_SESSION['errors'])) :?>
            <?php foreach($_SESSION['errors'] as $key => $error): ?>
                <?php foreach($error as $key => $err): ?>
                 <ul>
                 <li class="text-red-500 font-semibold text-sm"><?= $err ?></li>
                 </ul>
               <?php endforeach ?> 
            <?php endforeach ?>
            <?php endif ?>
            
            <!-- start of stepper -->
                <div id="formWizard" class="py-6" x-data="{ hideRestOfForms: false }">
                    <div
                                class="flex items-center w-full text-sm font-medium text-center text-gray-500 dark:text-gray-400 sm:text-base">
                                <div id="step-indicator-personal"
                                    class="step step-active flex md:w-full items-center sm:after:content-[''] after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:hidden sm:after:inline-block after:mx-6 xl:after:mx-10 dark:after:border-gray-700">
                                    <span
                                        class="flex items-center after:content-['/'] sm:after:hidden after:mx-2 after:text-gray-200 dark:after:text-gray-500">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 me-2.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                                        </svg>
                                        Owner
                                        <span class="hidden sm:inline-flex sm:ms-2">Info</span>
                                    </span>
                                </div>
                                <div id="step-indicator-location"
                                    class="step flex md:w-full items-center after:content-[''] after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:hidden sm:after:inline-block after:mx-6 xl:after:mx-10 dark:after:border-gray-700">
                                    <span
                                        class="flex items-center after:content-['/'] sm:after:hidden after:mx-2 after:text-gray-200 dark:after:text-gray-500">
                                        <span class="me-2">2</span>
                                        Location
                                        <span class="hidden sm:inline-flex sm:ms-2">Info</span>
                                    </span>
                                </div>

                                <div id="step-indicator-property" class="step flex items-center">
                                    <span class="me-2">3</span>
                                    Property
                                    <span class="hidden sm:inline-flex sm:ms-2">Info</span>
                                </div>
                            </div>
            
                    <div class="form-step active-step pt-8" id="step-personal">
                        <div class="p-8 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed">
                            <form method="post" action="./../../includes/sys-admin/estate/updateEstateOwnerAtEstate.php?id=<?= $owner['id'] ?>&estate=<?= $estateOwnerInfo['account_no'] ?>">
                                <section class="grid md:grid-cols-6 gap-5" x-data="{
                                    phoneNumber: '<?= old('phone', $owner['phone']) ?>',
                                    countryCode: '',
                                    responseMessage: '',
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
                                            this.countryCode  = countryData.iso2;
                                
                                        });
                                    },
                                    validatePhoneNumber() {
                                            const countryData = this.iti.getSelectedCountryData();
                                            if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
                                            
                                                this.phoneNumber =  this.iti.getNumber()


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
                                            
                                                if(countryData.iso2 === 'gh') {
                                                    const dialCode = countryData.dialCode;
                                                    this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                                                
                                                }
                                            
                                            }
                                        },
                                
                                    handleSubmit(event) {
                                        if (!this.iti.isValidNumber()) {
                                            event.preventDefault();
                                            alert('Invalid phone number.');
                                        }
                                    }
                                    }">
                                            <div class="mb-4 md:col-span-2 ">
                                        <label for="first_name" class="block text-gray-700 text-sm font-medium mb-2">First Name
                                            <span class="text-red-500">*</span></label>
                                        <input type="text" id="first_name" name="first_name" 
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        value="<?= old('first_name', $owner['first_name']) ?>" required  autofocus autocomplete="off" placeholder="Enter first name">
                                            <?= error('first_name') ?>
                                    </div>

                                    <div class="mb-4 md:col-span-2 ">
                                        <label for="last_name" class="block text-gray-700 text-sm font-medium mb-2">Last Name <span
                                                class="text-red-500">*</span></label>
                                        <input type="text" id="last_name" name="last_name" placeholder="Enter last name"
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            value="<?= old('last_name', $owner['last_name']) ?>"  autocomplete="off" required>
                                            <?= error('last_name') ?>
                                    </div>

                                    <div class="mb-4 md:col-span-2 ">
                                        <label for="other" class="block text-gray-700 text-sm font-medium mb-2">Other
                                            names</label>
                                        <input type="text" id="other" name="other_names"
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            value="<?= old('other_names', $owner['other_names']) ?>"  autocomplete="off" placeholder="Enter other names">
                                            <?= error('other_names') ?>
                                    </div>

                                    <div class="mb-4 md:col-span-2  ">
                                        <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email
                                            <span class="text-red-500">*</span></label>
                                        <input type="email" id="email" name="email"
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required value="<?= old('email', $owner['email']) ?>"  autocomplete="off" placeholder="Enter email">
                                            <?= error('email') ?>
                                    </div>

                                    <div class="mb-4 md:col-span-2  ">
                                        <label for="phone" class="block text-gray-700 text-sm font-medium mb-2">Phone
                                            <span class="text-red-500">*</span></label>
                                            <input type="tel" x-ref="phoneInput" id="phone"  @input="validatePhoneNumber"
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required autocomplete="off">
                                            <input type="hidden" name="phone" x-model="phoneNumber" value="<?= old('phone', $owner['phone']) ?>" />
                                            <input type="hidden" name="country_code" x-model="countryCode" value="<?= old('country_code', $owner['country_code']) ?>"/>
                                            <p class='text-sm text-red-600 font-medium mt-1' x-text="errorMessage"></p>
                                            <?= error('phone') ?>
                                        
                                        </div>

                                    
                                        <div class="mb-4 md:col-span-2">
                                        <label for="notify_via"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Notify user via 
                                            <span class="text-red-500">*</span></label>
                                        <select id="notify_via" name="notify_via" value="<?= old('notify_via', $owner['notify_via']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required>
                                            <option value="">Select</option>
                                            <option value="<?= EMAIL ?>" <?= $owner['notify_via'] === EMAIL ? 'selected' : '' ?>><?= EMAIL ?></option>
                                            <option value="<?= SMS ?>" <?= $owner['notify_via'] === SMS ? 'selected' : '' ?>><?= SMS ?></option>
                                            <option value="<?= BOTH ?>" <?= $owner['notify_via'] === BOTH ? 'selected' : '' ?>><?= BOTH ?></option>
                                        </select>
                                        <?= error('notify_via') ?>
                                    </div> 
                                    <div class="mb-4 md:col-span-2 ">
                                        <label for="gh_post" class="block text-gray-700 text-sm font-medium mb-2">Ghana Post <span
                                                class="text-red-500">*</span></label>
                                        <input type="text" id="gh_post" value="<?= old('ghana_post', $owner['ghana_post']) ?>" autocomplete="off" name="ghana_post" required placeholder="Enter Ghana post" 
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                                            <?= error('gh_post') ?>
                                    </div>
                                    
                                    <div class="mb-4 md:col-span-2">
                                        <label for="address" class="block text-gray-700 text-sm font-medium mb-2">Address <span
                                                class="text-red-500">*</span></label>
                                        <input type="text" id="address" name="address" value="<?= old('address', $owner['address']) ?>" autocomplete="off"  required placeholder="Enter address" 
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                                            <?= error('address') ?>
                                        </div>

                                
                                        <div class="mb-4 md:col-span-2">
                                        <label for="countries"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select Nationality country
                                            <span class="text-red-500">*</span></label>
                                        <select id="countries" name="country" value="<?= old('country', $owner['country']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required>
                                            <option value="">Choose a country</option>
                                            <option value="United States of America" <?= old('country', $owner['country']) === 'United States of America' ? 'selected' : '' ?>>United States</option>
                                            <option value="Canada"  <?= old('country', $owner['country']) === 'Canada' ? 'selected' : '' ?>>Canada</option>
                                            <option value="France"  <?= old('country', $owner['country']) === 'France' ? 'selected' : '' ?>>France</option>
                                            <option value="Germany"  <?= old('country', $owner['country']) === 'Germany' ? 'selected' : '' ?>>Germany</option>
                                            <option value="Ghana"  <?= old('country', $owner['country']) === 'Ghana' ? 'selected' : '' ?>>Ghana</option>
                                        </select>
                                        <?= error('country') ?>
                                    </div> 

                                    <div class="mb-4 md:col-span-2">
                                        <label for="id_type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ID Type
                                            <span class="text-red-500">*</span></label>
                                        <select id="id_type" name="id_type" value="<?= old('id_type') ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required>
                                            <option value="">Select</option>
                                            <option value="Ghana Card" <?= $owner['id_type'] === 'Ghana Card' ? 'selected' : '' ?>>Ghana Card</option>
                                            <option value="Passport"  <?= $owner['id_type'] === 'Passport' ? 'selected' : '' ?>>Passport</option>
                                        </select>
                                        <?= error('id_type') ?>
                                    </div> 
                                    
                                    <div class="mb-4 md:col-span-2">
                                        <label for="id_number"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ID Number
                                            <span class="text-red-500">*</span></label>
                                        <input id="id_number" name="id_number" type="text" value="<?= old('id_number', $owner['id_number']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required>
                                        
                                        <?= error('id_number') ?>
                                    </div> 
                                    <div class="col-span-6 flex items-center justify-end mt-6">
                                        <button :disabled="errorMessage.length > 0"
                                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                            Save
                                        </button>
                                    </div>

                                </section>
                            </form>
                        </div>
                        <!-- Other fields... -->
                        <div class="flex justify-end items-center pt-5">
                            <button data-next="step-location" type="button"
                                class="btn-next text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                Next
                            </button>
                        </div>
                    </div>
                            
                    <form action="./../../includes/sys-admin/estate/updateEstate.php?id=<?= $estateOwnerInfo['account_no'] ?>" method="post" enctype="multipart/form-data">
                            
                            <!-- Step 2: Location Info -->
                            <div class="form-step hidden" id="step-location">
                                <!-- Fields for Location Info... -->
                                <!-- regions -->
                                <section class="grid md:grid-cols-6 gap-5 pt-5">

                                    <!-- regions -->
                                    <div class="mb-4 md:col-span-3" x-data="{
                                        init() {
                                    
                                                const estateSelect = new Choices('#estate-select', {
                                                    removeItemButton: true,
                                                    duplicateItemsAllowed: false,
                                                    noResultsText: 'No results found',
                                                    noChoicesText: 'No choices to choose from',
                                                    itemSelectText: 'Select',
                                                    searchPlaceholderValue: 'Search for estate',
                                                    placeholder: true,
                                                    placeholderValue: 'Select',
                                                    shouldSort: false,
                                                    allowHTML: true
                                                });
                                                const regionSelect = new Choices('#region-select', {
                                                    removeItemButton: true,
                                                    searchResultLimit: 10,
                                                    renderChoiceLimit: 10,
                                                    duplicateItemsAllowed: false,
                                                    noResultsText: 'No results found',
                                                    noChoicesText: 'No choices to choose from',
                                                    itemSelectText: 'Select',
                                                    searchPlaceholderValue: 'Search for estate owner',
                                                    placeholder: true,
                                                    placeholderValue: 'Select',
                                                    shouldSort: false,
                                                    searchFloor: 1,
                                                    allowHTML: true
                                                });
                                    
                                    
                                    
                                                // Load the regions when the page loads
                                                fetch('../../includes/sys-admin/regions/api/getRegionsApi.php')
                                                    .then(response => response.json())
                                                    .then(data => {
                                    
                                                        if (data.success) {
                                    
                                                            data.data.forEach(region => {
                                                                regionSelect.setChoices([{ value: region.id, label: region.name }], 'value', 'label', false);
                                                            });
                                    
                                                            regionSelect.setChoiceByValue(<?= $estateOwnerInfo['region_id'] ?>)
                                    
                                    
                                                        } else {
                                    
                                                            console.log(data.error)
                                                        }
                                                    })
                                                    .catch(error => {
                                                        console.log(error)
                                                    });
                                    
                                    
                                                // Load the selected estate when the page loads
                                                fetch('../../includes/sys-admin/estate/api/getEstateCodeApi.php?id=<?= $estateOwnerInfo['estate_code_id']?>')
                                                    .then(response => response.json())
                                                    .then(data => {
                                                        
                                                        if (data.success) {
                                                        
                                                            estateSelect.clearStore()

                                                            let items = []
                                                            items.push(data.data)
                            
                                                            estateSelect.setChoices(items.map(item => ({ value: item.id, lable: item.name })), 'value', 'lable', true);
                                    
                                                            estateSelect.setChoiceByValue(<?= $estateOwnerInfo['estate_code_id'] ?>)
                                    
                                    
                                                        } else {
                                    
                                                            console.log(data.error)
                                                        }
                                                    })
                                                    .catch(error => {
                                                        console.log(error)
                                                    });
                                    
                                                // Add estates of a region when a region is selected
                                                regionSelect.passedElement.element.addEventListener('change', function(event) {
                                                    const id = regionSelect.getValue(true)
                                    
                                                    // Load estates when a region is selected
                                                    fetch(`../../includes/sys-admin/regions/api/getEstatesInRegionApi.php?id=${id}`)
                                                        .then(response => response.json())
                                                        .then(data => {
                                                            if (data.success) {
                                                                estateSelect.clearStore()
                                    
                                                                const items = data.data
                                    
                                                                estateSelect.setChoices(items.map(item => ({ value: item.id, lable: item.name })), 'value', 'lable', true);
                                    
                                    
                                                            } else {
                                    
                                                                console.log(data.error)
                                                            }
                                                        })
                                                        .catch(error => {
                                                            console.log(error)
                                                        });
                                                });
                                    
                                            },
                                    
                                    }" x-cloak>
                                        <label for="region-select"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"> Region <span
                                                class="text-red-500">*</span></label>
                                        <select id="region-select" name="region_id" value="<?= old('region_id') ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required>
                                            <option value="">Select</option>
                                        </select>
                                        <?= error('region_id') ?>
                                    </div>

                                    <!-- estate name  -->
                                    <div class="mb-4 md:col-span-3">
                                        <label for="estate-select"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Estate
                                            Name <span class="text-red-500">*</span></label>

                                        <select id="estate-select" name="estate_code_id" value="<?= old('estate_code_id') ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required>
                                            <option value="">Select</option>
                                        </select>
                                        <?= error('estate_code_id') ?>
                                    </div>
                                     <!-- street name -->
                                     <div class="mb-4 md:col-span-3 ">
                                        <label for="street-name"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Street
                                            Name</label>
                                        <input type="text" id="street-name" name="street_name"
                                            value="<?= old('street_name', $estateOwnerInfo['street_name']) ?>"
                                            autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Enter street name" />
                                        <?= error('street_name') ?>
                                    </div>
                                    <!-- street number -->
                                    <div class="mb-4 md:col-span-3 ">
                                        <label for="street-number"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Street
                                            Number</label>
                                        <input type="text" id="street-number" name="street_number"
                                            value="<?= old('street_number', $estateOwnerInfo['street_number']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Enter street number" />
                                        <?= error('street_number') ?>
                                    </div>



                                    <!-- ghana post -->
                                    <div class="mb-4 md:col-span-3">
                                        <label for="ghana-post"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ghana Post
                                            (GPS)</label>
                                        <input type="text" id="ghana-post"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            name="estate_gh_post"
                                            value="<?= old('estate_gh_post', $estateOwnerInfo['estate_gh_post']) ?>"
                                            autocomplete="off" placeholder="Enter ghana post" />
                                        <?= error('estate_gh_post') ?>
                                    </div>

                                    <!-- Property Address -->
                                    <div class="mb-4 md:col-span-3">
                                        <label for="property-address"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Property
                                            Address <span class="text-red-500">*</span></label>
                                        <input type="text" id="property-address" name="estate_address"
                                            value="<?= old('estate_address', $estateOwnerInfo['estate_address']) ?>"
                                            autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required placeholder="Enter property address" />
                                        <?= error('estate_address') ?>
                                    </div>
                                    <div class="mb-4 md:col-span-2">
                                        <label for="plot_no"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plot
                                            Number <span class="text-red-500">*</span></label>
                                        <input type="text" name="plot_no" id="plot_no"
                                            value="<?= old('plot_no', $estateOwnerInfo['plot_no']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('plot_no') ?>
                                    </div>
                                    <!-- block number -->
                                    <div class="mb-4  md:col-span-2">
                                        <label for="block-select"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Block
                                            Number <span class="text-red-500">*</span></label>
                                        <input type="text" name="block_no" id="block_no"
                                            value="<?= old('block_no', $estateOwnerInfo['block_no']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('block_no') ?>
                                    </div>

                                    <!-- Plot Number -->

                                    <!-- house number -->
                                    <div class="mb-4  md:col-span-2">
                                        <label for="house-number"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">House
                                            Number <span class="text-red-500">*</span></label>
                                        <input type="text" name="house_no"
                                            value="<?= old('house_no', $estateOwnerInfo['house_no']) ?>" id="house-number"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required autocomplete="off" placeholder="Enter house number" />
                                        <?= error('house_no') ?>
                                    </div>




                                </section>
                                <div class="flex justify-between mt-10">
                                    <button
                                        class="btn-prev py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                        data-previous="step-personal">
                                        Previous
                                    </button>
                                    <button
                                        class="btn-next text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
                                        data-next="step-property">
                                        Next
                                    </button>
                                </div>
                            </div>
                            <!-- Step 3: Property Info -->
                            <div class="form-step"  id="step-property">
                                <!-- Fields for Property Info... -->
                                <section class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 pt-5" x-data="{
                                 showApartmentInput: false,
                                 showFlatInput: false,
                                 showCompoundInput: false,
                                 showBussCertInput: false,

                                
                                 unitTypeSelected(e){
                                    if(e.target.value === 'Apartment'){

                                        this.showApartmentInput = true
                                        this.showFlatInput = false
                                        this.showCompoundInput = false

                                    } else if(e.target.value === 'Compound') {
                                       
                                       this.showCompoundInput = true
                                       this.showApartmentInput = false
                                       this.showFlatInput = false

                                    } else if(e.target.value === 'Flat') {
                                       
                                       this.showFlatInput = true
                                       this.showCompoundInput = false
                                       this.showApartmentInput = false

                                    } else {
                                       
                                       this.showFlatInput = false
                                       this.showCompoundInput = false
                                       this.showApartmentInput = false

                                    }
                                  
                                 },

                                 validateInput(selector){
                                   let input = document.querySelector(`#${selector}`)

                                   if(input.value < 1 || input.value % 1 !== 0) {
                                       input.setCustomValidity('Please enter a positive number with no decimals')
                                   } else {
                                       input.setCustomValidity('')
                                   }
                                 },
                                
                                 
                                 fileTypeSelected(e){

                                 
                                    if(e.target.value == 1) {
                                       this.showBussCertInput = true
                                    } else {
                                       this.showBussCertInput = false
                                    } 
                                 }
                                }">

                                    <!-- file number -->
                                    <div class="mb-4">
                                        <label for="file-number"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            File Number
                                        </label>
                                        <input type="text" id="file-number" name="file_no"
                                            value="<?= old('file_no', $estateOwnerInfo['file_no']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required placeholder="Enter file number" />
                                        <?= error('file_no') ?>
                                    </div>
                                    <!-- file upload for picture -->
                                    <div class="mb-4">
                                        <label for="picture-upload"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Upload Picture
                                            Of
                                            Property</label>
                                        <input type="file" name="property_img_path" accept="img/png,img/jpeg,img/jpg"
                                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                            aria-describedby="user_avatar_help" id="picture-upload" />
                                        <?= error('property_img_path') ?>
                                    </div>
                                    <!-- document upload -->
                                    <div class="mb-4">
                                        <label for="document-upload"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Document File Upload
                                        </label>
                                        <input type="file" name="document_file_path" accept=".pdf,.docx,.doc"
                                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                            aria-describedby="user_avatar_help" id="document-upload" />
                                    </div>
                                    <!-- property status -->
                                    <div class="mb-4">
                                        <label for="property-status"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Account Status
                                        </label>
                                        <select id="property-status" name="account_status" required
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option value="">Select Status</option>
                                            <option value="Pending"
                                                <?= $estateOwnerInfo['account_status'] === 'Pending' ? 'selected' : ' ' ?>>
                                                Pending</option>
                                            <option value="Active"
                                                <?= $estateOwnerInfo['account_status'] === 'Active' ? 'selected' : ' ' ?>>
                                                Active</option>
                                            <option value="Suspended"
                                                <?= $estateOwnerInfo['account_status'] === 'Suspended' ? 'selected' : ' ' ?>>
                                                Suspended</option>
                                            <option value="Expired"
                                                <?= $estateOwnerInfo['account_status'] === 'Expired' ? 'selected' : ' ' ?>>
                                                Expired</option>
                                        </select>
                                        <?= error('account_status') ?>
                                    </div>
                                    
                                    <!-- file type - from table / database -->
                                    <div class="mb-4">
                                        <label for="file-type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            File Type
                                        </label>
                                        <select id="file-type" name="file_type_id" required
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option value="">Select File Type</option>
                                            <?php foreach($fileTypes as $ftype): ?>
                                            <option value="<?= $ftype['id'] ?>"
                                                <?= $estateOwnerInfo['file_type_id'] == $ftype['id'] ? 'selected' : ' ' ?>>
                                                <?= $ftype['name'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                        <? error('file_type_id') ?>
                                    </div>
                                    <div class="mb-4 md:col-span-1">
                                        <label for="buss-cert"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Business Cert Number </label>
                                        <input type="text" name="buss_cert_no" value="<?= old('buss_cert_no', $estateOwnerInfo['buss_cert_no']) ?>"
                                            id="buss-cert" autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Enter Bussiness Cert no" />
                                        <?= error('buss_cert_no') ?>
                                    </div>
                                    <!-- interest type - from table / database -->
                                    <div class="mb-4">
                                        <label for="property-type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Interest Type
                                        </label>
                                        <select id="property-type" name="property_type_id" required
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option value="">Select Property Type</option>
                                            <?php foreach($propertyTypes as $ptype): ?>
                                            <option value="<?= $ptype['id'] ?>"
                                                <?= $estateOwnerInfo['property_type_id'] == $ptype['id'] ? 'selected' : ' ' ?>>
                                                <?= $ptype['name'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="property-use"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Property use<span class="text-red-500">*</span>
                                        </label>
                                        <select id="property-use" name="property_use" 
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                            <option value="">Select Property Use</option>
                                            <?php foreach($propertyUses as $puse): ?>
                                            <option value="<?= $puse ?>" <?= $estateOwnerInfo['property_use'] === $puse ? 'selected' : ' ' ?>><?= $puse ?></option>
                                            <?php endforeach ?>
                                        </select>
                                        <? error('property_use') ?>
                                    </div>

                                    <div class="mb-4 md:col-span-1">
                                        <label for="plot-size"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plot
                                            Size <span class="text-red-500">*</span></label>
                                        <input type="number" name="plot_size"
                                            value="<?= old('plot_size', $estateOwnerInfo['plot_size']) ?>" id="plot-size"
                                            autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required placeholder="Enter plot size" />
                                        <?= error('plot_size') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="purchase_date"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date of
                                            Purchase <span class="text-red-500">*</span></label>
                                        <input type="date" name="purchase_date"
                                            value="<?= old('purchase_date', $estateOwnerInfo['purchase_date']) ?>"
                                            id="plot_size" autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('purchase_date') ?>
                                    </div>
                                    <!-- category type - from table / database -->
                                    <div class="mb-4">
                                        <label for="category-type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Property Class
                                        </label>
                                        <select id="category-type" name="property_class_id" required
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option value="">Select Property class</option>
                                            <?php foreach($propertyClasses as $pclass): ?>
                                            <option value="<?= $pclass['id'] ?>"
                                                <?= $estateOwnerInfo['property_class_id'] == $pclass['id'] ? 'selected' : ' ' ?>>
                                                <?= $pclass['name'] ?> - GHS <?= $pclass['rate'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <!-- contract type - from table / database -->
                                    <div class="mb-4">
                                        <label for="contract_type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Contract Type <span class="text-red-500">*</span>
                                        </label>
                                        <select id="contract_type" name="contract_type_id" required
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option value="">Select Property Category</option>
                                            <?php foreach($contractTypes as $ctype): ?>
                                            <option value="<?= $ctype['id'] ?>"
                                                <?= $estateOwnerInfo['contract_type_id'] == $ctype['id'] ? 'selected' : ' ' ?>>
                                                <?= $ctype['name'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                        <?= error('contract_type_id') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="purchase_date"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date of
                                            Purchase <span class="text-red-500">*</span></label>
                                        <input type="date" name="purchase_date"
                                            value="<?= old('purchase_date', $estateOwnerInfo['purchase_date']) ?>"
                                            id="purchase_date" autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('purchase_date') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="commencement_date"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date of
                                            Commencement <span class="text-red-500">*</span></label>
                                        <input type="date" name="commencement_date" value="<?= old('commencement_date', $estateOwnerInfo['commencement_date'])  ?>"
                                            id="commencement_date" 
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('commencement_date') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="final_payment_date"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date of
                                            Final Payment</label>
                                        <input type="date" name="final_payment_date" value="<?= old('final_payment_date', $estateOwnerInfo['final_payment_date']) ?>"
                                            id="final_payment_date" 
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('final_payment_date') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="keys_collect_date"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date of
                                            Collection of Keys</label>
                                        <input type="date" name="keys_collect_date" value="<?= old('keys_collect_date', $estateOwnerInfo['keys_collect_date'])  ?>"
                                            id="keys_collect_date" 
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('keys_collect_date') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="purchase_price"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Purchase Price (GHS)<span class="text-red-500">*</span></label>
                                        <input type="number" min="1" name="purchase_price" value="<?= old('purchase_price', $estateOwnerInfo['purchase_price']) ?>"
                                            id="purchase_price" autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('purchase_price') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="lease_period"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Lease Period
                                            (Years) <span class="text-red-500">*</span></label>
                                        <input type="number" name="lease_period"
                                            value="<?= old('lease_period', $estateOwnerInfo['lease_period']) ?>"
                                            id="lease_period" autocomplete="off"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required />
                                        <?= error('lease_period') ?>
                                    </div>

                                    <div class="mb-4">
                                        <label for="unit_type"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Unit Type
                                            <span class="text-red-500">*</span></label>
                                            <select id="unit_type" name="unit_type" @change="unitTypeSelected"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                            <option value="">Select </option>
                                            <?php foreach($unitTypes as $utype): ?>
                                            <option value="<?= $utype ?>" <?= $estateOwnerInfo['unit_type'] == $utype ? 'selected' : ' ' ?>><?= $utype ?></option>
                                            <?php endforeach ?>
                                        </select>
                                        <?= error('unit_type') ?>
                                    </div>
                                   
                               
                                    <div class="mb-4" x-show="showApartmentInput">
                                        <label for="apart_no"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Apartment Number<span class="text-red-500">*</span></label>
                                        <input type="text" placeholder="Enter apartment number"  name="apart_no" min="1" step="1"  value="<?= old('apart_no', $estateOwnerInfo['apart_no']) ?>"
                                            id="apart_no" autocomplete="off" @input="validateInput('apart_no')"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            :required="showApartmentInput" />
                                        <?= error('apart_no') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="unit_no"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Unit Number/Flat Number</label>
                                        <input type="number" placeholder="Enter unit/flat number"  name="unit_no" min="1" step="1"   value="<?= old('unit_no', $estateOwnerInfo['unit_no']) ?>"
                                            id="unit_no" autocomplete="off" @input="validateInput('unit_no')"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            />
                                        <?= error('unit_no') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="compound_no"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Compound Number</label>
                                        <input type="number"  name="compound_no" placeholder="Enter compound number" min="1" step="1"  value="<?= old('compound_no', $estateOwnerInfo['compound_no']) ?>"
                                            id="compound_no" autocomplete="off" @input="validateInput('compound_no')"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                             />
                                        <?= error('compound_no') ?>
                                    </div>
                                    <div class="mb-4">
                                        <label for="room_no"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Room Number</label>
                                        <input type="number"  name="room_no" placeholder="Enter room number" min="1" step="1"   value="<?= old('room_no', $estateOwnerInfo['room_no']) ?>"
                                            id="room_no" autocomplete="off" @input="validateInput('room_no')"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                             />
                                        <?= error('room_no') ?>
                                    </div>

                                </section>
                                <div class="flex justify-between mt-10">
                                    <button
                                        class="btn-prev py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                        data-previous="step-location">
                                        Previous
                                    </button>
                                    <button type="submit"
                                        class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                        Save
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
    <!-- Specific javascript files for this page will be here -->
    <script src="./../../resources/js/country.js"></script>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/create-estate.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>
</body>

</html>
