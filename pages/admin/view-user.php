<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'User - SHC Office Automation System'; // title in <head></head> tag
require_once '../../includes/sys-admin/users/showUser.php' // show selected user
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
                User 
            </h2>

            <!-- View user form -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6">
                <form action="./../../includes/sys-admin/users/updateUser.php" method="post">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                        <div class="mb-4 col-span-2">
                            <label for="firstName" class="block text-gray-700 text-sm font-medium mb-2">First Name
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="firstName" name="first_name"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autofocus autocomplete="off" value="<?= old('first_name', $user['first_name']) ?>" placeholder="enter first name">
                          
                            </div>

                            <div class="mb-4 max-sm:col-span-6 md:col-span-2 ">
                            <label for="other" class="block text-gray-700 text-sm font-medium mb-2">Other
                                names</label>
                            <input type="text" id="other" name="other_names"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                value="<?= old('other_names', $user['other_names']) ?>"  autocomplete="off" placeholder="Enter other names">
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="lastName" class="block text-gray-700 text-sm font-medium mb-2">Last Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="lastName" name="last_name" value="<?= old('last_name', $user['last_name']) ?>" placeholder="Enter last name" autocomplete="off"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <?= error('last_name') ?>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">E-mail
                                Address<span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="<?= old('email', $user['email']) ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autocomplete="off" placeholder="enter email address">
                                <?= error('email') ?>
                        </div>

                        <div class="mb-4 col-span-2 ">
                            <label for="mobileNumber" class="block text-gray-700 text-sm font-medium mb-2">Mobile No
                                <span class="text-red-500">*</span></label>
                            <input type="tel" id="mobileNumber" name="phone"   <?= old('phone', $user['phone']) ?>
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Enter mobile number" required>
                                <?= error('phone') ?>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="dateOfBirth" class="block text-gray-700 text-sm font-medium mb-2">Date Of
                                Birth <span class="text-red-500">*</span></label>
                            <input type="date" id="dateOfBirth" name="birth_date" value="<?= old('birth_date', $user['birth_date']) ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            >
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="username" class="block text-gray-700 text-sm font-medium mb-2">Username <span
                                    class="text-red-500">*</span></label>
                            <!-- generate by system -->
                            <input type="text" id="username" name="username"  
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                value="<?= old('username', $user['username']) ?>" autocomplete="off"  required placeholder="
                                
                                Username goes here">
                                <?= error('username') ?>
                        </div>

                        <div class="mb-4 col-span-3">
                             <label for="userRole" class="block text-gray-700 text-sm font-medium mb-2">User Role <span
                                    class="text-red-500">*</span>
                            </label>
                                  <!--  <select id="role" name="role"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="" disabled>Select</option>
                                <option value="1*0#0*" <?php old('role', $user['role']) === '1*0#0*' ? 'selected' : ''; ?>>System Administrator</option>
                                <option value="0*#33#" <?php old('role', $user['role']) === '0*#33#' ? 'selected' : ''; ?>>Admin</option>
                                <option value="1*#86#" <?php old('role', $user['role']) === '1*#86#' ? 'selected' : ''; ?>>Customer Service Support</option>
                                <option value="0*##1#" <?php old('role', $user['role']) === '0*##1#' ? 'selected' : ''; ?>>Self-Service</option>
                                <option value="0*#44#" <?php old('role', $user['role']) === '0*#44#' ? 'selected' : ''; ?>>Back-Office</option>
                            </select> -->
                            <p><?= convertRole($user['role'])?></p>
                            <input type="hidden" name="role" value="<?= old('role', $user['role']) ?>">
                            <?= error('role') ?>
                        </div>
                    </section>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit"
                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            Save
                        </button>
                    </div>
                </form>
            </div>
            <!--  End view user form -->
        </div>
    </div>


    <?php include '../../layouts/admin/scripts.php'; ?>
</body>

</html>
