<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare Dashboard - Track Your Pet's Health</title>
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
            --card-shadow: 0 4px 12px rgba(255, 127, 0, 0.15);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #ec701d; 
      padding: 10px 20px;
    }
    .navbar .logo {
      color:black;
      font-size: 22px;
      font-weight: bold;
    }
    .nav-links {
      display: flex;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    .nav-links li {
      position: relative;
    }
    .nav-links a {
      color:black;
      text-decoration: none;
      padding: 10px 15px;
      display: block;
      transition: 0.3s;
    }
    .nav-links a:hover {
      background: white; 
      border-radius: 5px;
    }

    /* Dropdown */
    .dropdown {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background:#e65c00 ; 
      min-width: 200px;
      z-index: 99;
      border-radius: 5px;
      overflow: hidden;
    }
    .dropdown a {
      padding: 10px;
      color: #fff;
    }
    .dropdown a:hover {
      background: black;
    }
    .nav-links li:hover .dropdown {
      display: block;
    }

    /* Mobile menu */
    .menu-toggle {
      display: none;
      font-size: 24px;
      color: #fff;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .nav-links {
        flex-direction: column;
        display: none;
        width: 100%;
        background: #e65c00;
      }
      .nav-links.active {
        display: flex;
      }
      .nav-links li {
        width: 100%;
      }
      .dropdown {
        position: static;
        min-width: 100%;
      }
      .menu-toggle {
        display: block;
      }
    }

        /* Header */
        header {
            background: var(--light);
            box-shadow: var(--card-shadow);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 40px;
            margin-right: 10px;
        }

        .logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            background: linear-gradient(45deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text; /* fallback for browsers that support unprefixed */
            color: transparent;    /* fallback for browsers that don't support text-fill-color */
        }

        /* Main Content */
        main {
            padding: 2rem 0;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--primary-dark);
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary);
        }

       
        .card {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 127, 0, 0.2);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .card-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--light);
        }

        /* Status Indicators */
        .status-indicators {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .status-item {
            display: flex;
            align-items: center;
            background: #FFF0E0;
            padding: 0.75rem;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }

        .status-icon {
            margin-right: 0.75rem;
            color: var(--primary);
        }

        /* Health Stats */
        .health-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--light);
            padding: 1rem;
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            text-align: center;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Pet Info */
        .pet-info {
            margin-bottom: 2rem;
        }

        .pet-profile {
            display: flex;
            align-items: center;
            background: var(--light);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            margin-bottom: 1.5rem;
        }

        .pet-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1.5rem;
            border: 4px solid var(--primary-light);
        }

        .pet-details {
            flex: 1;
        }

        .pet-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .pet-breed {
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        .pet-meta {
            display: flex;
            gap: 1rem;
        }

        .pet-meta-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .meta-value {
            font-weight: 600;
            color: var(--primary);
        }

        .meta-label {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* Care Schedule */
        .care-schedule {
            margin-bottom: 2rem;
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .schedule-item {
            background: var(--light);
            padding: 1rem;
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
        }

        .schedule-time {
            background: var(--primary);
            color: white;
            padding: 0.5rem;
            border-radius: 6px;
            margin-right: 1rem;
            text-align: center;
            min-width: 70px;
        }

        .schedule-details {
            flex: 1;
        }

        .schedule-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .schedule-desc {
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Charts */
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            height: 300px;
        }

        /* Health Records */
        .health-records {
            margin-bottom: 2rem;
        }

        .records-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--light);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .records-table th,
        .records-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .records-table th {
            background: var(--primary-light);
            color: var(--light);
            font-weight: 600;
        }

        .records-table tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-completed {
            background: #E6F7EE;
            color: var(--success);
        }

        .status-pending {
            background: #FFFAEB;
            color: var(--warning);
        }

        .status-upcoming {
            background: #EBF5FF;
            color: var(--primary);
        }

        /* Care Tips */
        .care-tips {
            margin-bottom: 2rem;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .tip-card {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
        }

        .tip-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .tip-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--light);
            margin-right: 1rem;
        }

        .tip-title {
            font-weight: 600;
            color: var(--primary-dark);
        }

        .tip-content {
            color: var(--dark);
        }

        .tip-content ul {
            padding-left: 1.5rem;
            margin: 0.5rem 0;
        }

        .tip-content li {
            margin-bottom: 0.5rem;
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

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .pet-profile {
                flex-direction: column;
                text-align: center;
            }
            
            .pet-avatar {
                margin-right: 0;
                margin-bottom: 1rem;
            }
            
            .pet-meta {
                justify-content: center;
            }
            
            .dashboard-grid,
            .status-indicators,
            .health-stats,
            .schedule-grid,
            .charts-container,
            .tips-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .pet-meta {
                flex-direction: column;
                gap: 0.5rem;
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

    

    <!-- Main Content -->
    <main class="container">
        <h2 class="section-title">Pet Care Status Dashboard</h2>
        
        <!-- Pet Profile -->
        <div class="pet-info">
            <div class="pet-profile">
                <img src="https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=612&q=80" alt="Golden Retriever" class="pet-avatar">
                <div class="pet-details">
                    <h3 class="pet-name">Buddy</h3>
                    <p class="pet-breed">Golden Retriever • 2 years old • Male</p>
                    <div class="pet-meta">
                        <div class="pet-meta-item">
                            <span class="meta-value">65 lbs</span>
                            <span class="meta-label">Weight</span>
                        </div>
                        <div class="pet-meta-item">
                            <span class="meta-value">24 in</span>
                            <span class="meta-label">Height</span>
                        </div>
                        <div class="pet-meta-item">
                            <span class="meta-value">Healthy</span>
                            <span class="meta-label">Status</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Indicators -->
        <div class="dashboard-grid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Health Status</h3>
                    <div class="card-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                </div>
                <div class="status-indicators">
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-weight"></i>
                        </div>
                        <div>
                            <div>Weight</div>
                            <div class="meta-value">65 lbs (Ideal)</div>
                        </div>
                    </div>
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div>
                            <div>Last Checkup</div>
                            <div class="meta-value">Oct 12, 2023</div>
                        </div>
                    </div>
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-syringe"></i>
                        </div>
                        <div>
                            <div>Vaccinations</div>
                            <div class="meta-value">Up to date</div>
                        </div>
                    </div>
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-teeth"></i>
                        </div>
                        <div>
                            <div>Dental Health</div>
                            <div class="meta-value">Good</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daily Activity</h3>
                    <div class="card-icon">
                        <i class="fas fa-running"></i>
                    </div>
                </div>
                <div class="status-indicators">
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-walking"></i>
                        </div>
                        <div>
                            <div>Walk Duration</div>
                            <div class="meta-value">45 mins today</div>
                        </div>
                    </div>
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div>
                            <div>Calories Burned</div>
                            <div class="meta-value">320 kcal</div>
                        </div>
                    </div>
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <div>
                            <div>Play Time</div>
                            <div class="meta-value">1.5 hours</div>
                        </div>
                    </div>
                    <div class="status-item">
                        <div class="status-icon">
                            <i class="fas fa-bed"></i>
                        </div>
                        <div>
                            <div>Sleep</div>
                            <div class="meta-value">12 hours</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Health Stats -->
        <h3 class="section-title">Health Statistics</h3>
        <div class="health-stats">
            <div class="stat-card">
                <div class="stat-value">98.6°F</div>
                <div class="stat-label">Temperature</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">72 bpm</div>
                <div class="stat-label">Heart Rate</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">24</div>
                <div class="stat-label">Breaths/Min</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">18%</div>
                <div class="stat-label">Body Fat</div>
            </div>
        </div>

        <!-- Care Schedule -->
        <h3 class="section-title">Today's Care Schedule</h3>
        <div class="care-schedule">
            <div class="schedule-grid">
                <div class="schedule-item">
                    <div class="schedule-time">
                        <div>8:00</div>
                        <div>AM</div>
                    </div>
                    <div class="schedule-details">
                        <div class="schedule-title">Morning Walk</div>
                        <div class="schedule-desc">30 minute walk around the park</div>
                    </div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">
                        <div>9:00</div>
                        <div>AM</div>
                    </div>
                    <div class="schedule-details">
                        <div class="schedule-title">Breakfast</div>
                        <div class="schedule-desc">2 cups of premium dog food</div>
                    </div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">
                        <div>1:00</div>
                        <div>PM</div>
                    </div>
                    <div class="schedule-details">
                        <div class="schedule-title">Medication</div>
                        <div class="schedule-desc">Joint supplement with meal</div>
                    </div>
                </div>
                <div class="schedule-item">
                    <div class="schedule-time">
                        <div>5:00</div>
                        <div>PM</div>
                    </div>
                    <div class="schedule-details">
                        <div class="schedule-title">Evening Walk</div>
                        <div class="schedule-desc">45 minutes, include play time</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Health Charts -->
        <h3 class="section-title">Health Trends</h3>
        <div class="charts-container">
            <div class="chart-card">
                <canvas id="weightChart"></canvas>
            </div>
            <div class="chart-card">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

        <!-- Health Records -->
        <h3 class="section-title">Recent Health Records</h3>
        <div class="health-records">
            <table class="records-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Procedure</th>
                        <th>Veterinarian</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Oct 12, 2023</td>
                        <td>Annual Checkup</td>
                        <td>Dr. Sarah Johnson</td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                        <td>Overall health excellent, slightly overweight</td>
                    </tr>
                    <tr>
                        <td>Sep 28, 2023</td>
                        <td>Rabies Vaccination</td>
                        <td>Dr. Sarah Johnson</td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                        <td>No adverse reactions noted</td>
                    </tr>
                    <tr>
                        <td>Aug 15, 2023</td>
                        <td>Dental Cleaning</td>
                        <td>Dr. Emily Chen</td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                        <td>Minor plaque buildup removed</td>
                    </tr>
                    <tr>
                        <td>Nov 20, 2023</td>
                        <td>Nail Trimming</td>
                        <td>Grooming Specialist</td>
                        <td><span class="status-badge status-upcoming">Upcoming</span></td>
                        <td>Scheduled appointment</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Care Tips -->
        <h3 class="section-title">Pet Care Tips</h3>
        <div class="care-tips">
            <div class="tips-grid">
                <div class="tip-card">
                    <div class="tip-header">
                        <div class="tip-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="tip-title">Nutrition Guidelines</div>
                    </div>
                    <div class="tip-content">
                        <p>Proper nutrition is essential for your pet's health:</p>
                        <ul>
                            <li>Feed high-quality, age-appropriate food</li>
                            <li>Measure portions to maintain ideal weight</li>
                            <li>Provide fresh water at all times</li>
                            <li>Avoid human foods that can be toxic</li>
                            <li>Consider dietary supplements for joint health</li>
                        </ul>
                    </div>
                </div>
                <div class="tip-card">
                    <div class="tip-header">
                        <div class="tip-icon">
                            <i class="fas fa-running"></i>
                        </div>
                        <div class="tip-title">Exercise Requirements</div>
                    </div>
                    <div class="tip-content">
                        <p>Golden Retrievers need regular exercise:</p>
                        <ul>
                            <li>Minimum 60 minutes of daily exercise</li>
                            <li>Mix of walks, playtime, and training</li>
                            <li>Mental stimulation through puzzle toys</li>
                            <li>Swimming is excellent low-impact exercise</li>
                            <li>Adjust intensity based on weather conditions</li>
                        </ul>
                    </div>
                </div>
                <div class="tip-card">
                    <div class="tip-header">
                        <div class="tip-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <div class="tip-title">Health Monitoring</div>
                    </div>
                    <div class="tip-content">
                        <p>Regular health checks are important:</p>
                        <ul>
                            <li>Weekly brushing for coat health</li>
                            <li>Monthly nail trimming</li>
                            <li>Regular ear cleaning to prevent infections</li>
                            <li>Dental care through brushing and chews</li>
                            <li>Watch for signs of joint issues common in the breed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Weight Chart
            const weightCtx = document.getElementById('weightChart').getContext('2d');
            const weightChart = new Chart(weightCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
                    datasets: [{
                        label: 'Weight (lbs)',
                        data: [68, 67, 66, 67, 66, 65, 65, 65, 65, 65],
                        borderColor: '#FF7F00',
                        backgroundColor: 'rgba(255, 127, 0, 0.1)',
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Weight Trend (2023)'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            suggestedMin: 60,
                            suggestedMax: 70
                        }
                    }
                }
            });

            // Activity Chart
            const activityCtx = document.getElementById('activityChart').getContext('2d');
            const activityChart = new Chart(activityCtx, {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Activity Minutes',
                        data: [85, 110, 95, 120, 90, 140, 75],
                        backgroundColor: '#FFA34D',
                        borderColor: '#CC6600',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Weekly Activity Level'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 150
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
