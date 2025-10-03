<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/showOwner.php'; // show selected owner
$title = 'Edit Property Owner - SHC Office Automation System'; // title in <head></head> tag
?>


<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
    <?php include '../../layouts/admin/navbar.php'; // navbar content ?>
    <?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <h2 class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                Edit Property Owner
            </h2>

            <!-- Profile form -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6">
                <form action="./../../includes/sys-admin/estate/updateEstateOwner.php?id=<?= $owner['id'] ?>" method="post">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6"x-data="{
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
                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="first_name" class="block text-gray-700 text-sm font-medium mb-2">First Name
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="first_name" name="first_name" 
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                               value="<?= old('first_name', $owner['first_name']) ?>" required  autofocus autocomplete="off" placeholder="Enter first name">
                                <?= error('first_name') ?>
                            </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="last_name" class="block text-gray-700 text-sm font-medium mb-2">Last Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="last_name" name="last_name" placeholder="Enter last name"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                value="<?= old('last_name', $owner['last_name']) ?>"  autocomplete="off" required>
                                <?= error('last_name') ?>
                            </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="other" class="block text-gray-700 text-sm font-medium mb-2">Other
                                names</label>
                            <input type="text" id="other" name="other_names"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                value="<?= old('other_names', $owner['other_names']) ?>"  autocomplete="off" placeholder="Enter other names">
                                <?= error('other_names') ?>
                            </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email
                                <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required value="<?= old('email', $owner['email']) ?>"  autocomplete="off" placeholder="Enter email">
                                <?= error('email') ?>
                            </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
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

                        
                            <div class="mb-4 max-sm:col-span-6 md:col-span-2">
                            <label for="notify_via"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Notify user via 
                                 <span class="text-red-500">*</span></label>
                            <select id="notify_via" name="notify_via" value="<?= old('notify_via', $owner['notify_via']) ?>"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="E-mail" <?= $owner['notify_via'] === 'E-mail' ? 'selected' : '' ?>>E-mail</option>
                                <option value="SMS" <?= $owner['notify_via'] === 'SMS' ? 'selected' : '' ?>>SMS</option>
                                <option value="Both" <?= $owner['notify_via'] === 'Both' ? 'selected' : '' ?>>Both SMS and E-mail</option>
                            </select>
                            <?= error('notify_via') ?>
                        </div> 
                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="gh_post" class="block text-gray-700 text-sm font-medium mb-2">Ghana Post <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="gh_post" value="<?= old('ghana_post', $owner['ghana_post']) ?>" autocomplete="off" name="ghana_post" required placeholder="Enter Ghana post" 
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                                <?= error('gh_post') ?>
                            </div>
                        <div class="mb-4 max-sm:col-span-6 md:col-span-2">
                            <label for="address" class="block text-gray-700 text-sm font-medium mb-2">Address <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="address" name="address" value="<?= old('address', $owner['address']) ?>" autocomplete="off"  required placeholder="Enter address" 
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                                <?= error('address') ?>
                            </div>

                      
                            <div class="mb-4 max-sm:col-span-6 md:col-span-2">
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
                        
                           <div class="mb-4 max-sm:col-span-6 md:col-span-3">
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
                        
                        <div class="mb-4 max-sm:col-span-6 md:col-span-3">
                            <label for="id_number"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ID Number
                                 <span class="text-red-500">*</span></label>
                            <input id="id_number" name="id_number" type="text" value="<?= old('id_number', $owner['id_number']) ?>"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                               
                            <?= error('id_number') ?>
                        </div> 


                        <div class="col-span-6 flex items-center justify-end mt-6">
                            <button type="submit" :disabled="errorMessage.length > 0"
                                class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                Save
                            </button>
                        </div>

                    </section>
                </form>
            </div>
            <!--  End create staff member form -->
        </div>
    </div>

    <?php include('../../layouts/admin/scripts.php') ?>
    <script src="./../../resources/js/int-tel-input.min.js"></script>
</body>

</html>
