<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/property-classes/showPropertyClass.php';  // get property class
$title = 'Edit Property class - SHC Office Automation System'; // title in <head></head> tag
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
                Edit Property Class
            </h2>

            <!-- Staff Member form -->
            <!-- Staff Member form -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6">
            <form action="./../../../includes/sys-admin/estate/property-classes/updatePropertyClass.php?id=<?= $propertyClass['id'] ?>" method="post">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                        <div class="mb-4 max-sm:col-span-6 md:col-span-3 ">
                            <label for="name" class="block text-gray-700 text-sm font-medium mb-2"> Name
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name"  value="<?= old('name', $propertyClass['name']) ?>" autocomplete="off"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter class name" />
                                <?= error('name') ?>
                        </div>

                        <div class="mb-4 max-sm:col-span-6 md:col-span-3 ">
                            <label for="rate" class="block text-gray-700 text-sm font-medium mb-2">Rate <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="rate" name="rate" value="<?= old('rate', $propertyClass['rate']) ?>" placeholder="Enter rate"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <?= error('rate') ?>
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
            <!--  End create user form -->
            <!--  End staff member form -->
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
    <!-- specific javascript files will be here -->
</body>

</html>
