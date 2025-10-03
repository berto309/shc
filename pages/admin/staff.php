<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/users/staffs/showStaff.php'; // show staff
require_once '../../includes/class/Date.php';
$title = 'Staff - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>


<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <div class="flex justify-between items-center my-4">
                <h2 class="text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Staff 
                </h2>
                <a href="./edit-staff.php?id=<?= $staff['id'] ?>"
                    class="inline-flex px-5 py-2 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-all  focus:ring-4 focus:ring-blue-300 sm:w-auto ">
                    Edit
                </a>
            </div>
            <!-- Staff Member form -->
            <!-- Staff Member form -->
            <div class="w-full ">
                <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                    <!-- Personal Details -->
                    <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg">
                        <div class="w-full p-4 border-b">
                            <h3 class="text-lg font-medium text-gray-800">Personal Details<h3>
                        </div>
                        <div class="flex md:flex-row flex-col md:gap-2">
                            <div class="md:w-3/6 grid place-items-center p-5 space-y-2">


                                <div
                                    class="relative flex items-center justify-center w-24 h-24 mb-2 overflow-hidden bg-gray-100 rounded-full dark:bg-gray-600">
                                    <svg class="absolute w-[8rem] h-[8rem] text-gray-400 " fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd">
                                        </path>
                                    </svg>
                                </div>
                                <p class="text-base text-gray-800  font-medium"><?= $staff['first_name'] . ' ' . $staff['other_names'] . ' ' . $staff['last_name'] ?></p>

                            </div>
                            <div class="md:w-3/6 p-5 gap-10 flex md:flex-row flex-col">
                                <div class="w-full space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">First name</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $staff['first_name'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center text-left">
                                        <span class="text-gray-500 text-base font-medium">Other names</span>
                                        <div class="text-center">

                                    
                                            <?php if($staff['other_names']): ?>
                                                <span class="text-gray-800 text-base font-medium"><?= $staff['other_names'] ?></span>
                                                <?php else: ?>
                                                <span class="text-gray-800 text-base font-medium mr-7">-</span>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Last name</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $staff['last_name'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Email</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $staff['email'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Contact</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $staff['phone'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Job details -->
                    <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg">
                        <div class="w-full p-4 border-b">
                            <h3 class="text-lg font-medium text-gray-800">Job Details<h3>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:gap-2">

                            <div class="md:w-3/6 w-full p-5 flex md:flex-row flex-col">
                                <div class="w-full space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Position</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $staff['position'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center text-left">
                                        <span class="text-gray-500 text-base font-medium">Department</span>
                                        <div class="text-center">
                                            <span class="text-gray-800 text-base font-medium"><?= $staff['department'] ?></span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Employee type</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $staff['employee_type'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Employement type</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $staff['employment_type'] ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="md:w-3/6 w-full p-5 flex md:flex-row flex-col">
                                <div class="w-full space-y-4">
                                    <div class="flex justify-between items-center text-left">
                                        <span class="text-gray-500 text-base font-medium">Leave days</span>
                                        <div class="text-center mr-[6%]">
                                            <span class="text-gray-800 text-base font-medium">45</span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center text-left">
                                        <span class="text-gray-500 text-base font-medium">Highest Educational
                                            Level</span>
                                        <div class="text-center mr-[6%]">
                                            <span class="text-gray-800 text-base font-medium"><?= $staff['edu_level'] ?></span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center text-left">
                                        <span class="text-gray-500 text-base font-medium">Date of Appointment</span>
                                        <div class="text-center mr-[6%]">
                                            <span class="text-gray-800 text-base font-medium"><?= (new Date($staff['appoint_date']))->format('d-m-Y') ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Attachment -->
                    <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg">
                        <div class="w-full p-4 border-b">
                            <h3 class="text-lg font-medium text-gray-800">Attachment<h3>
                        </div>
                        <div class="flex md:flex-row flex-col md:gap-2">

                            <div class="p-5 flex md:flex-row flex-col flex-1">
                                <div class="w-full space-y-4">
                                    <div class=" w-full flex justify-between items-center">
                                        <div class="space-y-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 text-yellow-500">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                                </path>
                                            </svg>
                                            <span class="font-semibold text-sm">file.text</span>
                                        </div>
                                        <div class="space-y-1">
                                            <button type="submit" title="Download"
                                                class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-xs px-2 py-2 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-5 h-5  ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3">
                                                    </path>
                                                </svg>

                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                </section>
            </div>
            <!--  End create user form -->
            <!--  End staff member form -->
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
    <!-- specific javascript files will be here -->
    <script src="./../../resources/js/staff.js"></script>>
</body>

</html>
