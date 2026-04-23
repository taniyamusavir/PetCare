<?php
include('connection.php');

if(isset($_POST['submit'])){
  $pet_name = $_POST['pet_name'];
  $pet_age = $_POST['pet_age'];
  $pet_treatement_type = $_POST['pet_treatement_type'];
  $treatement_description = $_POST['treatement_description'];
}

$sql = "INSERT INTO booking VALUES ('$pet_name','$pet_age','$pet_treatement','$pet_treatement_type','$treatement_description')";
$result = mysqli_query($conn,$sql);
if($result){
  header('Location: displayviewmedical.php');
}
else{
  echo "database error".mysqli_error($conn);
}
?> 



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetMed Tracker - Multi-Pet Medical History</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #FF7F00;
            --primary-light: #FFA34D;
            --primary-dark: #CC6600;
            --secondary: #FFAA40;
            --accent: #FF5500;
            --success: #33CC33;
            --warning: #FF9900;
            --danger: #FF3333;
            --light: #FFFFFF;
            --dark: #333333;
            --gray: #777777;
            --border: #EEEEEE;
            --card-shadow: 0 4px 12px rgba(255, 127, 0, 0.15);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFF9F0;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--primary);
            padding: 12px 30px;
            flex-wrap: wrap;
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
            flex-wrap: wrap;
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
            color: var(--primary);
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
            color: var(--primary);
        }

        .dropdown a:hover {
            background: var(--primary);
            color: white;
        }

        .nav-links li:hover .dropdown {
            display: block;
        }

        /* Main content centered */
        .main-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #FFF9F0;
        }

        /* Section title */
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--primary-dark);
            text-align: center;
        }

        /* Treatment Form */
        .treatment-form {
            max-width: 800px;
            margin: 0 auto 2rem auto;
            background: var(--light);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--primary-light);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--primary-light);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 127, 0, 0.2);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .btn {
            display: block;
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        /* Doctors Grid */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .doctor-card {
            text-align: center;
            padding: 1.5rem;
            background: var(--light);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--primary-light);
            transition: var(--transition);
        }

        .doctor-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1rem;
            border: 4px solid var(--primary-light);
        }

        .doctor-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--primary-dark);
        }

        .doctor-specialty {
            color: var(--gray);
            margin-bottom: 1rem;
            font-style: italic;
        }

        /* Timeline Card */
        .card {
            max-width: 900px;
            margin: 0 auto 2rem auto;
            padding: 1rem;
            background: var(--light);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--primary-light);
        }

        .timeline-item {
            margin-bottom: 1.5rem;
        }

        .timeline-content {
            padding: 1rem;
            border-left: 4px solid var(--primary);
            background: #fff3e0;
            border-radius: 8px;
        }

        /* Charts */
        .charts-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin: 30px 0;
        }

        .chart-card {
            flex: 1 1 300px;
            max-width: 450px;
            background: #fff3e0;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .charts-container, .doctors-grid {
                flex-direction: column;
            }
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

    <!-- Navbar -->
    <nav class="navbar"> 
        <div class="logo">🐾 PetCare</div>
        <ul class="nav-links">
          <li>
            <a href="petowners.php">Pet Owners ▾</a>
            <div class="dropdown">
              <a href="profiles.php">Manage Past Profiles</a>
              <a href="track.php">Track Health Records</a>
              <a href="products.php">View Purchase Products</a>
              <a href="book.php">Book/Cancelled Appointments</a>
              <a href="care tips.php">Across Care Tips</a>
            </div>
          </li>
          <li>
            <a href="veterinarians.php">Veterinarians ▾</a>
            <div class="dropdown">
              <a href="registration.php">Registration Page</a>
              <a href="log treatments page.php">Log Treatments Page</a>
              <a href="manageoppointments.php">Manage Appointments Page</a>
              <a href="view medical historypage.php">View Medical History Page</a>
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

    <!-- Main content -->
    <div class="main-content">

        <h2 class="section-title">Add Pet Treatment</h2>
        <form class="treatment-form" method="post">
            <div class="form-row">
                <div class="form-group">
                    <label name="pet_name">Pet Name</label>
                    <input type="text" placeholder="Enter Pet Name">
                </div>
                <div class="form-group">
                    <label name="pet_age">Pet Age</label>
                    <input type="number" placeholder="Enter Age">
                </div>
            </div>
            <div class="form-group">
                <label name="pet_treatement_type">Treatment Type</label>
                <select>
                    <option>Vaccination</option>
                    <option>Check-up</option>
                    <option>Dental</option>
                    <option>Surgery</option>
                </select>
            </div>
            <div class="form-group">
                <label name="treatement_description">Treatment Description</label>
                <textarea rows="4" placeholder="Describe the treatment"></textarea>
            </div>
            <button type="submit" class="btn" name="submit">Submit Treatment</button>
        </form>

        <h2 class="section-title">Veterinarians</h2>
        <div class="doctors-grid">
            <div class="doctor-card">
                <img src="male doctor.jpg" alt="Dr. Smith" class="doctor-avatar">
                <div class="doctor-name">Dr. Smith</div>
                <div class="doctor-specialty">Canine Specialist</div>
            </div>
            <div class="doctor-card">
                <img src="female 2.jpg" alt="Dr. Emily" class="doctor-avatar">
                <div class="doctor-name">Dr. Emily</div>
                <div class="doctor-specialty">Feline Specialist</div>
            </div>
        </div>

        <h2 class="section-title">Medical Timeline</h2>
        <div class="card">
            <div class="timeline-item">
                <div class="timeline-content">
                    <strong>12 Sep 2025:</strong> Vaccination for Pet A
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <strong>01 Aug 2025:</strong> Annual Checkup for Pet B
                </div>
            </div>
        </div>

        <h2 class="section-title">Statistics</h2>
        <div class="charts-container">
            <div class="chart-card">
                <canvas id="chart1"></canvas>
            </div>
            <div class="chart-card">
                <canvas id="chart2"></canvas>
            </div>
        </div>

    </div>


    <script>
        const ctx1 = document.getElementById('chart1').getContext('2d');
        const chart1 = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Dogs', 'Cats', 'Birds', 'Others'],
                datasets: [{
                    label: 'Pet Treatments',
                    data: [12, 19, 5, 2],
                    backgroundColor: 'rgba(255,127,0,0.6)',
                    borderColor: 'rgba(255,127,0,1)',
                    borderWidth: 1
                }]
            }
        });

        const ctx2 = document.getElementById('chart2').getContext('2d');
        const chart2 = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                datasets: [{
                    label: 'Appointments',
                    data: [3, 5, 8, 2, 7],
                    borderColor: 'rgba(255,127,0,1)',
                    backgroundColor: 'rgba(255,127,0,0.2)',
                    tension: 0.3
                }]
            }
        });
    </script>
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
