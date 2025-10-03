<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/bill-types/getBillTypes.php'; // get bill types
$title = 'Batch Bill Generation - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
        <div class="flex justify-between items-center">
                        <h2
                            class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                            Batch Bills Generated
                        </h2>
                        <a href="./generate-batch-bills.php"
                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            Generate batch bills
                        </a>
                    </div>
                   
        <section x-data="{
                                    init() {
                                            const self = this;
                                            const billSelect = new Choices('#bill-select', {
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

                                              // Load  bill types when the page load
                                            fetch('../../includes/sys-admin/billings/bill-types/api/getNonRecurringBillTypesApi.php')
                                                .then(response => response.json())
                                                .then(data => {
                                        
                                                    this.billTypes = data

                                                    data.forEach(bill => {
                                                        billSelect.setChoices([{ value: bill.name, label: bill.name }], 'value', 'label', false);
                                                    });
                                                })
                                                .catch(error => {
                                                    console.log(error)
                                                });

                                            // Add event listener to get the selected bill type 
                                            billSelect.passedElement.element.addEventListener('change', function(event) {
                                                    
                                                    const name = billSelect.getValue(true)
                                                    console.log(name)
                                                    self.billTypeSelected(name) 

                                            }); 

                                        this.debounce(this.fetchData, 800);
                                    },
                                    data: [],
                                    loading: false,
                                    search: '',
                                    status: 'active',
                                    year:'',
                                    bill_type: '',
                                    pagination: {
                                        total: 0,
                                        per_page: 10,
                                        current_page: 1,
                                        total_pages: 0,
                                        links: []
                                    },
                                    billYearSelected(e){
                                       this.year = e.target.value
                                       this.fetchData()
                                    },
                                    billTypeSelected(name){
                                       this.bill_type = name
                                       this.fetchData()
                                    },
                                    fetchData() {
                                        
                                        this.loading = true;
                                        
                                        fetch(`../../includes/sys-admin/billings/getBatchBills.php?page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}&year=${this.year}&bill_type=${this.bill_type}`)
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
                                }
                            }" x-init="fetchData" x-cloak>
                <!-- filters -->
                <div
                    class="md:flex md:space-x-8 items-center space-y-4 md:space-y-0 pb-5 border-2 p-5 rounded-lg border-dashed border-gray-200 my-10">
                    <!-- filter by year -->
                    <div class="md:w-1/2">
                        
                            <select id="bill-select"  name="Bill Type"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    name="Bill Type" required>
                                    <option value="">Select Bill Type</option>
                                </select>
                        
                    </div>
                    <!-- filter by product -->
                    <div class="md:w-1/2">
                        <select @change="billYearSelected"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required>
                            <!--replace with data from database -->
                            <option value="">Select Year</option>
                            <?php
                            $currentYear = date('Y');
                            $startYear = 2024;
                            $endYear = $currentYear + 10;
                            for ($year = $startYear; $year <= $endYear; $year++) {
                                echo "<option value='$year'>$year</option>";
                            }
                            ?>
                        </select>
                    </div>
                 
                </div>
                <!-- end of filters -->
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
                            placeholder="Search Bill type" required />
                    </div>
                </div>
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                    <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Batch No
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill Type
                                </th>                   
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Year
                                </th>                   
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bills count
                                </th>                   
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Generated By
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Date & Time
                                </th>

                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Action
                                </th>
                            </tr>
                        </thead>    
                        <tbody id="table-body">
                            <!-- Invoice Table data goes here -->
                            <template x-if="!loading && data.length === 0">
                                <td colspan="20" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                            </template>
                            <template x-for="batch in data" :key="index + 1">
                            <tr>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                <a :href="`./batch-detail.php?id=${batch.id}`" class="text-blue-600 underline hover:text-blue-800" x-text="`BATCH ${batch.id}`">
                                </a>
                               </td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="`${batch.bill_type} - ${batch.est_name}`"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="batch.batch_year"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="batch.bills_count"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="batch.user"></td>
                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="batch.created_at"></td>
                               <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                    <a :href="`batch-bill-report.php?id=${batch.id}`" class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"> View Report</a>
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
                       
                        <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="prevPage" :class="{ 'disabled:opacity-50' : pagination.current_page == 1 }" :disabled="pagination.current_page === 1">Previous</button>
                        <template x-for="page in pagination.total_pages" :key="page">
                            <button class="px-4 py-2 mx-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300" :class="{ 'bg-gray-400': page === pagination.current_page }" @click="goToPage(page)" x-text="page"></button>
                        </template>
                        <button class="px-4 py-2 mx-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 cursor-pointer" @click="nextPage" :disabled="pagination.current_page === pagination.total_pages" :class="{ 'disabled:opacity-50' : pagination.current_page == pagination.total_pages }">Next</button>
                    </div>
                </div>
            </section>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
   <!-- Specific javascript files for this page will be here -->
    <!-- <script src="./../../resources/js/batch-bill-table.js"></script> -->
</body>

</html>
