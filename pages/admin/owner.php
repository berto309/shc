<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/showOwner.php'; // show selected owner
$title = 'Property Owner - SHC Office Automation System'; // title in <head></head> tag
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
                    Property Owner 
                </h2>
                <a href="./edit-property-owner.php?id=<?= $owner['id'] ?>"
                    class="inline-flex px-5 py-2 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-all  focus:ring-4 focus:ring-blue-300 sm:w-auto ">
                    Edit
                </a>
            </div>
            <!-- Staff Member form -->
            <!-- Staff Member form -->
            <div class="w-full ">
                <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6" x-data="{
                                        responseMessage: null,
                                        user: null,
                                        data: [],
                                    loading: false,
                                    search: '',
                                    status: 'active',
                                    pagination: {
                                        total: 0,
                                        per_page: 10,
                                        current_page: 1,
                                        total_pages: 0,
                                        links: []
                                    },
                                    fetchData() {
                                        
                                        this.loading = true;
                                        
                                        fetch(`../../includes/sys-admin/estate/getOwnersEstate.php?id=<?= $owner['id']?>&page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                
                                                this.data = data.data.data;
                                                this.pagination = data.data.pagination;
                                              
                                            })
                                            .catch((error) => {
                                               console.log(error)
                                                
                                            })
                                            .finally(() => this.loading = false );
                                    },
                                    debounce(func, delay) {
                                    let timer;
                                    return function (...args) {
                                        clearTimeout(timer);
                                        timer = setTimeout(() => {
                                            func.apply(this, args);
                                        }, delay);
                                    };
                                },
                                prevPage() {
                                    if (this.pagination.current_page > 1) {
                                        this.pagination.current_page--;
                                        this.fetchData();
                                    }
                                },
                                nextPage() {
                                    if (this.pagination.current_page < this.pagination.total_pages) {
                                        this.pagination.current_page++;
                                        this.fetchData();
                                    }
                                },
                                  goToPage(page) {
                                    this.pagination.current_page = page;
                                    this.fetchData();
                                },
                                async setSession(id, name) {
                                
                                            document.querySelector('#user').innerHTML = name
                                            
                                         
                                            const data = {
                                                sessionKey: id 
                                            };

                                            try {
                                                const response = await fetch('../../includes/sys-admin/estate/setEstateToDelete.php', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type' : 'application/json'
                                                    },
                                                    body: JSON.stringify(data)
                                                });

                                                const result = await response.text();
                                                this.responseMessage = result;
                                               
                                            } catch(error) {
                                                this.responseMesssage = 'Error:' + error.message;
                                            }
                                        }
                                    }"  x-init="fetchData" x-cloak>
                    <!-- Personal Details -->
                    <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg">
                        <div class="w-full p-4 border-b">
                            <h3 class="text-lg font-medium text-gray-800">Personal Detail<h3>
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
                                <p class="text-base text-gray-800  font-medium"><?= $owner['first_name'] . ' ' . $owner['other_names'] . ' ' . $owner['last_name'] ?></p>

                            </div>
                            <div class="md:w-3/6 p-5 gap-10 flex md:flex-row flex-col">
                                <div class="w-full space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">First name</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $owner['first_name'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center text-left">
                                        <span class="text-gray-500 text-base font-medium">Other names</span>
                                        <div class="text-center">

                                    
                                            <?php if($owner['other_names']): ?>
                                                <span class="text-gray-800 text-base font-medium"><?= $owner['other_names'] ?></span>
                                                <?php else: ?>
                                                <span class="text-gray-800 text-base font-medium mr-7">-</span>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Last name</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $owner['last_name'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Email</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $owner['email'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Contact</span>
                                        <span class="text-gray-700 text-base font-medium"><?= $owner['phone'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- Location -->
                     <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg">
                        <div class="w-full p-4 border-b">
                            <h3 class="text-lg font-medium text-gray-800">Location<h3>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:gap-2">

                            <div class="md:w-3/6 w-full p-5 flex md:flex-row flex-col">
                                <div class="w-full space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Address</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $owner['address'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Ghana Post</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $owner['ghana_post'] ?></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Country</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $owner['country'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- Notification -->
                     <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg">
                        <div class="w-full p-4 border-b">
                            <h3 class="text-lg font-medium text-gray-800">Notification<h3>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:gap-2">

                            <div class="md:w-3/6 w-full p-5 flex md:flex-row flex-col">
                                <div class="w-full space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-base font-medium">Notify via</span>
                                        <span class="text-gray-800 text-base font-medium"><?= $owner['notify_via'] === 'Both' ? 'Both SMS and E-mail' : $owner['notify_via'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- List of Estate that belongs to  -->
                     <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg">
                        <div class="w-full p-4 border-b">
                            <h3 class="text-lg font-medium text-gray-800">List of All Estate Owned<h3>
                        </div>
                        <div class="overflow-x-auto mt-6 border p-4 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Account Number 
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Property Status 
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Estate 
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Owner/Leasee 
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Contact
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Created by
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-[#1B98B0] uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <template x-if="!loading && data.length === 0">
                                <td colspan="7" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                            </template>
                            <template x-for="est in data" :key="index + 1">
                            <tr>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><a :href="`./view-estate.php?id=${est.account_no}`" class="text-blue-600 hover:text-blue-800 underline" x-text="est.account_no"></a></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="est.account_status"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="est.estate_name"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="`${est.first_name} ${est.other_names} ${est.last_name}`"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="est.phone"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="est.created_by"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm">
                                    <div class="flex justify-start space-x-2">
                                        <button x-show="est.property_img_path !== null" title="view picture" class="view-picture-btn text-blue-500 hover:text-blue-700" onclick="showModal('.picture-modal'); 
                                                        
                                                        document.querySelector('#picture').src = `/media/estates/${est.property_img_path}`
                                                            ;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 1024 1024"><path fill="currentColor" d="M928 160H96c-17.7 0-32 14.3-32 32v640c0 17.7 14.3 32 32 32h832c17.7 0 32-14.3 32-32V192c0-17.7-14.3-32-32-32M338 304c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64m513.9 437.1a8.11 8.11 0 0 1-5.2 1.9H177.2c-4.4 0-8-3.6-8-8c0-1.9.7-3.7 1.9-5.2l170.3-202c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l99.4 118l158.1-187.5c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l229.6 271.6c2.6 3.3 2.2 8.4-1.2 11.2"/></svg>
                                        </button>
                                        <button x-show="est.property_img_path === null" title="view picture" class="view-picture-btn text-blue-500 hover:text-blue-700" onclick="showModal('.picture-modal', 'https://via.placeholder.com/500x300?text=Property+Document')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 1024 1024"><path fill="currentColor" d="M928 160H96c-17.7 0-32 14.3-32 32v640c0 17.7 14.3 32 32 32h832c17.7 0 32-14.3 32-32V192c0-17.7-14.3-32-32-32M338 304c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64m513.9 437.1a8.11 8.11 0 0 1-5.2 1.9H177.2c-4.4 0-8-3.6-8-8c0-1.9.7-3.7 1.9-5.2l170.3-202c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l99.4 118l158.1-187.5c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l229.6 271.6c2.6 3.3 2.2 8.4-1.2 11.2"/></svg></button>
                                        <a href="#" title="view document" class="text-blue-500 hover:text-blue-700" onclick="showModal('.picture-modal', '${item.pictureUrl}')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 32 32"><circle cx="22" cy="24" r="2" fill="currentColor"/><path fill="none" d="M22 28a4 4 0 1 1 4-4a4.004 4.004 0 0 1-4 4m0-6a2 2 0 1 0 2 2a2.003 2.003 0 0 0-2-2"/><path fill="currentColor" d="M29.777 23.479A8.64 8.64 0 0 0 22 18a8.64 8.64 0 0 0-7.777 5.479L14 24l.223.522A8.64 8.64 0 0 0 22 30a8.64 8.64 0 0 0 7.777-5.478L30 24ZM22 28a4 4 0 1 1 4-4a4.005 4.005 0 0 1-4 4"/><path fill="currentColor" d="M12 28H8V4h8v6a2.006 2.006 0 0 0 2 2h6v4h2v-6a.91.91 0 0 0-.3-.7l-7-7A.909.909 0 0 0 18 2H8a2.006 2.006 0 0 0-2 2v24a2.006 2.006 0 0 0 2 2h4Zm6-23.6l5.6 5.6H18Z"/></svg>
                                        </a>
                                        <button title="generate bill" class="text-yellow-500 hover:text-yellow-400" onclick="showModal('.bill-modal')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 20 20"><path fill="currentColor" d="M10 2v4.5A1.5 1.5 0 0 0 11.5 8H16v8.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 4 16.5v-13A1.5 1.5 0 0 1 5.5 2zm1 .25V6.5a.5.5 0 0 0 .5.5h4.25z"/></svg>
                                        </button>
                                        <button x-data @click="setSession(est.account_no, est.estate_name)" title="delete document" class="text-red-500 hover:text-red-700"   data-modal-target="delete-estate-modal" data-modal-toggle="delete-estate-modal">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24"><path fill="currentColor" d="M7.615 20q-.69 0-1.152-.462Q6 19.075 6 18.385V6H5V5h4v-.77h6V5h4v1h-1v12.385q0 .69-.462 1.152q-.463.463-1.153.463zm2.193-3h1V8h-1zm3.384 0h1V8h-1z"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            </template>
                            <!-- Table data goes here -->
                           
                        </tbody>
                    </table>
                </div>
                <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                    <div class="pagination" id="pagination"  x-show="pagination.total > pagination.per_page"
                        class="pagination flex justify-center items-center gap-4 mt-4">
                        <!-- Pagination goes here -->
                       
                        <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="prevPage" :class="{ 'disabled:opacity-50' : pagination.current_page == 1 }" :disabled="pagination.current_page === 1">Previous</button>
                        <template x-for="page in pagination.total_pages" :key="page">
                            <button class="px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" :class="{ 'bg-gray-400': page === pagination.current_page }" @click="goToPage(page)" x-text="page"></button>
                        </template>
                        <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="nextPage" :disabled="pagination.current_page === pagination.total_pages" :class="{ 'disabled:opacity-50' : pagination.current_page == pagination.total_pages }">Next</button>
                    </div>
                </div>
                    </div>
                


                </section>
            </div>

        <!-- Modal Structure For Picture (Initially Hidden) -->
        <div class="picture-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                onclick="event.stopPropagation()">
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="flex justify-end w-full mb-4">
                        <button onclick="hideModal(this.closest('.picture-modal'))"
                            class="text-white hover:text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                            </svg>
                        </button>
                    </div>
                    <img class="image-to-view h-96 w-96 mx-auto" id="picture"
                        src="https://via.placeholder.com/500x300?text=Property+Document" alt="Property Document" />
                </div>
            </div>
        </div>

        
        <!-- Modal Structure For Bill -->
        <div class="bill-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                onclick="event.stopPropagation()">
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                        <div class="bg-white rounded-lg shadow-2xl p-6">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-3">
                                <h2
                                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                    Generate Bill
                                </h2>
                                <button onclick="hideModal(this.closest('.bill-modal'))"
                                    class="text-gray-600 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                                    </svg>
                                </button>
                            </div>
                            <!-- Modal content -->
                            <form>
                                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="year"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Year</label>
                                        <select id="year" name="year"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Select Year</option>
                                            <!-- Add other year options here -->
                                        </select>
                                    </div>
                                    <div>
                                        <label for="billType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill
                                            Type</label>
                                        <select id="billType" name="billType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Lease renewal</option>
                                            <option>Ground rent rate</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="generationType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Generation
                                            Type:</label>
                                        <select id="generationType" name="generationType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Generate Invoice</option>
                                            <option>Update All Existing Invoice</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="amountType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Amount
                                            Type:</label>
                                        <select id="amountType" name="amountType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Fee Fixing</option>
                                            <option>Fixed Amount</option>
                                        </select>
                                    </div>
                                </section>
                                <div class="flex justify-end pt-2 mt-4">
                                    <button type="submit"
                                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                        Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Delete modal -->
    <div id="delete-estate-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg  text-gray-700 dark:text-white">
                        Delete Estate?
                    </h3>
                    
                    <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="delete-estate-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5" x-data>
                    <form class="space-y-4" method="post" action="../../includes/sys-admin/estate/deleteEstate.php">
                    <p class="text-base text-gray-600">Delete  <span class="font-semibold" id="user"></span>? This action can't reversed.</p>

                        <div class="flex items-center gap-2 w-full">
                        <button type="button" data-modal-hide="delete-estate-modal" 
                            class=" text-white  w-1/2 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >Cancel</button>
                            <button type="submit" 
                                class=" text-white w-1/2 bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                               >Yes, delete</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

            <!--  End create user form -->
            <!--  End staff member form -->
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>

    <script>
        // Function to show modal and set picture URL
function showModal(modalSelector, pictureUrl) {
   console.log(pictureUrl);
   const modal = document.querySelector(modalSelector) // Select the modal
   if (!modal) return
   modal.querySelector('.image-to-view').src = pictureUrl // Set the source of the image
   modal.classList.remove('hidden') // Show the modal
}

// Function to hide modal
function hideModal(modal) {
   if (!modal) return
   modal.classList.add('hidden')
}
    </script>
    <!-- specific javascript files will be here -->
    <script src="./../../resources/js/staff.js"></script>>
</body>

</html>
