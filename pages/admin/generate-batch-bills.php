<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/billings/bill-types/getBillTypes.php'; // get bill types
$title = 'Generate Batch Bill - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <h2 class="my-6 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                Generate Batch Bills
            </h2>
            <div>
                
                <form action="../../includes/sys-admin//billings/generateBatchBills.php" method="post" 
                    class=" space-y-8 pb-5 border-2 p-5 rounded-lg border-dashed border-gray-200">
                    <!-- filter by bill type -->
                    <div class="md:w-96" x-data="{
                      init() {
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
                                    billSelect.setChoices([{ value: bill.id, label: bill.name }], 'value', 'label', false);
                                });
                            })
                            .catch(error => {
                                console.log(error)
                            });
                            
                       }
                    }">
                    <label for="bill_type_id"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                   Bill type   <span class="text-red-500">*</span>
                                </label>
                                <select id="bill-select"  
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required
                                    name="bill_type_id">
                                    <option value="">Select Bill Type</option>
                                </select>
                        <?= error('bill_type_id') ?>
                    </div>
                
                    <div class="md:w-96">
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

                    <div class="md:w-96" x-data="{
                     init() {
                    const self = this;
            

                    const estateSelect = new Choices('#estate-select', {
                                removeItemButton: true,
                                searchResultLimit: 10,
                                renderChoiceLimit: 10,
                                duplicateItemsAllowed: false,
                                noResultsText: 'No results found',
                                noChoicesText: 'No choices to choose from',
                                itemSelectText: 'Select',
                                searchPlaceholderValue: 'Search for estate or select All',
                                placeholder: true,
                                placeholderValue: 'Select', 
                                shouldSort: false,
                                searchFloor: 1,
                                allowHTML: true
                    });

                     fetch('../../includes/sys-admin/estate/api/getEstateCodesApi.php')
                    .then(response => response.json())
                    .then(data => {
            
                       
                        estateSelect.setChoices([{ value: 'All', label: 'All' }], 'value', 'label', false);
                       
            
                        data.data.forEach(est => {
                            estateSelect.setChoices([{ value: est.id, label: est.name }], 'value', 'label', false);
                        });
                    })
                    .catch(error => {
                        console.log(error)
                    });

                
                 

                    }
                    }">
                                <label for="estate-select"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                   Estate   <span class="text-red-500">*</span>
                                </label>
                                <select  name="estate_code_id" id="estate-select" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                                    <option value="">Select Estate </option>
                                </select>
                                <?= error('estate_code_id') ?>
                    </div>
                    <!-- filter by Processing Fee -->
                    <!-- generate invoice btn -->
                    <div>
                        <button
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800  text-wrap">
                            Generate Batch
                        </button>
                    </div>
                </form>
            </div>

            
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
   <!-- Specific javascript files for this page will be here -->
    <!-- <script src="./../../resources/js/batch-bill-table.js"></script> -->
</body>

</html>
