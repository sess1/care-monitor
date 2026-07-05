<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Monitor - Supporting Every Child's Growth</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Landing Page CSS -->
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="landing-navbar navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="fas fa-heartbeat"></i> Care <span>Monitor</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="landingNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="{{ url('/login') }}" class="btn-login">Log In</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a href="{{ url('/register') }}" class="btn-signup">Sign Up</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="hero-badge">Supporting Every Child's Growth</span>
                <h1>Care Monitor <br><span>Special Needs</span> Behaviour System</h1>
                <p>A comprehensive behaviour monitoring and reporting system for special needs students at Dyslexia Ampang Enrichment Care Centre.</p>
                <div>
                    <a href="{{ url('/register') }}" class="btn-primary-custom">Get Started</a>
                    <a href="#features" class="btn-outline-custom">Learn More</a>
                </div>
                <div class="stats">
                    <div class="stat-item">
                        <h3>3</h3>
                        <p>User Roles</p>
                    </div>
                    <div class="stat-item">
                        <h3>9+</h3>
                        <p>Data Tables</p>
                    </div>
                    <div class="stat-item">
                        <h3>5</h3>
                        <p>Notification Types</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <img src="{{ asset('images/dyslexia-ampang.jpg') }}" alt="Dyslexia Ampang Centre" class="img-fluid hero-logo" style="max-width: 400px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURES SECTION ===== -->
<section class="features-section" id="features">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose <span>Care Monitor</span></h2>
            <p>Designed specifically for special needs education centres to track and manage student behaviour</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="feature-card">
                    <div class="icon yellow"><i class="fas fa-user-graduate"></i></div>
                    <h5>For Teachers</h5>
                    <p>Record behaviour, manage students, generate reports, and track progress easily.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-card">
                    <div class="icon green"><i class="fas fa-users"></i></div>
                    <h5>For Supervisors</h5>
                    <p>Monitor all records, approve reports, and manage teachers and behaviour options.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-card">
                    <div class="icon blue"><i class="fas fa-user-friends"></i></div>
                    <h5>For Parents</h5>
                    <p>View child's reports, track progress, and stay informed about their development.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-card">
                    <div class="icon purple"><i class="fas fa-chart-line"></i></div>
                    <h5>Data Insights</h5>
                    <p>Real-time charts, trends, and analytics to make informed decisions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== ABOUT SECTION ===== -->
<section class="about-section" id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2">
                <span class="hero-badge" style="background: rgba(255,107,107,0.15); color: #ee5a24; padding: 6px 18px; border-radius: 30px; font-size: 13px; font-weight: 600; display: inline-block; margin-bottom: 15px;">About Us</span>
                <h2>Empowering <span>Special Needs</span> Education</h2>
                <p>Care Monitor is developed specifically for <strong>Dyslexia Ampang Enrichment Care Centre</strong> to streamline behaviour tracking and reporting.</p>
                <p>Our system replaces manual log books with a centralized, digital solution that saves time, reduces errors, and provides real-time insights for teachers, supervisors, and parents.</p>
                <p><strong>Problems Solved:</strong> Manual log books, unstructured paragraph format, missing records, no centralized system, and double work.</p>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="about-image">
                    <img src="{{ asset('images/dyslexia-ampang.jpg') }}" alt="Dyslexia Ampang Centre" class="img-fluid" style="max-width: 350px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICES SECTION ===== -->
<section class="services-section" id="services">
    <div class="container">
        <div class="section-title">
            <h2>Our <span>Services</span></h2>
            <p>Comprehensive solutions for special needs behaviour management</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card">
                    <i class="fas fa-clipboard-list"></i>
                    <h5>Behaviour Recording</h5>
                    <p>Easy-to-use interface for teachers to record student behaviour with dynamic dropdowns.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <i class="fas fa-file-pdf"></i>
                    <h5>Report Generation</h5>
                    <p>Generate professional PDF reports for parents with approved behaviour records.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <i class="fas fa-bell"></i>
                    <h5>Smart Notifications</h5>
                    <p>Real-time notifications for parent updates, pending approvals, and report readiness.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA SECTION ===== -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Get Started?</h2>
        <p>Join Care Monitor today and streamline your special needs behaviour management.</p>
        <a href="{{ url('/register') }}" class="btn-cta">Sign Up Now</a>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="landing-footer" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h5><i class="fas fa-heartbeat" style="color: #ff6b6b;"></i> Care Monitor</h5>
                <p style="color: rgba(255,255,255,0.6);">A behaviour monitoring and reporting system for special needs students.</p>
                <div class="social-icons">
                </div>
            </div>
            <div class="col-lg-2 col-md-4 mb-4">
                <h5>Quick Links</h5>
                <a href="#features">Features</a>
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="col-lg-3 col-md-4 mb-4">
                <h5>For Users</h5>
                <a href="{{ url('/login') }}">Log In</a>
                <a href="{{ url('/register') }}">Sign Up</a>
                <a href="#">Help Center</a>
                <a href="#">Privacy Policy</a>
            </div>
            <div class="col-lg-3 col-md-4 mb-4">
                <h5>Contact</h5>
                <p style="color: rgba(255,255,255,0.6); margin-bottom: 5px;"><i class="fas fa-map-marker-alt" style="color: #ff6b6b; width: 20px;"></i> Dyslexia Ampang Enrichment Care Centre</p>
                <p style="color: rgba(255,255,255,0.6); margin-bottom: 5px;"><i class="fas fa-phone" style="color: #ff6b6b; width: 20px;"></i> +03-4288 3539</p>
                <p style="color: rgba(255,255,255,0.6); margin-bottom: 5px;"><i class="fas fa-envelope" style="color: #ff6b6b; width: 20px;"></i> caremonitor@dyslexiaampang.edu</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Care Monitor. All rights reserved. | Dyslexia Ampang Enrichment Care Centre</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>