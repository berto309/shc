<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="./../../resources/images/shc.png-removebg-preview.png">
    <title><?= isset($title) ? $title : 'Admin - SHC Office Automation System' ?></title>

    <!-- Vendors Style-->
    <link rel="stylesheet" href="../../resources/assets/css/vendors_css.css">

    <!-- Style-->
    <link rel="stylesheet" href="../../resources/assets/css/style.css">
    <link rel="stylesheet" href="../../resources/assets/css/skin_color.css">
    <link rel="stylesheet" href="../../resources/assets/css/custom.css">
    <link rel="stylesheet" href="../../resources/css/choices.min.css">
    <link rel="stylesheet" href="../../resources/css/int-tel-input.css">

    <style>
        [x-cloak]>* {
            display: none;
        }

        .choices__list--dropdown {
            z-index: 9999 !important;
            position: absolute !important;
            overflow: visible !important;
        }

        .choices {
            width: 100%;
            margin-bottom: 0;
        }

        .iti {
            width: 100%;
        }

        .iti--inline-dropdown {
            width: 100%;
        }

        .opacity50 {
            opacity: 50%;
        }

        @media print {
            .hide-on-print {
                display: none !important;
            }
        }

        .responsive-box {
            width: 100%;
        }

        @media (min-width: 992px) {
            .responsive-box {
                margin: 0 auto;
                width: 80%;
            }
        }
    </style>
</head>
