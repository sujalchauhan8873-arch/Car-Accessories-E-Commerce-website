<?php
include 'u_header.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geaup Garage | Contact Us</title>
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

            color: #333;
            overflow-x: hidden;
        } */

        h1,
        h2,
        h3,
        h4,
        h5 {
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

        /* .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s;
        }

        .nav-link.active {
            color: var(--secondary) !important;
            position: relative;
        } */

        /* Blue underline for active page */
        /* .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -4px;
            height: 2px;
            background: var(--secondary);
            border-radius: 4px;
        } */

        /* .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('https://images.unsplash.com/photo-1604656853570-4d43d5dcaacf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            height: 50vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        } */

        /* .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(to top, var(--light-color), transparent);
        } */

        /* .section-title {
            position: relative;
            margin-bottom: 2.5rem;
            display: inline-block;
        } */

        /* .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--accent-color);
        } */

        .contact-content {
            padding: 5rem 0;
        }

        .contact-info-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: transform 0.3s;
        }

        .contact-info-card:hover {
            transform: translateY(-5px);
        }

        .contact-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
            border: 2px solid #eee;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(232, 180, 180, 0.25);
        }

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

        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background-color: var(--primary-color);
            color: var(--secondary-color);
            border-radius: 50%;
            font-size: 1.5rem;
            margin-right: 15px;
            transition: all 0.3s;
        }

        .social-icon:hover {
            background-color: var(--secondary-color);
            color: greenyellow;
            transform: translateY(-3px);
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

        .business-hours {
            list-style: none;
            padding: 0;
        }

        .business-hours li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .business-hours li:last-child {
            border-bottom: none;
        }

        .footer {
            /* background-color: var(--dark-color);
            color: white; */
            padding: 4rem 0 2rem;
        }

        /* @media (max-width: 768px) {
            .hero-section {
                height: 40vh;
            }

            .nail-shape {
                display: none;
            }

            .contact-info-card {
                margin-bottom: 2rem;
            }
        } */
    </style>
</head>

<body>
    <!-- Page Header Section -->
    <div class="page-header">
        <h1 class="text-dark">Get in Touch With Us</h1>

        <p class="text-muted">We'd love to hear from you and bring your car vision to life</p>
    </div>
    <!-- Contact Content -->
    <section class="contact-content">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h3 class="section-title text-dark" style="margin-top: -50px;">Contact Us</h3>
                    <p class="lead">Have questions or ready to book an appointment? Reach out to us through any of these
                        channels.</p>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-md-4 mb-4">
                    <div class="contact-info-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Our Location</h4>
                        <p>123 Vesut<br>Surat, Gujarat</p>
                        <a href="#" class="btn btn-outline-primary mt-3">Get Directions</a>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="contact-info-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Phone & Email</h4>
                        <p>Phone: +91 9106027713<br>Email: info@gearupgarage.com</p>
                        <a href="#" class="btn btn-outline-primary mt-3">Call Now</a>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="contact-info-card text-center">
                        <div class="contact-icon">
                            <i class="far fa-clock"></i>
                        </div>
                        <h4>Business Hours</h4>
                        <ul class="business-hours">
                            <li>Mon-Fri: 9am - 7pm</li>
                            <li>Saturday: 10am - 6pm</li>
                            <li>Sunday: 11am - 4pm</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-5">
                            <h3 class="mb-4">Send Us a Message</h3>
                            <form>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Your Name</label>
                                            <input type="text" class="form-control" id="name"
                                                placeholder="Enter your name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="email"
                                                placeholder="Enter your email">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject"
                                        placeholder="What is this regarding?">
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Your Message</label>
                                    <textarea class="form-control" id="message" rows="5"
                                        placeholder="Tell us how we can help you"></textarea>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary px-5">Send Message</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Connect With Us</h4>
                            <p>Follow us on social media to stay updated with our latest collection, promotions, and car
                                care tips.</p>

                            <div class="d-flex mt-4">
                                <a href="#" class="social-icon">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fab fa-pinterest-p"></i>
                                </a>

                            </div>

                            <div class="mt-5">
                                <h5 class="mb-3">Subscribe to Our Newsletter</h5>
                                <div class="input-group">
                                    <input type="email" class="form-control" placeholder="Your email address">
                                    <button class="btn btn-success ml-2" type="button">Subscribe</button>
                                </div>
                                <small class="text-muted">We'll never share your email with anyone else.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
include 'U_FOOTER.php';
?>