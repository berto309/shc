<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/block-numbers/getPlotBlockNumbers.php';  // get all estates
$title = 'Plot/Block numbers - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        
    <div class="p-4 mt-14">
            <!-- view estate data and table -->
            <div class="w-full overflow-y-auto">
                <div class="pb-8">
                <div class="flex justify-between items-center">
                <h2
                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                    Plot/Block numbers
                </h2>
                <button x-data @click="document.querySelector('.estate-code-modal').classList.remove('hidden')" 
                class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Create
                </button>
            </div>
                </div>
                <!-- table data -->
                <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                            <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Estate Name
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Plot Number
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Block Number
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-[#1B98B0] uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody id="table-body" x-data="{
                responseMessage: null,
                user: null,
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
            }">
                            <!-- Table data goes here -->
                            <?php foreach ($plotBlKNumbers as $plotBlock): ?>
                                            <tr>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $plotBlock['estate_name'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $plotBlock['plot_num'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $plotBlock['block_num'] ?></td>
                                            
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm">
                                                <div class="flex justify-start space-x-2">
                  
                                                <a href="./edit-block-number.php?id=<?= $plotBlock['id'] ?>" title="view block" class="text-yellow-500 hover:text-yellow-700" onclick="showModal('.picture-modal', '${item.pictureUrl}')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.074 3.885c.745-.807 1.117-1.21 1.513-1.446a3.1 3.1 0 0 1 3.103-.047c.403.224.787.616 1.555 1.4c.768.785 1.152 1.178 1.37 1.589a3.29 3.29 0 0 1-.045 3.17c-.23.404-.625.785-1.416 1.546l-9.403 9.057c-1.498 1.443-2.247 2.164-3.183 2.53s-1.965.338-4.023.285l-.28-.008c-.626-.016-.94-.024-1.121-.231c-.183-.207-.158-.526-.108-1.164l.027-.346c.14-1.796.21-2.694.56-3.502s.956-1.463 2.166-2.774zM13 4l7 7m-6 11h8" color="currentColor"/></svg>
                                                </a>
                                                
                                                <button x-data @click="setSession('<?= $plotBlock['id'] ?>', '<?= $plotBlock['block_num'] ?>')" title="delete document" class="text-red-500 hover:text-red-700"   data-modal-target="delete-estate-modal" data-modal-toggle="delete-estate-modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.4em" height="1.4em" viewBox="0 0 24 24"><path fill="currentColor" d="M7.615 20q-.69 0-1.152-.462Q6 19.075 6 18.385V6H5V5h4v-.77h6V5h4v1h-1v12.385q0 .69-.462 1.152q-.463.463-1.153.463zm2.193-3h1V8h-1zm3.384 0h1V8h-1z"/></svg>
                                                </button>
                                                </div>
                                                </td>
                                            </tr>
                            <?php endforeach ?>
                                        <?php if(empty($plotBlKNumbers)): ?>
                                            <td colspan="12" class="text-center py-4">No data</td>
                                        <?php endif ?>
                        </tbody>
                    </table>
                </div>
                <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                    <div class="pagination" id="pagination"
                        class="pagination flex justify-center items-center gap-4 mt-4">
                        <!-- Pagination goes here -->
                    </div>
                </div>
            </div>
        </div>


        <!-- Delete property class modal -->
    <div id="delete-estate-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg  text-gray-700 dark:text-white">
                        Delete Property Class?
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
                <div class="p-4 md:p-5">
                    <form class="space-y-4" action="./../../../includes/sys-admin/estate/property-classes/deletePropertyClass.php" method="post">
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

  
    </div>
    </div>
                                        
     <!-- Create estate code modal -->
        
     <div class="estate-code-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
           >
            <div class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                >
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                        <div class="bg-white rounded-lg shadow-2xl p-6" x-data="{
                            form:{
                                block_num: null,
                                plot_num: null,
                                estate_code_id: '' 
                            },
                               errors: {},
                            message: null,
                            isLoading: false,
                            init() {
                
                const estateSelect = new Choices('#estate-select', {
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

                // Load estate codes when the page loads
                     fetch('../../includes/sys-admin/estate/api/getEstateCodesApi.php')
                        .then(response => response.json())
                        .then(data => {
                
                            if(data.success) {
                              
                                    data.data.forEach(est => {
                                        estateSelect.setChoices([{ value: est.id, label: est.name }], 'value', 'label', false);
                                    });

                            } else {
                                this.errors = data.errors
                                            
                            }
                        })
                        .catch(error => {
                            console.log(error)
                        });  

                    // Add event listener to get selected user
                    estateSelect.passedElement.element.addEventListener('change', function(event) {
                            const id = estateSelect.getValue(true)
                            $dispatch('create', id)
                    }); 

            },
                         
                            hasError(field) {
                              
                                if(this.errors[field] && this.errors[field].length > 0) {
                                
                                    return this.errors[field][0]
                                }else {
                                   return ''
                                }

                                
                            },
                            async createBlockNumber() {
                                this.isLoading = true
                                this.errors = {},
                                this.message = null,
                               
                                await fetch('../../../../includes/sys-admin/estate/block-numbers/api/createPlotBlockNumberApi.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify(this.form)
                                    })
                                    .then(response => response.json())
                                .then(data => {
                                
                                    if(data.success) {
                                        
                                        window.location.reload()
                                    } else {
                                        console.log(data)
                                        this.errors = data.errors
                                        
                                    }
                                })
                                .catch(error => {
                                    console.log(error)
                                    console.error('Error:' , error)
                                })
                                .finally(() => this.isLoading = false);
                            }
                        }" @create="form.estate_code_id = $event.detail">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-3">
                                <h2
                                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                    Create Block no
                                </h2>
                                <button x-data @click="document.querySelector('.estate-code-modal').classList.add('hidden')"
                                    class="text-gray-600 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                                    </svg>
                                </button>
                            </div>
                            <!-- Modal content -->
                            <form @submit.prevent="createBlockNumber">
                                <section class="grid grid-cols-1  gap-4">
                                
                                <div class="mb-4 max-sm:col-span-6 md:col-span-6 ">
                            <label for="plot_num" class="block text-gray-700 text-sm font-medium mb-2">Plot number
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="plot_num" name="plot_num"  x-model="form.plot_num" autocomplete="off"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter plot number" />
                                <span  class='text-sm text-red-600 font-medium mt-1' x-text="hasError('plot_num')"></span>
                        </div>
                                <div class="mb-4 max-sm:col-span-6 md:col-span-6 ">
                            <label for="block_num" class="block text-gray-700 text-sm font-medium mb-2">Block number
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="block_num" block_num="block_num"  x-model="form.block_num" autocomplete="off"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter cblock number" />
                                <span  class='text-sm text-red-600 font-medium mt-1' x-text="hasError('block_num')"></span>
                        </div>
                        <div class="mb-4 max-sm:col-span-6 md:col-span-6 ">
                            <label for="estate-select" class="block text-gray-700 text-sm font-medium mb-2">Estate
                                <span class="text-red-500">*</span></label>
                                <select    id="estate-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="">Select</option>

                            </select>
                               
                        <span  class='text-sm text-red-600 font-medium mt-1' x-text="hasError('estate_code_id')"></span>
                        </div> 

                                 
                                </section> 
                                <div class="flex justify-end pt-2 mt-4">
                                    <button type="submit" :class="{'opacity-50' : isLoading }" :disabled="isLoading"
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

        <!-- Edit estate code modal -->
        
        <div class="edit-estate-code-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
           >
            <div class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                >
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                        <div class="bg-white rounded-lg shadow-2xl p-6" x-data="{
                            form:{
                                name: null,
                                estate_code_id: ''
                            },
                            errors: {},
                            message: null,
                            isLoading: false,
                            hasError(field) {
                              
                                if(this.errors[field] && this.errors[field].length > 0) {
                                    return this.errors[field][0]
                                }else {
                                   return ''
                                }

                                
                            },
                            async editBlockNo() {
                                this.isLoading = true
                                this.errors = {},
                                this.message = null,

                                await fetch('../../../../includes/sys-admin/estate/estate-codes/api/updateBlockNumberApi.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify(this.form)
                                    })
                                    .then(response => response.json())
                                .then(data => {
                                  
                                    if(data.success) {
                                        this.message = data.message
                                        window.location.reload()
                                    } else {
                                        this.errors = data.errors
                                        
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:' , error)
                                })
                                .finally(() => this.isLoading = false);
                            }
                        }" @estateCode.window="console.log($event)">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-3">
                                <h2
                                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                    Edit Block Number
                                </h2>
                                <button x-data @click="document.querySelector('.edit-estate-code-modal').classList.add('hidden')"
                                    class="text-gray-600 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                                    </svg>
                                </button>
                            </div>
                            <!-- Modal content -->
                            <form @submit.prevent="editBlockNo">
                                <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="edit-name"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Block number</label>
                                            <input type="text" id="edit-name"  name="name" x-model="form.name" autocomplete="off"
                                            class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            required placeholder="Enter block number" />  
                                            <span  class='text-sm text-red-600 font-medium mt-1' x-text="hasError('name')"></span>

                                            
                                    </div>
                              
                                </section> 
                                <div class="flex justify-end pt-2 mt-4">
                                    <button type="submit" :class="{'opacity-50' : isLoading }" :disabled="isLoading"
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

    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
   <script src="./../../resources/js/choices.min.js"></script>
    <script src="../../resources/js/table-estate.js"></script>
</body>

</html>
