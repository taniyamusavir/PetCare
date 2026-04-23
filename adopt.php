<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <title>Adopt a Pet</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #fffaf5;
      color: #333;
    }

     /* Navbar container */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: orange;
      padding: 12px 30px;
    }

    /* Logo */
    .navbar .logo {
      font-size: 22px;
      font-weight: bold;
      color: white;
    }

    /* Nav links */
    .nav-links {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    .nav-links li {
      position: relative;
    }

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

    /* Dropdown menu */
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

    /* Show dropdown on hover */
    .nav-links li:hover .dropdown {
      display: block;
    }

    /* Responsive: stack items on small screens */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        align-items: flex-start;
      }
      .nav-links {
        flex-direction: column;
        width: 100%;
        gap: 10px;
        margin-top: 10px;
      }
      .dropdown {
        position: relative;
        width: 100%;
      }
    }
    /* Hero Section */
    .hero {
      background: url('home hero image2.avif') no-repeat center/cover;
      height: 50vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #e65c00;
      padding: 20px;
    }
    .hero h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }
    .hero img{
        border-radius: 50%;
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 5px solid #ff6600;
        margin-bottom: 15px;
    }

    /* Content */
    .content {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
      text-align: center;
    }
    .content h2 {
      color: #ff6600;
      margin-bottom: 15px;
    }
    .content p {
      font-size: 18px;
      line-height: 1.6;
    }

    /* Pet Cards */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 40px;
    }
    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }
    .card-body {
      padding: 15px;
      text-align: left;
    }
    .card-body h3 {
      margin: 0 0 10px;
      color: #ff6600;
    }
    .card-body p {
      margin: 6px 0;
      font-size: 15px;
    }

    /* CTA Button */
    .btn-container {
      text-align: center;
      margin: 50px 0 20px;
    }
    .link-btn {
      display: inline-block;
      background: #ff6600;
      color: white;
      text-decoration: none;
      padding: 14px 28px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      transition: 0.3s;
    }
    .link-btn:hover {
      background: #e65c00;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Responsive */
    @media (max-width: 600px) {
      .hero h1 { font-size: 1.8rem; }
      .content p { font-size: 16px; }
    }
    /* Footer */
        footer {
            background: #e65c00;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            font-size: 1.25rem;
        }

        .footer-section p {
            margin-bottom: 1rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section li {
            margin-bottom: 0.5rem;
        }

        .footer-section a {
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: var(--primary-light);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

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

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .pet-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .hero-content {
                padding: 1.5rem;
            }
            
            .filter-options {
                grid-template-columns: 1fr;
            }
            
            .pets-grid {
                grid-template-columns: 1fr;
            }
        }
  </style>
</head>
<body>

   <nav class="navbar"> 
    <div class="logo">🐾 PetCare</div>
    <ul class="nav-links">
      <li>
        <a href="petowner.php">Pet Owners ▾</a>
        <div class="dropdown">
          <a href="profiles.php">Manage Past Profiles</a>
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
        <a href="login.php">Login ▾</a>
        <div class="dropdown">
          <a href="registration.php">Registered</a>
        </div>
      </li>
    </ul>
  </nav>


  <!-- Hero -->
  <div class="hero">
    <div>
      <h1>Find Your New Best Friend 🐾</h1>
      <p>Give love. Get love. Adopt today.</p>
    </div>
  </div>

  <!-- Content -->
  <div class="content">
    <h2>Why Adopt?</h2>
    <p>Adopting a pet not only saves a life but also brings joy and companionship to your home. 
       We have dogs and cats of all breeds, sizes, and ages ready for their forever homes.</p>

    <!-- Pet Cards -->
    <div class="grid">
      <div class="card">
        <img src="home hero image3.avif" alt="Dog">
        <div class="card-body">
          <h3>Bella</h3>
          <p><b>Species:</b> Dog (Labrador)</p>
          <p><b>City:</b> Boston</p>
          <p><b>Date:</b> Aug 15, 2025</p>
          <p><b>Adoption Fee:</b> $150</p>
        </div>
      </div>

      <div class="card">
        <img src="cat.webp" alt="Cat">
        <div class="card-body">
          <h3>Luna</h3>
          <p><b>Species:</b> Cat (Persian)</p>
          <p><b>City:</b> New York</p>
          <p><b>Date:</b> Aug 20, 2025</p>
          <p><b>Adoption Fee:</b> $100</p>
        </div>
      </div>

      <div class="card">
        <img src="download (1).jpg" alt="Dog">
        <div class="card-body">
          <h3>Max</h3>
          <p><b>Species:</b> Dog (German Shepherd)</p>
          <p><b>City:</b> Chicago</p>
          <p><b>Date:</b> Aug 28, 2025</p>
          <p><b>Adoption Fee:</b> $180</p>
        </div>
    </div>
    </div>


    <!-- CTA -->
    <div class="btn-container">
      <a href="registration.php" class="link-btn">Start Adoption Process</a>
    </div>
  </div>
 <footer>
        <div class="container">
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
        </div>
    </footer>

</body>
</html>
