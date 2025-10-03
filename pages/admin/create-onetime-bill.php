<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Create Onetime Bill - SHC Office Automation System'; // title in <head></head> tag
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
                    Onetime Bill Creation
                </h2>
                <a href="./onetime-bill-generation.php" class="pt-5">
                    <button
                        class="bg-white-600 rounded-full px-2 py-2 text-blue-500 border font-medium max-sm:w-full shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M20 11H7.83l5.59-5.59L12 4l-8 8l8 8l1.41-1.41L7.83 13H20z" />
                        </svg>
                    </button>
                </a>
            </div>
            <div id="formWizard" class="pt-6"  x-data="{
            billTypes: [],
            client_id: null,
            estate_id: null,
            bill_type: null,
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
                                 
                        
                            fetch(`../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`)
                                .then(response => response.json())
                                .then(data => {
                              
                                   this.client_id = data.id

                                    let firstName = document.querySelector('#first_name')
                                    let otherNames = document.querySelector('#other-names')
                                    let lastName = document.querySelector('#last_name')
                                    let email = document.querySelector('#email-address')
                                    let phone = document.querySelector('#contact')
                                    let address = document.querySelector('#residential-address')
                                    let country = document.querySelector('#country')
                                    let ghanaPost = document.querySelector('#ghana_post')
                                    let notifyVia = document.querySelector('#notify_via')
                                    
                                    firstName.value = data.first_name
                                    otherNames.value = data.other_names
                                    lastName.value = data.last_name
                                    email.value = data.email
                                    phone.value = data.phone
                                    address.value = data.address
                                    country.value = data.country
                                    ghanaPost.value  = data.ghana_post
                                    notifyVia.value = data.notify_via
                                    

                                     fetch(`../../includes/sys-admin/estate/api/getClientEstatesApi.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    
                    
                    estateSelect.clearStore()

                    data.forEach(est => {
                        estateSelect.setChoices([{ value: est.id, label: `${est.account_no} - ${est.estate_name} ` }], 'value', 'label', false);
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

                    // Add event listener to get the selected estatea account no  
                    estateSelect.passedElement.element.addEventListener('change', function(event) {
                            
                            const id = estateSelect.getValue(true)
                            self.estate_id = id 

                    }); 

                    // Add event listener to get the selected bill type 
                    billSelect.passedElement.element.addEventListener('change', function(event) {
                            
                            const id = billSelect.getValue(true)
                         
                            self.billTypeSelected(id) 

                    }); 

            },
            billTypeSelected(id){
                let owner = document.querySelector('#user-select')
               // let billType = e.target.value
                let billType = id
                let client = owner.value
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

          
        }">
                <div
                    class="flex items-center w-full text-sm font-medium text-center text-gray-500 dark:text-gray-400 sm:text-base overflow-x-auto">
                    <div id="step-indicator-searchClient"
                        class="step step-active flex md:w-full items-center sm:after:content-[''] after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:hidden sm:after:inline-block after:mx-6 xl:after:mx-10 dark:after:border-gray-700">
                        <span
                            class="flex items-center after:content-['/'] sm:after:hidden after:mx-2 after:text-gray-200 dark:after:text-gray-500">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 me-2.5" xmlns="http://www.w3.org/2000/svg"
                                width="1.2em" height="1.2em" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5A6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5S14 7.01 14 9.5S11.99 14 9.5 14" />
                            </svg>
                            Search
                            <span class="hidden sm:inline-flex sm:ms-2">Client</span>
                        </span>
                    </div>
                    <!-- bill type -->
                    <div id="step-indicator-billType"
                        class="step flex md:w-full items-center after:content-[''] after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:hidden sm:after:inline-block after:mx-6 xl:after:mx-10 dark:after:border-gray-700">
                        <span
                            class="flex items-center after:content-['/'] sm:after:hidden after:mx-2 after:text-gray-200 dark:after:text-gray-500">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 me-2.5" xmlns="http://www.w3.org/2000/svg"
                                width="1.2em" height="1.2em" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2">
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                    <path
                                        d="M19 12v7a1.78 1.78 0 0 1-3.1 1.4a1.65 1.65 0 0 0-2.6 0a1.65 1.65 0 0 1-2.6 0a1.65 1.65 0 0 0-2.6 0A1.78 1.78 0 0 1 5 19V5a2 2 0 0 1 2-2h7l5 5v4.25" />
                                </g>
                            </svg>
                            Bill
                            <span class="hidden sm:inline-flex sm:ms-2">Type</span>
                        </span>
                    </div>
                    

                    <div id="step-indicator-confirmation" class="step flex items-center"><svg
                            class="w-3.5 h-3.5 sm:w-4 sm:h-4 me-2.5" xmlns="http://www.w3.org/2000/svg" width="1.2em"
                            height="1.2em" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M4.236 8.672a.477.477 0 0 0-.692.24A8.983 8.983 0 0 0 3 12c0 1.085.192 2.126.544 3.089c.102.28.434.388.692.239l1.773-1.024a.53.53 0 0 0 .233-.612A6.002 6.002 0 0 1 6 12c0-.588.084-1.155.242-1.692a.53.53 0 0 0-.233-.612zm.864-2.45a.477.477 0 0 0 .138.72l1.773 1.023a.53.53 0 0 0 .646-.105a5.994 5.994 0 0 1 2.928-1.692A.53.53 0 0 0 11 5.66V3.613c0-.298-.26-.53-.553-.48A8.991 8.991 0 0 0 5.1 6.222m11.89 9.813a.53.53 0 0 0-.647.105a5.994 5.994 0 0 1-2.928 1.692a.53.53 0 0 0-.415.508v2.047c0 .298.26.53.553.48a8.99 8.99 0 0 0 5.348-3.089a.477.477 0 0 0-.139-.72zm3.466-.946a.477.477 0 0 1-.692.239l-1.773-1.024a.53.53 0 0 1-.233-.612A6.002 6.002 0 0 0 18 12c0-.588-.084-1.155-.242-1.692a.53.53 0 0 1 .233-.612l1.773-1.024a.477.477 0 0 1 .692.24c.352.962.544 2.003.544 3.088a8.984 8.984 0 0 1-.544 3.089M11 20.387c0 .298-.26.53-.553.48A8.99 8.99 0 0 1 5.1 17.778a.477.477 0 0 1 .139-.72l1.773-1.023a.53.53 0 0 1 .646.105a5.994 5.994 0 0 0 2.928 1.692a.53.53 0 0 1 .415.508zm2-16.774c0-.298.26-.53.553-.48A8.99 8.99 0 0 1 18.9 6.222c.191.229.12.57-.139.72l-1.773 1.023a.53.53 0 0 1-.646-.105a5.994 5.994 0 0 0-2.928-1.692A.53.53 0 0 1 13 5.66z" />
                        </svg>

                         Summary
                        <span class="hidden sm:inline-flex sm:ms-2"></span>
                    </div>
                </div>
                <!-- start of form -->
                <form  action="../../includes/sys-admin/billings/createOneTimeBill.php" method="post">
                    <!-- search client -->
                    <div class="form-step active-step pt-8" id="step-searchClient">
                        <section class="grid md:grid-cols-6 gap-5">
                            <!-- account number -->
                            <div class="mb-4 md:col-span-3">
                                <label for="user-select"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Client
                                 <span class="text-red-500">*</span></label>
                            <div class="flex items-center gap-2">
                            <select  name="estate_owner_id" id="user-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="">Select</option>
                            </select>
                            </div>
                            </div>
                            <!-- estate acc no -->
                            <div class="mb-4 md:col-span-6">
                                <label for="est"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                   Estate Account Number  <span class="text-red-500">*</span>
                                </label>
                                <select  name="estate_id" id="estate-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                    <option value="">Select active Estate account no</option>
                                </select>
                            </div>

                                    <!-- owner name -->
                        <div class=" md:col-span-2">
                            <label for="first_name"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">First 
                                Name <span class="text-red-500">*</span></label>
                            <input type="text" id="first_name" name="first_name" value="<?= old('first_name') ?>"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autofocus autocomplete="off" minlength="3" placeholder="Enter first name" />
                               <?= error('first_name') ?>
                        </div> 
                        <div class=" md:col-span-2">
                            <label for="last_name"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Last 
                                Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="last_name" name="last_name" <?= old('last_name') ?> minlength="3" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required  autocomplete="off" placeholder="Enter last name" />
                                <?= error('last_name') ?>
                        </div> 

                        <!-- Other Known names -->
                         <div class=" md:col-span-2">
                            <label for="other-names"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Other
                                Names</label>
                            <input type="text" id="other-names"  name="other_names" value="<?= old('other_names') ?>" autocomplete="off"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter other names" />
                            <?= old('other_names') ?>
                        </div>

                        
                            <!-- contact -->
                            <div class=" md:col-span-2">
                                <label for="contact"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Contact <span class="text-red-500">*</span></label>
                                <input type="tel" id="contact" name="phone" value="<?= old('phone') ?>"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    required placeholder="Enter contact number" autocomplete="off" />
                                  <?= error('phone') ?> 
                            </div>
                            <!-- email -->
                             <div class="md:col-span-2">
                                <label for="email-address"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your
                                    Email <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div
                                        class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                            viewBox="0 0 20 16">
                                            <path
                                                d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z" />
                                            <path
                                                d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z" />
                                        </svg>
                                    </div>
                                    <input type="email" id="email-address" name="email" value="<?= old('email') ?>"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        placeholder="name@gmail.com" autocomplete="off" required />
                                       <?= error('email') ?>
                                </div>
                            </div> 
                            <!-- notify via  -->
                            <div class=" md:col-span-2">
                                <label for="notify_via"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Notify user via 
                                    <span class="text-red-500">*</span></label>
                                <select id="notify_via" name="notify_via" value="<?= old('notify_via') ?>"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    required>
                                    <option value="">Select</option>
                                    <option value="E-mail">E-mail</option>
                                    <option value="SMS">SMS</option>
                                    <option value="Both">Both SMS and E-mail</option>
                                </select>
                            </div>
                

                        <!-- ghana post -->
                         <div class=" md:col-span-2">
                            <label for="ghana_post"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ghana Post <span class="text-red-500">*</span></label>
                            <input type="text" id="ghana_post"  name="ghana_post" value="<?= old('ghana_post') ?>"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Enter ghana post" autocomplete="off" required />
                                <?= error('ghana_post') ?>
                        </div>
                        <!-- countries -->
                         <div class="md:col-span-2">
                            <label for="country"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select Nationality country
                                 <span class="text-red-500">*</span></label>
                            <select id="country" name="country" value="<?= old('country') ?>"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option selected>Choose a country</option>
                                <option value="United States of America">United States</option>
                                <option value="Canada">Canada</option>
                                <option value="France">France</option>
                                <option value="Germany">Germany</option>
                                <option value="Ghana">Ghana</option>
                            </select>
                            <?= error('country') ?>
                        </div>
                        <!-- residential address -->
                        <div class="md:col-span-2">
                            <label for="residential-address"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Residential
                                Address  <span class="text-red-500">*</span></label>
                            <input type="text" id="residential-address" name="address" value="<?= old('address') ?>" autocomplete="off" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter residential address" />
                              <?= error('addrress') ?>  
                        </div>
                        </section>
                        <div class="flex justify-end items-center pt-5">
                            <button data-next="step-billType" type="button"
                                class="btn-next text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 w-full md:w-auto">Next</button>
                        </div>
                    </div>
                    <!-- personal info -->
                   
                    <!-- Step 3: bill type -->
                    <div class="form-step hidden pt-8" id="step-billType">
                        <!-- Fields for bill type... -->
                        <section class="grid md:grid-rows-2 gap-5 md:w-1/2">
                            <div class="mb-8 md:mb-4">
                                <label for="bill-select"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill Type<span
                                        class="text-red-500">*</span></label>
                                <select id="bill-select"  name="Bill Type"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    name="Bill Type" required>
                                    <option value="">Select Bill Type</option>
                                </select>
                            </div>
                            <div class="mb-8">
                    <label for="year"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                   Bill Year   <span class="text-red-500">*</span>
                                </label>
                        <select name="year"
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
                        <?= error('year') ?>
                    </div>
                            <div class="mb-8">
                                <label for="subBillType"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bill
                                    Sub-Category</label>
                                <select id="subBillType" name="Sub-Bill Type"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    name="Bill Sub-Category" required>
                                    <option>N/A</option>
                                </select>
                            </div>
                        </section>
                        <div class="flex justify-between mt-10">
                            <button
                                class="btn-prev py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                data-previous="step-searchClient">
                                Previous
                            </button>
                            <button
                                class="btn-next text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
                                data-next="step-confirmation">Next</button>
                        </div>
                    </div>
                   
                    <!-- Step 3: confirmation -->
                    <div class="form-step 0" id="step-confirmation">
                        <!-- confirmation Fields -->
                        <div id="summaryContent" class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                            <!-- content here -->
                            <div class="mb-4 max-sm:col-span-6 md:col-span-6 border rounded-lg mt-6">
              <div class="w-full p-4 border-b">
                  <h3 class="text-lg font-medium text-gray-800">Bill Summary<h3>
              </div>
             
              <div class="flex md:flex-row flex-col justify-between md:gap-2">

                <div class="w-full p-5 flex md:flex-row flex-col">
                    <div class="w-full space-y-4">
                        <div class="flex md:flex-row flex-col justify-between md:items-center">
                            <span class="text-gray-500 text-base font-medium">Client</span>
                            <span  class="text-gray-800 text-base font-medium" x-text="billingSummary.client"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center">
                            <span class="text-gray-500 text-base font-medium">Estate name</span>
                            <span class="text-gray-800 text-base font-medium" x-text="billingSummary.estate_name"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center">
                            <span class="text-gray-500 text-base font-medium">Bill Type</span>
                            <span class="text-gray-800 text-base font-medium" x-text="billingSummary.bill_type"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center text-left">
                            <span class="text-gray-500 text-base font-medium">Property class rate</span>
                            <span class="text-gray-800 text-base font-medium" x-text="billingSummary.prop_class_rate"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center text-left">
                            <span class="text-gray-500 text-base font-medium">Rate Multiplier</span>
                            <span class="text-gray-800 text-base font-medium" x-text="billingSummary.rate_multiplier"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center">
                            <span class="text-gray-500 text-base font-medium">Property class</span>
                            <span class="text-gray-700 text-base font-medium" x-text="billingSummary.prop_class"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center">
                            <span class="text-gray-500 text-base font-medium">Plot size</span>
                            <span class="text-gray-800 text-base font-medium" x-text="billingSummary.plot_size"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center">
                            <span class="text-gray-500 text-base font-medium">Number of years</span>
                            <span class="text-gray-800 text-base font-medium" x-text="billingSummary.num_of_years"></span>
                        </div>
                        <div class="flex md:flex-row flex-col justify-between md:items-center">
                            <span class="text-gray-500 text-base font-medium">Bill Total</span>
                            <span class="text-gray-800 text-base font-bold" x-text="`GHS ${billingSummary.bill_total}`"></span>
                        </div>


                    </div>
                </div>

                </div>
        
          </div>
                        </div>
                        <div class="flex justify-between  mt-10">
                            <button
                                class="btn-prev py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                data-previous="step-billType">
                                Previous
                            </button>
                            <button type="submit"
                                class=" text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include '../../layouts/admin/scripts.php'; ?>
    <?php 
        unset($_SESSION['client_id'], $_SESSION['bill_type'], $_SESSION['estate_id']);
    ?>
    <!-- Specific javascript files for this page will be here -->
    <script src="./../../resources/js/country.js"></script>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/create-onetime-bill.js"></script>
</body>

</html>
