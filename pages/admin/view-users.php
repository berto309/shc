<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/users/getUsers.php';  // get all users
$title = 'View Users - SHC Office Automation System'; // title in <head></head> tag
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
                    Users
                </h2>
                <a href="./create-user.php"
                    class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    Create User
                </a>
            </div>




            <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab"
                    data-tabs-toggle="#default-tab-content" role="tablist">
                    <li class="me-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg" id="profile-tab"
                            data-tabs-target="#profile" type="button" role="tab" aria-controls="profile"
                            aria-selected="false">All Users</button>
                    </li>
                    <li class="me-2" role="presentation">
                        <button
                            class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                            id="dashboard-tab" data-tabs-target="#dashboard" type="button" role="tab"
                            aria-controls="dashboard" aria-selected="false">User Role Manager</button>
                    </li>
                </ul>
            </div>
            <div id="default-tab-content">
                <!-- users table -->
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="profile" role="tabpanel"
                    aria-labelledby="profile-tab">
                    <div class="w-full lg:w-[80%]  overflow-y-auto">
                        <section>
                            <div class="md:flex justify-end items-center">
                                <!-- search input -->
                                <div class="my-4 flex items-center justify-end lg:my-0">
                                    <div class="relative w-full lg:w-80">
                                        <div
                                            class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 20 20">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                            </svg>
                                        </div>
                                        <input type="search" id="searchInput"
                                            class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Search... " />

                                    </div>
                                </div>
                            </div>
                            <div class="overflow-x-auto mt-6 border p-2 rounded-lg">
                                <table class="w-full leading-normal">
                                    <thead>
                                        <tr>
                                            <th
                                                class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                First Name
                                            </th>
                                            <th
                                                class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                Last Name
                                            </th>
                                            <th
                                                class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                Role
                                            </th>
                                            <!-- ... Other headers -->
                                            <th
                                                class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                Mobile No
                                            </th>
                                            <th
                                                class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                E-mail
                                            </th>
                                            <th
                                                class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                Status
                                            </th>
                                            <th
                                                class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                                Action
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
                        const response = await fetch('../../includes/sys-admin/users/setResetPasswordData.php', {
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
                                            <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $user['first_name'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $user['other_names'] . ' ' . $user['last_name'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= convertRole($user['role']) ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $user['phone'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><?= $user['email'] ?></td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                                    <?= $user['verified'] ? 'Active' : 'Inactive' ?>
                                                </td>
                                                <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm">
                                                <div class="flex justify-center space-x-2" id="reset-password-action" data-user="<?= $user['first_name'] ?>" >
                                                    <a href="./view-user.php?id=<?= $user['id'] ?>"   title="View user" class="text-blue-500 hover:text-blue-700">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" class="text-lg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="4" fill="currentColor"/><path fill="currentColor" d="M30.94 15.66A16.69 16.69 0 0 0 16 5A16.69 16.69 0 0 0 1.06 15.66a1 1 0 0 0 0 .68A16.69 16.69 0 0 0 16 27a16.69 16.69 0 0 0 14.94-10.66a1 1 0 0 0 0-.68M16 22.5a6.5 6.5 0 1 1 6.5-6.5a6.51 6.51 0 0 1-6.5 6.5"/></svg>
                                                    </a>
                                                    <button  @click="setSession(<?= $user['id'] ?>, '<?= $user['first_name'] ?>')"    data-modal-target="reset-password-modal" data-modal-toggle="reset-password-modal"  title="Reset password" class="text-yellow-500 hover:text-yellow-700" >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="text-lg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M12.63 2c5.53 0 10.01 4.5 10.01 10s-4.48 10-10.01 10c-3.51 0-6.58-1.82-8.37-4.57l1.58-1.25C7.25 18.47 9.76 20 12.64 20a8 8 0 0 0 8-8a8 8 0 0 0-8-8C8.56 4 5.2 7.06 4.71 11h2.76l-3.74 3.73L0 11h2.69c.5-5.05 4.76-9 9.94-9m2.96 8.24c.5.01.91.41.91.92v4.61c0 .5-.41.92-.92.92h-5.53c-.51 0-.92-.42-.92-.92v-4.61c0-.51.41-.91.91-.92V9.23c0-1.53 1.25-2.77 2.77-2.77c1.53 0 2.78 1.24 2.78 2.77zm-2.78-2.38c-.75 0-1.37.61-1.37 1.37v1.01h2.75V9.23c0-.76-.62-1.37-1.38-1.37"/></svg>  
                                                    </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach ?>
                                        <?php if(empty($users)): ?>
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
                        </section>
                        <div class="mx-4 my-8 max-sm:overflow-x-scroll max-sm:text-nowrap">
                            <div class="pagination" id="pagination"
                                class="pagination flex justify-center items-center gap-4 mt-4">
                                <!-- Pagination goes here -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end of users table -->

                <!-- user role manager -->
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="dashboard" role="tabpanel"
                    aria-labelledby="dashboard-tab">


                    <form action="./view-users.php" method="post">
                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-white dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            Actions
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Super Admin
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Admin
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Self Service
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Customer Support
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Back Office
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                                        <th colspan="6" scope="row"
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            STAFF MANAGEMENT
                                        </th>
                                    </tr>
                                    <tr
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td scope="row"
                                            class="px-6 py-4  text-gray-600 whitespace-nowrap dark:text-white">
                                            Create Staff
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800"
                                                checked />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800"
                                                checked />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr
                                        class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                                        <th colspan="6" scope="row"
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            USER MANAGEMENT
                                        </th>
                                    </tr>
                                    <tr
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td scope="row"
                                            class="px-6 py-4  text-gray-600 whitespace-nowrap dark:text-white">
                                            Create users
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800"
                                                checked />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800"
                                                checked />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800"
                                                checked />
                                        </td>
                                    </tr>
                                    <tr
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td scope="row"
                                            class="px-6 py-4  text-gray-600 whitespace-nowrap dark:text-white">
                                            View users
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800"
                                                checked />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value=""
                                                class="w-4 h-4 cursor-pointer border border-gray-300 rounded bg-gray-100 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800" />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <nav class="flex items-center flex-column flex-wrap md:flex-row justify-end p-4"
                                aria-label="Table navigation">
                                <button type="submit"
                                    class="btn-submit text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                    Save
                                </button>
                            </nav>
                        </div>
                    </form>

                </div>
                <!-- end of user role manager -->
            </div>

        </div>


    </div>
    <!-- Reset password modal -->
    <div id="reset-password-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Reset <span id="user"></span> password
                    </h3>
                    <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="reset-password-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5" x-data="{
                    error: false,
                    password: null,
                    confirm_password: null,
                    hasError() {
                
                        return this.error = this.password !== this.confirm_password
                    }
                }">
                    <form class="space-y-4" method="post" action="./../../includes//sys-admin//users/resetPassword.php">
                        <div x-data="{ show1: true, show2: true }" class="relative">
                            <label for="password"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">New
                                password</label>
                            <input :type="show1 ? 'password' : 'text'" name="password" x-model="password" minlength="3"
                                id="password" placeholder="••••••••"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required />
                            <div class="flex items-center mt-6 absolute inset-y-0 right-0 mr-3 text-sm leading-5">
                                <svg @click="show1 = !show1" :class="{ 'block': !show1, 'hidden': show1 }"
                                    class="h-4 text-shc hidden" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 576 512">
                                    <path fill="currentColor"
                                        d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z">
                                    </path>
                                </svg>

                                <svg @click="show1 = !show1" :class="{ 'hidden': !show1, 'block': show1 }"
                                    class="h-4 text-shc block" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 640 512">
                                    <path fill="currentColor"
                                        d="M320 400c-75.85 0-137.25-58.71-142.9-133.11L72.2 185.82c-13.79 17.3-26.48 35.59-36.72 55.59a32.35 32.35 0 0 0 0 29.19C89.71 376.41 197.07 448 320 448c26.91 0 52.87-4 77.89-10.46L346 397.39a144.13 144.13 0 0 1-26 2.61zm313.82 58.1l-110.55-85.44a331.25 331.25 0 0 0 81.25-102.07 32.35 32.35 0 0 0 0-29.19C550.29 135.59 442.93 64 320 64a308.15 308.15 0 0 0-147.32 37.7L45.46 3.37A16 16 0 0 0 23 6.18L3.37 31.45A16 16 0 0 0 6.18 53.9l588.36 454.73a16 16 0 0 0 22.46-2.81l19.64-25.27a16 16 0 0 0-2.82-22.45zm-183.72-142l-39.3-30.38A94.75 94.75 0 0 0 416 256a94.76 94.76 0 0 0-121.31-92.21A47.65 47.65 0 0 1 304 192a46.64 46.64 0 0 1-1.54 10l-73.61-56.89A142.31 142.31 0 0 1 320 112a143.92 143.92 0 0 1 144 144c0 21.63-5.29 41.79-13.9 60.11z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div x-data="{ show2: true, show2: true }" class="relative">
                            <label for="confirm_password"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Confirm
                                password</label>
                            <input :type="show2 ? 'password' : 'text'" name="confirm_password" minlength="3"
                                x-model="confirm_password" id="confirm_password" placeholder="••••••••"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                required />
                            <div class="flex items-center mt-6 absolute inset-y-0 right-0 mr-3 text-sm leading-5">
                                <svg @click="show2 = !show2" :class="{ 'block': !show2, 'hidden': show2 }"
                                    class="h-4 text-shc hidden" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 576 512">
                                    <path fill="currentColor"
                                        d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z">
                                    </path>
                                </svg>

                                <svg @click="show2 = !show2" :class="{ 'hidden': !show2, 'block': show2 }"
                                    class="h-4 text-shc block" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 640 512">
                                    <path fill="currentColor"
                                        d="M320 400c-75.85 0-137.25-58.71-142.9-133.11L72.2 185.82c-13.79 17.3-26.48 35.59-36.72 55.59a32.35 32.35 0 0 0 0 29.19C89.71 376.41 197.07 448 320 448c26.91 0 52.87-4 77.89-10.46L346 397.39a144.13 144.13 0 0 1-26 2.61zm313.82 58.1l-110.55-85.44a331.25 331.25 0 0 0 81.25-102.07 32.35 32.35 0 0 0 0-29.19C550.29 135.59 442.93 64 320 64a308.15 308.15 0 0 0-147.32 37.7L45.46 3.37A16 16 0 0 0 23 6.18L3.37 31.45A16 16 0 0 0 6.18 53.9l588.36 454.73a16 16 0 0 0 22.46-2.81l19.64-25.27a16 16 0 0 0-2.82-22.45zm-183.72-142l-39.3-30.38A94.75 94.75 0 0 0 416 256a94.76 94.76 0 0 0-121.31-92.21A47.65 47.65 0 0 1 304 192a46.64 46.64 0 0 1-1.54 10l-73.61-56.89A142.31 142.31 0 0 1 320 112a143.92 143.92 0 0 1 144 144c0 21.63-5.29 41.79-13.9 60.11z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <span class="text-sm text-red-600 font-medium mb-1" x-show="hasError">Passwords do not
                            match.</span>
                        <button type="submit" :disabled="hasError"
                            class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            :class="{ 'opacity-50': error }">Change password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../layouts/admin/scripts.php'; ?>
    <!-- Specific javascript files for this page will be here -->
    <!-- <script src="./../../resources/js/view-users.js"></script> -->
</body>

</html>
