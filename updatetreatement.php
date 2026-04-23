<?php
include("connection.php");
$id = $_GET['id'];
$sql = "SELECT * FROM log_treatement WHERE id = $id";
$esult = mysqli_query($conn,$sql);
$data = mysqli_fatech_assoc($result);

if(isset($_POST['update'])){
    $select_pet = $_POST['select_pet'];
    $select_doctor = $_POST['select_doctor'];
    $treatement_date = $_POST['treatement_date'];
    $treatement_type = $_POST['treatement_type'];
    $treatement_details = $_POST['treatement_details'];
    $medication = $_POST['medication'];
    $next_appointment = $_POST['next_appointment'];
    $query = "UPDATE log_treatement SET select_pet = '$select_pet', select_doctor = '$select_doctor', treatement_date = '$treatement_date', treatement_type = '$treatement_type', treatement_details = '$treatement_details', medication = '$medication', next_appointment = '$next_appointment' WHERE treatement_id = '$id' ";
    $results = mysqli_query($conn,$query);
    if($results){
        header("location:displaylodtreatement.php");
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
    <title>PetMed Tracker - Log Treatments</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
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
            --sidebar-width: 280px;
            --header-height: 70px;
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
            overflow-x: hidden;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            background: white;
            box-shadow: var(--card-shadow);
            padding: 1.5rem 1rem;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
            transition: var(--transition);
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .logo img {
            height: 40px;
            margin-right: 10px;
        }

        .logo h1 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            color: var(--gray);
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-item:hover, .nav-item.active {
            background-color: #EEF2FF;
            color: var(--primary);
        }

        .nav-item i {
            margin-right: 0.75rem;
            font-size: 1.25rem;
        }


        /* Main content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: var(--transition);
            background-color: #FFF9F0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: var(--light);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--primary-light);
        }

        .header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #FFF0E0;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            width: 300px;
            border: 1px solid var(--primary-light);
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            padding: 0.5rem;
            width: 100%;
            color: var(--dark);
        }

        .search-box i {
            color: var(--primary);
        }

        /* Dashboard */
        .pets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            border: 1px solid var(--primary-light);
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 127, 0, 0.2);
        }

        .pet-card {
            text-align: center;
            cursor: pointer;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pet-card.active {
            border: 2px solid var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 127, 0, 0.2);
        }

        .pet-species {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--primary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .pet-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1rem;
            border: 4px solid var(--light);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }

        .pet-card:hover .pet-avatar {
            transform: scale(1.05);
            border-color: var(--primary-light);
        }

        .pet-name {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--primary-dark);
        }

        .pet-breed {
            color: var(--gray);
            margin-bottom: 1rem;
            font-style: italic;
        }

        .pet-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 1rem;
            background: #FFF0E0;
            padding: 0.75rem;
            border-radius: 10px;
        }

        .pet-stat {
            text-align: center;
        }

        .pet-stat-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
        }

        .pet-stat-label {
            font-size: 0.75rem;
            color: var(--gray);
        }

        /* Pet Details Section */
        .pet-details {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
            border: 1px solid var(--primary-light);
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .detail-item {
            margin-bottom: 1rem;
            padding: 0.5rem;
            border-radius: 8px;
            background: #FFF9F0;
        }

        .detail-item:nth-child(odd) {
            background: #FFF0E0;
        }

        .detail-label {
            font-size: 0.875rem;
            color: var(--primary-dark);
            margin-bottom: 0.25rem;
            font-weight: 600;
        }

        .detail-value {
            font-weight: 500;
            color: var(--dark);
        }

        /* Health indicators */
        .health-indicators {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .indicator {
            flex: 1;
            text-align: center;
            padding: 1rem;
            border-radius: 8px;
            background: var(--light);
            box-shadow: var(--card-shadow);
            border: 1px solid var(--primary-light);
            transition: var(--transition);
        }

        .indicator:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 127, 0, 0.2);
        }

        .indicator-value {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .indicator-label {
            font-size: 0.875rem;
            color: var(--gray);
        }

        /* History timeline */
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--primary-dark);
        }

        .section-title .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
        }

        .section-title .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 127, 0, 0.3);
        }

        .timeline {
            position: relative;
            margin-left: 1rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--primary-light);
        }

        .timeline-item {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 2rem;
            animation: fadeIn 0.5s ease;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 0;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid var(--light);
            box-shadow: 0 0 0 2px var(--primary);
        }

        .timeline-date {
            font-size: 0.875rem;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .timeline-content {
            background: var(--light);
            border-radius: 8px;
            padding: 1rem;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--primary);
            transition: var(--transition);
        }

        .timeline-content:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 12px rgba(255, 127, 0, 0.15);
        }

        .timeline-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            color: var(--primary-dark);
        }

        .timeline-type {
            background: var(--primary-light);
            color: var(--light);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            margin-left: 0.75rem;
            font-weight: 600;
        }

        .timeline-desc {
            font-size: 0.875rem;
            color: var(--dark);
        }

        /* Charts */
        .charts-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            height: 300px;
            background: var(--light);
            border-radius: 12px;
            padding: 1rem;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--primary-light);
        }

        /* Filter section */
        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-item {
            background: var(--light);
            border: 2px solid var(--primary-light);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            transition: var(--transition);
            font-weight: 500;
        }

        .filter-item:hover, .filter-item.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .filter-item i {
            margin-right: 0.5rem;
        }

        /* Page Content */
        .page-content {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .page-content.active {
            display: block;
        }

        /* Log Treatments Page Styles */
        .treatment-form {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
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
            transition: var(--transition);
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

        /* Doctor Cards */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .doctor-card {
            text-align: center;
            padding: 1.5rem;
            background: var(--light);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border: 1px solid var(--primary-light);
        }

        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 127, 0, 0.2);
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

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .pet-info {
                grid-template-columns: 1fr;
            }
            
            .charts-container {
                grid-template-columns: 1fr;
            }
            
            .detail-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .pets-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .search-box {
                width: 100%;
            }
            
            
            
            .filters {
                flex-direction: column;
            }
            
            .doctors-grid {
                grid-template-columns: 1fr;
            }
        }

        
        

        /* Print styles */
        @media print {
            .sidebar, .menu-toggle, .search-box, .filters {
                display: none;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .card {
                box-shadow: none;
                border: 1px solid var(--border);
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
        <a href="animalsheltphp">Animal Shelters ▾</a>
        <div class="dropdown">
          <a href="adoptablepets.php">List Adoptable Pets Page</a>
          <a href="updatecare.php">Update Care Status Page</a>
          <a href="coordinaphp">Coordinate with Adopters Page</a>
        </div>
      </li>
      <li>
        <a href="log in.php">Login ▾</a>
        <div class="dropdown">
          <a href="registratiphp">Registered</a>
        </div>
      </li>
    </ul>
  </nav>
        <!-- Main content -->
        <main class="main-content">
            <!-- Log Treatments Page -->
            <div class="page-content active" id="log-treatments">
                <div class="header">
                    <h2>Log Treatments & Medical Records</h2>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search treatments...">
                    </div>
                </div>

                <!-- Treatment Form -->
                 <form method="post">
                <div class="treatment-form">
                    <h3 class="section-title">Log New Treatment</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="pet-select" name="select_pet">Select Pet</label>
                            <select id="pet-select">
                                <option value="">Choose a pet</option>
                                <option value="buddy">Buddy (Golden Retriever)</option>
                                <option value="whiskers">Whiskers (Maine Coon)</option>
                                <option value="tweety">Tweety (Canary)</option>
                                <option value="rocky">Rocky (Squirrel)</option>
                                <option value="max">Max (German Shepherd)</option>
                                <option value="luna">Luna (Siamese Cat)</option>
                                <option value="coco">Coco (Parrot)</option>
                                <option value="bella">Bella (Rabbit)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="doctor-select" name="select_doctor">Select Doctor</label>
                            <select id="doctor-select">
                                <option value="">Choose a doctor</option>
                                <option value="dr-johnson">Dr. Sarah Johnson</option>
                                <option value="dr-chen">Dr. Emily Chen</option>
                                <option value="dr-wilson">Dr. James Wilson</option>
                                <option value="dr-rodriguez">Dr. Lisa Rodriguez</option>
                            </select>
                        </div>
                    </div>


                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="treatment-date" name="treatement_date">Treatment Date</label>
                            <input type="date" id="treatment-date">
                        </div>
                        <div class="form-group">
                            <label for="treatment-type" name="treatement_type">Treatment Type</label>
                            <select id="treatment-type">
                                <option value="">Select treatment type</option>
                                <option value="vaccination">Vaccination</option>
                                <option value="surgery">Surgery</option>
                                <option value="dental">Dental Care</option>
                                <option value="medication">Medication</option>
                                <option value="checkup">Routine Checkup</option>
                                <option value="grooming">Grooming</option>
                                <option value="emergency">Emergency Care</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="treatment-details" name="treatement_details">Treatment Details</label>
                        <textarea id="treatment-details" rows="4" placeholder="Describe the treatment, symptoms, and recommendations..."></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="medication" name="medication">Medication Prescribed</label>
                            <input type="text" id="medication" placeholder="Medication name">
                        </div>
                        <div class="form-group">
                            <label for="next-appointment" name="next_appointment">Next Appointment</label>
                            <input type="date" id="next-appointment">
                        </div>
                    </div>
                    
                    <button class="btn" style="width: 100%;" name="submit">Save Treatment Record</button>
                </div>

                </form>

               