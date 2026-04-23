<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pet Care Tips</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* ==== GLOBAL RESET ==== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: Arial, sans-serif;
      background: #fff;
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
    /* ==== CARE TIPS SECTION ==== */
    .container {
      width: 90%;
      max-width: 1200px;
      margin: 2rem auto;
    }
    h1 {
      text-align: center;
      margin-bottom: 2rem;
      color: #ff7f32;
    }
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
    }
    .card {
      background: #fdf5ef;
      border: 2px solid #ff7f32;
      border-radius: 10px;
      padding: 1rem;
      position: relative;
      transition: box-shadow 0.3s;
    }
    .card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: bold;
      font-size: 1.1rem;
      color: #333;
      cursor: pointer;
    }
    .toggle-btn {
      background: #ff7f32;
      color: white;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      font-size: 18px;
      cursor: pointer;
      line-height: 1;
      text-align: center;
    }
    .toggle-btn:hover { background: #e36e20; }
    .card-content {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s ease;
  font-size: 0.95rem;
  color: #444;
  padding-top: 0; /* initially no top padding */
}

.card-content.open {
  max-height: 300px;
  padding-top: 1rem; /* space only when open */
}

    /* Footer */
    footer {
        background: #CC6600;
        color: white;
        padding: 2rem 0;
        margin-top: 7.5rem;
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
</head>
<body>
<nav class="navbar"> 
    <div class="logo">🐾 PetCare</div>
    <ul class="nav-links">
      <li>
        <a href="petowner.php">Pet Owners ▾</a>
        <div class="dropdown">
          <a href="profiles.php">Manage Past Profiles</a>
          <a href="updatecare.php">Track Health Records</a>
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
  <!-- CARE TIPS SECTION -->
  <div class="container">
    <h1>Pet Care Tips</h1>
    <div class="card-grid">
      
      <!-- 1 -->
      <div class="card">
        <div class="card-header">
          <span>🐶 Grooming Tips</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Regular grooming keeps your pet’s coat healthy. Brush daily to avoid tangles, and bathe once a month using mild shampoo.
        </div>
      </div>

      <!-- 2 -->
      <div class="card">
        <div class="card-header">
          <span>🍲 Nutrition Advice</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Provide a balanced diet rich in proteins and vitamins. Always keep fresh water available for your pets.
        </div>
      </div>

      <!-- 3 -->
      <div class="card">
        <div class="card-header">
          <span>🏃 Exercise & Activity</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Pets need daily walks and playtime to stay healthy. Regular activity also reduces stress and boredom.
        </div>
      </div>

      <!-- 4 -->
      <div class="card">
        <div class="card-header">
          <span>💉 Health & Vaccination</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Schedule regular vet check-ups and vaccinations. Early detection of health issues ensures longer, happier lives.
        </div>
      </div>

      <!-- 5 -->
      <div class="card">
        <div class="card-header">
          <span>🦷 Dental Care</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Brush your pet’s teeth regularly with pet-safe toothpaste. Dental check-ups help prevent gum disease and bad breath.
        </div>
      </div>

      <!-- 6 -->
      <div class="card">
        <div class="card-header">
          <span>🛏️ Comfort & Rest</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Ensure your pet has a cozy bed in a quiet place. Adequate sleep supports growth, healing, and emotional well-being.
        </div>
      </div>

      <!-- 7 -->
      <div class="card">
        <div class="card-header">
          <span>✈️ Travel Safety</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Use pet carriers or seatbelts when traveling. Keep water handy and take breaks for exercise during long trips.
        </div>
      </div>

      <!-- 8 -->
      <div class="card">
        <div class="card-header">
          <span>❤️ Bonding & Training</span>
          <button class="toggle-btn">+</button>
        </div>
        <div class="card-content">
          Spend quality time with your pet daily. Positive reinforcement training builds trust and strengthens your bond.
        </div>
      </div>

    </div>
  </div>

  <!-- JS for toggle -->
  <script>
    const buttons = document.querySelectorAll(".toggle-btn");
    buttons.forEach(btn => {
      btn.addEventListener("click", () => {
        const content = btn.parentElement.nextElementSibling;
        content.classList.toggle("open");
        btn.textContent = content.classList.contains("open") ? "-" : "+";
      });
    });
  </script>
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
            <div class="social-links">
                <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
    <div class="copyright">
        &copy; 2023 PetAdopt. All rights reserved.
    </div>
</footer>
</body>
</html>
