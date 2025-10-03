<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Client Application - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <div class="flex md:flex-row flex-col md:items-center md:justify-between w-full mb-8">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Client Application
                </h2>
            </div>


            <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-2 border-dashed" id="styled-billDocument"
                role="tabpanel" aria-labelledby="billDocument-tab">
                Application document here
            </div>
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
</body>

</html>
