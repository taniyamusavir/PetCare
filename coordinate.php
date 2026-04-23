<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>List Adoptable Pets</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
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
    /* Hero Section */
    .hero {
      background: url('https://placedog.net/1000/400?id=7') center/cover no-repeat;
      color: #fff;
      text-align: center;
      padding: 60px 20px;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.5);
    }
    .hero h1 {
      position: relative;
      font-size: 36px;
      margin: 0;
      color: #ff6600;
      z-index: 1;
    }
    .hero p {
      position: relative;
      font-size: 18px;
      margin-top: 10px;
      z-index: 1;
    }

    /* Search + Filter */
    .filters {
      max-width: 1100px;
      margin: 20px auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      padding: 0 15px;
    }
    .filters input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 240px;
    }
    .filters button {
      background: #ff6600;
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }
    .filters button:hover {
      background: #e65c00;
    }

    /* Accordion Cards */
    .accordion {
      max-width: 1100px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 20px;
      padding: 20px;
    }
    .card {
      border: 1px solid #f1f1f1;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      background: #fff;
      transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-3px); }
    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      cursor: pointer;
      padding: 12px;
      background: #ff6600;
      color: #fff;
    }
    .card-header img {
      width: 60px;
      height: 60px;
      border-radius: 8px;
      object-fit: cover;
      margin-right: 10px;
    }
    .card-header h3 {
      flex: 1;
      font-size: 18px;
      margin: 0;
    }
    .icon { font-size: 22px; font-weight: bold; }
    .card-content {
      display: none;
      padding: 14px;
      background: #fafafa;
      font-size: 15px;
      line-height: 1.6;
    }
    .rating { color: gold; font-size: 16px; }
    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 16px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      font-weight: bold;
      background: #ff6600;
      color: #fff;
    }
    .btn:hover { background: #e65c00; }

    /* Stats Section */
    .stats {
      max-width: 1100px;
      margin: 40px auto;
      display: flex;
      height: 100px;
      justify-content: space-around;
      text-align: center;
      gap: 180px;
    }
    .stat {
      flex: 1;
      min-width: 200px;
      background: #ff6600;
      color: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .stat h2 { margin: 0; font-size: 30px; }
    .stat p { margin-top: 8px; }

    /* CTA Footer */
    .cta {
      text-align: center;
      padding: 40px 20px;
      background: #ff6600;
      color: #fff;
    }
    .cta h2 { margin: 0; margin-bottom: 15px; }
    .cta button {
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      background: #fff;
      color: #ff6600;
      font-weight: bold;
      cursor: pointer;
    }
    .cta button:hover { background: #f1f1f1; }

    /* Responsive */
    @media(max-width:768px) {
      .hero h1 { font-size: 26px; }
      .filters { flex-direction: column; align-items: center; }
    }
    .link-btn {
    display: inline-block;
    margin-top: 200px;
    background: #ff6600;      /* Orange background */
    color: #ffffff;           /* White text */
    text-decoration: none;
    padding: 8px 18px;        /* Normal button size */
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
  }
  .link-btn:hover {
    background: #ffffff;      /* White background on hover */
    color: #ff6600;           /* Orange text on hover */
    border: 2px solid #ff6600;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  /* Responsive Button */
  @media (max-width: 768px) {
    .link-btn {
      padding: 6px 14px;   /* Smaller padding on tablet/mobile */
      font-size: 13px;
    }
  }

  @media (max-width: 480px) {
    .link-btn {
      padding: 5px 12px;   /* Extra compact for small phones */
      font-size: 12px;
      border-radius: 4px;
    }
  }
  /* Footer */
        footer {
            background: var(--primary-dark);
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
        <a href="log in.php">Login ▾</a>
        <div class="dropdown">
          <a href="registration.php">Registered</a>
        </div>
      </li>
    </ul>
  </nav>

  <!-- Hero -->
  <div class="hero">
    <h1>Adopt a Loving Pet</h1>
    <p>Find your perfect furry friend today!</p>
  </div>

  <!-- Filters -->
  <div class="filters">
    <input type="text" id="search" placeholder="Search by name or species...">
    <button onclick="filterPets('all')">All</button>
    <button onclick="filterPets('dog')">Dogs</button>
    <button onclick="filterPets('cat')">Cats</button>
  </div>

  <!-- Pets Accordion -->
  <div class="accordion" id="pet-list">
    <!-- Example Pet Card -->
    <div class="card" data-type="dog">
      <div class="card-header" onclick="toggleCard(this)">
        <img src="https://placedog.net/200/200?id=1" alt="Dog">
        <h3>Buddy</h3>
        <span class="icon">+</span>
      </div>
      <div class="card-content">
        <p><strong>Species:</strong> Dog (Golden Retriever)</p>
        <p><strong>Age:</strong> 3 years | <strong>Vaccination:</strong> Complete</p>
        <p class="rating">⭐⭐⭐⭐☆</p>
        <p>Buddy is a friendly Golden Retriever who loves playing fetch and long walks.</p>
        <p><strong>Adopter Name:</strong> Ali Khan</p>
        <p><strong>City:</strong> Karachi</p>
        <p><strong>Date:</strong> 5 Sept 2025</p>
        <p><strong>Adopting Price:</strong> PKR 40,000</p>
       
      </div>
    </div>

    <div class="card" data-type="cat">
      <div class="card-header" onclick="toggleCard(this)">
        <img src="home hero image4.jpg" alt="Cat">
        <h3>Luna</h3>
        <span class="icon">+</span>
      </div>
      <div class="card-content">
        <p><strong>Species:</strong> Bird (Australian)</p>
        <p><strong>Age:</strong> 2 years | <strong>Vaccination:</strong> Complete</p>
        <p class="rating">⭐⭐⭐⭐⭐</p>
        <p>Luna is a calm Persian cat who enjoys cuddles and quiet environments.</p>
        <p><strong>Adopter Name:</strong> Sara Ahmed</p>
        <p><strong>City:</strong> Lahore</p>
        <p><strong>Date:</strong> 7 Sept 2025</p>
        <p><strong>Adopting Price:</strong> PKR 25,000</p>
       
      </div>
    </div>

    <div class="card" data-type="dog">
      <div class="card-header" onclick="toggleCard(this)">
        <img src="https://placedog.net/200/200?id=3" alt="Dog">
        <h3>Max</h3>
        <span class="icon">+</span>
      </div>
      <div class="card-content">
        <p><strong>Species:</strong> Dog (Beagle)</p>
        <p><strong>Age:</strong> 4 years | <strong>Vaccination:</strong> Complete</p>
        <p class="rating">⭐⭐⭐⭐⭐</p>
        <p>Max is an energetic Beagle who loves adventures and exploring new places.</p>
        <p><strong>Adopter Name:</strong> Ahmed Raza</p>
        <p><strong>City:</strong> Islamabad</p>
        <p><strong>Date:</strong> 10 Sept 2025</p>
        <p><strong>Adopting Price:</strong> PKR 35,000</p>
       
      </div>
  </div>

  <!-- Stats Section -->
  <div class="stats">
    <div class="stat">
      <h2>120+</h2>
      <p>Pets Adopted</p>
    </div>
    <div class="stat">
      <h2>35</h2>
      <p>Available Now</p>
    </div>
    <div class="stat">
      <h2>15</h2>
      <p>Animal Shelters</p>
    </div>
  </div>
 
<a href="adopt.php" class="link-btn">Adopt Now</a>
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
    function toggleCard(header) {
      const content = header.nextElementSibling;
      const icon = header.querySelector(".icon");
      if (content.style.display === "block") {
        content.style.display = "none";
        icon.textContent = "+";
      } else {
        content.style.display = "block";
        icon.textContent = "−";
      }
    }

    // Filter pets
    function filterPets(type) {
      const cards = document.querySelectorAll(".card");
      cards.forEach(card => {
        if (type === "all" || card.dataset.type === type) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    }

    // Search
    document.getElementById("search").addEventListener("input", function() {
      const term = this.value.toLowerCase();
      const cards = document.querySelectorAll(".card");
      cards.forEach(card => {
        const name = card.querySelector("h3").textContent.toLowerCase();
        const species = card.querySelector(".card-content").textContent.toLowerCase();
        if (name.includes(term) || species.includes(term)) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    });
  </script>
</body>
</html>

