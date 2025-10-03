<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Profile - SHC Office Automation System'; // title in <head></head> tag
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
                    Profile
                </h2>
                <a href="./edit-profile.php"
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

                                <div class="space-y-0.5 text-center">
                                    <p class="text-base text-gray-800  font-medium"><?= $login_fullName ?></p>
                                    <span
                                        class="text-sm font-medium text-gray-500"><?= convertRole($login_roles) ?></span>
                                </div>

                            </div>
                            <div class="md:w-3/6 p-5 gap-10 flex md:flex-row flex-col">
                                <div class="w-full space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">First name</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $login_firstName ?></span>
                                    </div>
                                    <div class="flex justify-between items-center text-left">
                                        <span class="text-gray-500 text-base font-medium">Other names</span>
                                        <div class="text-center">

                                    
                                            <?php if($login_otherNames): ?>
                                                <span class="text-gray-800 text-base font-medium"><?= $login_otherNames ?></span>
                                                <?php else: ?>
                                                <span class="text-gray-800 text-base font-medium mr-7">-</span>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Last name</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $login_lastName ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Username</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $login_session ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Email</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $login_email ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Contact</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $login_phone ?></span>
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

    <?php include('../../layouts/admin/scripts.php') ?>
</body>

</html>
