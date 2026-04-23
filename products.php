<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pet Care Products</title>
  <!-- Font Awesome for social icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
      box-sizing: border-box;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #fffaf3;
    }

    /* ==== NAVBAR ==== */
    .navbar {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: orange;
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
    }

    .nav-links li {
      position: relative;
      margin-left: 20px;
    }

    .nav-links a {
      text-decoration: none;
      color: white;
      font-weight: bold;
      padding: 8px;
      transition: 0.3s;
    }

    .nav-links a:hover {
      background: white;
      color: orange;
      border-radius: 5px;
    }

    /* Dropdown */
    .dropdown {
      display: none;
      position: absolute;
      background: white;
      top: 40px;
      left: 0;
      border: 1px solid #ddd;
      border-radius: 5px;
      min-width: 200px;
    }

    .dropdown a {
      color: orange;
      padding: 10px;
      display: block;
    }

    .dropdown a:hover {
      background: orange;
      color: white;
    }

    .nav-links li:hover .dropdown {
      display: block;
    }

    /* ===== PRODUCTS ===== */
    h1 {
      text-align: center;
      color: #ff7b00;
      margin: 30px 0;
    }

    .product-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto 40px auto;
      padding: 0 20px;
    }

    .card {
      background-color: white;
      border: 2px solid #ff7b00;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: scale(1.02);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-body {
      padding: 15px;
      text-align: center;
    }

    .card-title {
      font-size: 1.2rem;
      margin-bottom: 10px;
      color: #333;
    }

    .card-price {
      color: #ff7b00;
      font-size: 1.1rem;
      margin-bottom: 15px;
    }

    .buy-btn {
      padding: 10px 20px;
      background-color: #ff7b00;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .buy-btn a {
      text-decoration: none;
      color: white;
    }

    .buy-btn:hover {
      background-color: #e06f00;
    }

    /* ===== FOOTER ===== */
    footer {
      width: 100%;
      background: orange;
      color: white;
      margin-top: 40px;
      font-family: Arial, sans-serif;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      max-width: 1200px;
      margin: 0 auto;
      padding: 40px 20px;
      gap: 30px;
    }

    .footer-section {
      flex: 1 1 220px;
      min-width: 220px;
    }

    .footer-section h3 {
      margin-bottom: 12px;
      border-bottom: 2px solid white;
      display: inline-block;
      padding-bottom: 5px;
      font-size: 18px;
    }

    .footer-section p {
      margin: 8px 0;
      line-height: 1.6;
    }

    .footer-section ul {
      list-style: none;
      padding: 0;
    }

    .footer-section ul li {
      margin: 6px 0;
    }

    .footer-section ul li a {
      color: white;
      text-decoration: none;
      transition: 0.3s;
    }

    .footer-section ul li a:hover {
      text-decoration: underline;
    }

    .social-links {
      margin-top: 10px;
    }

    .social-links a {
      color: white;
      margin-right: 12px;
      font-size: 20px;
      transition: 0.3s;
    }

    .social-links a:hover {
      color: orange;
      background: white;
      border-radius: 50%;
      padding: 5px;
    }

    .footer-bottom {
      text-align: center;
      border-top: 1px solid rgba(255,255,255,0.5);
      padding: 15px 20px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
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
          <a href="caretips.php">Across Care Tips</a>
        </div>
      </li>
      <li>
        <a href="veterinarians.php">Veterinarians ▾</a>
        <div class="dropdown">
          <a href="registration.php">Registration Page</a>
          <a href="logtreatments.php">Log Treatments</a>
          <a href="manageappointments.php">Manage Appointments</a>
          <a href="view medical history page.php">View Medical History</a>
        </div>
      </li>
      <li>
        <a href="animalshelter.php">Animal Shelters ▾</a>
        <div class="dropdown">
          <a href="adoptablepets.php">List Adoptable Pets</a>
          <a href="updatecare.php">Update Care Status</a>
          <a href="coordinate.php">Coordinate with Adopters</a>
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

  <!-- PAGE TITLE -->
  <h1>Pet Care Products</h1>

  <!-- PRODUCTS GRID -->
  <div class="product-container">
    <!-- Product 1 -->
    <div class="card">
      <img src="download.jpg" alt="Dog Shampoo">
      <div class="card-body">
        <div class="card-title">Dog Shampoo</div>
        <div class="card-price">$12.99</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>

    <!-- Product 2 -->
    <div class="card">
      <img src="download (1).jpg" alt="Cat Food">
      <div class="card-body">
        <div class="card-title">Cat Food (1kg)</div>
        <div class="card-price">$9.49</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>

    <!-- Product 3 -->
    <div class="card">
      <img src="download (2).jpg" alt="Pet Bed">
      <div class="card-body">
        <div class="card-title">Comfy Pet Bed</div>
        <div class="card-price">$24.99</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>

    <!-- Product 4 -->
    <div class="card">
      <img src="images.jpg" alt="Bird Feeder">
      <div class="card-body">
        <div class="card-title">Bird Feeder</div>
        <div class="card-price">$15.00</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>

    <!-- Product 5 -->
    <div class="card">
      <img src="fish trank.jpg" alt="Fish Tank Cleaner">
      <div class="card-body">
        <div class="card-title">Fish Tank Cleaner</div>
        <div class="card-price">$7.99</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>

    <!-- Product 6 -->
    <div class="card">
      <img src="download (3).jpg" alt="Pet Carrier Bag">
      <div class="card-body">
        <div class="card-title">Pet Carrier Bag</div>
        <div class="card-price">$29.99</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>

    <!-- Product 7 -->
    <div class="card">
      <img src="download (4).jpg" alt="Dog Leash">
      <div class="card-body">
        <div class="card-title">Durable Dog Leash</div>
        <div class="card-price">$10.99</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>

    <!-- Product 8 -->
    <div class="card">
      <img src="download (5).jpg" alt="Cat Scratching Post">
      <div class="card-body">
        <div class="card-title">Cat Scratching Post</div>
        <div class="card-price">$18.50</div>
        <button class="buy-btn"><a href="buy.php">Buy Now</a></button>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="footer-container">
      <!-- About -->
      <div class="footer-section">
        <h3>About PetCare</h3>
        <p>We are dedicated to providing the best care products and tips for your beloved pets.</p>
        <p>Since 2010, we've helped thousands of pet owners ensure healthier, happier lives for their animals.</p>
      </div>

      <!-- Contact -->
      <div class="footer-section">
        <h3>Contact Us</h3>
        <p>📍 123 Pet Lane, Animal City</p>
        <p>📞 (555) 123-4567</p>
        <p>✉️ info@petcare.com</p>
      </div>

      <!-- Quick Links -->
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="adoptablepets.php">Adoptable Pets</a></li>
          <li><a href="adopt.php">Adoption Process</a></li>
          <li><a href="volunteer.php">Volunteer Opportunities</a></li>
          <li><a href="donate.php">Donate</a></li>
          <li><a href="events.php">Events</a></li>
        </ul>
      </div>

      <!-- Social -->
      <div class="footer-section">
        <h3>Follow Us</h3>
        <p>Stay updated with our latest products, tips, and adoption events.</p>
        <div class="social-links">
          <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
          <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
          <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 PetCare. All rights reserved.</p>
    </div>
  </footer>

  <!-- JS for Buy Button -->
  <script>
    const buyButtons = document.querySelectorAll('.buy-btn');

    buyButtons.forEach(button => {
      button.addEventListener('click', () => {
        const card = button.closest('.card');
        const productName = card.querySelector('.card-title').innerText.trim();
        const productPrice = card.querySelector('.card-price').innerText.trim().replace('$','');
        
        const productParam = encodeURIComponent(productName);
        const priceParam = encodeURIComponent(productPrice);
        
        window.location.href = `buy.html?product=${productParam}&price=${priceParam}`;
      });
    });
  </script>
</body>
</html>
