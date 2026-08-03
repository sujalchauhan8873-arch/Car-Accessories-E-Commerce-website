<?php
include 'u_header.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Nails Studio | About Us</title>

    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        /* :root {
            --primary-color: #f8d7d7;
            --secondary-color: #a76c6c;
            --accent-color: #e8b4b4;
            --dark-color: #3d3d3d;
            --light-color: #fff9f9;
        } */

        /* body {
            font-family: 'Montserrat', sans-serif;
            color: var(--dark-color);
            background-color: var(--light-color);
            overflow-x: hidden;
        } */

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
        }

        /* .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        } */

        /* .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--dark) !important;
        } */
            /* .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--dark) !important;
        }

        

        .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s;
        } */

        /* .nav-link.active {
            color: var(--secondary) !important;
            position: relative;
        } */

       .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            transform: translateY(-2px);
        }

        /* Blue underline for active page */
        .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -4px;
            height: 2px;
            background: var(--secondary);
            border-radius: 4px;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('https://images.unsplash.com/photo-1604656853570-4d43d5dcaacf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(to top, var(--light-color), transparent);
        }

        .section-title {
            position: relative;
            margin-bottom: 2.5rem;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--accent-color);
        }

        .about-content {
            padding: 5rem 0;
        }

        .nail-polish {
            position: relative;
        }

        .nail-polish::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            width: 80px;
            height: 80px;
            background-color: var(--primary-color);
            border-radius: 50%;
            z-index: -1;
        }

        .team-member {
            text-align: center;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }

        .team-member:hover {
            transform: translateY(-10px);
        }

        .team-img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid var(--primary-color);
            margin-bottom: 20px;
        }

        .service-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }

        .values-section {
            background-color: var(--primary-color);
            padding: 5rem 0;
        }

        .value-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .testimonial-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin: 15px;
        }

        .client-img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }

        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 4rem 0 2rem;
        }

        .social-icon {
            color: white;
            font-size: 1.5rem;
            margin-right: 15px;
            transition: all 0.3s;
        }

        .social-icon:hover {
            color: var(--accent-color);
        }

        .nail-shape {
            position: absolute;
            width: 150px;
            height: 150px;
            background-color: var(--primary-color);
            border-radius: 50% 50% 0 0;
            transform: rotate(45deg);
            z-index: -1;
            opacity: 0.7;
        }

        .shape-1 {
            top: 20%;
            right: 10%;
        }

        .shape-2 {
            bottom: 30%;
            left: 5%;
        }

        @media (max-width: 768px) {
            .hero-section {
                height: 40vh;
            }

            .nail-shape {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- Page Header Section -->
    

     <div class="page-header">
        <h1 class="text-dark">Our Story of Style & Performance</h1>

        <p class="text-muted">Transforming cars into masterpieces since 2005</p>
    </div>

    <!-- About Content -->
    <section class="about-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title text-dark">About GearUP Garage</h2>
                    <hr style="margin-top: -20px;" class="text-dark">
                    <p class="lead">Welcome to GearUp Garage, where style meets precision and driving becomes an art form.</p>
                    <p>Founded in 2010, GearUp Garage has been committed to delivering exceptional car care, detailing, and customization services. We believe that every vehicle deserves more than routine maintenance—it's a reflection of identity, passion, and lifestyle. Our mission is to elevate your driving experience with craftsmanship that speaks for itself.</p>
                    <p>Our team of certified automotive specialists is committed to excellence, continuously refining their expertise with the latest global innovations in car styling, detailing, and performance enhancement. Every upgrade we offer blends artistry with precision, ensuring your vehicle receives the finest, most sophisticated care—delivered with uncompromising safety, quality, and luxury.</p>
                    <div class="mt-4">
                        <a href="#" class="btn btn-outline-dark rounded-pill px-4 py-2">Book Your Luxury Car Care</a>
                    </div>
                </div>
                <div class="col-lg-6 position-relative">
                    <img src="./images/garage.png" alt="carimg" class="mb-5 p-5" style="margin-left: 100px;" width="550px">
                </div>
            </div>
        </div>
    </section>




    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 class="text-center section-title mx-auto">The GearUp Garage Promise</h2>
            <div class="row mt-5">

            <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="service-icon">
                            <i class="fa-solid fa-truck-monster"></i>
                        </div>
                        <h4>Luxury on Wheels</h4>
                        <p>We source responsibly manufactured parts and maintain eco-conscious practices throughout our workshop to reduce our carbon footprint</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="service-icon">
                            <i class="fas fa-spa"></i>
                        </div>
                        <h4>Cleanliness Meets Class</h4>
                        <p>At GearUp Garage, we uphold hospital-grade hygiene standards. Every tool, product, and workspace is meticulously cleaned and sanitized after each service, ensuring your car receives care in the most pristine conditions possible.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="service-icon">
                           <i class="fa-solid fa-taxi"></i>
                        </div>
                        <h4>Car Care Education</h4>
                        <p>We educate our clients on vehicle upkeep and smart driving habits to ensure safety and efficiency on the road.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title mx-auto">We value our clients</h2>

            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center mb-3">
                            <div>
                                <h5 class="mb-0">Sarah Gupta</h5>
                                <p class="text-muted mb-0">Client for 10 years</p>
                            </div>
                        </div>
                        <p class="mb-0">"GearUp Garage is my sanctuary. Not only do they always provide top-notch service, but they've also helped me maintain my car’s performance and longevity over the years."</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center mb-3">
                            <div>
                                <h5 class="mb-0">Sahil Malhotra</h5>
                                <p class="text-muted mb-0">Client for 17 years</p>
                            </div>
                        </div>
                        <p class="mb-0">"As someone who takes car care seriously, I appreciate the professional service and attention to detail. My vehicle always performs flawlessly and looks its best after every visit."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
include 'U_FOOTER.php';
?>