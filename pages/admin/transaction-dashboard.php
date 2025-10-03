<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/billings/payments/getPaymentStats.php'; // get Payment stats

$title = 'Tranactions Report - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
          <div class="flex justify-between items-center mt-2 mb-4">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    <b>Transactions / Payment Dashboard</b>
                </h2>
                <button id="accountpayment-modal" type="button" x-data
                    @click="document.querySelector('.accountpayment-modal').classList.remove('hidden')"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2  dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Payment On Accounts
                </button>
            </div>
           

            <section class="grid md:grid-cols-4 gap-5">
                <!-- total transaction -->
                <div
                    class="max-w-md shadow-md flex flex-col bg-white border border-t-4 border-t-blue-600 rounded-xl dark:bg-gray-300 dark:border-t-blue-500 dark:shadow-neutral-700/70">
                    <div class="p-4 md:p-5">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">
                            Expected Transactions
                        </h3>
                        <p class="mt-2 text-gray-500 dark:text-neutral-400 font-semibold text-xl">
                            GHS <?= roundOff($billStats['total_bills']) ?>
                        </p>
                    </div>  
                </div>
                <!-- end total transaction -->

                <!-- successful transaction -->
                <div
                    class="max-w-md shadow-md flex flex-col bg-white border border-t-4 border-t-green-600 rounded-xl dark:bg-gray-300 dark:border-t-green-500 dark:shadow-neutral-700/70">
                    <div class="p-4 md:p-5">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">
                            Collected/Paid Transactions
                        </h3>
                        <p class="mt-2 text-gray-500 dark:text-neutral-400 font-semibold text-xl">
                            GHS <?= roundOff($paymentStats['success_total']) ?>
                        </p>
                    </div>
                </div>

                <!-- pending transaction -->
                <div
                    class="max-w-md shadow-md flex flex-col bg-white border border-t-4 border-t-orange-600 rounded-xl dark:bg-gray-300 dark:border-t-orange-500 dark:shadow-neutral-700/70">
                    <div class="p-4 md:p-5">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">
                            Pending Transactions
                        </h3>
                        <p class="mt-2 text-gray-500 dark:text-neutral-400 font-semibold text-xl">
                            GHS <?= roundOff($paymentStats['pending_total']) ?>
                        </p>
                    </div>
                </div>
                <!-- end successful transaction -->

                <!-- failed transaction -->
                <div
                    class="max-w-md shadow-md flex flex-col bg-white border border-t-4 border-t-red-600 rounded-xl dark:bg-gray-300 dark:border-t-red-500 dark:shadow-neutral-700/70">
                    <div class="p-4 md:p-5">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">
                            Defaulted / Arrears Transactions
                        </h3>
                        <p class="mt-2 text-gray-500 dark:text-neutral-400 font-semibold text-xl">
                            GHS <?= roundOff($billStats['total_outstand']) ?>
                        </p>
                    </div>
                </div>
                <!-- end failed transaction -->
            </section>
            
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
                        
                            self.billTypeSelected(name)
            
                        });
            
                        this.debounce(this.fetchData, 800);
                    },
                    data: [],
                    loading: false,
                    search: '',
                    status: '',
                    bill_type: '',
                    pagination: {
                        total: 0,
                        per_page: 10,
                        current_page: 1,
                        total_pages: 0,
                        links: []
                    },
                    paymentStatusSelected(e) {
                        this.status = e.target.value

                        this.fetchData()
                    },
                    billTypeSelected(name) {
                        this.bill_type = name
                        this.fetchData()
                    },
                    fetchData() {
            
                        this.loading = true;
            
                        fetch(`../../includes/sys-admin/billings/payments/getPayments.php?page=${this.pagination.current_page}&perPage=${this.pagination.per_page}&search=${this.search}&status=${this.status}&bill_type=${this.bill_type}`)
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

                        <select id="bill-select" name="Bill Type"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            name="Bill Type" required>
                            <option value="">Select Bill Type</option>
                        </select>

                    </div>
                    <!-- filter by product -->
                    <div class="md:w-1/2">
                        <select @change="paymentStatusSelected"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required>
                            <!--replace with data from database -->
                            <option value="">Select Status</option>
                            <option value="success">Success</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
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
                            placeholder="Search Payer/Cashier" required />
                    </div>
                </div>
                <!-- end of filters -->
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Action
                                </th> 
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill No
                                </th> 
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill Type
                                </th> 
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Amount (GHS)
                                </th> 
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Status
                                </th> 
                                 
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payer name
                                </th>

                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Transaction Id
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Date
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Cashier
                                </th>
                             
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payment source
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payment mode
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Payment type
                                </th>
                              
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Transaction Channel
                                </th>
                               
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <!-- Invoice Table data goes here -->
                            <template x-if="!loading && data.length === 0">
                                <td colspan="20" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'"></td>
                            </template>
                            <template x-for="payment in data" :key="index + 1">
                                <tr>
                                    <td
                                        class="px-5 py-3 border-b border-gray-200 bg-white text-xs text-center" >
                                        <a  class="btn-submit whitespace-nowrap text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-2 py-2 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" :href="`./receipt.php?id=${payment.id}`"> View Receipt</a>
                                    </td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                        <a :href="`./bill-details.php?id=${payment.billing_id}`"
                                            class="text-blue-600 underline hover:text-blue-800" x-text="`BILL ${payment.billing_id}`">
                                        </a>
                                    </td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.bill_type"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.amount"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.payment_status"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                        <span x-show="payment.paid_by === 'Self'" class="whitespace-nowrap" x-text="payment.client"></span>
                                        <span x-show="payment.paid_by === 'Others'" class="whitespace-nowrap" x-text="`${payment.payer_name} - ${payment.payer_contact}`"></span>
                                    </td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.transaction_id"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.payment_date"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.cashier"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.payment_source"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.payment_mode"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.payment_type"></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="payment.transaction_channel">-</td>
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

       <!-- Payment on account -->
       <div class="accountpayment-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50">
                <div
                    class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5">
                    <div class="flex flex-col items-center justify-center w-full h-full">
                        <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                            <div class="bg-white rounded-lg shadow-2xl p-6" x-data="{
                                breakdownSummary: [], 
                                amount: null,
                                estate_id: null, 
                                payment_source: null,    
                                errors: {},
                                message: '',
                                errorMessage: '',
                                totalOutStand: null,
                                noBills: false,
                                isLoading: false,
                                amountPaidInput: false,
                                paymentSourceInput: false,
                                paidByInput: false,
                                paymentSourceInputCheque: false,
                                paymentSourceInputMomo: false,
                                estates: [],
                                billTypes: [],
                                client_id: null,
                                estate_id: null,
                                bill_type: null,
                                phoneNumber: '',
                                countryCode: '',
                                responseMessage: '',
                                errorMsg: '',
                                iti: null,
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
                                init() {

                         this.iti = intlTelInput(this.$refs.phoneInput, {
                                        utilsScript: `./../../resources/js/utils.js`,
                                         initialCountry: 'gh',
                                         nationalMode: true,
                                       
                                    });

                                     this.$refs.phoneInput.addEventListener('countrychange', () => {
                                        this.validatePhoneNumber();

                                        const countryData = this.iti.getSelectedCountryData();
                                        this.countryCode  = countryData.iso2;
                            
                                    });


                        const self = this;
                        const userSelect = new Choices('#user-select', {
                            removeItemButton: true,
                            searchResultLimit: 10,
                            renderChoiceLimit: 10,
                            duplicateItemsAllowed: false,
                            noResultsText: 'No results found',
                            noChoicesText: 'No choices to choose from',
                            itemSelectText: 'Select',
                            searchPlaceholderValue: 'Search for estate owner',
                            placeholder: true,
                            placeholderValue: 'Select', 
                            shouldSort: false,
                            searchFloor: 1,
                            allowHTML: true
                        });

                                
                        const estateSelect = new Choices('#estate-select', {
                            removeItemButton: true,
                            searchResultLimit: 10,
                            renderChoiceLimit: 10,
                            duplicateItemsAllowed: false,
                            noResultsText: 'No results found',
                            noChoicesText: 'No choices to choose from',
                            itemSelectText: 'Select',
                            searchPlaceholderValue: 'Search for account no',
                            placeholder: true,
                            placeholderValue: 'Select', 
                            shouldSort: false,
                            searchFloor: 1,
                            allowHTML: true
                        });

                       
                        // Load the first 10 users when the page loads
                        fetch('../../includes/sys-admin/estate/api/getEstateOwnersLimitApi.php')
                            .then(response => response.json())
                            .then(data => {
                    
                                data.forEach(user => {
                                    userSelect.setChoices([{ value: user.id, label: user.text }], 'value', 'label', false);
                                });
                            })
                            .catch(error => {
                                console.log(error)
                            });

                       

                                // Search function to fetch users
                                const searchUsers = (query) => {
                                    fetch(`../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            userSelect.clearChoices();
                                            userSelect.setChoices(data, 'id', 'text', true);
                                        });
                                };

                                // Debounce function to throttle search requests
                                const debounce = (func, delay) => {
                                    let debounceTimer;
                                    return function() {
                                        const context = this;
                                        const args = arguments;
                                        clearTimeout(debounceTimer);
                                        debounceTimer = setTimeout(() => func.apply(context, args), delay);
                                    }
                                };

                                // Add event listener for searching users with debouncing
                                userSelect.passedElement.element.addEventListener('search', debounce(function(event) {
                                    if (event.detail.value.length >= 1) {
                                        searchUsers(event.detail.value);
                                    }
                                }, 500)); 

                                // Add event listener to get selected user
                                userSelect.passedElement.element.addEventListener('change', function(event) {
                                        const id = userSelect.getValue(true)
                                        estateSelect.clearStore()
                                
                                    fetch(`../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`)
                                        .then(response => response.json())
                                        .then(data => {
                                        
                                        this.client_id = data.id

                                           fetch(`../../includes/sys-admin/estate/api/getClientEstatesApi.php?id=${id}`)
                                                .then(response => response.json())
                                                .then(data => {


                                                    
                                                    this.estate_id = id

                                                    estateSelect.clearStore()

                                                    data.forEach(est => {
                                                estateSelect.setChoices([{ value: est.id, label: `${est.account_no} - ${est.estate_name}` }], 'value', 'label', false);
                                            });

                                                })
                                                .catch(error => {
                                                    console.log(error)
                                                });
                                    
                                        })
                                        .catch(error => {
                                            console.log(error)
                                        });
                                }); 

                                // Add event listener to get the selected bill type 
                                estateSelect.passedElement.element.addEventListener('change', function(event) {
                                        
                                        const id = estateSelect.getValue(true)
                                        self.estate_id = id
                                        self.estateSelected(id) 


                                }); 

                                },
                                 validatePhoneNumber() {
                                        const countryData = this.iti.getSelectedCountryData();
                                        if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
                                        
                                            this.phoneNumber =  this.iti.getNumber()


                                            this.errorMsg = '';
                                        
                                        } else {
                                    
                                    
                                           let errorMaps = [
                                            'Invalid number',
                                            'Invalid country code',
                                            'Too short', 
                                            'Too long',
                                            'Invalid number'
                                        ];
                                        const errorCode = this.iti.getValidationError()
                                        this.phoneNumber = '';
                                        this.errorMsg = errorMaps[errorCode] || 'Invalid number'
                                        
                                        }

                                               
                                        if (countryData && countryData.dialCode) {
                                        
                                            if(countryData.iso2 === 'gh') {
                                                const dialCode = countryData.dialCode;
                                                this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                                               
                                            }
                                          
                                        }
                                },
                                async estateSelected(id) {
                                       
                                        await fetch(`../../includes/sys-admin/billings/payments/getTotalOutstandingAmountForAccount.php?estate_id=${id}`)
                                        .then(response => response.json())
                                        .then(data => {
                                
                                           if(data.success) {
                                           
                                             this.totalOutStand = data.data 
                                         
                                           } 
                                            
                                        })
                                        .catch(error => {
                                            
                                            console.log(error)
                                        })
                                },
                                hasError(field) {
                            
                                    if (this.errors[field] && this.errors[field].length > 0) {
                            
                                        return this.errors[field][0]
                                    } else {
                                        return ''
                                    }
                            
                            
                                },
                                showBreakdownButton(){
                                  return (this.amount !==  null && this.estate_id != null && this.payment_source != null)
                                },
                                async getPaymentBreakdown() {
                                        if(!this.showBreakdownButton()) {
                                          alert('Estate Account Number, Amount and payment source is required.')
                                          return;
                                        }

                                        this.isLoading = false
                                        await fetch(`../../includes/sys-admin/billings/payments/getPaymentOnAccountSummary.php?estate_id=${this.estate_id}&amount=${this.amount}&payment_source=this.payment_source`)
                                        .then(response => response.json())
                                        .then(data => {
                                
                                           if(data.success) {

                                           
                                           this.breakdownSummary = data.data                                                                                                               
                                           this.message = data.message
                                           this.errorMessage = ''
                                           


                                           } else {
                                             this.breakdownSummary = []
                                             this.errorMessage = data.error
                                             this.message = ''
                                             
                                           }

                                            
                                        })
                                        .catch(error => {
                                            this.breakdownSummary = []
                                            this.message = ''
                                            this.error = ''
                                            
                                            console.log(error)
                                        })
                                        .finally(() => this.isLoading = false);  
                                },
                                paymentTypeSelected(e) {
                            
                                    const amountPaid = document.querySelector('#amountPaidContainer')
                            
                                    if (e.target.value === 'Partial Payment' || e.target.value === 'Final Payment') {
                            
                                        this.amountPaidInput = true
                                    } else {
                            
                                        this.amountPaidInput = false
                                    }
                            
                            
                                },
                                 paymentSourceSelected(e) {
                                    
                                    if (e.target.value === 'Momo') {
                            
                                        this.paymentSourceInputMomo = true
                                        this.paymentSourceInputCheque = false
                                        
                                    }else if (e.target.value === 'Cheque') {
                            
                                        this.paymentSourceInputCheque = true
                                        this.paymentSourceInputMomo = false
                                    
                                    } else if (e.target.value === 'Cash') {
                                        this.paymentSourceInputCheque = false
                                        this.paymentSourceInputMomo = false
                                    }
                            
                                },
                                paymentSourceMomoSelected(e) {
                            
                                     if (e.target.value === 'Momo') {
                            
                                        this.paymentSourceInputMomo = true
                                    } else {
                            
                                        this.paymentSourceInputMomo = false
                                    }
                            
                            
                                },
                                paymentSourceChequeSelected(e) {
                            
                                     if (e.target.value === 'Cheque') {
                            
                                        this.paymentSourceInputCheque = true
                                    } else {
                            
                                        this.paymentSourceInputCheque = false
                                    }
                            
                            
                                },
                                paidBySelected(e) {
                            
                            
                                    if (e.target.value === 'Others') {
                            
                                        this.paidByInput = true
                                    } else {
                            
                                        this.paidByInput = false
                                    }
                            
                            
                                }, 
                                userSelected() {

                                },
                                
                                getClientEstates(id) {
                    
                                    fetch(`../../includes/sys-admin/estate/api/getClientEstatesApi.php?id=${id}`)
                                    .then(response => response.json())
                                    .then(data => {


                                        console.log(data)
                                        this.estate_id = id
                                      

                                          data.forEach(est => {
                                    estateSelect.setChoices([{ value: est.id, label: est.account_no }], 'value', 'label', false);
                                });

                                    })
                                    .catch(error => {
                                        console.log(error)
                                    });
                                    
                                }
                             
                            }"
                            @item.window="getClientEstates($event.detail)">
                                <!-- Modal header -->
                                <div class="flex justify-between items-center pb-3">
                                    <h2
                                        class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                        Payment on Account
                                    </h2>
                                    <button x-data
                                        @click="document.querySelector('.accountpayment-modal').classList.add('hidden')"
                                        class="text-gray-600 hover:text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                            viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                                        </svg>
                                    </button>
                                </div>
                                <!-- Modal content -->
                                <form method="post" action="../../includes/sys-admin/billings/payments/makePaymentOnAccount.php">
                                   
                                <section class="grid grid-cols-1 md:grid-cols-6  gap-4">
                                        <div class=" max-sm:col-span-6 md:col-span-6  border rounded-lg mt-6 hidden">
                                            <div class="w-full p-4 border-b">
                                                <h3 class="text-lg font-medium text-gray-800">Bill #<?= $billDetail['id'] ?></h3>

                                            </div>

                                            <div class="flex md:flex-row flex-col justify-between md:gap-2">

                                                <div class="w-full p-5 flex md:flex-row flex-col">
                                                <div class="w-full space-y-4">
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Client</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium"><?= $billDetail['client'] ?></span>

                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Estate
                                                                Account No</span>
                                                            <span
                                                                class="text-gray-800 text-base font-medium"><?= $billDetail['account_no'] ?></span>
                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Bill
                                                                Amount</span>
                                                            <span class="text-gray-800 text-base font-medium">
                                                                GHs <?php roundOff($billDetail['bill_amount']);?>
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex md:flex-row flex-col justify-between md:items-center text-left">
                                                            <span
                                                                class="text-gray-500 text-base font-medium">Outstanding
                                                                Amount</span>
                                                            <span class="text-gray-800 text-base font-medium">
                                                                GHs <?php
                                                                    roundOff($billDetail['outstanding_amount']);
                                                                ?> 
                                                            </span>
                                                        </div>



                                                    </div>

                                                </div>

                                            </div>

                                        </div>
                                        
                                        <!--                                      
                                        <div class="md:col-span-6">
                                            <label for="paymentType"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                Type
                                                <span class="text-red-500">*</span></label>
                                            <select id="paymentType" name="payment_type" @change="paymentTypeSelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select Payment Type</option>
                                                <option value="Full Payment">
                                                    Full Payment
                                                </option>
                                                <option value="Partial Payment">
                                                    Partial Payment
                                                </option>
                                                <option value="Partial Payment">
                                                    Further Payment
                                                </option>
                                                <option value="Partial Payment">
                                                    Final Payment
                                                </option>
                                            </select>
                                        </div> -->
                                        <div class="mb-4 col-span-6">
                                            <label for="user-select"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Client
                                            <span class="text-red-500">*</span></label>
                                            <div class="flex items-center gap-2">
                                            <select  name="estate_owner_id" id="user-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                <option value="">Select</option>
                                            </select>
                                            </div>
                                        </div>
                                        <div class="mb-4 col-span-6">
                                            <label for="estate-select"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Estate Account number
                                            <span class="text-red-500">*</span></label>
                                            <div class="flex items-center gap-2">
                                            <select  name="estate_id" id="estate-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                                <option value="">Select</option>
                                            </select>
                                            </div>
                                        </div>
                                        <div x-show="totalOutStand != null"  class="col-span-6 p-3 rounded-lg bg-gray-50 text-center text-blue-900 mb-3 dark:bg-gray-800 border-2 border-dashed" id="styled-map" role="tabpanel" aria-labelledby="map-tab">
                                        <p x-text="`Total outstanding amount for account: GHS ${totalOutStand}`"></p>
                                    </div>
                                        <div class="col-span-6 mb-4">
                                            <label for="billAmt"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Amount (GHS)
                                                <span class="text-red-500">*</span></label>
                                            <input type="number" name="amount" id="billAmt" min="1"
                                                placeholder="Enter Amount"
                                                x-model="amount"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required />
                                        </div>
                                        <div class="col-span-6 mb-4">
                                            <label for="paymentSource"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Payment
                                                Source
                                                <span class="text-red-500">*</span></label>
                                            <select id="paymentSource" name="payment_source" x-model="payment_source" @change="paymentSourceSelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select Payment Source</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Momo">MoMo</option>
                                                <option value="Bank Direct">Bank Direct</option>
                                                <option value="GhanaPay">GhanaPay/Ghana QR</option>
                                                <option value="Visa">Visa</option>
                                                <option value="Bank Draft">Bank Draft</option>
                                            </select>
                                        </div>
                                        <div class="col-span-6 mb-4" x-show="paymentSourceInputCheque">
                                            <label for="cheqNo"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Cheque Number
                                                <span class="text-red-500">*</span></label>
                                            <input type="text" name="cheque_no" id="cheqNo"
                                                placeholder="Enter cheque no"  autocomplete="off"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                :required="paymentSourceInputCheque" />
                                        </div>
                                        <div class="md:col-span-6 "id="momoDetails"
                                            x-show="paymentSourceInputMomo"
                                            class="flex-col space-y-3 items-center border p-4 rounded-lg border-dashed border-gray-200">
                                            <div class="mb-4">
                                                <label for="mobileOperator"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                    Operator
                                                    <span class="text-red-500">*</span></label>
                                                <select id="mobileOperator" name="mobile_operator"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    :required="paymentSourceInputMomo">
                                                    <option value="">Select Mobile Operator</option>
                                                    <option value="MTN">MTN</option>
                                                    <option value="Telecel">Telecel</option>
                                                    <option value="AirtelTigo">AirtelTigo</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="mobileMoneyNumber"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mobile
                                                    Money Number
                                                    <span class="text-red-500">*</span></label>
                                                <input type="text" id="mobileMoneyNumber" name="mobile_no"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    placeholder="Enter mobile money number" :required="paymentSourceInputMomo" />
                                            </div>
                                        </div>


                                        <div class="col-span-6 mb-4">
                                            <label for="paidBy"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Paid
                                                By
                                                <span class="text-red-500">*</span></label>
                                            <select id="paidBy" name="paid_by" @change="paidBySelected"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                required>
                                                <option value="">Select</option>
                                                <option value="Self">
                                                    Self (owner of property)
                                                </option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>

                                        <div class="col-span-6 mb-4" x-show="paidByInput">
                                            <label for="payerContact"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                Phone Number of Payer
                                                <span class="text-red-500">*</span></label>
                                                <input type="tel" x-ref="phoneInput" id="payerContact"  @input="validatePhoneNumber"
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            :required="paidByInput" autocomplete="off" value="<?= old('payer_contact') ?>">
                                            <input type="hidden" name="payer_contact" x-model="phoneNumber" />
                                            <input type="hidden" name="country_code" x-model="countryCode" />
                                            <p class='text-sm text-red-600 font-medium mt-1' x-text="errorMsg"></p>
                                        </div>
                                        <div class="col-span-6 mb-4" x-show="paidByInput">
                                            <label for="payerName"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter
                                                Name of Payer <span class="text-red-500">*</span></label></label>
                                            <input type="text" name="payer_name" id="payerName" autocomplete="off"
                                                placeholder="enter name of payer"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                :required="paidByInput" />
                                        </div>
                                        <div class="col-span-6" x-show="breakdownSummary.length > 0">
                                            <p class="text-lg font-semibold text-blue-600">Payment Breakdown</p>
                                            <div class="overflow-x-auto mt-4 border p-2 rounded-lg w-full  mb-2">
                                                <table class="min-w-full leading-normal">
                                            <thead>
                                                <tr>
                                                <th
                                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                        Bill 
                                                    </th>
                                                    <th
                                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                        Year
                                                    </th>
                                                    <th
                                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                        Outstanding (GHS)
                                                    </th>
                                                    <th
                                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                        Amount (GHS)
                                                    </th>
                                                    <th
                                                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                        Arrears (GHS)
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                            <!-- Table data goes here -->
                                            
                                                    <template x-for="bill,i in breakdownSummary" :key="i">
                                                <tr>
                                                            <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="'BILL ' + bill.id"></td>
                                                            <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.year"></td>
                                                            <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.outstanding_amount"></td>
                                                            <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.amount"></td>
                                                            <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center" x-text="bill.current_outstand"></td>
                                                        
                                                        </tr>
                                                </template>
                                            
                                                        
                                            </tbody>
                                        </table>
                                        </div>
                                
                                    </div>
                                    <div x-show="message.length > 0" class="col-span-6 p-3 rounded-lg bg-gray-50 text-center text-blue-900 mb-3 dark:bg-gray-800 border-2 border-dashed" id="styled-map" role="tabpanel" aria-labelledby="map-tab">
                                        <p x-text="message"></p>
                                    </div>
                                    <div x-show="errorMessage.length > 0" class="col-span-6 p-3 rounded-lg bg-red-50 text-center text-red-900 mb-3 dark:bg-red-800 border-2 border-dashed" id="styled-map" role="tabpanel" aria-labelledby="map-tab">
                                        <p x-text="errorMessage"></p>
                                    </div>
                                      
                                    </section>
                                    <div class="flex justify-end pt-2 mt-4">
                                        <button type="button" x-show="showBreakdownButton" @click="getPaymentBreakdown"
                                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                            Show payment breakdown
                                        </button>
                                        <button type="submit" :disabled="errorMessage.length > 0 || errorMsg.length > 0"
                                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">
                                            Finish Payment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    <script src="./../../resources/js/choices.min.js"></script>
    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
   <script src="./../../resources/js/int-tel-input.min.js"></script>
</body>

</html>
