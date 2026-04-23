<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Furry Friend - Adoptable Pets</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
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
            
            -webkit-text-fill-color: transparent;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        nav a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: var(--transition);
            padding: 0.5rem 0;
            position: relative;
        }

        nav a:hover {
            color: var(--primary);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }

        nav a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(255, 127, 0, 0.1), rgba(255, 127, 0, 0.1)), url('home hero image2.avif') center/cover;
            padding: 4rem 0;
            text-align: center;
            color: var(--dark);
            margin-bottom: 2rem;
            border-radius: 0 0 12px 12px;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }

        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-dark);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-block;
            text-decoration: none;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 127, 0, 0.3);
        }

        /* Filters */
        .filters {
            background: var(--light);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
        }

        .filters h3 {
            margin-bottom: 1rem;
            color: var(--primary-dark);
            font-size: 1.25rem;
        }

        .filter-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .filter-group {
            margin-bottom: 1rem;
        }

        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .filter-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--primary-light);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
        }

        /* Pets Grid */
        .pets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .pet-card {
            background: var(--light);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
        }

        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 127, 0, 0.2);
        }

        .pet-image {
            height: 200px;
            overflow: hidden;
        }

        .pet-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .pet-card:hover .pet-image img {
            transform: scale(1.05);
        }

        .pet-info {
            padding: 1.5rem;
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

        .pet-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .pet-detail {
            text-align: center;
        }

        .detail-value {
            font-weight: 700;
            color: var(--primary);
        }

        .detail-label {
            font-size: 0.875rem;
            color: var(--gray);
        }

        .pet-description {
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .pet-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: white;
        }

        /* Collapsible Sections */
        .collapsible-section {
            margin-bottom: 2rem;
        }

        .collapsible-header {
            background: var(--primary);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }

        .collapsible-content {
            padding: 1.5rem;
            background: var(--light);
            border-radius: 0 0 8px 8px;
            box-shadow: var(--card-shadow);
            display: none;
        }

        .collapsible-content.active {
            display: block;
        }

        /* Adoption Process */
        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .process-step {
            text-align: center;
            padding: 1.5rem;
            background: var(--light);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin: 0 auto 1rem;
        }

        /* Testimonials */
        .testimonials {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .testimonial {
            background: var(--light);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1rem;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
        }

        .author-details {
            display: flex;
            flex-direction: column;
        }

        .author-name {
            font-weight: 600;
            color: var(--primary-dark);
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
        <a href="login.php">Login ▾</a>
        <div class="dropdown">
          <a href="registration.php">Registered</a>
        </div>
      </li>
    </ul>
  </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Find Your Perfect Furry Companion</h2>
                <p>Browse our adorable pets waiting for their forever homes. Every adoption saves a life and creates a new family!</p>
                <a href="pets.php" class="btn">View All Pets</a>
            </div>
        </div>
    </section>

    <div class="container">
        <!-- Filters -->
        <section class="filters">
            <h3>Find Your Perfect Match</h3>
            <div class="filter-options">
                <div class="filter-group">
                    <label for="species">Species</label>
                    <select id="species">
                        <option value="">Any</option>
                        <option value="dog">Dogs</option>
                        <option value="cat">Cats</option>
                        <option value="other">Other Pets</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="breed">Breed</label>
                    <select id="breed">
                        <option value="">Any</option>
                        <option value="labrador">Labrador</option>
                        <option value="german-shepherd">German Shepherd</option>
                        <option value="siamese">Siamese</option>
                        <option value="persian">Persian</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="age">Age</label>
                    <select id="age">
                        <option value="">Any</option>
                        <option value="puppy">Puppy/Kitten (0-1 yr)</option>
                        <option value="young">Young (1-3 yrs)</option>
                        <option value="adult">Adult (3-8 yrs)</option>
                        <option value="senior">Senior (8+ yrs)</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="gender">Gender</label>
                    <select id="gender">
                        <option value="">Any</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>
        </section>

        <!-- Pets Grid -->
        <section id="pets">
            <h2 class="section-title">Adoptable Pets</h2>
            <div class="pets-grid">
                <!-- Pet 1 -->
                <div class="pet-card">
                    <div class="pet-image">
                        <img src="https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=612&q=80" alt="Golden Retriever dog with friendly expression">
                    </div>
                    <div class="pet-info">
                        <h3 class="pet-name">Buddy</h3>
                        <p class="pet-breed">Golden Retriever</p>
                        <div class="pet-details">
                            <div class="pet-detail">
                                <div class="detail-value">2 years</div>
                                <div class="detail-label">Age</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Male</div>
                                <div class="detail-label">Gender</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Medium</div>
                                <div class="detail-label">Size</div>
                            </div>
                        </div>
                        <p class="pet-description">Buddy is a friendly and energetic dog who loves playing fetch and going for long walks.</p>
                        <div class="pet-actions">
                            <a href="adopt.php" class="btn">Adopt Me</a>
                            <a href="pet.php" class="btn btn-secondary">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Pet 2 -->
                <div class="pet-card">
                    <div class="pet-image">
                        <img src="https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=435&q=80" alt="Gray tabby cat with green eyes">
                    </div>
                    <div class="pet-info">
                        <h3 class="pet-name">Whiskers</h3>
                        <p class="pet-breed">Maine Coon</p>
                        <div class="pet-details">
                            <div class="pet-detail">
                                <div class="detail-value">3 years</div>
                                <div class="detail-label">Age</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Female</div>
                                <div class="detail-label">Gender</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Large</div>
                                <div class="detail-label">Size</div>
                            </div>
                        </div>
                        <p class="pet-description">Whiskers is a gentle giant who enjoys lounging in sunny spots and gentle petting sessions.</p>
                        <div class="pet-actions">
                           <a href="adopt.php" class="btn">Adopt Me</a>
                            <a href="pet.php" class="btn btn-secondary">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Pet 3 -->
                <div class="pet-card">
                    <div class="pet-image">
                        <img src="home hero image3.avif" alt="German Shepherd dog">
                    </div>
                    <div class="pet-info">
                        <h3 class="pet-name">Max</h3>
                        <p class="pet-breed">German Shepherd</p>
                        <div class="pet-details">
                            <div class="pet-detail">
                                <div class="detail-value">4 years</div>
                                <div class="detail-label">Age</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Male</div>
                                <div class="detail-label">Gender</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Large</div>
                                <div class="detail-label">Size</div>
                            </div>
                        </div>
                        <p class="pet-description">Max is a loyal and protective companion who would make a great family guard dog.</p>
                        <div class="pet-actions">
                           <a href="adopt.php" class="btn">Adopt Me</a>
                            <a href="pet.php" class="btn btn-secondary">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Pet 4 -->
                <div class="pet-card">
                    <div class="pet-image">
                        <img src="home hero image4.jpg" alt="Siamese cat with blue eyes">
                    </div>
                    <div class="pet-info">
                        <h3 class="pet-name">Luna</h3>
                        <p class="pet-breed">Siamese</p>
                        <div class="pet-details">
                            <div class="pet-detail">
                                <div class="detail-value">1 year</div>
                                <div class="detail-label">Age</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Female</div>
                                <div class="detail-label">Gender</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Small</div>
                                <div class="detail-label">Size</div>
                            </div>
                        </div>
                        <p class="pet-description">Luna is a playful and vocal cat who will keep you entertained with her antics.</p>
                        <div class="pet-actions">
                            <a href="adopt.php" class="btn">Adopt Me</a>
                            <a href="pet.php" class="btn btn-secondary">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Pet 5 -->
                <div class="pet-card">
                    <div class="pet-image">
                        <img src="rio.avif" alt="Cute rabbit with long ears">
                    </div>
                    <div class="pet-info">
                        <h3 class="pet-name">Rio</h3>
                        <p class="pet-breed">Maccao Parrot</p>
                        <div class="pet-details">
                            <div class="pet-detail">
                                <div class="detail-value">6 months</div>
                                <div class="detail-label">Age</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Female</div>
                                <div class="detail-label">Gender</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Small</div>
                                <div class="detail-label">Size</div>
                            </div>
                        </div>
                        <p class="pet-description">Coco is an adorable and gentle rabbit who loves hopping around and munching on carrots.</p>
                        <div class="pet-actions">
                            <a href="adopt.php" class="btn">Adopt Me</a>
                            <a href="pet.php" class="btn btn-secondary">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Pet 6 -->
                <div class="pet-card">
                    <div class="pet-image">
                        <img src="download (1).jpg" alt="Parrot with colorful feathers">
                    </div>
                    <div class="pet-info">
                        <h3 class="pet-name">Dog</h3>
                        <p class="pet-breed">Golden Retriever</p>
                        <div class="pet-details">
                            <div class="pet-detail">
                                <div class="detail-value">5 years</div>
                                <div class="detail-label">Age</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Male</div>
                                <div class="detail-label">Gender</div>
                            </div>
                            <div class="pet-detail">
                                <div class="detail-value">Medium</div>
                                <div class="detail-label">Size</div>
                            </div>
                        </div>
                        <p class="pet-description">Rio is a colorful and intelligent parrot who can mimic speech and loves attention.</p>
                        <div class="pet-actions">
                            <a href="adopt.php" class="btn">Adopt Me</a>
                            <a href="pet.php" class="btn btn-secondary">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Collapsible Sections -->
        <section class="collapsible-section">
            <div class="collapsible-header">
                <span>Adoption Process</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="collapsible-content">
                <div class="process-steps">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h3>Find Your Pet</h3>
                        <p>Browse our available pets and find one that matches your lifestyle and preferences.</p>
                    </div>
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h3>Submit Application</h3>
                        <p>Fill out our adoption application form with your details and information about your home environment.</p>
                    </div>
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h3>Meet & Greet</h3>
                        <p>Schedule a visit to meet your potential new pet and see if you're a good match.</p>
                    </div>
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h3>Finalize Adoption</h3>
                        <p>Complete the adoption paperwork and welcome your new family member home!</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="collapsible-section">
            <div class="collapsible-header">
                <span>Success Stories</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="collapsible-content">
                <div class="testimonials">
                    <div class="testimonial">
                        <p class="testimonial-text">"Adopting Buddy was the best decision we ever made. He's brought so much joy to our family!"</p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=387&q=80" alt="Happy pet owner" class="author-avatar">
                            <div class="author-details">
                                <span class="author-name">Michael Johnson</span>
                                <span>Adopted: Buddy</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial">
                        <p class="testimonial-text">"We couldn't imagine our home without Whiskers. She's the perfect companion for our family."</p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=388&q=80" alt="Happy pet owner" class="author-avatar">
                            <div class="author-details">
                                <span class="author-name">Sarah Williams</span>
                                <span>Adopted: Whiskers</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
        // Collapsible sections functionality
        document.querySelectorAll('.collapsible-header').forEach(header => {
            header.addEventListener('click', () => {
                const content = header.nextElementSibling;
                content.classList.toggle('active');
                
                const icon = header.querySelector('i');
                if (content.classList.contains('active')) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                } else {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            });
        });

        // Simple filter functionality
        document.getElementById('species').addEventListener('change', filterPets);
        document.getElementById('breed').addEventListener('change', filterPets);
        document.getElementById('age').addEventListener('change', filterPets);
        document.getElementById('gender').addEventListener('change', filterPets);

        function filterPets() {
            const species = document.getElementById('species').value;
            const breed = document.getElementById('breed').value;
            const age = document.getElementById('age').value;
            const gender = document.getElementById('gender').value;
            
            // In a real application, this would filter from a data source
            // For this demo, we'll just show a message
            if (species || breed || age || gender) {
                alert(`Filtering by: ${species ? 'Species: ' + species : ''} ${breed ? 'Breed: ' + breed : ''} ${age ? 'Age: ' + age : ''} ${gender ? 'Gender: ' + gender : ''}`);
            }
        }
    </script>
</body>
</html>