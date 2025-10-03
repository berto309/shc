<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/services/setServiceFormData.php'; // show selected owner
$title = 'Create Service - SHC Office Automation System'; // title in <head></head> tag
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
                    <?= $service['name'] ?>
                </h2>

            </div>
        
          <!--  -->
          <form action="./view-users.php">
               <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6">

                   <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">

                       <div class="mb-4 max-sm:col-span-6 md:col-span-6 ">
                           <label for="employee" class="block text-gray-700 text-sm font-medium mb-2">Client
                               <span class="text-red-500">*</span></label>
                           <select id="employee" name="employee" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                               <option value="">Select</option>
                               <option value="Lacota Hawkins Junior">Lacota Hawkins Junior</option>
                               <option value="Adrian Serrano">Adrian Serrano</option>
                               <option value="Cally Carson">Cally Carson</option>
                               <option value="Tony Hokpins Hoffman">Tony Hokpins Hoffman</option>
                               <option value="Whitney Ortega">Whitney Ortega</option>
                               <option value="Macey Cortez">Macey Cortez</option>
                           </select>
                       </div>

                       <p class="block text-gray-700 font-medium mb-4 col-span-6">Requirments for <?= $service['name'] ?></p>


                       <div id="accordion-open" data-accordion="open" class="col-span-6">

                           <h2 id="accordion-open-heading-1">
                               <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3" data-accordion-target="#accordion-open-body-1" aria-expanded="false" aria-controls="accordion-open-body-1">
                                   <span class="flex items-center">
                                       <!-- <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 mr-1" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10s10-4.47 10-10S17.53 2 12 2m4.3 14.3a.996.996 0 0 1-1.41 0L12 13.41L9.11 16.3a.996.996 0 1 1-1.41-1.41L10.59 12L7.7 9.11A.996.996 0 1 1 9.11 7.7L12 10.59l2.89-2.89a.996.996 0 1 1 1.41 1.41L13.41 12l2.89 2.89c.38.38.38 1.02 0 1.41"/></svg> -->
                                       Requirement 1</span>
                                   <svg data-accordion-icon="" class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                       <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"></path>
                                   </svg>
                               </button>
                           </h2>
                           <div id="accordion-open-body-1" class="hidden" aria-labelledby="accordion-open-heading-2">
                               <div class="p-5 border border-b-0 border-gray-200 dark:border-gray-700">
                                   <div class="mb-4">
                                       <label for="document-upload" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                           Requirement
                                       </label>
                                       <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" aria-describedby="user_avatar_help" id="document-upload" type="file">
                                   </div>
                                   <div class="mb-4">
                                       <label for="document-upload" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                           Requirement
                                       </label>
                                       <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" aria-describedby="user_avatar_help" id="document-upload" type="file">
                                   </div>
                               </div>
                           </div>
                          
                           <h2 id="accordion-open-heading-3">
                               <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3" data-accordion-target="#accordion-open-body-3" aria-expanded="false" aria-controls="accordion-open-body-3">
                                   <span class="flex items-center">

                                       <!-- <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 text-green-700" viewBox="0 0 48 48"><defs><mask id="ipSCheckOne0"><g fill="none" stroke-linejoin="round" stroke-width="4"><path fill="#fff" stroke="#fff" d="M24 44a19.937 19.937 0 0 0 14.142-5.858A19.937 19.937 0 0 0 44 24a19.938 19.938 0 0 0-5.858-14.142A19.937 19.937 0 0 0 24 4A19.938 19.938 0 0 0 9.858 9.858A19.938 19.938 0 0 0 4 24a19.937 19.937 0 0 0 5.858 14.142A19.938 19.938 0 0 0 24 44Z"/><path stroke="#000" stroke-linecap="round" d="m16 24l6 6l12-12"/></g></mask></defs><path fill="currentColor" d="M0 0h48v48H0z" mask="url(#ipSCheckOne0)"/></svg> -->
                                       Requirement 3</span>
                                   <svg data-accordion-icon="" class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                       <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"></path>
                                   </svg>
                               </button>
                           </h2>
                           <div id="accordion-open-body-3" class="hidden" aria-labelledby="accordion-open-heading-3">
                               <div class="p-5 border border-t-0 border-gray-200 dark:border-gray-700">
                                   <div class="mb-4">
                                       <label for="document-upload" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                           Document File
                                       </label>
                                       <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" aria-describedby="user_avatar_help" id="document-upload" type="file">
                                   </div>
                               </div>
                           </div>
                       </div>

                   </section>
                   <div class="flex items-center justify-end mt-4">
                       <a href="./service-summary.php" class="btn-submit text-white bg-blue-600 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                           Save Request
                       </a>
                       <a href="./service-summary.php" class="btn-submit text-white bg-green-600 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 focus:outline-none dark:focus:ring-green-800">
                           Submit Request
                       </a>
                   </div>
               </div>
          </form>
    </div>

     <?php include('./../../layouts/admin/scripts.php')?>
      <!-- Specific javascript files for this page will be here -->
    <script src="./../../resources/js/country.js"></script>
    <script src="./../../resources/js/create-service.js"></script>
</body>

</html>
