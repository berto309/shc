<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Create Billing type - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">

<?php include '../../layouts/admin/head.php'; // <head></head> content ?>

<body class="">
    <?php include '../../layouts/admin/navbar.php'; // navbar content ?>
    <?php include '../../layouts/admin/sidebar.php'; // sidebar content ?>


    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <h2 class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                Create Billing type
            </h2>

            <!-- Create billing type -->
            <div class="w-full  p-4 px-4  bg-white border border-gray-200 rounded-lg shadow sm:p-6"  x-data="{
                    hideConfirmPassword: true,
                    hideNewPassword: true,
                    hideConfirmPassword: true,
                    error: false,
                    password: null,
                    confirm_password: null,
                    hasError() {
                
                        return this.error = this.password !== this.confirm_password
                    }
                }" x-cloak>
                <form action="../../includes/sys-admin/billings/bill-types/createBillType.php" method="post">
                    <section class="max-sm:grid max-sm:grid-cols-1 md:grid grid-cols-6 gap-4 lg:grid-cols-6">
                        <div class="mb-4 col-span-2">
                            <label for="name" class="block text-gray-700 text-sm font-medium mb-2">Bill type
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="<?= old('name') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required autofocus autocomplete="off" placeholder="Enter Bill type">
                            <? error('name') ?>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="code" class="block text-gray-700 text-sm font-medium mb-2">Code <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="code" name="code" value="<?= old('code') ?>"
                                placeholder="Enter code"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                autocomplete="off" required>
                            <? error('code') ?>
                        </div>
                        <div class="mb-4 col-span-2">
                            <label for="glcode" class="block text-gray-700 text-sm font-medium mb-2">GL code
                                <span class="text-red-500">*</span></label>
                            <input type="text" id="glcode" name="glcode" value="<?= old('glcode') ?>"
                                placeholder="Enter GL code"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <? error('glcode') ?>
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="fee" class="block text-gray-700 text-sm font-medium mb-2">
                                Fee (GHS)<span class="text-red-500">*</span></label>
                            <input type="number" id="fee" name="fee" value="<?= old('fee') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter fee">
                            <? error('fee') ?>
                        </div>

                        <div class="mb-4 col-span-3 ">
                            <label for="frequency" class="block text-gray-700 text-sm font-medium mb-2">Frequency
                                <span class="text-red-500">*</span></label>
                            <select id="frequency" name="frequency" value="<?= old('frequency') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="Non Recurring">Non Recurring</option>
                                <option value="Recurring">Recurring</option>
                            </select>
                            <? error('frequency') ?>
                        </div>

                        <div class="mb-4 col-span-3 ">
                            <label for="unit_of_measure" class="block text-gray-700 text-sm font-medium mb-2">Unit of Measure
                                <span class="text-red-500">*</span></label>
                            <select id="unit_of_measure" name="unit_of_measure" value="<?= old('unit_of_measure') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required>
                                <option value="">Select</option>
                                <option value="Onetime">Onetime</option>
                                <option value="Per Annum">Per Annum</option>
                            </select>
                            <? error('unit_of_measure') ?>
                        </div>

                        <div class="mb-4 col-span-3">
                            <label for="default_amount" class="block text-gray-700 text-sm font-medium mb-2">
                                Default Amount (GHS)<span class="text-red-500">*</span></label>
                            <input type="number" id="default_amount" name="default_amount" value="<?= old('default_amount') ?>"
                                class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required placeholder="Enter default amount">
                            <? error('default_amount') ?>
                        </div>
                     
                    </section>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit"
                            class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            Create
                        </button>
                    </div>
                </form>
            </div>
            <!--  End create user form -->
        </div>
    </div>


    <?php include '../../layouts/admin/scripts.php'; ?>

</body>

</html>
