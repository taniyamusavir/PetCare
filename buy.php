<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PetCare</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    :root {
      --primary: #FF8C00;
      --primary-dark: #E67E00;
      --secondary: #4A4A4A;
      --light: #F8F8F8;
      --white: #FFFFFF;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    body {
      background-color: var(--light);
      color: var(--secondary);
      line-height: 1.6;
    }

    /* ===== NAVBAR ===== */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: orange;
      padding: 12px 30px;
      width: 100%;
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
    .nav-links li:hover .dropdown {
      display: block;
    }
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

    /* ===== HERO SECTION ===== */
    .hero-section {
      width: 100%;
     background: linear-gradient(rgba(255, 140, 0, 0.9), rgba(230, 126, 0, 0.9));
      padding: 80px 20px;
      text-align: center;
      color: white;
    }

    .hero-section h1 {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .hero-section p {
      font-size: 18px;
    }

    /* ===== TABS & FORMS ===== */
    .tabs-wrapper {
      width: 100%;
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .tabs {
      display: flex;
      gap: 10px;
    }

    .tab-link {
      padding: 10px 20px;
      border: none;
      background: #eee;
      cursor: pointer;
      border-radius: 5px;
      font-weight: bold;
    }

    .tab-link.active {
      background: orange;
      color: #fff;
    }

    .tab-content {
      display: none;
      margin-top: 30px;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 600px;
    }

    .tab-content.active {
      display: block;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .form-group label {
      font-weight: bold;
      margin-bottom: 5px;
      display: block;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 20px;
      background: orange;
      border: none;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    .btn:hover {
      background: #e68a00;
    }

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
            color: black;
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
  </style>
</head>
<body>

  <!-- Navbar -->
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
        <a href="log in.php">Login ▾</a>
        <div class="dropdown">
          <a href="registration.php">Registered</a>
        </div>
      </li>
    </ul>
  </nav>

  <!-- Hero Section -->
  <div class="hero-section">
    <h1>Welcome to PetCare</h1>
    <p>Book and manage your appointments with ease</p>
  </div>

  <!-- Tabs Section -->
  <div class="tabs-wrapper">
    <div class="tabs">
      <button class="tab-link active" onclick="openTab(event, 'book')">Book</button>
      <button class="tab-link" onclick="openTab(event, 'cancel')">Cancel</button>
    </div>

    <!-- Book Tab -->
    <div id="book" class="tab-content active">
      <h2>Book Appointment</h2>
      <form>
        <div class="form-grid">
          <div class="form-group">
            <label for="pet-name">Pet Name</label>
            <input type="text" id="pet-name">
          </div>
          <div class="form-group">
            <label for="pet-type">Pet Type</label>
            <select id="pet-type">
              <option>Dog</option>
              <option>Cat</option>
              <option>Bird</option>
            </select>
          </div>
        </div>
        <button type="submit" class="btn">Book Now</button>
      </form>
    </div>

    <!-- Cancel Tab -->
    <div id="cancel" class="tab-content">
      <h2>Cancel Appointment</h2>
      <form>
        <div class="form-group">
          <label for="appointment-id">Appointment ID</label>
          <input type="text" id="appointment-id">
        </div>
        <button type="submit" class="btn">Cancel</button>
      </form>
    </div>
  </div>

  <!-- Footer -->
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

  <script>
    function openTab(evt, tabId) {
      const contents = document.querySelectorAll(".tab-content");
      const links = document.querySelectorAll(".tab-link");

      contents.forEach(c => c.classList.remove("active"));
      links.forEach(l => l.classList.remove("active"));

      document.getElementById(tabId).classList.add("active");
      evt.currentTarget.classList.add("active");
    }
  </script>
</body>
</html>
