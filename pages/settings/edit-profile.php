<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Edit Profile - SHC Office Automation System'; // title in <head></head> tag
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
                Edit Profile
            </h2>

            <!-- Profile form -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6">
                <form action="./../../includes/sys-admin/profile/updateProfile.php" method="post">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="first_name" class="block text-gray-700 text-sm font-medium mb-2">First Name
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="first_name" name="first_name" 
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                               value="<?= old('first_name', $login_firstName) ?>" required  autofocus autocomplete="off" placeholder="Enter first name">
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="last_name" class="block text-gray-700 text-sm font-medium mb-2">Last Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="last_name" name="last_name" placeholder="Enter last name"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                value="<?= old('last_name', $login_lastName) ?>"  autocomplete="off" required>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="other" class="block text-gray-700 text-sm font-medium mb-2">Other
                                names</label>
                            <input type="text" id="other" name="other_names"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                value="<?= old('other_names', $login_otherNames) ?>"  autocomplete="off" placeholder="Enter other names">
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-3  ">
                            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email
                                <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required value="<?= old('email', $login_email) ?>"  autocomplete="off" placeholder="Enter email">
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-3  ">
                            <label for="phone" class="block text-gray-700 text-sm font-medium mb-2">Phone
                                <span class="text-red-500">*</span></label>
                            <input type="phone" id="phone" name="phone"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" value="<?= old('phone', $login_phone) ?>"  placeholder="Enter phone">
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="username" class="block text-gray-700 text-sm font-medium mb-2">Username <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="username" autocomplete="off" name="username" required placeholder="Enter username" value="<?= old('username', $login_session) ?>" 
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2  ">
                            <label for="role" class="block text-gray-700 text-sm font-medium mb-2">Role<span
                                    class="text-red-500">*</span></label>
                            <select id="role" name="role"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="" disabled>Select</option>
                                <option value="1*0#0*" <?php old('role', $login_roles) === '1*0#0*' ? 'selected' : ''; ?>>System Administrator</option>
                                <option value="0*#33#" <?php old('role', $login_roles) === '0*#33#' ? 'selected' : ''; ?>>Admin</option>
                                <option value="1*#86#" <?php old('role', $login_roles) === '1*#86#' ? 'selected' : ''; ?>>Customer Service Support</option>
                                <option value="0*##1#" <?php old('role', $login_roles) === '0*##1#' ? 'selected' : ''; ?>>Self-Service</option>
                                <option value="0*#44#" <?php old('role', $login_roles) === '0*#44#' ? 'selected' : ''; ?>>Back-Office</option>
                            </select>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="dob" class="block text-gray-700 text-sm font-medium mb-2">Date of
                                Birth</label>
                            <input type="date" id="dob" name="birth_date"  value="<?= old('birth_date', $login_birth_date) ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                        </div>




                        <div class="col-span-6 flex items-center justify-end mt-6">
                            <button type="submit"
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
</body>

</html>
