<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Create User - SHC Office Automation System'; // title in <head></head> tag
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
                Create User
            </h2>

            <!-- Create user form -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6"  x-data="{
                    hideConfirmPassword: true,
                    hideNewPassword: true,
                    hideConfirmPassword: true,
                    error: false,
                    password: null,
                    confirm_password: null,
                    hasError() {
                
                        return this.error = this.password !== this.confirm_password
                    }
                }" x-cloak>
                <form action="./../../includes/sys-admin/users/createUser.php" method="post">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                        <div class="mb-4 col-span-2">
                            <label for="first_name" class="block text-gray-700 text-sm font-medium mb-2">First Name
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="first_name" name="first_name" value="<?= old('first_name') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autofocus autocomplete="off" placeholder="Enter first name">
                            <? error('first_name') ?>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="last_name" class="block text-gray-700 text-sm font-medium mb-2">Last Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="last_name" name="last_name" value="<?= old('first_name') ?>"
                                placeholder="Enter last name"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                autocomplete="off" required>
                            <? error('last_name') ?>
                        </div>
                        <div class="mb-4 col-span-2">
                            <label for="other_names" class="block text-gray-700 text-sm font-medium mb-2">Other Names
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="other_names" name="other_names" value="<?= old('other_names') ?>"
                                placeholder="Enter other names"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <? error('other_names') ?>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">E-mail
                                Address<span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="<?= old('email') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter e-mail address">
                            <? error('email') ?>
                        </div>

                        <div class="mb-4 col-span-2 ">
                            <label for="mobileNumber" class="block text-gray-700 text-sm font-medium mb-2">Mobile No
                                <span class="text-red-500">*</span></label>
                            <input type="phone" id="mobileNumber" name="phone" value="<?= old('phone') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Enter mobile number" required>
                            <? error('phone') ?>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="birth_date" class="block text-gray-700 text-sm font-medium mb-2">Date Of
                                Birth </label>
                            <input type="date" id="birth_date" name="birth_date" value="<?= old('birth_date') ?>"
                                autocomplete="off"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <? error('birth_date') ?>
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="username" class="block text-gray-700 text-sm font-medium mb-2">Username <span
                                    class="text-red-500">*</span></label>
                            <!-- generate by system -->
                            <input type="text" id="username" name="username"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" placeholder="Username goes here">
                            <? error('username') ?>
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="role" class="block text-gray-700 text-sm font-medium mb-2">User Role <span
                                    class="text-red-500">*</span></label>
                            <select id="role" name="role"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="1*0#0*">System Administrator</option>
                                <option value="0*#33#">Admin</option>
                                <option value="1*#86#">Customer Service Support</option>
                                <option value="0*##1#">Self-Service</option>
                                <option value="0*#44#">Back-Office</option>
                            </select>
                            <? error('role') ?>
                        </div>
                        <!-- New password -->
                        <div class="mb-4 col-span-3">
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
                        <div class="mb-4 col-span-3">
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
                    </section>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit"
                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            Create
                        </button>
                    </div>
                </form>
            </div>
            <!--  End create user form -->
        </div>
    </div>


    <?php include '../../layouts/admin/scripts.php'; ?>

</body>

</html>
