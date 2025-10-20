<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prison Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: url('https://via.placeholder.com/1500x800?text=Prison+Background+Image') no-repeat center center/cover;
            color: white;
            padding: 100px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
        }
        .feature-icon {
            font-size: 3rem;
            color: #0d6efd; /* Bootstrap primary color */
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
        }
        .full-image{
            background: linear-gradient(rgba(10, 30, 50,0.9), rgba(31, 7, 127, 0.2)), url("images/jail.jpg");
            background-size: 100% 100vh;
            width: 100%;
            height: 100vh;
            background-repeat: no-repeat;
            
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">Crime-Prisoner Counselling System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>

                    <!--<li class="nav-item">
                     <a class="nav-link" href="register.php">Register</a>
                    </li>-->

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section text-center d-flex align-items-center bg-primary min-vh-100 full-image">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Crime-Prisoner Counselling System</h1>
            <p class="lead mb-5">Streamline operations, enhance security, and improve inmate management with our cutting-edge system.</p>
            <a href="#contact" class="btn btn-outline-warning btn-lg me-3">About the system</a>
            <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
        </div>
    </section>

    <section id="features" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 display-4 fw-bold">Key Features</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="bi bi-shield-lock feature-icon mb-3"></i> <h4 class="card-title">Inmate Tracking</h4>
                        <p class="card-text">Comprehensive profiles, movement logs, and historical data for every inmate.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="bi bi-fingerprint feature-icon mb-3"></i> <h4 class="card-title">Staff Management</h4>
                        <p class="card-text">Manage staff schedules, access levels, and performance records efficiently.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="bi bi-journal-check feature-icon mb-3"></i> <h4 class="card-title">Visitor Management</h4>
                        <p class="card-text">Streamlined visitor registration, approval, and visitation scheduling.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="bi bi-graph-up feature-icon mb-3"></i> <h4 class="card-title">Reporting & Analytics</h4>
                        <p class="card-text">Generate detailed reports and gain insights into prison operations.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="bi bi-currency-dollar feature-icon mb-3"></i> <h4 class="card-title">Inventory Control</h4>
                        <p class="card-text">Manage prison supplies, equipment, and inmate personal belongings.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4 shadow-sm">
                        <i class="bi bi-bell feature-icon mb-3"></i> <h4 class="card-title">Alerts & Notifications</h4>
                        <p class="card-text">Real-time alerts for incidents, medical emergencies, and scheduled events.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 display-4 fw-bold">About Crime-Prisoner Counselling System</h2>
            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <img src="..\prison\images\prison managemnt image.jpg" class="img-fluid rounded shadow-lg" alt="About Us">
                </div>
                <div class="col-md-6 mb-4">
                    <p class="lead">This Crime-Prisoner Counselling System is a leading-edge Crime-Prisoner Counselling System designed to bring efficiency, security, and transparency to correctional facilities worldwide.</p>
                    <p>Our mission is to empower prison administrators with robust tools that simplify complex tasks, improve decision-making, and ensure a safer environment for both inmates and staff. Built with modern technology and a deep understanding of correctional needs, PrisonGuard Pro is your reliable partner in modern prison management.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Scalable and Secure</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>User-Friendly Interface</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>24/7 Support</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Customizable Modules</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 display-4 fw-bold">Get in Touch</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <p class="text-center mb-4">Have questions or want to schedule a demo? Fill out the form below or reach out to us directly.</p>
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" placeholder="Subject of your inquiry">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Your message" required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row mt-5 text-center">
                <div class="col-md-4">
                    <p><i class="bi bi-geo-alt-fill me-2"></i>123 Prison Tech Way, Secure City, ST 12345</p>
                </div>
                <div class="col-md-4">
                    <p><i class="bi bi-envelope-fill me-2"></i>info@crimeprisonercounsellingsystem.com</p>
                </div>
                <div class="col-md-4">
                    <p><i class="bi bi-telephone-fill me-2"></i>+1 (555) 123-4567</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container text-center">
            <p>&copy; 2025 Crime-Prisoner Counselling System. All rights reserved.</p>
            <div class="social-icons mt-3">
                <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-4"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-linkedin fs-4"></i></a>
                <a href="#" class="text-white"><i class="bi bi-instagram fs-4"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>