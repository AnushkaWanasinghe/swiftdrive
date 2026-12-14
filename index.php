<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftDrive Rentals | Book Your Journey</title>

    <link rel="stylesheet" href="style.css">
    
</head>
<body>

    <header class="site-header" id="header">
        <div class="container nav-container">
            <a href="index.php" class="logo">Swift<span>Drive</span></a>

            <button class="menu-btn" id="menuBtn" type="button">☰</button>

            <nav class="nav-menu" id="navMenu">
                <a class="active" href="index.php">Home</a>
                <a href="vehicles.php">Vehicles</a>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact</a>
                <a href="login.html">Login</a>
                <a href="register.html" class="nav-register">Register</a>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <div class="hero-text animate">
                <p class="eyebrow">SWIFTDRIVE RENTALS • NEGOMBO</p>
                <h1>Your Journey<br>Starts <span>Here.</span></h1>

                <p class="hero-description">
                    Discover reliable, comfortable and affordable rental vehicles
                    for every trip across Sri Lanka.
                </p>

                <a href="#booking" class="yellow-btn">Book a Car</a>
                <a href="vehicles.php" class="yellow-btn">Explore Fleet</a>
            </div>
        </div>
    </section>

    <section class="booking-section" id="booking">
        <div class="container">
            <div class="booking-box animate">
                <div class="booking-title">
                    <p class="eyebrow">QUICK BOOKING</p>
                    <h2>Find Your Rental Vehicle</h2>
                </div>

                <form action="vehicles.php" method="get" class="booking-form">
                    <div class="form-group">
                        <label>Pick-up Location</label>
                        <select name="pickup_location">
                            <option value="Negombo">Negombo</option>
                            <option value="Colombo">Colombo</option>
                            <option value="Katunayake">Katunayake</option>
                            <option value="Kandy">Kandy</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pick-up Date</label>
                        <input type="date" name="pickup_date" required>
                    </div>

                    <div class="form-group">
                        <label>Return Date</label>
                        <input type="date" name="return_date" required>
                    </div>

                    <div class="form-group">
                        <label>Vehicle Type</label>
                        <select name="vehicle_type">
                            <option value="">All Vehicles</option>
                            <option value="Economy">Economy</option>
                            <option value="SUV">SUV</option>
                            <option value="Van">Van</option>
                            <option value="Luxury">Luxury</option>
                        </select>
                    </div>

                    <button type="submit" class="search-btn">View Vehicles</button>
                </form>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container stats">
            <div class="stat animate">
                <h3>50+</h3>
                <p>Quality Vehicles</p>
            </div>

            <div class="stat animate">
                <h3>4</h3>
                <p>Vehicle Categories</p>
            </div>

            <div class="stat animate">
                <h3>24/7</h3>
                <p>Customer Support</p>
            </div>

            <div class="stat animate">
                <h3>100%</h3>
                <p>Easy Online Booking</p>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="section-heading animate">
                <p class="eyebrow">CHOOSE YOUR RIDE</p>
                <h2>Vehicles for Every Occasion</h2>
                <p>From simple city travel to memorable family journeys.</p>
            </div>

            <div class="vehicle-grid">
                <article class="vehicle-card animate">
                    <img src="https://www.autovista.in/assets/img/new_cars_colour_variants/alto-800-colour-granite-grey.jpg"
                         alt="Economy rental car">
                    <div class="vehicle-card-text">
                        <span>FROM LKR 8,000 / DAY</span>
                        <h3>Economy Cars</h3>
                        <p>Practical, affordable and fuel-efficient.</p>
                        <a href="vehicles.php">View Vehicles →</a>
                    </div>
                </article>

                <article class="vehicle-card animate">
                    <img src="https://tse2.mm.bing.net/th/id/OIP.om95zDO8tt7RaMvBCPf4XwHaFj?r=0&pid=Api&h=220&P=0"
                         alt="SUV rental vehicle">
                    <div class="vehicle-card-text">
                        <span>FROM LKR 15,000 / DAY</span>
                        <h3>SUVs</h3>
                        <p>More space and comfort for your family.</p>
                        <a href="vehicles.php">View Vehicles →</a>
                    </div>
                </article>

                <article class="vehicle-card animate">
                    <img src="https://i.ytimg.com/vi/EBOXTw7BYSI/maxresdefault.jpg"
                         alt="Luxury rental vehicle">
                    <div class="vehicle-card-text">
                        <span>FROM LKR 25,000 / DAY</span>
                        <h3>Luxury Cars</h3>
                        <p>Premium style for special occasions.</p>
                        <a href="vehicles.php">View Vehicles →</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="benefits-section">
        <div class="container benefits-container">
            <div class="benefits-image animate">
                <img src="https://ramcars.pl/media/tz_portfolio_plus/article/cache/nissan-patrol-y62-upgrade-y63-nismo-1583-6_o.jpg"
                     alt="Road trip with a rental car">
            </div>

            <div class="benefits-text animate">
                <p class="eyebrow">WHY SWIFTDRIVE</p>
                <h2>Rent with Confidence</h2>
                <p class="benefit-intro">
                    SwiftDrive gives you a simple booking experience with
                    transparent rental information.
                </p>

                <div class="benefit">
                    <div class="benefit-number">01</div>
                    <div>
                        <h3>Online Vehicle Search</h3>
                        <p>Search vehicles by type, rate and availability dates.</p>
                    </div>
                </div>

                <div class="benefit">
                    <div class="benefit-number">02</div>
                    <div>
                        <h3>Well-Maintained Fleet</h3>
                        <p>Vehicle maintenance records help us provide safer rentals.</p>
                    </div>
                </div>

                <div class="benefit">
                    <div class="benefit-number">03</div>
                    <div>
                        <h3>Simple Booking Management</h3>
                        <p>Customers can view booking and payment status online.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container animate">
            <p class="eyebrow">READY TO DRIVE?</p>
            <h2>Book a Vehicle for Your Next Journey</h2>
            <p>Create an account and make your reservation online.</p>
            <a href="register.html" class="yellow-btn">Create an Account</a>
        </div>
    </section>

    <footer>
        <div class="container footer-grid">
            <div>
                <h2 class="footer-logo">Swift<span>Drive</span></h2>
                <p>Reliable car rental services for comfortable travel in Sri Lanka.</p>
            </div>

            <div>
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="vehicles.php">Vehicles</a>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact</a>
            </div>

            <div>
                <h3>Customer Area</h3>
                <a href="register.html">Register</a>
                <a href="login.html">Login</a>
                <a href="my_bookings.php">My Bookings</a>
            </div>

            <div>
                <h3>Contact</h3>
                <p>Negombo, Sri Lanka</p>
                <p>info@swiftdrive.lk</p>
                <p>+94 75 216 4088</p>
            </div>
        </div>

        <div class="footer-bottom">
             © 2026 SwiftDrive Rentals. All Rights Reserved. | Developed by Anushka Wanasinghe
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>