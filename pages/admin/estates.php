<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Estates - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14" x-data="{
                                    init() {
                                        const self = this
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

                                        this.debounce(this.fetchData, 800);

                                         // Load  bill types when the page load
                                        fetch('../../includes/sys-admin/billings/bill-types/api/getNonRecurringBillTypesApi.php')
                                            .then(response => response.json())
                                            .then(data => {
                                    
                                                this.billTypes = data

                                                data.forEach(bill => {
                                                    billSelect.setChoices([{ value: bill.id, label: bill.name }], 'value', 'label', false);
                                                });
                                            })
                                            .catch(error => {
                                                console.log(error)
                                            });

                                        
                                            // Add event listener to get the selected bill type 
                                            billSelect.passedElement.element.addEventListener('change', function(event) {
                                                    
                                                    const id = billSelect.getValue(true)
                                                
                                             self.billTypeSelected(id)

                                            }); 

                                           
                                    },
                                    billTypes: [],
                                    client_id: null,
                                    estate_id: null,
                                    est_name: null,
                                    bill_type: null,
                                    openCreateBill: false,
                                    openDelete: false,
                                    billingSummary: {
                                        client: null,
                                        estate_name: null,
                                        bill_type: null,
                                        prop_class_rate: null,
                                        rate_multiplier: null,
                                        prop_class: null,
                                        plot_size: null,
                                        num_of_years: null,
                                        bill_total: null
                                    },
                                    responseMessage: null,
                                    user: null,
                                    data: [],
                                    reset() {
                                    this.billingSummary = {}
                                    this.$refs['bill_year'].value = ''                            
                                    
                                    },
                                     billTypeSelected(id){
                                      
                                        let billType = id
                                        let client = this.client_id
                                        let estate = this.estate_id

                                        // get bill summary data

                                        
                                            fetch(`../../includes/sys-admin/billings/api/getBillingSummaryApi.php?client_id=${client}&estate_id=${estate}&bill_type=${billType}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                this.billingSummary = data
                                            })
                                            .catch(error => {
                                                    console.log(error)
                                            });
                                    },
                                showBill(id, est_name, owner_id){

                                    this.estate_id = id
                                    this.client_id = owner_id
                                    this.est_name = est_name
                                    
                                   this.openCreateBill = true 
                                   
                                },
                                deleteEstate(id, est_name, owner_id){

                                    this.openDelete = true 
                                    this.est_name = est_name
                                    this.setSession(id, est_name)
                                },
                                async setSession(id, name) {
                            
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
                            }" x-init="fetchData" x-cloak  >
            <!-- view estate data and table -->
            <div class="w-full overflow-y-auto">
                <div class="pb-8">
                <div class="flex justify-between items-center">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Estates
                </h2>
                <a href="./create-estate.php"
                    class="inline-flex px-5 py-2 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-all  focus:ring-4 focus:ring-blue-300 sm:w-auto ">
                    Create
                </a>
            </div>

            <!-- Create Bill Modal -->
            <div  @open.window="openCreateBill = true"  x-on:keydown.esc.prevent="openCreateBill = false" x-cloak>
 
  <!-- END Placeholder -->

  <!-- Modal Backdrop -->
  <div
    x-cloak
    x-show="openCreateBill"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-bind:aria-hidden="!openCreateBill"
    tabindex="-1"
    role="dialog"
    class="z-50 fixed inset-0 overflow-y-auto overflow-x-hidden bg-zinc-900/75 p-4 backdrop-blur-sm will-change-auto lg:p-8"
  x-cloak>
    <!-- Modal Dialog -->
    <div
      x-cloak
      x-show="openCreateBill"
      x-on:click.away="openCreateBill = false"
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 scale-90 -translate-y-full"
      x-transition:enter-end="opacity-100 scale-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 scale-100 translate-y-0"
      x-transition:leave-end="opacity-0 scale-125 translate-y-full"
      role="document"
      class="mx-auto flex w-full max-w-3xl flex-col overflow-hidden rounded-lg bg-white shadow-sm will-change-auto dark:bg-zinc-800 dark:text-zinc-100"
    >
      <div
        class="flex items-center justify-between bg-zinc-50 px-5 py-4 dark:bg-zinc-700/20"
      >
        <h3 class="text-lg font-bold"> Generate Bill for <span x-text="est_name"></span></h3>
        
        <div class="-my-4">
          <button
            x-on:click="openCreateBill = false"
            type="button"
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold leading-5 text-zinc-800 hover:border-zinc-300 hover:text-zinc-900 hover:shadow-sm focus:ring-zinc-300/25 active:border-zinc-200 active:shadow-none dark:border-zinc-700 dark:bg-transparent dark:text-zinc-300 dark:hover:border-zinc-600 dark:hover:text-zinc-200 dark:focus:ring-zinc-600/50 dark:active:border-zinc-700"
          >
            <svg
              class="hi-solid hi-x -mx-1 inline-block size-4"
              fill="currentColor"
              viewBox="0 0 20 20"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                fill-rule="evenodd"
                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                clip-rule="evenodd"
              ></path>
            </svg>
          </button>
        </div>
      </div>
      <form class="space-y-4" method="post" action="../../includes/sys-admin/billings/generateBill.php">
        <div class="grow p-5">
            <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="max-sm:col-span-2 md:col-span-1">
                    <label for="year"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Year</label>
                        <select name="year"  x-ref="bill_year"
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
                <div class="max-sm:col-span-2 md:col-span-1">
                    <label for="billType"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill
                        Type</label>
                        <select id="bill-select"  
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                name="BillType" required>
                                <option value="">Select Bill Type</option>
                        </select>
                </div>

                <!--                            <div id="summaryContent" class="col-span-2">-->
                                   
                <!--                    <div class="mb-4 max-sm:col-span-12 md:col-span-12 border rounded-lg mt-6" x-show="billingSummary?.client?.length > 0">-->
                <!--    <div class="w-full p-4 border-b">-->
                <!--        <h3 class="text-lg font-medium text-gray-800">Bill Summary<h3>-->
                <!--    </div>-->
                    
                <!--    <div class="flex md:flex-row flex-col justify-between md:gap-2">-->

                <!--        <div class="w-full p-5 flex md:flex-row flex-col">-->
                <!--            <div class="w-full space-y-4">-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Client</span>-->
                <!--                    <span  class="text-gray-800 text-base font-medium" x-text="billingSummary.client"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Estate name</span>-->
                <!--                    <span class="text-gray-800 text-base font-medium" x-text="billingSummary.estate_name"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Bill Type</span>-->
                <!--                    <span class="text-gray-800 text-base font-medium" x-text="billingSummary.bill_type"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center text-left">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Property class rate</span>-->
                <!--                    <span class="text-gray-800 text-base font-medium" x-text="billingSummary.prop_class_rate"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center text-left">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Rate Multiplier</span>-->
                <!--                    <span class="text-gray-800 text-base font-medium" x-text="billingSummary.rate_multiplier"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Property class</span>-->
                <!--                    <span class="text-gray-700 text-base font-medium" x-text="billingSummary.prop_class"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Plot size</span>-->
                <!--                    <span class="text-gray-800 text-base font-medium" x-text="billingSummary.plot_size"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Number of years</span>-->
                <!--                    <span class="text-gray-800 text-base font-medium" x-text="billingSummary.num_of_years"></span>-->
                <!--                </div>-->
                <!--                <div class="flex md:flex-row flex-col justify-between md:items-center">-->
                <!--                    <span class="text-gray-500 text-base font-medium">Bill Total</span>-->
                <!--                    <span class="text-gray-800 text-base font-bold" x-text="`GHS ${billingSummary.bill_total}`"></span>-->
                <!--                </div>-->


                <!--            </div>-->
                <!--        </div>-->

                <!--        </div>-->
                
                <!--</div>-->
                <!--                </div>-->
            </section>
        </div>
      <div
        class="flex items-center justify-end gap-1.5 border-t border-zinc-100 px-5 py-4 dark:border-zinc-700/50"
      >
        <button
          x-on:click="openCreateBill = false"
          type="button"
          class="inline-flex items-center justify-center bg-gray-400 hover:bg-gray-500 gap-2 rounded-lg border b border-zinc-200 px-3 py-2 text-sm font-semibold leading-5 text-white hover:border-zinc-300  hover:shadow-sm focus:ring-zinc-300/25 active:border-zinc-200 active:shadow-none dark:border-zinc-700 dark:bg-transparent dark:text-zinc-300 dark:hover:border-zinc-600 dark:hover:text-zinc-200 dark:focus:ring-zinc-600/50 dark:active:border-zinc-700"
        >
          Close
          
        </button>
        <button
          type="submit"
          class="inline-flex items-center justify-center gap-2 rounded-lg border bg-blue-700 hover:bg-blue-800 border-zinc-800 px-3 py-2 text-sm font-medium leading-5 text-white hover:border-blue-300  focus:outline-none focus:ring-2 focus:ring-zinc-500/50 active:border-zinc-700 active:bg-zinc-700 dark:border-zinc-700/50 dark:bg-zinc-700/50 dark:ring-zinc-700/50 dark:hover:border-zinc-700 dark:hover:bg-zinc-700/75 dark:active:border-zinc-700/50 dark:active:bg-zinc-700/50"
        >
          Generate Bill
        </button>
        
      </div>
      </form>
    </div>
    
    <!-- END Modal Dialog -->
  </div>
  <!-- END Modal Backdrop -->
</div>
    
                <!-- Delete Estate Modal -->
    <div  @open.window="openDelete = true"  x-on:keydown.esc.prevent="openDelete = false" x-cloak>
            
            <!-- END Placeholder -->

            <!-- Modal Backdrop -->
            <div
                x-cloak
                x-show="openDelete"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-bind:aria-hidden="!openDelete"
                tabindex="-1"
                role="dialog"
                class="z-50 fixed inset-0 overflow-y-auto overflow-x-hidden bg-zinc-900/75 p-4 backdrop-blur-sm will-change-auto lg:p-8"
            x-cloak>
                <!-- Modal Dialog -->
                <div
                x-cloak
                x-show="openDelete"
                x-on:click.away="openDelete = false"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 -translate-y-full"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-125 translate-y-full"
                role="document"
                class="mx-auto flex w-full max-w-3xl flex-col overflow-hidden rounded-lg bg-white shadow-sm will-change-auto dark:bg-zinc-800 dark:text-zinc-100"
                >
                <div
                    class="flex items-center justify-between bg-zinc-50 px-5 py-4 dark:bg-zinc-700/20"
                >
                    <h3 class="text-lg font-bold"> Delete Estate <span x-text="est_name"></span></h3>
                    
                   
                </div>
                <form class="space-y-4" method="post" action="../../includes/sys-admin/estate/deleteEstate.php">
                <div class="grow p-5">
                                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                     <p>This action can not be reversed.</p>          
                                </section>

                                
                </div>
                <div
                    class="flex items-center justify-end gap-1.5 border-t border-zinc-100 px-5 py-4 dark:border-zinc-700/50"
                >
                    <button
                    x-on:click="openDelete = false"
                    type="button"
                    class="inline-flex items-center justify-center bg-gray-400 hover:bg-gray-500 gap-2 rounded-lg border b border-zinc-200 px-3 py-2 text-sm font-semibold leading-5 text-white hover:border-zinc-300  hover:shadow-sm focus:ring-zinc-300/25 active:border-zinc-200 active:shadow-none dark:border-zinc-700 dark:bg-transparent dark:text-zinc-300 dark:hover:border-zinc-600 dark:hover:text-zinc-200 dark:focus:ring-zinc-600/50 dark:active:border-zinc-700"
                    >
                    Close
                    
                    </button>
                    <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border bg-red-700 hover:bg-red-800 border-red-800 px-3 py-2 text-sm font-medium leading-5 text-white hover:border-red-300  focus:outline-none focus:ring-2 focus:ring-zinc-500/50 active:border-zinc-700 active:bg-zinc-700 dark:border-zinc-700/50 dark:bg-zinc-700/50 dark:ring-zinc-700/50 dark:hover:border-zinc-700 dark:hover:bg-zinc-700/75 dark:active:border-zinc-700/50 dark:active:bg-zinc-700/50"
                    >
                   Yes, Delete
                    </button>
                    
                </div>
                </form>
            </div>
            
            <!-- END Modal Dialog -->
        </div>
        <!-- END Modal Backdrop -->
    </div>
    
                

                <div class="my-4 md:flex items-center justify-end lg:my-0">
                    <div class=" relative md:w-80">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"></path>
                                </svg>
                            </div>
                            <input type="search" id="searchInput" placeholder="Search Owner/Leasee" x-model="search" @input="fetchData" autocomplete="off" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-red-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search... ">

                    </div>
            </div>
                <!-- table data -->
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Account Number 
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Account Status 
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
                                    <div class="flex  space-x-2">
                                        <button x-show="est.media !== null" title="view picture" @click=" document.querySelector('#picture').src = `../../media/property-imgs/${est.media}`" class="view-picture-btn text-blue-500 hover:text-blue-700" onclick="showModal('.picture-modal'); 
                                                        
                                                       
                                                            ;">
                                                         
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 1024 1024"><path fill="currentColor" d="M928 160H96c-17.7 0-32 14.3-32 32v640c0 17.7 14.3 32 32 32h832c17.7 0 32-14.3 32-32V192c0-17.7-14.3-32-32-32M338 304c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64m513.9 437.1a8.11 8.11 0 0 1-5.2 1.9H177.2c-4.4 0-8-3.6-8-8c0-1.9.7-3.7 1.9-5.2l170.3-202c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l99.4 118l158.1-187.5c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l229.6 271.6c2.6 3.3 2.2 8.4-1.2 11.2"/></svg>
                                        </button>
                                        <button x-show="est?.media === null" title="view picture" class="view-picture-btn text-blue-500 hover:text-blue-700" onclick="showModal('.picture-modal', 'https://via.placeholder.com/500x300?text=Property+Document')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 1024 1024"><path fill="currentColor" d="M928 160H96c-17.7 0-32 14.3-32 32v640c0 17.7 14.3 32 32 32h832c17.7 0 32-14.3 32-32V192c0-17.7-14.3-32-32-32M338 304c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64m513.9 437.1a8.11 8.11 0 0 1-5.2 1.9H177.2c-4.4 0-8-3.6-8-8c0-1.9.7-3.7 1.9-5.2l170.3-202c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l99.4 118l158.1-187.5c2.8-3.4 7.9-3.8 11.3-1c.3.3.7.6 1 1l229.6 271.6c2.6 3.3 2.2 8.4-1.2 11.2"/></svg>
                                    </button>
                                        <button title="generate bill" class="text-yellow-500 hover:text-yellow-400" x-ref="show_bill_modal" @click="showBill(est.id, `${est.account_no} - ${est.estate_name}`, est.owner)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 20 20"><path fill="currentColor" d="M10 2v4.5A1.5 1.5 0 0 0 11.5 8H16v8.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 4 16.5v-13A1.5 1.5 0 0 1 5.5 2zm1 .25V6.5a.5.5 0 0 0 .5.5h4.25z"/></svg>
                                        </button>
                                        <button x-data @click="deleteEstate(est.id, `${est.account_no} - ${est.estate_name}`, est.owner)" x-ref="delete_estate_modal"  title="delete estate" class="text-red-500 hover:text-red-700">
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

     <!-- generate bill -->
      <!-- Modal -->


<!-- END Modal -->


        <!-- Modal Structure For Bill -->
        <div class="bill-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                >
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
                                            <select id="bill-select"  name="Bill Type"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    name="Bill Type" required>
                                                    <option value="">Select Bill Type</option>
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
   <script src="./../../resources/js/choices.min.js"></script>
   <?php 
        unset($_SESSION['client_id'], $_SESSION['bill_type'], $_SESSION['estate_id']);
    ?>
    <!-- <script src="./../../resources/js/table-estate.js"></script> -->
      <!-- Show service modal -->

    <script>

       
        // Function to show modal and set picture URL
        function showModal(modalSelector) {
        const modal = document.querySelector(modalSelector) // Select the modal
        if (!modal) return
        // const imageView = modal.querySelector('.image-to-view')
        // imageView.src = propertyDocumentImageUrl // Set the source of the image dynamically
        // imageView.alt = 'Property Document' // Optionally set a dynamic alt text
        modal.classList.
        remove('hidden') // Show the modal
        }

        
        // Function to hide modal
        function hideModal(modal) {
        if (!modal) return
        modal.classList.add('hidden')
        }
    </script>
</body>

</html>
