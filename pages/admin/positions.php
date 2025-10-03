<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
// require_once '../../includes/sys-admin/estate/getEstateOwners.php';  // get all estates
$title = 'Positions - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14"  x-data="{
                init() {
                    this.debounce(this.fetchData, 800);
                    },
                responseMessage: null,
                user: null,
                  data: [],
                                    loading: false,
                                    search: '',
                                    
                                    pagination: {
                                        total: 0,
                                        per_page: 10,
                                        current_page: 1,
                                        total_pages: 0,
                                        links: []
                                    },
                                    fetchData() {
                                        
                                        this.loading = true;
                                        
                                        fetch(`../../includes/sys-admin/users/staffs/api/getAllPositionsApi.php?page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                console.log()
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
                async setSession(id, name, email, phone, notify_via) {

                    document.querySelector('#user').innerHTML = name
                    document.querySelector('#user-send-message').innerHTML = name
                    document.querySelector('#notify-via').innerHTML = notify_via
                    if(notify_via === 'SMS') {
                        document.querySelector('#channel_no').innerHTML = phone
                    } else if(notify_via === 'E-mail') {
                         document.querySelector('#channel_no').innerHTML = email
                    } else if(notify_via === 'Both'){
                       let channelNo = `${email} and ${phone}`
                        document.querySelector('#channel_no').innerHTML = channelNo
                    }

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
            }" x-cloak x-init="fetchData">
            
            <!-- view estate data and table -->
            <div class="w-full overflow-y-auto">
                <div class="pb-8">
                <div class="flex justify-between items-center">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Positioins
                </h2>
                <a href="./create-property-owner.php"
                    class="inline-flex px-5 py-2 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-all  focus:ring-4 focus:ring-blue-300 sm:w-auto ">
                    Create
                </a>
            </div>
                </div>
                <div class="my-4 md:flex items-center justify-end lg:my-0">
                    <!-- search input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="search" id="onetime-searchInput" autofocus x-model="search" @input="fetchData" autocomplete="off" 
                            class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search Owner/Lesee" required />
                    </div>
                </div>
                <!-- table data -->
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                      
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Department 
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Position 
                                </th>
                                <!-- <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Email
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Contact
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                     Address
                                </th> -->
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-[#1B98B0] uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <!-- Table data goes here -->
                            <template x-if="!loading && data.length === 0">
                                <td colspan="20" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                            </template>
                            <template x-for="position in data" :key="index + 1">
                                            <tr>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="position.department"></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="position.position"></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"></td>
                                                <!-- <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="owner.email"></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="owner.phone"></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="owner.address"></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm">
                                                <div class="flex justify-start space-x-2">
                                                 

                                                <a :href="`./owner.php?id=${owner.id}`"   title="view owner" class="text-blue-500 hover:text-blue-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" class="text-lg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="4" fill="currentColor"/><path fill="currentColor" d="M30.94 15.66A16.69 16.69 0 0 0 16 5A16.69 16.69 0 0 0 1.06 15.66a1 1 0 0 0 0 .68A16.69 16.69 0 0 0 16 27a16.69 16.69 0 0 0 14.94-10.66a1 1 0 0 0 0-.68M16 22.5a6.5 6.5 0 1 1 6.5-6.5a6.51 6.51 0 0 1-6.5 6.5"/></svg>
                                                </a>
                                                
                                                
                                              
                                                <button x-data  @click="setSession(owner.id, owner.first_name + ' ' + owner.other_names + ' ' + owner.last_name, owner.email, owner.phone, owner.notify_via)" title="send message" class="text-green-500 hover:text-green-700" onclick="showModal('.message-modal')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z"/></svg>
                                                </button>
                                                <button x-data @click="setSession(owner.id, owner.first_name + ' ' + owner.other_names + ' ' + owner.last_name, owner.email, owner.phone, owner.notify_via)" title="delete document" class="text-red-500 hover:text-red-700"   data-modal-target="delete-estate-modal" data-modal-toggle="delete-estate-modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24"><path fill="currentColor" d="M7.615 20q-.69 0-1.152-.462Q6 19.075 6 18.385V6H5V5h4v-.77h6V5h4v1h-1v12.385q0 .69-.462 1.152q-.463.463-1.153.463zm2.193-3h1V8h-1zm3.384 0h1V8h-1z"/></svg>
                                                </button>
                                                </div>
                                                </td> -->
                                            </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                    <div class="pagination" id="pagination" x-show="pagination.total > pagination.per_page"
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

        
        <!-- Modal Structure For Message -->
        <div class="message-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content max-sm:w-[40%] w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                onclick="event.stopPropagation()">
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                        <div class="bg-white rounded-lg shadow-2xl p-6">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-3">
                                <h2
                                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                     Send Message
                                </h2>
                                <button onclick="hideModal(this.closest('.message-modal'))"
                                    class="text-gray-600 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                                    </svg>
                                </button>
                            </div>
                            <!-- Modal content -->
                            <form method="post" action="../../includes/sys-admin/estate/sendEstateOwnerAMessage.php">
                                <section class="grid grid-cols-1  gap-4" x-data="{
                                    channel: null
                                 }">
                                    <div>
                                        <label for="messageType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Client</label>
                                        <p class="text-gray-600 text-base" id="user-send-message"></p>
                                    </div>
                                  
                                    <div>
                                        <label for="notify-via"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Notify via</label>
                                        <span class="text-base text-gray-600" id="notify-via"></span>
                                    </div>
                                  
                                    <div>
                                        <label for="channel_no"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">To</label>
                                        <span class="text-base text-gray-600" id="channel_no"></span>
                                    </div>
                                    <div>
                                        <label for="title"
                                            lass="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Title:</label>
                                        <input type="text" id="title" name="title" maxlength="255" required value="SHC Office"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Enter title">
                                    </div>
                                    <div>
                                        <label for="message"
                                            lass="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Message:</label>
                                        <textarea id="message" name="message" maxlength="255" required
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Enter message"></textarea>
                                    </div>
                                </section>
                                <div class="flex justify-end pt-2 mt-4">
                                    <button type="submit"
                                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Structure For Message -->
        <div class="message-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content max-sm:w-[40%] w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                onclick="event.stopPropagation()">
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                        <div class="bg-white rounded-lg shadow-2xl p-6">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-3">
                                <h2
                                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                     Send Message
                                </h2>
                                <button onclick="hideModal(this.closest('.message-modal'))"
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
                                <section class="grid grid-cols-1  gap-4" x-data="{}">
                                    <div>
                                        <label for="messageType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Channel
                                            Type</label>
                                        <select id="messageType" name="messageType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                            <option value="">
                                                Select Channel Type
                                            </option>
                                            <option value="SMS">SMS</option>
                                            <option value="E-mail">E-mail</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="phoneNumber"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Phone
                                            Number
                                        </label>
                                        <input type="text" id="phoneNumber" name="phoneNumber"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="enter phone number" />
                                    </div>
                                    <div>
                                        <label for="email"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400"
                                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                    fill="currentColor" viewBox="0 0 20 16">
                                                    <path
                                                        d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z" />
                                                    <path
                                                        d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z" />
                                                </svg>
                                            </div>
                                            <input type="email" id="email-address"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                placeholder="name@gmail.com" required />
                                        </div>
                                    </div>
                                    <div>
                                        <label for="message"
                                            lass="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Message:</label>
                                        <textarea id="message" name="message"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Enter message"></textarea>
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

        <!-- Reset password modal -->
    <div id="delete-estate-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg  text-gray-700 dark:text-white">
                        Delete Client?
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
                    <form class="space-y-4" method="post" action="../../includes/sys-admin/estate/deleteEstateOwner.php">
                    <p class="text-base text-gray-600">Delete  <span class="font-semibold" id="user"></span>. This action can't be reverted.</p>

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
    </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
    <!-- <script src="./../../resources/js/table-estate.js"></script> -->
</body>

</html>
