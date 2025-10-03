<?php 
session_start(); 
require_once './includes/function/functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./resources/css/styles.css" />
    <link rel="stylesheet" href="./resources/css/flowbite.min.css" />
    <!-- SHC Favicon -->
    <link rel="icon" href="./resources/images/shc.png-removebg-preview.png" />
    <script src="./resources/js/alpine.min.js" defer></script>
    <title>SHC - Sign In</title>
    <style>
     [x-cloak] > * {
        display: none;
    }

    .opacity50 {
      opacity: 50%;
    }
    </style>
</head>

<body class="h-full">
    <div class="flex w-screen text-slate-800">
        
        <div
            class="relative hidden h-screen select-none flex-col justify-center bg-shc text-center md:flex md:justify-start md:w-1/2 rounded-tr-2xl rounded-br-2xl">
            <div class="mx-auto py-16 px-8 text-white xl:w-[40rem]">
                <p class="my-6 text-3xl font-semibold leading-10 space-y-12 mt-[101px]">
                    Welcome to SHC Office Automation System!
                </p>
                <p class="mx-auto whitespace-nowrap rounded-lg p-2 my-4 text-white">
                    Sign in to experience the future of state management.
                </p>

                <a href="#" class="text-white hover:underline">
                    Questions or need assistance? Contact our support team for
                    help with anything from signing in to troubleshooting. We're
                    here to make your experience seamless
                </a>
            </div>
        </div>
        
        <div class="flex w-full flex-col md:w-1/2">
            <div class="flex justify-center pt-12 md:justify-start md:pl-12">
                <img class="mx-auto h-24 w-auto" src="./resources/images/shc.png-removebg-preview.png" alt="SHC logo" />
            </div>
            <div x-data="{ disableButton: false }" class="my-6 md:mx-auto flex flex-col justify-center px-6 lg:w-[28rem]">
                <p class="text-center text-2xl font-bold md:leading-tight mb-4">
                    Sign into your account below
                </p>

                <?php if(isset($_SESSION['error'])): ?>
                <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800"
                    role="alert">
                    <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                    </svg>
                    <span class="sr-only">Info</span>
                    <div>
                        <span class="font-medium"><?php echo $_SESSION['error'] ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(isset($_SESSION['alert'])): ?>
                <div class="flex items-center p-4 mb-4 text-sm text-red-success border border-teal-300 rounded-lg bg-teal-50 dark:bg-gray-800 dark:text-teal-400 dark:border-teal-800"
                    role="alert">
                    <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                    </svg>
                    <span class="sr-only">Info</span>
                    <div>
                        <span class="font-medium"><?php echo $_SESSION['alert'] ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <form method="post" action="./includes/links/login.php" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }" class="space-y-6 mt-4">
                <?php if (development()) : ?>
                    <div>
                        <label for="username" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your
                            username</label>
                        <input type="text" name="username" id="username"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Enter your username" value="<?= old('username', 'admin') ?>" autofocus autocomplete="off" required />
                    </div>
                    <div class="relative" x-data="{ show: true }" x-cloak>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your
                            password</label>
                        <input :type="show ? 'password' : 'text'" name="password" id="password" autocomplete="off"
                            placeholder="Enter your password"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            value="<?= old('password', 'password') ?>" autocomplete="off" required />
                        <div class="flex items-center mt-6 absolute inset-y-0 right-0 mr-3 text-sm leading-5">
                            <svg @click="show = !show" :class="{ 'block': !show, 'hidden': show }"
                                class="h-4 text-shc cursor-pointer" fill="none" xmlns="http://www.w3.org/2000/svg"
                                viewbox="0 0 576 512">
                                <path fill="currentColor"
                                    d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z">
                                </path>
                            </svg>

                            <svg @click="show = !show" :class="{ 'hidden': !show, 'block': show }"
                                class="h-4 text-shc cursor-pointer" fill="none" xmlns="http://www.w3.org/2000/svg"
                                viewbox="0 0 640 512" x-cloak>
                                <path fill="currentColor"
                                    d="M320 400c-75.85 0-137.25-58.71-142.9-133.11L72.2 185.82c-13.79 17.3-26.48 35.59-36.72 55.59a32.35 32.35 0 0 0 0 29.19C89.71 376.41 197.07 448 320 448c26.91 0 52.87-4 77.89-10.46L346 397.39a144.13 144.13 0 0 1-26 2.61zm313.82 58.1l-110.55-85.44a331.25 331.25 0 0 0 81.25-102.07 32.35 32.35 0 0 0 0-29.19C550.29 135.59 442.93 64 320 64a308.15 308.15 0 0 0-147.32 37.7L45.46 3.37A16 16 0 0 0 23 6.18L3.37 31.45A16 16 0 0 0 6.18 53.9l588.36 454.73a16 16 0 0 0 22.46-2.81l19.64-25.27a16 16 0 0 0-2.82-22.45zm-183.72-142l-39.3-30.38A94.75 94.75 0 0 0 416 256a94.76 94.76 0 0 0-121.31-92.21A47.65 47.65 0 0 1 304 192a46.64 46.64 0 0 1-1.54 10l-73.61-56.89A142.31 142.31 0 0 1 320 112a143.92 143.92 0 0 1 144 144c0 21.63-5.29 41.79-13.9 60.11z">
                                </path>
                            </svg>
                        </div>
                    </div>
                <?php else: ?>
                    <div>
                        <label for="username" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your
                            username</label>
                        <input type="text" name="username" id="username"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Enter your username" value="<?= old('username') ?>" autofocus autocomplete="off" required />
                    </div>
                    <div class="relative" x-data="{ show: true }">
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your
                            password</label>
                        <input :type="show ? 'password' : 'text'" name="password" id="password" autocomplete="off"
                            placeholder="Enter your password"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            value="<?= old('password') ?>" required />
                        <div class="flex items-center mt-6 absolute inset-y-0 right-0 mr-3 text-sm leading-5">
                            <svg @click="show = !show" :class="{ 'block': !show, 'hidden': show }"
                                class="h-4 text-shc cursor-pointer" fill="none" xmlns="http://www.w3.org/2000/svg"
                                viewbox="0 0 576 512" x-cloak>
                                <path fill="currentColor"
                                    d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z">
                                </path>
                            </svg>

                            <svg @click="show = !show" :class="{ 'hidden': !show, 'block': show }"
                                class="h-4 text-shc cursor-pointer" fill="none" xmlns="http://www.w3.org/2000/svg"
                                viewbox="0 0 640 512">
                                <path fill="currentColor"
                                    d="M320 400c-75.85 0-137.25-58.71-142.9-133.11L72.2 185.82c-13.79 17.3-26.48 35.59-36.72 55.59a32.35 32.35 0 0 0 0 29.19C89.71 376.41 197.07 448 320 448c26.91 0 52.87-4 77.89-10.46L346 397.39a144.13 144.13 0 0 1-26 2.61zm313.82 58.1l-110.55-85.44a331.25 331.25 0 0 0 81.25-102.07 32.35 32.35 0 0 0 0-29.19C550.29 135.59 442.93 64 320 64a308.15 308.15 0 0 0-147.32 37.7L45.46 3.37A16 16 0 0 0 23 6.18L3.37 31.45A16 16 0 0 0 6.18 53.9l588.36 454.73a16 16 0 0 0 22.46-2.81l19.64-25.27a16 16 0 0 0-2.82-22.45zm-183.72-142l-39.3-30.38A94.75 94.75 0 0 0 416 256a94.76 94.76 0 0 0-121.31-92.21A47.65 47.65 0 0 1 304 192a46.64 46.64 0 0 1-1.54 10l-73.61-56.89A142.31 142.31 0 0 1 320 112a143.92 143.92 0 0 1 144 144c0 21.63-5.29 41.79-13.9 60.11z">
                                </path>
                            </svg>
                        </div>
                    </div>
                <?php endif ?>
                    <button :class="{ 'opacity50': disableButton }" :disabled="disableButton" type="submit"
                        class="w-full px-5 py-3 text-base font-medium text-center text-white bg-blue-800 rounded-lg hover:bg-blue-900 transition-all focus:ring-4 focus:ring-blue-300">
                        Login to your account
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
<?php unset($_SESSION['error']) ?>
<?php unset($_SESSION['_old_input']); // remove old input data  ?>
<?php session_destroy(); ?>

