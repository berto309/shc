<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Leave Requests - SHC Office Automation System'; // title in <head></head> tag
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
                Create Leave Request
            </h2>

            <!-- Leave form -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6"
                x-data="{
                    allocationLeave: null,
                    leave_days_taken: null,
                    remaining_leave_days: null,
                    commence_date: null,
                    resumption_date: null,
                    alloError: null,
                    init() {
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
                       

                         const delegateSelect = new Choices('#delegate-select', {
                            removeItemButton: true,
                            duplicateItemsAllowed: false,
                            noResultsText: 'No results found',
                            noChoicesText: 'No choices to choose from',
                            itemSelectText: 'Select',
                            searchPlaceholderValue: 'Search for delegates to forward to',
                            placeholder: true,
                            placeholderValue: 'Select', 
                            shouldSort: false,
                            searchFloor: 1,
                            allowHTML: true
                        });

                   
                        fetch('../../includes/sys-admin/users/staffs/api/getStaffListApi.php')
                            .then(response => response.json())
                            .then(data => {
                    
                                data.data.forEach(user => {
                                    userSelect.setChoices([{ value: user.id, label: user.name }], 'value', 'label', false);
                                });
                            })
                            .catch(error => {
                                console.log(error)
                            });
            
                    
                   
                        fetch('../../includes/sys-admin/leaves/api/getLeaveForwardeesApi.php')
                            .then(response => response.json())
                            .then(data => {
                    
                                data.data.forEach(user => {
                                    delegateSelect.setChoices([{ value: user.id, label: user.name }], 'value', 'label', false);
                                });
                            })
                            .catch(error => {
                                console.log(error)
                            });
            
                    


                           // Add event listener to get selected user
                            userSelect.passedElement.element.addEventListener('change', function(event) {
                                    const id = userSelect.getValue(true)
                                

                            }); 

            
                    },
                    checkDiffsBetweenDates() {
                        let aDay = 86400000
                        let commDate = this.commence_date
                        let resumDate = this.resumption_date
                
                        let date1 = new Date(commDate)
                        let date2 = new Date(resumDate)
                
                        if (commDate !== null && resumDate !== null) {
                
                            const diff = Math.floor(
                                (
                                    Date.parse(
                                        resumDate.replace(/-/g, '\/')
                                    ) - Date.parse(
                                        commDate.replace(/-/g, '\/')
                                    )
                                ) / aDay);
                
                            const ldays = this.leave_days_taken
                
                            if (diff != parseInt(ldays)) {
                                this.alloError = 'Difference in dates is not equal to leave days'
                            } else {
                                this.alloError = null
                            }
                
                        }
                
                
                    }
                }" x-init=" $watch('leave_days_taken', function(value) {
                     if (value >= 1) {
                         remaining_leave_days = allocationLeave - value
                
                
                     }
                 })">
                <form method="post" action="../../includes/sys-admin/leaves/createLeaveRequest.php">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                        <div class="mb-4 max-sm:col-span-6 md:col-span-3 ">
                            <label for="employee" class="block text-gray-700 text-sm font-medium mb-2">Employee
                                <span class="text-red-500">*</span></label>
                                <select  name="user_id" id="user-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                <option value="">Select</option>
                            </select x-cloak>
                            <?= error('user_id') ?>
                        </div>

                    

                        <div class="max-sm:col-span-6 md:col-span-3 ">
                            <label for="ltype" class="block text-gray-700 text-sm font-medium mb-2">Leave
                                type<span class="text-red-500">*</span></label>
                                <select id="ltype" name="leave_type" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="Sick Leave" <?= old('leave_type') === 'Sick Leave' ? 'selected' : ''  ?>>Sick Leave</option>
                                <option value="Maternity Leave" <?= old('leave_type') === 'Maternity Leave' ? 'selected' : ''  ?>>Maternity Leave</option>
                                <option value="Vacation Leave" <?= old('leave_type') === 'Vacation Leave' ? 'selected' : ''  ?>>Vacation Leave</option>                
                            </select>
                            <?= error('leave_type') ?>
                        </div>

                        <div class="max-sm:col-span-6 md:col-span-3 mb-4">
                            <label for="commence_date"
                                class="block text-gray-700 text-sm font-medium mb-2">Commencement
                                date<span class="text-red-500">*</span></label>
                            <input type="date" id="commence_date" name="commence_date" value="<?= old('commence_date') ?>"
                                @change="checkDiffsBetweenDates"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                autocomplete="off" />
                            <?= error('commence_date') ?>
                        </div>

                        <div class="max-sm:col-span-6 md:col-span-3 mb-4">
                            <label for="resumption_date"
                                class="block text-gray-700 text-sm font-medium mb-2">Resumption
                                date<span class="text-red-500">*</span></label>
                            <input type="date"  id="resumption_date"
                                name="resume_date"  value="<?= old('resume_date') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                                <?= error('resume_date') ?>
                        </div>

                      

                        <div class="max-sm:col-span-6 md:col-span-3 mb-4">
                            <label for="contact" class="block text-gray-700 text-sm font-medium mb-2">Emergency
                                Contact name<span class="text-red-500">*</span></label>
                            <input type="text" id="contact" name="emerg_name" value="<?= old('emerg_name') ?>"
                                placeholder="Enter emergency contact name"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off">
                                <?= error('emerg_name') ?>
                        </div>

                        <div class="max-sm:col-span-6 md:col-span-3 mb-4">
                            <label for="contact" class="block text-gray-700 text-sm font-medium mb-2">Emergency
                                Contact number<span class="text-red-500">*</span></label>
                            <input type="tel" id="contact" name="emerg_phone" value="<?= old('emerg_phone') ?>"
                                placeholder="Enter emergency contact number"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off">
                                <?= error('emerg_phone') ?>
                        </div>

                        <div class="max-sm:col-span-6 md:col-span-6 mb-4">
                            <label for="delegate" class="block text-gray-700 text-sm font-medium mb-2">Delegation of
                                Authority Name (HoHR/HoD)<span class="text-red-500">*</span></label>
                                <select  name="delegate_id" id="delegate-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                <option value="">Select</option>
                            </select>
                            <?= error('delegate_id') ?>
                        </div>
                        <div class="max-sm:col-span-6 md:col-span-6 mb-4 flex justify-end">
                            <span class="text-red-500 font-semibold text-sm" x-text="alloError"></span>
                            <button type="submit" :disabled="alloError != null"
                                class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
                                :class="{ 'opacity-50': alloError != null }">
                                Create
                            </button>
                        </div>
                        </div>
                    </section>
                </form>
            </div>
            <!--  End leave form -->
        </div>
    </div>
    <?php include '../../layouts/admin/scripts.php'; ?>
    <script src="./../../resources/js/country.js"></script>
    <script src="./../../resources/js/choices.min.js"></script>
</body>

</html>
