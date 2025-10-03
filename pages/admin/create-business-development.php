<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Create Business Development - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
<?php include '../../layouts/admin/navbar.php'; // navbar content ?>
<?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>

    <div class="p-4 sm:ml-64">
        <div class="mt-14 p-4">
            <h2
                class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white py-5">
                Property For-Sale Form
            </h2>
            <div>
                <form>
                    <section class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <!-- estate name -->
                        <div class="mb-4">
                            <label for="estateName"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Estate
                                Name</label>
                            <input type="text" id="estateName"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter estate name" />
                        </div>
                        <!-- street name -->
                        <div class="mb-4">
                            <label for="streetName"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Street
                                Name</label>
                            <input type="text" id="streetName"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter street name" />
                        </div>
                        <!-- regions -->
                        <div class="mb-4">
                            <label for="regions"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select a Region In
                                Ghana</label>
                            <select id="regions" name="ghana-regions"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select a region</option>
                                <option value="greater-accra">Greater Accra</option>
                                <option value="ashanti">Ashanti</option>
                                <option value="volta">Volta</option>
                                <option value="central">Central</option>
                                <option value="eastern">Eastern</option>
                                <option value="northern">Northern</option>
                                <option value="upper-east">Upper East</option>
                                <option value="upper-west">Upper West</option>
                                <option value="western">Western</option>
                                <option value="brong-ahafo">Brong-Ahafo</option>
                                <option value="western-north">Western North</option>
                                <option value="ahafo">Ahafo</option>
                                <option value="bono-east">Bono East</option>
                                <option value="oti">Oti</option>
                                <option value="north-east">North East</option>
                                <option value="savannah">Savannah</option>
                            </select>
                        </div>
                        <!-- block start number -->
                        <div class="mb-4">
                            <label for="blockStartNo"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Block Start
                                Number</label>
                            <input type="text" id="blockStartNo"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter block start number" />
                        </div>
                        <!-- block start number -->
                        <div class="mb-4">
                            <label for="blockEndNo"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Block End
                                Number</label>
                            <input type="text" id="blockEndNo"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter block end number" />
                        </div>
                        <!-- parcel start number -->
                        <div class="mb-4">
                            <label for="parcelStartNo"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Parcel Start
                                Number</label>
                            <input type="text" id="parcelStartNo"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter parcel start number" />
                        </div>
                        <!-- parcel end number -->
                        <div class="mb-4">
                            <label for="parcelEndNo"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Parcel End
                                Number</label>
                            <input type="text" id="parcelEndNo"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter parcel end number" />
                        </div>
                        <!--  plot start number -->
                        <div class="mb-4">
                            <label for="plotStartNumber"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plot Start
                                Number</label>
                            <input type="text" id="plotStartNumber"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter plot start number" />
                        </div>
                        <!--  plot size -->
                        <div class="mb-4">
                            <label for="plotSize"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plot Size</label>
                            <input type="text" id="plotSize"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="enter plot size" />
                        </div>
                        <!-- regions -->
                        <div class="mb-4">
                            <label for="property-category"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Property
                                Category</label>
                            <select id="property-category" name="property-category"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select Property Category</option>
                            </select>
                        </div>
                        <!--  effective date -->
                        <div class="mb-4">
                            <label for="effectiveDate"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Effective
                                Date</label>
                            <input type="date" id="effectiveDate"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="pick date" />
                        </div>
                    </section>
                    <div class="md:flex justify-end mt-7 md:mt-0">
                        <div class="flex items-center justify-between md:justify-normal gap-1">
                            <button type="submit"
                                class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                Save
                            </button>
                            <button type="submit"
                                class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                Save & Clone
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../../layouts/admin/scripts.php'; ?>
   <!-- Specific javascript files for this page will be here -->
</body>

</html>
