<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - Pet Paradise</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #FF7F00;
      --primary-light: #FFA34D;
      --primary-dark: #CC6600;
      --light: #FFFFFF;
      --dark: #333333;
      --gray: #777777;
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
      background: #FFF9F0;
      color: var(--dark);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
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
      height: 90vh;
      background: url('https://images.unsplash.com/photo-1558788353-f76d92427f16') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      padding: 20px;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.4); /* Dark overlay */
    }
    .hero-content {
      position: relative;
      z-index: 1;
    }
    .hero h1 {
      font-size: 48px;
      margin: 0 0 20px;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.6);
    }
    .hero p {
      font-size: 20px;
      margin-bottom: 30px;
    }
    .hero button {
      padding: 12px 25px;
      font-size: 18px;
      background:#e65c00;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    .hero button:hover {
      background: #e65c00;
    }
/* Hero Section */
.hero h1 {
  color: #fff;
  font-size: 44px;
  margin: 0;
  line-height: 1.1;
}
.hero p {
  color:white;
  margin-top: 12px;
  font-size: 18px;
  line-height: 1.6;
}

/* Info Section */
.info-section h2 {
  font-size: 35px;
  margin-bottom: 20px;
  font-weight: 700;
  text-align: center;
  color:#e65c00;
}
.info-section p {
  font-size: 16px;
  line-height: 1.7;
  color:rgb(141, 137, 137);
  text-align: center;
}
/* Contact Buttons */
.contact-buttons {
  margin-top: 25px;
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  justify-content: center;
}

.btn-contact {
  background: #ff7f32;
  color: #fff;
  padding: 12px 22px;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

.btn-contact:hover {
  background: #e6681e;
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

/* Responsive buttons for mobile */
@media (max-width: 640px) {
  .contact-buttons {
    flex-direction: column;
    align-items: center;
  }
  .btn-contact {
    width: 90%;
    text-align: center;
  }
}

/* Tablet screens */
@media (max-width: 1000px) {
  .hero h1 {
    font-size: 34px;
  }
  .hero p {
    font-size: 16px;
  }
  .info-section h2 {
    font-size: 24px;
  }
  .info-section p {
    font-size: 15px;
  }
}

/* Mobile screens */
@media (max-width: 640px) {
  .hero {
    height: auto;
    padding: 40px 20px;
    text-align: center;
  }
  .hero h1 {
    font-size: 26px;
  }
  .hero p {
    font-size: 14px;
  }
  .info-section {
    padding: 40px 20px;
  }
  .info-section h2 {
    font-size: 20px;
  }
  .info-section p {
    font-size: 14px;
  }
}
    header {
      background: var(--primary);
      color: white;
      padding: 1rem 0;
      text-align: center;
      font-weight: 700;
      font-size: 1.8rem;
      letter-spacing: 1px;
      box-shadow: var(--card-shadow);
    }
    .hero {
      background: linear-gradient(rgba(255,127,0,0.5), rgba(255,127,0,0.5)), url('https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80') center/cover no-repeat;
      height: 320px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      padding: 0 1rem;
      border-radius: 0 0 20px 20px;
      box-shadow: inset 0 0 0 1000px rgba(255,127,0,0.4);
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 900;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
      max-width: 900px;
      margin: 0 auto;
    }
    main {
      flex-grow: 1;
      max-width: 900px;
      margin: 2rem auto;
      background: var(--light);
      padding: 2rem;
      border-radius: 12px;
      box-shadow: var(--card-shadow);
    }
    main h2 {
      color: var(--primary-dark);
      font-size: 2rem;
      margin-bottom: 1rem;
      text-align: center;
    }
    main p {
      font-size: 1.1rem;
      margin-bottom: 1.25rem;
      color: var(--dark);
      text-align: justify;
    }
    main p strong {
      color: var(--primary);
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


  <header>Pet Paradise</header>
  <section class="hero" role="img" aria-label="Happy pets in a sunny garden">
    <h1>About Us - Dedicated to Finding Loving Homes for Pets</h1>
  </section>
  <main>
    <h2>Our Story</h2>
    <p><strong>Pet Paradise</strong> was founded in 2010 with a mission to connect loving families with pets in need. We are a family-owned adoption center committed to providing every animal with the care, love, and attention they deserve.</p>
    <p>We collaborate with certified breeders and rescue organizations to ensure all our pets are healthy, vaccinated, and ready to join your family. Our dedicated team of veterinarians and animal care specialists work tirelessly to maintain the highest standards of animal welfare.</p>
    <p>Adopting a pet from Pet Paradise means saving a life and gaining a loyal companion who will bring joy and happiness to your home for years to come. We believe every pet deserves a loving home, and every family deserves a furry friend.</p>
    <p>Join us in our journey to reduce pet homelessness and create happy families. Together, we can make a difference.</p>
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
</body>
</html>