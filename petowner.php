<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Owners</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
    :root {
        --primary: orange;
        --primary-dark: #CC6600;
        --primary-light: #FFA500;
        --light: #fff7f0;
        --gray: #555;
        --card-shadow: 0 4px 10px rgba(0,0,0,0.1);
        --transition: 0.3s ease;
    }

    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #fff;
        color: #333;
    }

    /* Navbar */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--primary);
        padding: 12px 30px;
    }
    .navbar .logo {
        font-size: 22px;
        font-weight: bold;
        color: white;
    }
    .nav-links {
        list-style: none;
        display: flex;
        gap: 25px;
    }
    .nav-links li { position: relative; }
    .nav-links a {
        text-decoration: none;
        color: white;
        font-size: 16px;
        padding: 8px 12px;
        transition: background 0.3s;
    }
    .nav-links a:hover {
        background: white;
        color: orange;
        border-radius: 5px;
    }
    .dropdown {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        min-width: 220px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 5px;
        z-index: 10;
    }
    .dropdown a {
        display: block;
        padding: 10px 15px;
        color: orange;
        text-decoration: none;
    }
    .dropdown a:hover {
        background: orange;
        color: white;
    }
    .nav-links li:hover .dropdown { display: block; }

    @media (max-width: 768px) {
        .navbar { flex-direction: column; align-items: flex-start; }
        .nav-links {
            flex-direction: column;
            width: 100%;
            gap: 10px;
            margin-top: 10px;
        }
        .dropdown { position: relative; width: 100%; }
    }

    /* Page Title */
    .page-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        margin: 2rem 0;
        color: var(--primary-dark);
    }

    /* Grid for owners and pets */
    .owners-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto 3rem auto;
        padding: 0 1rem;
    }

    .owner-card {
        background: var(--light);
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        border: 1px solid var(--primary-light);
        transition: var(--transition);
    }

    .owner-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(255,127,0,0.25);
    }

    .owner-images {
        display: flex;
        justify-content: center;
        gap: 1rem;
        padding: 1rem;
    }

    .owner-images img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--primary-light);
    }

    .owner-name {
        text-align: center;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
        color: var(--primary-dark);
    }

    .pet-name {
        text-align: center;
        color: var(--gray);
        font-size: 0.95rem;
        margin-bottom: 1rem;
        font-style: italic;
    }

    .btn-view {
        display: block;
        width: 80%;
        margin: 0 auto 1rem auto;
        text-align: center;
        padding: 0.5rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
    }

    .btn-view:hover { background: var(--primary-dark); }

    /* Footer */
    footer {
        background: #CC6600;
        color: white;
        padding: 2rem 0;
        margin-top: 3rem;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .footer-section h3 { margin-bottom: 1rem; font-size: 1.25rem; }
    .footer-section p { margin-bottom: 1rem; }
    .footer-section ul { list-style: none; padding: 0; }
    .footer-section li { margin-bottom: 0.5rem; }
    .footer-section a {
        color: white;
        text-decoration: none;
        transition: var(--transition);
    }
    .footer-section a:hover { color: black; }
    .social-links { display: flex; gap: 1rem; margin-top: 1rem; }
    .social-links a {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }
    .social-links a:hover {
        background: var(--primary);
        transform: translateY(-3px);
    }
    .copyright {
        text-align: center;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    @media (max-width: 768px) {
        .owners-grid { grid-template-columns: 1fr; }
    }
</style>
<body>
    <!-- Navbar -->
    <nav class="navbar"> 
        <div class="logo">🐾 PetCare</div>
        <ul class="nav-links">
            <li>
                <a href="petowners.php">Pet Owners ▾</a>
                <div class="dropdown">
                    <a href="profil.php">Manage Past Profiles</a>
                    <a href="track.php">Track Health Records</a>
                    <a href="products.php">View Purchase Products</a>
                    <a href="book.php">Book or Cancelled Appointments</a>
                    <a href="care tips.php">Across Care Tips</a>
                </div>
            </li>
            <li>
                <a href="veterinarians.php">Veterinarians ▾</a>
                <div class="dropdown">
                    <a href="registration.php">Registration Page</a>
                    <a href="log treatments page.php">Log Treatments Page</a>
                    <a href="manageoppointments.php">Manage Appointments Page</a>
                    <a href="view medical history page.php">View Medical History Page</a>
                </div>
            </li>
            <li>
                <a href="animalshelter.php">Animal Shelters ▾</a>
                <div class="dropdown">
                    <a href="adoptablepets.php">List Adoptable Pets Page</a>
                    <a href="updatecare.php">Update Care Status Page</a>
                    <a href="coordinate.php">Coordinate with Adopters Page</a>
                </div>
            </li>
            <li>
                <a href="log in.php">Login ▾</a>
                <div class="dropdown">
                    <a href="registration.php">Registered</a>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Page Title -->
    <h1 class="page-title">Pet Owners & Their Pets</h1>

    <!-- Owners Grid -->
    <div class="owners-grid">
        <div class="owner-card">
            <div class="owner-images">
                <img src="owner1.webp" alt="Owner 1">
                <img src="download (1).jpg" alt="Pet 1">
            </div>
            <div class="owner-name">Alice Johnson</div>
            <div class="pet-name">Buddy (Dog)</div>
            <a href="pet.php" class="btn-view">Adopt Now</a>
        </div>

        <div class="owner-card">
            <div class="owner-images">
                <img src="owner2.jpg" alt="Owner 2">
                <img src="cat.webp" alt="Pet 2">
            </div>
            <div class="owner-name">Michael Smith</div>
            <div class="pet-name">Mittens (Cat)</div>
            <a href="pet.php" class="btn-view">Adopt Now</a>
        </div>

        <div class="owner-card">
            <div class="owner-images">
                <img src="owner3.jpeg" alt="Owner 3">
                <img src="rio.avif" alt="Pet 3">
            </div>
            <div class="owner-name">Sarah Lee</div>
            <div class="pet-name">Rio</div>
            <a href="pet.php" class="btn-view">Adopt Now</a>
        </div>
    </div>
<!-- Adoptable Pets Section -->
<h2 class="page-title">Adoptable Pets</h2>

<div class="owners-grid">
    <div class="owner-card">
        <div class="owner-images">
            <img src="rio.avif" alt="Pet 4">
        </div>
        <div class="owner-name">Charlie</div>
        <div class="pet-name">Maccao, 2 Years</div>
        <a href="adopt.php" class="btn-view">Adopt Now</a>
    </div>

    <div class="owner-card">
        <div class="owner-images">
            <img src="home hero image3.avif" alt="Pet 5">
        </div>
        <div class="owner-name">Luna</div>
        <div class="pet-name">Mouse, 1 Year</div>
        <a href="adopt.php" class="btn-view">Adopt Now</a>
    </div>

    <div class="owner-card">
        <div class="owner-images">
            <img src="rabbit.jpg" alt="Pet 6">
        </div>
        <div class="owner-name">Max</div>
        <div class="pet-name">Rabbit, 6 Months</div>
        <a href="adopt.php" class="btn-view">Adopt Now</a>
    </div>
</div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About PetAdopt</h3>
                <p>We are a non-profit organization dedicated to finding loving homes for abandoned and rescued animals.</p>
                <p>Since 2010, we've helped over 5,000 pets find their forever families.</p>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Pet Lane, Animal City</p>
                <p><i class="fas fa-phone"></i> (555) 123-4567</p>
                <p><i class="fas fa-envelope"></i> info@petadopt.org</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="adopt.php">Adoptable Pets</a></li>
                    <li><a href="adopt.php">Adoption Process</a></li>
                    <li><a href="adopt.php">Volunteer Opportunities</a></li>
                    <li><a href="adopt.php">Donate</a></li>
                    <li><a href="coordinate.php">Events</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <p>Stay updated with our latest rescue stories and adoption events.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2023 PetAdopt. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
