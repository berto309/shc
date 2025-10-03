<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Builder.php'; // Includes builder 
require_once '../../includes/function/functions.php'; // Includes functions 
$title = 'File - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <?php 

        $fileId = isset($_GET['id']) ? $_GET['id'] : false;;
       
       
    try {
        $file = new Builder($db);
        $doc = $file->table('media')->where('id', $fileId)->firstOrFail();
        $url = "../../media/" . $doc['collection_name'] . '/' . $doc['file_name'];
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
        
    }
       

    ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <h2 class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                File 
            </h2>

            <!-- View user form -->
            <div class="w-full  p-4 px-4  border-gray-200 rounded-lg shadow sm:p-6">
                
                <iframe src="<?= $url ?>" style="width:100%;height:600px;"></iframe>
            </div>
            <!--  End view user form -->
        </div>
    </div>


    <?php include '../../layouts/admin/scripts.php'; ?>
</body>

</html>
