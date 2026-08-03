<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>GearUp Garage</title>

    <!--FontAwesome  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Dashboard CSS-->
    <link rel="stylesheet" href="./css/table.css">

    <!-- Vendor CSS-->
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">
    <style>
        .purple-btn {
            background: linear-gradient(135deg, #d8b4ff, #b084f5);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(176, 132, 245, 0.4);
        }

        /* Hover */
        .purple-btn:hover {
            background: linear-gradient(135deg, #c89bff, #9d6df0);
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(157, 109, 240, 0.55);
            color: purple;
        }

        /* Active (click) */
        .purple-btn:active {
            transform: scale(0.95);
            box-shadow: 0 3px 10px rgba(157, 109, 240, 0.4);
        }

        /* Focus */
        .purple-btn:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(200, 155, 255, 0.45);
        }

        /* Default link style */
.navbar__list li a {
    position: relative;
    display: block;
    padding: 12px 15px;
    color: #444;
    text-decoration: none;
    transition: color 0.3s ease;
}

/* --- UNDERLINE BASE --- */
.navbar__list li a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 0%;
    height: 3px;
    background: #0d6efd; /* Soft blue */
    border-radius: 6px;
    transition: width 0.8s ease;
}

/* --- HOVER EFFECT --- */
.navbar__list li a:hover {
    color: #0d6efd !important;
}

.navbar__list li a:hover::after {
    width: 100%;
}

/* --- ACTIVE PAGE --- */
.navbar__list .active > a {
    color: #0d6efd !important;
    font-weight: 600;
    /* background: rgba(13,110,253,0.08); */
    border-radius: 4px;
}

/* Active underline always visible */
.navbar__list .active > a::after {
    width: 100%;
}

/* Active icon also blue */
.navbar__list .active > a i {
    color: #0d6efd !important;
}

    </style>
</head>

<body class="animsition">
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="index.html">
                            <img src="images/icon/logo.png" alt="CoolAdmin" />
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                    <ul class="navbar-mobile__list list-unstyled">
                        <li class="has-sub">
                            <a class="js-arrow" href="home1.php">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                        </li>
                        <li>
                            <a href="category.php">
                                <i class="fas fa-chart-bar"></i>Category</a>
                        </li>
                        <li>
                            <a href="product.php">
                                <i class="fas fa-table"></i>Product</a>
                        </li>
                        <li>
                            <a href="users.php">
                                <i class="far fa-check-square"></i>Users</a>
                        </li>
                        <li>
                            <a href="showorder.php">
                                <i class="fa-solid fa-cart-shopping"></i>Order</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="#"style="color: #0055AA; font-size:22px; margin-top:10px">
                    <img src="./images/warehouse.png" alt="" height="10px" width="40px"> GearUp Garage
                    <h4></h4>
                </a>
            </div>
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">

                        <li class="has-sub <?= ($current_page == 'home1.php') ? 'active' : '' ?>">
                            <a class="js-arrow" href="home1.php">
                                <i class="fas fa-tachometer-alt"></i>Dashboard
                            </a>
                        </li>

                        <li class="<?= ($current_page == 'category.php') ? 'active' : '' ?>">
                            <a href="category.php">
                                <i class="fas fa-chart-bar"></i>Category
                            </a>
                        </li>

                        <li class="<?= ($current_page == 'product.php') ? 'active' : '' ?>">
                            <a href="product.php">
                                <i class="fas fa-table"></i>Product
                            </a>
                        </li>

                        <li class="<?= ($current_page == 'users.php') ? 'active' : '' ?>">
                            <a href="users.php">
                                <i class="fa-solid fa-users"></i>Users
                            </a>
                        </li>

                        <li class="<?= ($current_page == 'showorder.php') ? 'active' : '' ?>">
                            <a href="showorder.php">
                                <i class="fa-solid fa-cart-shopping"></i>Order
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>

        </aside>
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop ">
                <div class="section_content section_content--p30 ">
                    <div class="container-fluid ">
                        <div class="header-wrap justify-content-end align-items-end">
                            <a href="login.php" class="purple-btn mt-2">Log Out</a>

                        </div>
                    </div>
                </div>
            </header>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.7/js/bootstrap.min.js"
                integrity="sha512-zKeerWHHuP3ar7kX2WKBSENzb+GJytFSBL6HrR2nPSR1kOX1qjm+oHooQtbDpDBSITgyl7QXZApvDfDWvKjkUw=="
                crossorigin="anonymous" referrerpolicy="no-referrer"></script>