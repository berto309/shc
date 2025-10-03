<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Leave Requests - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
    <?php include '../../layouts/admin/navbar.php'; // navbar content ?>
    <?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="pt-4 mt-14 ">
            <div class="flex justify-between items-center my-8">
                <h2 class="text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Leave Requests
                </h2>
                <a href="./create-leave.php"
                    class="inline-flex px-5 py-2 text-base font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition-all  focus:ring-4 focus:ring-blue-700 sm:w-auto ">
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
                    bill_type: '',
                    pagination: {
                        total: 0,
                        per_page: 10,
                        current_page: 1,
                        total_pages: 0,
                        links: []
                    },
                    billYearSelected(e) {
                        this.year = e.target.value
                        this.fetchData()
                    },
                    async deleteLeave(id, name, start, end) {
                            
                        document.querySelector('#delete-user').innerHTML = name
                        document.querySelector('#delete-start').innerHTML = start
                        document.querySelector('#delete-end').innerHTML = end
                        
                    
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
                    },
                    async approveLeave(id, name, start, end) {
                            
                        document.querySelector('#approve-user').innerHTML = name
                        document.querySelector('#approve-start').innerHTML = start
                        document.querySelector('#approve-end').innerHTML = end
                        
                    
                        const data = {
                            sessionKey: id 
                        };
                        console.log(data)
                        try {
                            const response = await fetch('../../includes/sys-admin/leaves/setLeaveRequestToApprove.php', {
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
                    },
                    deptSelected(id) {

                        this.dept = id
                        this.fetchData()
                    },
                    formatDate(dateString) {
                        
                        const date = new Date(dateString);

                        const day = new Intl.DateTimeFormat('en-GB', { day: '2-digit' }).format(date);
                        const month = new Intl.DateTimeFormat('en-GB', { month: '2-digit' }).format(date);
                        const year = new Intl.DateTimeFormat('en-GB', { year: 'numeric' }).format(date);

                        const formattedDate = `${day}-${month}-${year}`;

                        return formattedDate
                    },
                    fetchData() {
            
                        this.loading = true;
            
                        fetch(`../../includes/sys-admin/leaves/api/getLeaveRequestsApi.php?page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}&dept=${this.dept}`)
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

                        <select id="dept-select" name="department"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            name="department" required>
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
                            placeholder="Search Employee" required />
                    </div>
                </div>
                <!-- end of filters -->
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Employee
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Department
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                     Days Requested
                                </th>
                            
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                   Status
                                </th>
                            
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Commence Date
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Resume Date
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <!-- Leave requests Table data goes here -->
                            <template x-if="!loading && data.length === 0">
                                <td colspan="20" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                            </template>
                            <template x-for="leave in data" :key="index + 1">
                                <tr>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="leave.user_name"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="leave.department"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="leave.days_requested"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="leave.status"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="formatDate(leave.commence_date)"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="formatDate(leave.resume_date)"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm">
                                    <div class="flex justify-start space-x-2">
                                        <button  @click="approveLeave(leave.id, leave.user_name, formatDate(leave.commence_date), formatDate(leave.resume_date))" title="approve leave request" class="text-green-500 hover:text-green-700"   data-modal-target="approve-leave-modal" data-modal-toggle="approve-leave-modal">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="currentColor" d="m17.371 19.827l2.84-2.796l-.626-.627l-2.214 2.183l-.955-.975l-.627.632zM6.77 8.731h10.462v-1H6.769zM18 22.116q-1.671 0-2.835-1.165Q14 19.787 14 18.116t1.165-2.836T18 14.116t2.836 1.164T22 18.116q0 1.67-1.164 2.835Q19.67 22.116 18 22.116M4 20.769V5.616q0-.672.472-1.144T5.616 4h12.769q.67 0 1.143.472q.472.472.472 1.144v5.944q-.892-.293-1.828-.301t-1.845.241H6.769v1h7.312q-.752.521-1.326 1.223t-.946 1.546H6.77v1h4.71q-.108.404-.168.815t-.061.858q0 .685.143 1.359t.43 1.299l-.034.034l-1.135-.826l-1.346.961l-1.346-.961l-1.346.961l-1.347-.961z"/></svg>
                                        </button>
                                        <button  @click="deleteLeave(leave.id, leave.user_name, formatDate(leave.commence_date), formatDate(leave.resume_date))" title="delete document" class="text-red-500 hover:text-red-700"   data-modal-target="leave-modal" data-modal-toggle="leave-modal">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="currentColor" d="M7.615 20q-.69 0-1.152-.462Q6 19.075 6 18.385V6H5V5h4v-.77h6V5h4v1h-1v12.385q0 .69-.462 1.152q-.463.463-1.153.463zm2.193-3h1V8h-1zm3.384 0h1V8h-1z"/></svg>
                                        </button>
                                    </div> 
                                    </td>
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
            


            
        <!-- Delete Leave -->
    <div id="leave-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg  text-gray-700 dark:text-white">
                        Delete Leave Request?
                    </h3>
                    
                    <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="leave-modal">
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
                    <form class="space-y-4" method="post" action="../../includes/sys-admin/leaves/deleteLeaveRequest.php">
                        <div class="text-center">
                        <p class="text-base text-gray-600">Delete  <span class="font-semibold" id="delete-user"></span> leave with period 
                        <span class="font-semibold" id="delete-start"></span> to <span class="font-semibold" id="delete-end"></span>? This action can't reversed.</p>
                        </div>

                        <div class="flex items-center gap-2 w-full">
                        <button type="button" data-modal-hide="leave-modal" 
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
            
        <!-- Approve Leave -->
    <div id="approve-leave-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg  text-gray-700 dark:text-white">
                       Approve Leave Request?
                    </h3>
                    
                    <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="approve-leave-modal">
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
                    <form class="space-y-4" method="post" action="../../includes/sys-admin/leaves/approveLeaveRequest.php">
                        <div class="text-center">
                        <p class="text-base text-gray-600">Approve  <span class="font-semibold" id="approve-user"></span> leave with period 
                        <span class="font-semibold" id="approve-start"></span> to <span class="font-semibold" id="approve-end"></span>? This action can't reversed.</p>
                        </div>

                        <div class="flex items-center gap-2 w-full">
                        <button type="button" data-modal-hide="approve-leave-modal" 
                            class=" text-white  w-1/2 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            >Cancel</button>
                            <button type="submit" 
                                class=" text-white w-1/2 bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
                               >Approve</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
            
     


            
   

    
    </div>
    <?php include '../../layouts/admin/scripts.php'; ?>

    <!-- Specific javascript files will be here -->
    <script src="./../../resources/js/choices.min.js"></script>
</body>

</html>
