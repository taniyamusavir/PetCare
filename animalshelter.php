<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <title>Animal Shelter - PetCare</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
    .container {
      width: 90%;
      max-width: 1200px;
      margin: 30px auto;
    }

    /* Highlights Section */
    .highlights {
      display: flex;
      justify-content: space-around;
      text-align: center;
      margin: 40px 0;
      flex-wrap: wrap;
    }

    .highlight-box {
      flex: 1 1 200px;
      margin: 15px;
      padding: 20px;
      background: #fff3e0;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .highlight-box h2 {
      color: orange;
      font-size: 32px;
      margin: 0;
    }

    .highlight-box p {
      margin-top: 8px;
      font-size: 16px;
    }

    /* How We Work */
    .steps {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin: 50px 0;
    }

    .step {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease;
    }

    .step:hover {
      transform: translateY(-5px);
    }

    .step h3 {
      color: orange;
      margin-bottom: 10px;
    }

    /* Animal Grid */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
    }

    .card-content h3 {
      margin: 0 0 10px;
      color: orange;
    }

    .review {
      background: #f9f9f9;
      border-left: 4px solid orange;
      padding: 10px;
      margin-top: 10px;
      font-style: italic;
      font-size: 14px;
    }
/* Adopters Reviews */
    .reviews {
      margin: 60px 0;
    }

    .reviews h2 {
      text-align: center;
      color: orange;
      margin-bottom: 30px;
    }

    .review-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    .review-box {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      font-style: italic;
    }

    .review-box strong {
      display: block;
      margin-top: 10px;
      color: orange;
    }

    /* Services Section */
    .services {
      margin: 60px 0;
      background: #fff3e0;
      padding: 40px;
      border-radius: 10px;
    }

    .services h2 {
      text-align: center;
      color: orange;
      margin-bottom: 20px;
    }

    .services ul {
      list-style: none;
      padding: 0;
      max-width: 800px;
      margin: auto;
    }

    .services ul li {
      background: #fff;
      padding: 15px;
      margin: 10px 0;
      border-left: 4px solid orange;
      border-radius: 5px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    @media (max-width: 768px) {
      .highlight-box h2 {
        font-size: 26px;
      }
      .card img {
        height: 180px;
      }
    }
    /* Info Section */
    .info-section {
      margin: 50px auto;
      background: #fff3e0;
      padding: 30px;
      border-radius: 10px;
    }

    .info-section h2 {
      color: orange;
      margin-bottom: 15px;
    }

    .info-section p {
      line-height: 1.6;
    }

    /* Upcoming Pets */
    .upcoming {
      margin: 60px 0;
    }

    .upcoming h2 {
      text-align: center;
      color: orange;
      margin-bottom: 30px;
    }

    .upcoming-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .upcoming-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      padding: 15px;
      transition: transform 0.3s ease;
    }

    .upcoming-card:hover {
      transform: translateY(-5px);
    }

    .upcoming-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .upcoming-card h3 {
      margin: 0;
      color: orange;
    }

    @media (max-width: 768px) {
      .highlight-box h2 {
        font-size: 26px;
      }
      .card img {
        height: 180px;
      }
    }
    /* Footer */
  php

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
  <!-- Upcoming Adoptable Pets -->
    <div class="upcoming">
      <h2>Upcoming Adoptable Pets</h2>
      <div class="upcoming-grid">
        <div class="upcoming-card">
          <img src="injured puppy.jpg" alt="Upcoming Dog">
          <h3>Bella (Puppy)</h3>
          <p>Rescued recently and under medical care. Available soon.</p>
        </div>
        <div class="upcoming-card">
          <img src="home hero image3.avif" alt="Upcoming Cat">
          <h3>Milo </h3>
          <p>Young and playful, waiting for vaccination. Coming soon.</p>
        </div>
        <div class="upcoming-card">
          <img src="rio.avif" alt="Upcoming Parrot">
          <h3>Rio (Parrot)</h3>
          <p>Colorful parrot rescued from cage. Available for adoption soon.</p>
        </div>
      </div>
    </div>


  <div class="container">

    <!-- Highlights Section -->
    <div class="highlights">
      <div class="highlight-box">
        <h2>150+</h2>
        <p>Animals Rescued</p>
      </div>
      <div class="highlight-box">
        <h2>120+</h2>
        <p>Animals Adopted</p>
      </div>
      <div class="highlight-box">
        <h2>30+</h2>
        <p>Active Volunteers</p>
      </div>
    </div>

    <!-- How We Work -->
    <div class="steps">
      <div class="step">
        <h3>Rescue</h3>
        <p>We rescue stray and injured animals from streets and unsafe places.</p>
      </div>
      <div class="step">
        <h3>Care</h3>
        <p>Every animal receives food, shelter, and medical treatment until recovery.</p>
      </div>
      <div class="step">
        <h3>Adopt</h3>
        <p>We find them permanent homes with families who truly care.</p>
      </div>
    </div>

    <!-- Animal Cards -->
    <div class="grid">
      <div class="card">
        <img src="injures dog.jpg" alt="Dog">
        <div class="card-content">
          <h3>Max (Dog)</h3>
          <p>Rescued from the streets and adopted by Ali.</p>
          <div class="review">"Max is very loving and healthy. Our family is so happy with him." – Ali</div>
        </div>
      </div>

      <div class="card">
        <img src="download (1).jpg" alt="Cat">
        <div class="card-content">
          <h3>Luna </h3>
          <p>Found injured, cared in shelter, adopted by Sara.</p>
          <div class="review">"Luna has recovered completely. She is playful and adorable." – Sara</div>
        </div>
      </div>

      <div class="card">
        <img src="rabbit.jpg" alt="Rabbit">
        <div class="card-content">
          <h3>Snowy (Rabbit)</h3>
          <p>Abandoned, sheltered and later adopted by Ahmed.</p>
          <div class="review">"Snowy is calm and brings joy to our kids. Thanks to the shelter team." – Ahmed</div>
        </div>
      </div>
    </div>
<!-- Adopters' Reviews -->
    <div class="reviews">
      <h2>What Our Adopters Say</h2>
      <div class="review-grid">
        <div class="review-box">
          "The shelter team was very supportive during the adoption process. We are grateful for bringing Max into our lives."
          <strong>- Ali</strong>
        </div>
        <div class="review-box">
          "Adopting Luna was the best decision. The shelter made sure she was healthy and ready for a new home."
          <strong>- Sara</strong>
        </div>
        <div class="review-box">
          "We are impressed by the care given to Snowy. The adoption was smooth and transparent."
          <strong>- Ahmed</strong>
        </div>
      </div>
    </div>

    <!-- Shelter Services -->
    <div class="services">
      <h2>Our Shelter Services</h2>
      <ul>
        <li>Rescue of stray, abandoned, and injured animals.</li>
        <li>Veterinary care including vaccinations and treatments.</li>
        <li>Safe shelter, food, and clean environment for animals.</li>
        <li>Adoption support and guidance for new pet parents.</li>
        <li>Awareness programs for responsible pet ownership.</li>
      </ul>
    </div>

    <!-- Info Section -->
    <div class="info-section">
      <h2>What is an Animal Shelter?</h2>
      <p>
        An animal shelter is a safe place where abandoned, stray, or injured animals are given food, medical care, and protection. 
        They stay here until they find a permanent loving home. Our shelter has rescued and successfully provided new homes to many animals.
      </p>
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
