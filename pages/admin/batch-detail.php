<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/getBatchGeneratedBills.php';  // get batch generated bills
$title = 'Batch Generated Bills SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
        <div class="flex justify-between items-center mt-2">
            <h2
                class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white py-5">
                <?= $batch['batch_year'] ?> Batch Bills for <?= $batch['est_name'] ?> <br/>
               
            </h2>
            <a href="./batch-bill-generation.php" 
                
                    class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 w-full md:w-auto">
                    Batch bills
                
            </a>

        </div>
        <div class="text-xl font-medium leading-none tracking-tight text-blue-500 md:text-xl">
        Bill Type: <?= $batch['bill_type'] ?>
        </div>
            <!-- content -->
            <section x-data="{
                                    init() {
                                          
                                            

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
                                        
                                        fetch(`../../includes/sys-admin/billings/getBillsByBatch.php?id=<?= $batch['id'] ?>&page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}&year=${this.year}&bill_type=${this.bill_type}`)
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
                            placeholder="Search Owner/Lesee" required />
                    </div>
                </div>
              
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <?php include '../../layouts/components/bills-table.php' ?>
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
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
   <script src="./../../resources/js/choices.min.js"></script>
    <!-- <script src="./../../resources/js/onetime-bill.js"></script> -->
</body>

</html>
