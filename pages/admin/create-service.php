<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Create Service - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">


<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

   
    <div class="p-4 sm:ml-64" x-data="{ 
        services: [],
        searchTerm: '',
        async fetchServices() {
            await fetch('../../includes/sys-admin/services/api/getServicesApi.php')
                  .then(response => response.json())
                  .then(data => {
                    this.services = data;
                  })
                  .catch(error => {
                    console.log('Error: ' + error);
                  }); 
        },
        get filteredServices() {
            if(!this.searchTerm) {
                return this.services
            }

           return this.services.filter(service => {
                return service.name.toLowerCase().includes(this.searchTerm.toLowerCase())
                })

        }

     }" x-init="fetchServices" x-cloak>
        <div class="p-4 mt-14">
            <div class="flex md:flex-row flex-col md:items-center md:justify-between w-full mb-8">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Create Service
                </h2>
            </div>

            <!-- search input -->
            <div class="md:flex justify-end items-center mb-5">
                    <div class="my-4 flex items-center justify-end lg:my-0">
                        <div class="relative w-full lg:w-96">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"></path>
                                </svg>
                            </div>
                            <input type="search" x-model="searchTerm" autocomplete="off" id="searchInput" class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search... ">
                        </div>
                    </div>
                </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
     
     
        <template x-for="serv in filteredServices" :key="serv.id" >
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h2 class="text-xl font-semibold mb-4" x-text="serv.name"></h2>
            <p class="mb-4 text-lg text-green-700 font-medium">GHS <span x-text="serv.fee"></span></p>
            <a :href="'./create-service-form.php?code=' + serv.code" class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Pick form</a>
          </div>   
        </template>
        
        
    </div>
    <div x-show="filteredServices.length == 0" class="text-center text-lg font-medium"><span>No data</span></div>
    </div>
    </div>

     <?php include('./../../layouts/admin/scripts.php')?>
      <!-- Specific javascript files for this page will be here -->
    <script src="./../../resources/js/country.js"></script>
    <script src="./../../resources/js/create-service.js"></script>
</body>

</html>
