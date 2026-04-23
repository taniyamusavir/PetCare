<?php
include("connection.php");
$id = $_GET['id'];
$sql = "SELECT * FROM booking WHERE booking_id = $id";
$esult = mysqli_query($conn,$sql);
$data = mysqli_fatech_assoc($result);

if(isset($_POST['update'])){
    $booking_pet_name = $_POST['booking_pet_name'];
    $booking_pet_type = $_POST['booking_pet_type'];
    $booking_service = $_POST['booking_service'];
    $booking_vet = $_POST['booking_vet'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $booking_notes = $_POST['booking_notes'];
    $query = "UPDATE booking SET booking_pet_name = '$booking_pet_name', booking_pet_type = '$booking_pet_type', booking_service = '$booking_service', booking_vet = '$booking_vet', booking_date = '$booking_date', booking_time = '$booking_time', booking_notes = '$booking_notes' WHERE booking_id = '$id' ";
    $results = mysqli_query($conn,$query);
    if($results){
        header("location:displaybook.php");
    }
    else {
       echo "record not update" . mysqli_error($conn);
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawCare - Book & Manage Appointments</title>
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

    /* Navbar */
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

    /* Hero */
    .hero {
      background: linear-gradient(rgba(255, 140, 0, 0.9), rgba(230, 126, 0, 0.9));
      color: var(--white);
      padding: 80px 20px;
      text-align: center;
    }
    .hero h1 {
      font-size: 2.8rem;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
    }

    /* Tabs */
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      margin-top: 50px;
    }
    .tabs {
      background-color: var(--white);
 
      border-radius: 12px;
      box-shadow: var(--shadow);
      margin-bottom: 40px;
    }
    .tab-nav {
      display: flex;
      border-bottom: 2px solid #eee;
    }
    .tab-link {
      padding: 20px 30px;
      flex: 1;
      text-align: center;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }
    .tab-link.active {
      background: var(--primary);
      color: white;
      border-radius: 12px 12px 0 0;
    }
    .tab-content {
      display: none;
      padding: 30px;
    }
    .tab-content.active {
      display: block;
    }

    /* Form */
    .form-group {
      margin-bottom: 20px;
      width: 100%;
    }
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
    }
    .form-control {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
    }
    .btn {
      padding: 12px 25px;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
    .btn:hover {
      background: var(--primary-dark);
    }

    /* Responsive Grid for Form */
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Cards */
    .appointment-cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }
    .appointment-card {
      background: var(--white);
      padding: 20px;
      border-radius: 12px;
      box-shadow: var(--shadow);
    }
    .appointment-card h3 {
      color: var(--primary);
      margin-bottom: 10px;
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

  <!-- Hero -->
  <section class="hero">
    <h1>Your Pet's Health is Our Priority</h1>
    <p>Book appointments with expert veterinarians and pet care specialists.</p>
  </section>

  <!-- Tabs -->
  <div class="container">
    <div class="tabs">
      <div class="tab-nav">
        <div class="tab-link active" onclick="openTab(event, 'book-tab')">Book Appointment</div>
        <div class="tab-link" onclick="openTab(event, 'cancel-tab')">Manage Appointments</div>
      </div>

      <!-- Book Appointment -->
      <div id="book-tab" class="tab-content active">
        <h2>Book a New Appointment</h2>
        <form id="appointment-form" method="post">
          <div class="form-grid">
            <div class="form-group">
              <label for="pet-name" name="booking_pet_name">Pet's Name</label>
              <input type="text" id="pet-name" class="form-control">
            </div>
            <div class="form-group">
              <label for="pet-type" name="booking_pet_type">Pet Type</label>
              <select id="pet-type" class="form-control">
                <option>Dog</option>
                <option>Cat</option>
              </select>
            </div>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="service" name="booking_service">Service</label>
              <select id="service" class="form-control">
                <option>Grooming</option>
                <option>Vaccination</option>
              </select>
            </div>
            <div class="form-group">
              <label for="vet" name="booking_vet">Veterinarian</label>
              <select id="vet" class="form-control">
                <option>Dr. Smith</option>
                <option>Dr. Johnson</option>
              </select>
            </div>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="date" name="booking_date">Date</label>
              <input type="date" id="date" class="form-control">
            </div>
            <div class="form-group">
              <label for="time" name="booking_time">Time</label>
              <input type="time" id="time" class="form-control">
            </div>
          </div>

          <div class="form-group">
            <label for="notes">Additional Notes</label>
            <textarea id="notes" class="form-control" rows="4" name="booking_notes"></textarea>
          </div>

          <div class="text-center">
            <button type="submit" class="btn" name="submit">Book Appointment</button>
          </div>
        </form>
      </div>

      <!-- Manage Appointments -->
      <div id="cancel-tab" class="tab-content">
        <h2>Your Appointments</h2>
        <div class="appointment-cards">
          <div class="appointment-card">
            <h3>Max</h3>
            <p>Dog - Vaccination with Dr. Smith</p>
          </div>
        </div>
      </div>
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
      document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));
      document.querySelectorAll(".tab-link").forEach(l => l.classList.remove("active"));
      document.getElementById(tabId).classList.add("active");
      evt.currentTarget.classList.add("active");
    }
    document.getElementById("appointment-form").addEventListener("submit", function(e) {
      e.preventDefault();
      alert("Your appointment has been booked!");
      this.reset();
    });
  </script>
</body>
</html>