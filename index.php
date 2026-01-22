<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDeal - Premium Car Sale</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header & Navigation */
        header {
            background-color: #1a1a1a;
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo i {
            color: #e63946;
            font-size: 1.8rem;
        }
        
        .logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .logo span {
            color: #e63946;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav a:hover {
            color: #e63946;
        }
        
        .contact-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .phone {
            background: #e63946;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1553440569-bcc63803a83d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1925&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 5rem 0;
            text-align: center;
        }
        
        .hero h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }
        
        .price-tag {
            background: #e63946;
            color: white;
            display: inline-block;
            padding: 0.8rem 2rem;
            font-size: 2rem;
            font-weight: bold;
            border-radius: 5px;
            margin-bottom: 2rem;
        }
        
        .btn {
            display: inline-block;
            background: #e63946;
            color: white;
            padding: 0.8rem 2rem;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background: #c1121f;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid white;
            margin-left: 10px;
        }
        
        .btn-outline:hover {
            background: white;
            color: #e63946;
        }
        
        /* Car Details */
        .car-details {
            padding: 4rem 0;
            background: white;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: #1a1a1a;
            font-size: 2.2rem;
        }
        
        .car-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }
        
        .car-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .car-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .specs h3 {
            color: #e63946;
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }
        
        .specs-list {
            list-style: none;
            margin-bottom: 2rem;
        }
        
        .specs-list li {
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        
        .specs-list span {
            font-weight: bold;
            color: #1a1a1a;
        }
        
        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 1rem;
        }
        
        .feature {
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        /* Seller Info */
        .seller-info {
            padding: 4rem 0;
            background: #f8f9fa;
        }
        
        .seller-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }
        
        .seller-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 1rem;
            border: 3px solid #e63946;
        }
        
        .seller-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .seller-card h3 {
            margin-bottom: 0.5rem;
            color: #1a1a1a;
        }
        
        .seller-rating {
            color: #ffc107;
            margin-bottom: 1rem;
        }
        
        .contact-form {
            margin-top: 2rem;
            text-align: left;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            height: 120px;
            resize: vertical;
        }
        
        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 3rem 0 1.5rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-section h3 {
            margin-bottom: 1rem;
            color: #e63946;
        }
        
        .footer-section p {
            opacity: 0.8;
            margin-bottom: 0.5rem;
        }
        
        .copyright {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid #333;
            opacity: 0.7;
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .car-info-grid {
                grid-template-columns: 1fr;
            }
            
            .btn-outline {
                margin-left: 0;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-car"></i>
                    <h1>Auto<span>Deal</span></h1>
                </div>
                
                <nav>
                    <ul>
                        <li><a href="#overview">Overview</a></li>
                        <li><a href="#specs">Specifications</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </nav>
                
                <div class="contact-header">
                    <i class="fas fa-phone"></i>
                    <a href="tel:+15551234567" class="phone">(555) 123-4567</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <?php
            // Car details - you can modify these values
            $carMake = "Tesla";
            $carModel = "Model S Plaid";
            $carYear = "2023";
            $carPrice = "$89,990";
            $carMileage = "8,450";
            $carLocation = "Miami, FL";
            $sellerName = "John Anderson";
            $sellerRating = "4.9";
            $sellerSince = "2018";
            ?>
            
            <h2><?php echo $carYear . ' ' . $carMake . ' ' . $carModel; ?></h2>
            <p>Fully loaded electric sedan with Ludicrous Mode. Single owner, no accidents, premium package with all features included.</p>
            
            <div class="price-tag"><?php echo $carPrice; ?></div>
            
            <a href="#contact" class="btn">Inquire Now</a>
            <a href="#specs" class="btn btn-outline">View Details</a>
        </div>
    </section>

    <!-- Car Details -->
    <section class="car-details" id="overview">
        <div class="container">
            <h2 class="section-title">Vehicle Overview</h2>
            
            <div class="car-info-grid">
                <div class="car-image">
                    <!-- Car image placeholder - replace with actual image URL -->
                    <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Tesla Model S">
                </div>
                
                <div class="specs" id="specs">
                    <h3>Technical Specifications</h3>
                    
                    <ul class="specs-list">
                        <li><span>Make:</span> <?php echo $carMake; ?></li>
                        <li><span>Model:</span> <?php echo $carModel; ?></li>
                        <li><span>Year:</span> <?php echo $carYear; ?></li>
                        <li><span>Price:</span> <?php echo $carPrice; ?></li>
                        <li><span>Mileage:</span> <?php echo $carMileage; ?> miles</li>
                        <li><span>Location:</span> <?php echo $carLocation; ?></li>
                        <li><span>Condition:</span> Excellent</li>
                        <li><span>Exterior Color:</span> Deep Blue Metallic</li>
                        <li><span>Interior Color:</span> White Premium</li>
                        <li><span>Drivetrain:</span> All-Wheel Drive</li>
                        <li><span>Acceleration:</span> 0-60 mph in 1.99s</li>
                        <li><span>Range:</span> 396 miles</li>
                    </ul>
                    
                    <h3 id="features">Key Features</h3>
                    <div class="features">
                        <div class="feature">Full Self-Driving Capability</div>
                        <div class="feature">21" Arachnid Wheels</div>
                        <div class="feature">Premium Audio</div>
                        <div class="feature">Heated Seats</div>
                        <div class="feature">Glass Roof</div>
                        <div class="feature">Wireless Charging</div>
                        <div class="feature">Smart Air Suspension</div>
                        <div class="feature">Premium Connectivity</div>
                        <div class="feature">Carbon Fiber Decor</div>
                        <div class="feature">Tri-Motor Setup</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Seller Info & Contact -->
    <section class="seller-info" id="contact">
        <div class="container">
            <h2 class="section-title">Contact Seller</h2>
            
            <div class="seller-card">
                <div class="seller-avatar">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Seller">
                </div>
                
                <h3><?php echo $sellerName; ?></h3>
                <div class="seller-rating">
                    <?php
                    // Display star rating
                    for ($i = 0; $i < 5; $i++) {
                        if ($i < floor($sellerRating)) {
                            echo '<i class="fas fa-star"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                    ?>
                    <span> (<?php echo $sellerRating; ?>)</span>
                </div>
                <p>Premium Auto Dealer | Member since <?php echo $sellerSince; ?></p>
                
                <div class="contact-form">
                    <h3>Send Inquiry</h3>
                    
                    <?php
                    // Handle form submission
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $name = htmlspecialchars($_POST['name']);
                        $email = htmlspecialchars($_POST['email']);
                        $phone = htmlspecialchars($_POST['phone']);
                        $message = htmlspecialchars($_POST['message']);
                        
                        // In a real application, you would send an email or save to database here
                        $success = true; // Simulating successful submission
                        
                        if ($success) {
                            echo '<div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">';
                            echo 'Thank you, ' . $name . '! Your inquiry has been sent. We will contact you soon.';
                            echo '</div>';
                        }
                    }
                    ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" placeholder="I'm interested in this vehicle..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>AutoDeal</h3>
                    <p>Your trusted partner for premium vehicle sales. We offer the best selection of luxury and performance cars.</p>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Auto Street, Miami, FL 33101</p>
                    <p><i class="fas fa-phone"></i> (555) 123-4567</p>
                    <p><i class="fas fa-envelope"></i> info@autodeal.com</p>
                </div>
                
                <div class="footer-section">
                    <h3>Vehicle Info</h3>
                    <p><strong>VIN:</strong> 5YJSA1E5XPF123456</p>
                    <p><strong>Stock #:</strong> TSLA2023S001</p>
                    <p><strong>Title Status:</strong> Clean</p>
                    <p><strong>Availability:</strong> Available Now</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <p><a href="#overview" style="color: white; text-decoration: none;">Vehicle Overview</a></p>
                    <p><a href="#specs" style="color: white; text-decoration: none;">Specifications</a></p>
                    <p><a href="#features" style="color: white; text-decoration: none;">Features</a></p>
                    <p><a href="#contact" style="color: white; text-decoration: none;">Contact Seller</a></p>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> AutoDeal. All rights reserved. | <?php echo "Page generated on: " . date('F j, Y, g:i a'); ?></p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address');
                e.preventDefault();
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>
