<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/getEstates.php';  // get all estates
$title = 'Leases - SHC Office Automation System'; // title in <head></head> tag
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
                    Leases
                </h2>
                <!-- <a href="./create-estate.php"
                    class="inline-flex px-5 py-2 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-all  focus:ring-4 focus:ring-blue-300 sm:w-auto ">
                    Create
                </a> -->
            </div>
                </div>
                <!-- table data -->
               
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
                    <img class="image-to-view max-w-full max-h-full mx-auto"
                        src="https://via.placeholder.com/500x300?text=Property+Document" alt="Property Document" />
                </div>
            </div>
        </div>

        <!-- Modal Structure For Message -->
        <div class="message-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                onclick="event.stopPropagation()">
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <div class="image-to-view w-full max-h-full mx-auto" alt="send-message">
                        <div class="bg-white rounded-lg shadow-2xl p-6">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-3">
                                <h2
                                    class="my-4 text-xl font-medium leading-none tracking-tight text-blue-500 md:text-3xl dark:text-white">
                                    Send Message
                                </h2>
                                <button onclick="hideModal(this.closest('.message-modal'))"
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
                                        <label for="phoneNumber"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Phone
                                            Number
                                        </label>
                                        <input type="text" id="phoneNumber" name="phoneNumber"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="enter phone number" />
                                    </div>
                                    <div>
                                        <label for="email"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400"
                                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                    fill="currentColor" viewBox="0 0 20 16">
                                                    <path
                                                        d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z" />
                                                    <path
                                                        d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z" />
                                                </svg>
                                            </div>
                                            <input type="email" id="email-address"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                placeholder="name@gmail.com" required />
                                        </div>
                                    </div>
                                    <div>
                                        <label for="messageType"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Channel
                                            Type</label>
                                        <select id="messageType" name="messageType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option selected>
                                                Select Message Type
                                            </option>
                                            <option>SMS</option>
                                            <option>Email</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="message"
                                            lass="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Message:</label>
                                        <textarea id="message" name="message"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Enter message"></textarea>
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

        <!-- Modal Structure For Bill -->
        <div class="bill-modal hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50"
            onclick="hideModal(this)">
            <div class="modal-content max-sm:w-full w-[60%] mx-auto absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center p-5"
                onclick="event.stopPropagation()">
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
                                        <select id="billType" name="billType"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Lease renewal</option>
                                            <option>Ground rent rate</option>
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
    <!-- <script src="./../../resources/js/table-estate.js"></script> -->
</body>

</html>
