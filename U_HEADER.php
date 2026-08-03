<!DOCTYPE html>
<html lang="en">

<head>
	<title>GearUp Garage</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap"
		rel="stylesheet">

	<link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
	<link rel="stylesheet" href="css/animate.css">

	<link rel="stylesheet" href="css/owl.carousel.min.css">
	<link rel="stylesheet" href="css/owl.theme.default.min.css">
	<link rel="stylesheet" href="css/magnific-popup.css">

	<link rel="stylesheet" href="css/aos.css">

	<link rel="stylesheet" href="css/ionicons.min.css">

	<link rel="stylesheet" href="css/bootstrap-datepicker.css">
	<link rel="stylesheet" href="css/jquery.timepicker.css">


	<link rel="stylesheet" href="css/flaticon.css">
	<link rel="stylesheet" href="css/icomoon.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<style>
	.green-btn {
		background: linear-gradient(135deg, #a8ff78, #78ffd6);
		color: white;
		padding: 12px 28px;
		border: none;
		border-radius: 8px;
		font-size: 16px;
		font-weight: 600;
		cursor: pointer;
		transition: all 0.3s ease;
		box-shadow: 0 4px 10px rgba(120, 255, 214, 0.4);
	}

	/* Hover */
	.green-btn:hover {
		background: linear-gradient(135deg, #92ff66, #5df0c3);
		transform: translateY(-3px);
		box-shadow: 0 6px 18px rgba(93, 240, 195, 0.55);
	}

	/* Active (click) */
	.green-btn:active {
		transform: scale(0.95);
		box-shadow: 0 3px 10px rgba(93, 240, 195, 0.4);
	}

	/* Focus */
	.green-btn:focus {
		outline: none;
		box-shadow: 0 0 0 4px rgba(150, 255, 200, 0.45);
	}

	/* Navbar basic styles */
.navbar-nav {
    display: flex;
    gap: 20px;
}

.navbar-nav .nav-item {
    position: relative;
}

.navbar-nav .nav-link {
    color: #ffffff; /* Default text color on sky background */
    text-decoration: none;
    font-weight: 500;
    padding: 10px 5px;
    transition: color 0.3s ease;
}

/* Hover effect */
.navbar-nav .nav-link:hover {
    color: #FFD700; /* Soft yellow hover text */
}

/* Underline effect on hover */
.navbar-nav .nav-link::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 3px;
    background-color: #FFD700; /* Soft yellow underline */
    transition: width 0.3s ease;
}

.navbar-nav .nav-link:hover::after {
    width: 100%;
}

/* Active page */
.navbar-nav .nav-item.active .nav-link {
    color: #FFD700; /* Soft yellow active text */
}

.navbar-nav .nav-item.active .nav-link::after {
    width: 100%;
}

/* Optional: mobile responsiveness */
@media (max-width: 768px) {
    .navbar-nav {
        flex-direction: column;
        margin-left: 0 !important;
    }
    .navbar-nav .nav-item {
        margin-bottom: 10px;
    }
}
  .page-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        padding-bottom: 15px;
    }

    .page-header h3 {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 15px;
    }

    .page-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: var(--secondary);
    }

    .category-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        margin-bottom: 30px;
        background: white;
        height: 100%;
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .category-img {
        height: 220px;
        overflow: hidden;
        position: relative;
    }

    .category-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .category-card:hover .category-img img {
        transform: scale(1.1);
    }

    .category-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(61, 59, 142, 0.1), rgba(61, 59, 142, 0.5));
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .category-card:hover .category-overlay {
        opacity: 1;
    }

    .category-content {
        padding: 20px;
        text-align: center;
    }

    .category-title {
        font-size: 1.4rem;
        color: var(--dark);
        margin-bottom: 15px;
        font-weight: 600;
    }
 h1,
    h2,
    h3,
    h4,
    h5 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
    }
	.explorecat-btn {
    position: relative;
    display: inline-block;
    background-color: #4CAF50; /* Light green */
    color: #fff !important;     /* Force white text */
    text-decoration: none;      /* Remove underline */
    border-radius: 25px;        /* Rounded button */
    padding: 12px 30px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease, color 0.3s ease;
    overflow: hidden;
}

/* Hover effect */
.explorecat-btn:hover {
    background-color: #388E3C; /* Darker green */
    transform: translateY(-2px);
    color: #fff !important;    /* Keep text white on hover */
}

/* Active effect */
.explorecat-btn:active {
    background-color: #2E7D32; /* Even darker green */
    transform: translateY(1px);
}

/* After effect (underline animation) */


.explorecat-btn:hover::after {
    width: 80%;
}
.exploreprd-btn {
    position: relative;
    display: inline-block;
    background-color: #4CAF50; /* Light green */
    color: #fff !important;     /* White text */
    text-decoration: none;      /* Remove underline */
    border-radius: 25px;        /* Rounded button */
    padding: 12px 30px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease, color 0.3s ease;
}

/* Hover effect */
.exploreprd-btn:hover {
    background-color: #388E3C; /* Darker green */
    transform: translateY(-2px);
    color: #fff !important;    /* Keep text white on hover */
    text-decoration: none;     /* Ensure no underline */
}

/* Active effect */
.exploreprd-btn:active {
    background-color: #2E7D32; /* Even darker green */
    transform: translateY(1px);
}





</style>

<body>

	<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
		<div class="container">
			<a class="navbar-brand" style="margin-left:-50px ;" href="index.html">GearUp<span>Garage</span></a>
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
				aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="oi oi-menu"></span> Menu
			</button>

			<div class="collapse navbar-collapse" id="ftco-nav" style="margin-left: 300px;">
				<?php
				$currentPage = basename($_SERVER['PHP_SELF']); // Get current page name
				?>

				<ul class="navbar-nav a1 ">
					<li class="nav-item <?php if ($currentPage == 'U_HOME.php') {
						echo 'active';
					} ?>"><a href="U_HOME.php"
							class="nav-link">Home</a></li>
					<li class="nav-item <?php if ($currentPage == 'ucategory.php') {
						echo 'active';
					} ?>"><a
							href="ucategory.php" class="nav-link">Category</a></li>
					<li class="nav-item <?php if ($currentPage == 'uproduct.php') {
						echo 'active';
					} ?>"><a
							href="uproduct.php" class="nav-link">Product</a></li>
					<li class="nav-item <?php if ($currentPage == 'u_about.php') {
						echo 'active';
					} ?>"><a href="u_about.php"
							class="nav-link">About</a></li>
					<li class="nav-item <?php if ($currentPage == 'u_contact.php') {
						echo 'active';
					} ?>"><a
							href="u_contact.php" class="nav-link">Contact</a></li>
					<li class="nav-item <?php if ($currentPage == 'cart.php') {
						echo 'active';
					} ?>"><a href="cart.php"
							class="nav-link">Cart</a></li>
					<li class=""><a href="logout.php" class=" btn green-btn">Logout</a></li>
				</ul>

			</div>
		</div>
	</nav>
	<!-- END nav -->

	<div class="hero-wrap ftco-degree-bg" style="background-image: url('images/bg_1.jpg');"
		data-stellar-background-ratio="0.5">
		<div class="container">
			<div class="row no-gutters slider-text justify-content-start align-items-center justify-content-center">
				<div class="col-lg-8 ftco-animate">
					<div class="text w-100 text-center mb-md-5 pb-md-5">
						<h1 class="mb-2 text-dark">Fast &amp; Easy Way To Modify A Car</h1>
						<p style="font-size: 18px;" class="text-dark">Where your car becomes your signature.</p>
						
					</div>
				</div>
			</div>
		</div>
	</div>