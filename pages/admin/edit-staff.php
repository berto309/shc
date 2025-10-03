<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Edit Staff Member - SHC Office Automation System'; // title in <head></head> tag
require_once '../../includes/sys-admin/users/staffs/setStaffFormData.php'; // set staff data
require_once '../../includes/sys-admin/users/staffs/showStaff.php'; // show staff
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
                Edit Staff Member
            </h2>

            <!-- Staff Member form -->
            <!-- Staff Member form -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6" x-data="{
                    positions: [],
                    hideConfirmPassword: true,
                    phoneNumber: '<?= old('phone', $staff['phone']) ?>',
                    countryCode: '',
                    errorMessage: '',
                    iti: null,
                    hideNewPassword: true,
                    hideConfirmPassword: true,
                    error: false,
                    password: null,
                    confirm_password: null,
                    init() {
                                    this.iti = intlTelInput(this.$refs.phoneInput, {
                                        utilsScript: `./../../resources/js/utils.js`,
                                          initialCountry: 'gh',
                                         nationalMode: true,
                                       
                                    });

                                     // Set initial phone number after initializing intlTelInput
                                    
                                       
                                  
                                    this.countryCode = '<?= old('country_code', $staff['country_code']) ?>'
                                        this.iti.setNumber(this.phoneNumber);
              
                                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                                        this.validatePhoneNumber();

                                        const countryData = this.iti.getSelectedCountryData();
                                        this.countryCode  = countryData.iso2;
                            
                                    });


                                      fetch(`../../includes/sys-admin/users/staffs/api/getPositionsApi.php`)
                                            .then(response => response.json())
                                            .then(data => {
                                
                                               if(data.success) {
                                                    this.positions = data.data
                                                }
                                            })
                                            .catch(error => {
                                                console.log(error)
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
                    hasError() {
                
                        return this.error = this.password !== this.confirm_password
                    },
                    getDepartmentPositions(e) {
                        const id = e.target.value

                        fetch(`../../includes/sys-admin/users/staffs/api/getPositionsByDepartmentApi.php?id=${id}`)
                                            .then(response => response.json())
                                            .then(data => {
                                
                                               if(data.success) {
                                                    this.positions = data.data
                                                }
                                            })
                                            .catch(error => {
                                                console.log(error)
                                            });
                     }
                    }" x-cloak>
                <form  method="post" action="../../includes/sys-admin/users/staffs/updateStaff.php?id<?= $staff['id'] ?>">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="first_name" class="block text-gray-700 text-sm font-medium mb-2">First Name
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="first_name" name="first_name" value="<?= old('first_name', $staff['first_name']) ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" placeholder="Enter First name">
                                <?= error('first_name') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="last_name" class="block text-gray-700 text-sm font-medium mb-2">Last Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="last_name" name="last_name" value="<?= old('last_name', $staff['last_name']) ?>" placeholder="Enter last name"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" >
                                <?= error('last_name') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="other" class="block text-gray-700 text-sm font-medium mb-2">Other
                                names<span class="text-red-500">*</span></label>
                            <input type="text" id="other" name="other_names" value="<?= old('other_names', $staff['other_names']) ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required="" placeholder="Enter other names">
                                <?= error('other_names') ?>
                        </div>

                        
                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="department"
                                class="block text-gray-700 text-sm font-medium mb-2">Departments<span
                                    class="text-red-500">*</span></label>
                            <select id="department" name="department_id" @change="getDepartmentPositions"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <?php foreach($departments as $depart): ?>
                                    <option value="<?= $depart['id'] ?>" <?= $depart['id'] === old('department_id', $staff['department_id']) ? 'selected' : '' ?>><?= $depart['name'] ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= error('department_id') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="position" class="block text-gray-700 text-sm font-medium mb-2">Position<span
                                    class="text-red-500">*</span></label>
                            <select id="position" name="position_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <template x-for="post in positions">
                                    <option :value="post.id" x-text="post.name" :selected="post.id === <?= old('position_id', $staff['position_id']) ?>"></option>
                                </template>
                            </select>
                            <?= error('position_id') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="level" class="block text-gray-700 text-sm font-medium mb-2">Highest
                                Education Level<span class="text-red-500">*</span></label>
                            <select id="level" name="edu_level"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <?php foreach($eduLevels as $level): ?>
                                    <option value="<?= $level ?>"  <?= old('edu_level', $staff['edu_level']) === $level ? 'selected' : '' ?>><?= $level ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= error('edu_level') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="phone" class="block text-gray-700 text-sm font-medium mb-2">Phone
                                <span class="text-red-500">*</span></label>
                                <input type="tel" x-ref="phoneInput" id="phone"  @input="validatePhoneNumber"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" value="<?= old('phone') ?>">
                                <input type="hidden" name="phone" value="<?= old('phone') ?>" x-model="phoneNumber" />
                                <input type="hidden" name="country_code" value="<?= old('country_code') ?>" x-model="countryCode" />
                                <p class='text-sm text-red-600 font-medium mt-1' x-text="errorMessage"></p>
                                <?= error('phone') ?>
                              
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email
                                <span class="text-red-500">*</span></label>
                                <input type="email"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" value="<?= old('email', $staff['email']) ?>">
                                <?= error('phone') ?>
                              
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="employement-type"
                                class="block text-gray-700 text-sm font-medium mb-2">Employment type<span
                                    class="text-red-500">*</span></label>
                            <select id="employment-type" name="employment_type_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <?php foreach($employmentTypes as $empType): ?>
                                    <option value="<?= $empType['id'] ?>"  <?= old('employment_type_id', $staff['employment_type_id']) == $empType['id'] ? 'selected' : '' ?>><?= $empType['name'] ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= error('employment_type_id') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-3">
                            <label for="employee-type" class="block text-gray-700 text-sm font-medium mb-2">Employee
                                type<span class="text-red-500">*</span></label>
                            <select id="employee-type" name="employee_type_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <?php foreach($employeeTypes as $employeeType): ?>
                                    <option value="<?= $employeeType['id'] ?>" <?= old('employee_type_id', $staff['employee_type_id']) == $employeeType['id'] ? 'selected' : '' ?> ><?= $employeeType['name'] ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= error('employee_type_id') ?>
                        </div>
                        

                        <div class="mb-4 max-sm:col-span-6 md:col-span-3">
                            <label for="date-app" class="block text-gray-700 text-sm font-medium mb-2">Date Of
                                Appointment <span class="text-red-500">*</span></label>
                            <input type="date" id="date-app" name="appoint_date" value="<?= old('appoint_date', $staff['appoint_date']) ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <?= error('appoint_date') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="username" class="block text-gray-700 text-sm font-medium mb-2">Username
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="username" name="username" value="<?= old('username', $staff['username']) ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Enter username" required autocomplete="off">
                                <?= error('username') ?>
                        </div>

                              <!-- New password -->
                              <div class="mb-4 col-span-2">
                            <label for="new_password" class="block text-gray-700 text-sm font-medium mb-2">
                                Password<span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input :type="hideNewPassword ? 'password' : 'text'" id="new_password" name="password"
                                    placeholder="Enter new password" x-model="password" value="<?= old('password') ?>"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    required />
                                <div class="flex items-center absolute inset-y-0 right-0 mr-3 text-sm leading-5">
                                    <svg @click="hideNewPassword = !hideNewPassword"
                                        :class="{ 'block': !hideNewPassword, 'hidden': hideNewPassword }"
                                        class="h-4 text-shc cursor-pointer" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" viewbox="0 0 576 512">
                                        <path fill="currentColor"
                                            d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z">
                                        </path>
                                    </svg>

                                    <svg @click="hideNewPassword = !hideNewPassword"
                                        :class="{ 'hidden': !hideNewPassword, 'block': hideNewPassword }"
                                        class="h-4 text-shc cursor-pointer" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" viewbox="0 0 640 512">
                                        <path fill="currentColor"
                                            d="M320 400c-75.85 0-137.25-58.71-142.9-133.11L72.2 185.82c-13.79 17.3-26.48 35.59-36.72 55.59a32.35 32.35 0 0 0 0 29.19C89.71 376.41 197.07 448 320 448c26.91 0 52.87-4 77.89-10.46L346 397.39a144.13 144.13 0 0 1-26 2.61zm313.82 58.1l-110.55-85.44a331.25 331.25 0 0 0 81.25-102.07 32.35 32.35 0 0 0 0-29.19C550.29 135.59 442.93 64 320 64a308.15 308.15 0 0 0-147.32 37.7L45.46 3.37A16 16 0 0 0 23 6.18L3.37 31.45A16 16 0 0 0 6.18 53.9l588.36 454.73a16 16 0 0 0 22.46-2.81l19.64-25.27a16 16 0 0 0-2.82-22.45zm-183.72-142l-39.3-30.38A94.75 94.75 0 0 0 416 256a94.76 94.76 0 0 0-121.31-92.21A47.65 47.65 0 0 1 304 192a46.64 46.64 0 0 1-1.54 10l-73.61-56.89A142.31 142.31 0 0 1 320 112a143.92 143.92 0 0 1 144 144c0 21.63-5.29 41.79-13.9 60.11z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                            <?= error('password') ?>
                        </div>
                        <!-- Confirm password -->
                        <div class="mb-4 col-span-2">
                            <label for="confirm_password" class="block text-gray-700 text-sm font-medium mb-2">Confirm
                                Password<span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input :type="hideNewPassword ? 'password' : 'text'" id="confirm_password"
                                    name="confirm_password" placeholder="Enter new password" x-model="confirm_password"
                                    value="<?= old('confirm_password') ?>"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    required />
                                <div class="flex items-center absolute inset-y-0 right-0 mr-3 text-sm leading-5">
                                    <svg @click="hideConfirmPassword = !hideConfirmPassword"
                                        :class="{ 'block': !hideConfirmPassword, 'hidden': hideConfirmPassword }"
                                        class="h-4 text-shc cursor-pointer" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" viewbox="0 0 576 512">
                                        <path fill="currentColor"
                                            d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z">
                                        </path>
                                    </svg>

                                    <svg @click="hideConfirmPassword = !hideConfirmPassword"
                                        :class="{ 'hidden': !hideConfirmPassword, 'block': hideConfirmPassword }"
                                        class="h-4 text-shc cursor-pointer" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" viewbox="0 0 640 512">
                                        <path fill="currentColor"
                                            d="M320 400c-75.85 0-137.25-58.71-142.9-133.11L72.2 185.82c-13.79 17.3-26.48 35.59-36.72 55.59a32.35 32.35 0 0 0 0 29.19C89.71 376.41 197.07 448 320 448c26.91 0 52.87-4 77.89-10.46L346 397.39a144.13 144.13 0 0 1-26 2.61zm313.82 58.1l-110.55-85.44a331.25 331.25 0 0 0 81.25-102.07 32.35 32.35 0 0 0 0-29.19C550.29 135.59 442.93 64 320 64a308.15 308.15 0 0 0-147.32 37.7L45.46 3.37A16 16 0 0 0 23 6.18L3.37 31.45A16 16 0 0 0 6.18 53.9l588.36 454.73a16 16 0 0 0 22.46-2.81l19.64-25.27a16 16 0 0 0-2.82-22.45zm-183.72-142l-39.3-30.38A94.75 94.75 0 0 0 416 256a94.76 94.76 0 0 0-121.31-92.21A47.65 47.65 0 0 1 304 192a46.64 46.64 0 0 1-1.54 10l-73.61-56.89A142.31 142.31 0 0 1 320 112a143.92 143.92 0 0 1 144 144c0 21.63-5.29 41.79-13.9 60.11z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                            <span class="text-sm text-red-600 font-medium mb-1" x-show="hasError">New password and
                                confirm password do not match.</span>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-6">
                            <label for="document-upload"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Attachment File Upload
                            </label>
                            <input
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                aria-describedby="user_avatar_help" id="document-upload" type="file">
                        </div>
                        <div class="col-span-6 flex items-center justify-end mt-6">
                            <button type="submit"
                                class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                Create
                            </button>
                        </div>

                    </section>
                </form>
            </div>
            <!--  End create user form -->
            <!--  End staff member form -->
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
    <!-- specific javascript files will be here -->
    <script src="./../../resources/js/int-tel-input.min.js"></script>
</body>

</html>
