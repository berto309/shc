<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./../../resources/css/styles.css" />
    <link rel="stylesheet" href="./../../resources/css/flowbite.min.css" />
    <!-- SHC Favicon -->
    <link rel="icon" href="./../../resources/images/shc.png-removebg-preview.png" />
    <script src="./../../resources/js/alpine.min.js" defer></script>
    <title>SHC - Sign In</title>
</head>

<body class="h-full">
    <div class="flex w-screen text-slate-800">

        <div class="flex w-full flex-col">
            <div class="flex justify-center pt-12 md:justify-start">
                <img class="mx-auto h-24 w-auto" src="./../../resources/images/shc.png-removebg-preview.png"
                    alt="SHC logo" />
            </div>
            <div class="my-6 md:mx-auto flex flex-col justify-center px-6 lg:w-[28rem]">
                <p class="text-center text-2xl font-bold md:leading-tight mb-4">
                    Verification Code
                </p>
                <span class="text-light text-base text-gray-400 mb-3">Enter the code that we sent you to your email, be
                    careful not to share the code with anyone.</span>
                <?php session_start(); ?>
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
                        <span class="font-medium"><?php echo $_SESSION['error']; ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <?php unset($_SESSION['error']); ?>
                <form method="post" action="./includes/links/login.php" class="space-y-6 mt-4">
                    <div>
                        <input type="text" name="code" id="code" autocomplete="off"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Enter your code" autofocus required />
                    </div>
                    <div class="flex justify-end">
                        <div class="flex items-center h-5 gap-1 text-sm">
                            <span class="text-light  text-gray-400">Didn't get the code?</span>
                            <button class="text-shc text-light">Resend code</button>
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full px-5 py-3 text-base font-medium text-center text-white bg-blue-800 rounded-lg hover:bg-blue-900 transition-all focus:ring-4 focus:ring-blue-300">
                        Verify account
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
