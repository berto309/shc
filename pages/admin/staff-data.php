<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Staff Data - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
    <?php include '../../layouts/admin/navbar.php'; // navbar content ?>
    <?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
        <div class="pb-8">
                <div class="flex justify-between items-center">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Staff Data
                </h2>
                <a href="./create-staff.php"
                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                           Create
                </a>
            </div>
                </div>


            
                <section x-data="{
                init() {
                        const self = this;
                        const deptSelect = new Choices('#dept-select', {
                            removeItemButton: true,
                            searchResultLimit: 10,
                            renderChoiceLimit: 10,
                            duplicateItemsAllowed: false,
                            noResultsText: 'No results found',
                            noChoicesText: 'No choices to choose from',
                            itemSelectText: 'Select',
                            searchPlaceholderValue: 'Search for bill type',
                            placeholder: true,
                            placeholderValue: 'Select',
                            shouldSort: false,
                            searchFloor: 1,
                            allowHTML: true
                        });
            
                        // Load  dept when the page load
                        fetch('../../includes/sys-admin/users/staffs/api/getDepartmentFilterApi.php')
                            .then(response => response.json())
                            .then(data => {
            
                               
            
                                data.data.forEach(dept => {
                                    deptSelect.setChoices([{ value: dept.id, label: dept.name }], 'value', 'label', false);
                                });
                            })
                            .catch(error => {
                                console.log(error)
                            });
            
                        // Add event listener to get the selected bill type 
                        deptSelect.passedElement.element.addEventListener('change', function(event) {
            
                            const id = deptSelect.getValue(true)
                            
                            self.deptSelected(id)
            
                        });
            
                        this.debounce(this.fetchData, 800);
                    },
                    data: [],
                    loading: false,
                    search: '',
                    dept: '',
                    pagination: {
                        total: 0,
                        per_page: 10,
                        current_page: 1,
                        total_pages: 0,
                        links: []
                    },
                    formatDate(dateString) {
                        
                        const date = new Date(dateString);

                        const day = new Intl.DateTimeFormat('en-GB', { day: '2-digit' }).format(date);
                        const month = new Intl.DateTimeFormat('en-GB', { month: '2-digit' }).format(date);
                        const year = new Intl.DateTimeFormat('en-GB', { year: 'numeric' }).format(date);

                        const formattedDate = `${day}-${month}-${year}`;

                        return formattedDate
                    },
                    deptSelected(id) {

                        this.dept = id
                        this.fetchData()
                    },
                    fetchData() {
            
                        this.loading = true;
            
                        fetch(`../../includes/sys-admin/users/staffs/api/getStaffDataApi.php?page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}&dept=${this.dept}`)
                            .then(response => response.json())
                            .then(data => {
            
                                this.data = data.data.data;
                                this.pagination = data.data.pagination;
                                
            
                            })
                            .catch((error) => {
                                console.log(error)
            
                            })
                            .finally(() => this.loading = false);
                    },
            
                    debounce(func, delay) {
                        let timer;
                        return function(...args) {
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
                    }
            }" x-init="fetchData" x-cloak>
                <!-- filters -->
                <div
                    class="md:flex md:space-x-8 items-center space-y-4 md:space-y-0 pb-5 border-2 p-5 rounded-lg border-dashed border-gray-200 my-10">
                    <!-- filter by year -->
                    <div class="md:w-1/2">

                        <select id="dept-select" name="Department"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            name="Department" required>
                            <option value="">Select Department</option>
                        </select>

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
                        <input type="search" id="onetime-searchInput" autofocus x-model="search" @input="fetchData"
                            autocomplete="off"
                            class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search Staff name" required />
                    </div>
                </div>
                <!-- end of filters -->
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Staff No
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Name
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Position
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Employment Type
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Date Of Appointment
                                </th>
                             
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <!-- Staff Table data goes here -->
                            <template x-if="!loading && data.length === 0">
                                <td colspan="6" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                            </template>
                            <template x-for="staff in data" :key="index + 1">
                                <tr>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                        <a :href="`./staff.php?id=${staff.id}`"
                                                class="text-blue-600 underline hover:text-blue-800" x-text="`STAFF ${staff.id}`">
                                        </a>
                                    </td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="staff.user_name"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="staff.position"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="staff.employment_type"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="formatDate(staff.appoint_date)"></td>
                            </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                    <div class="pagination" id="pagination" x-show="pagination.total > pagination.per_page"
                        class="pagination flex justify-center items-center gap-4 mt-4">
                        <!-- Pagination goes here -->

                        <button
                            class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer"
                            @click="prevPage" :class="{ 'disabled:opacity-50': pagination.current_page == 1 }"
                            :disabled="pagination.current_page === 1">Previous</button>
                        <template x-for="page in pagination.total_pages" :key="page">
                            <button class="px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300"
                                :class="{ 'bg-gray-400': page === pagination.current_page }" @click="goToPage(page)"
                                x-text="page"></button>
                        </template>
                        <button
                            class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer"
                            @click="nextPage" :disabled="pagination.current_page === pagination.total_pages"
                            :class="{ 'disabled:opacity-50': pagination.current_page == pagination.total_pages }">Next</button>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <!-- Attachment modal -->
    <div id="show-attachment-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Attachment
                    </h3>
                    <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="show-attachment-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5">
                    <div class="mb-4">
                        <div
                            class="w-full flex justify-between items-center p-4 px-4 border border-gray-200 rounded-lg sm:p-2">
                            <div class="w-full space-y-1">
                                <div class="w-full flex justify-between items-center">
                                    <div class="space-y-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-yellow-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                        </svg>
                                        <span class="font-semibold text-sm">file.text</span>
                                    </div>
                                    <div class="space-y-1">
                                        <button type="submit" title="Download"
                                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-xs px-2 py-2 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <!-- Specific javascript files will be here -->
    <!-- <script src="./../../resources/js/staff-data.js"></script> -->
</body>

</html>
