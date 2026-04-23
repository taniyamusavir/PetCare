<!-- Pets Page -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Our Pets - Pet Paradise</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    /* Navbar */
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
      padding: 2rem 1rem;
    }
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    h1 {
      color: var(--primary);
      font-size: 2.5rem;
      margin-bottom: 2rem;
      text-align: center;
    }
    .pets-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill,minmax(280px,1fr));
      gap: 1.5rem;
    }
    .pet-card {
      background: var(--light);
      border-radius: 12px;
      box-shadow: var(--card-shadow);
      overflow: hidden;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
    }
    .pet-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(255,127,0,0.3);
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
      padding: 1rem 1.5rem 1.5rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .pet-name {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--primary-dark);
      margin-bottom: 0.3rem;
    }
    .pet-meta {
      display: flex;
      justify-content: space-between;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
      color: var(--gray);
      font-style: italic;
    }
    .pet-price {
      font-weight: 700;
      color: var(--primary);
      font-size: 1.1rem;
    }
    .pet-breed {
      margin-bottom: 0.8rem;
      color: var(--gray);
      font-style: italic;
    }
    .pet-description {
      font-size: 0.9rem;
      color: var(--dark);
      flex-grow: 1;
      margin-bottom: 1rem;
    }
    .btn {
      background: var(--primary);
      color: white;
      border: none;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      text-align: center;
      text-decoration: none;
      transition: var(--transition);
      display: inline-block;
      font-size: 1rem;
    }
    .btn:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(255,127,0,0.3);
    }
    .btn-secondary {
      background: transparent;
      border: 2px solid var(--primary);
      color: var(--primary);
      margin-left: 0.5rem;
    }
    .btn-secondary:hover {
      background: var(--primary);
      color: white;
    }
    .pet-actions {
      display: flex;
      justify-content: flex-start;
      gap: 0.5rem;
    }
    @media (max-width: 768px) {
      .pets-grid {
        grid-template-columns: 1fr 1fr;
      }
    }
    @media (max-width: 480px) {
      .pets-grid {
        grid-template-columns: 1fr;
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

  <div class="container">
    <h1>Our Available Pets</h1>
    <div class="pets-grid">
      <!-- Pet 1 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&auto=format&fit=crop&w=612&q=80" alt="Golden Retriever Puppy" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Buddy</h2>
            <div class="pet-meta">
              <span>Dog</span>
              <span>Golden Retriever</span>
            </div>
            <div class="pet-price">$850</div>
            <p class="pet-description">Playful and energetic puppy, vaccinated and microchipped.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
            
          </div>
        </div>
      </div>

      <!-- Pet 2 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=435&q=80" alt="Orange Tabby Cat" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Simba</h2>
            <div class="pet-meta">
              <span>Cat</span>
              <span>Orange Tabby</span>
            </div>
            <div class="pet-price">$350</div>
            <p class="pet-description">Affectionate cat, neutered and litter-trained.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
            
          </div>
        </div>
      </div>

      <!-- Pet 3 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=464&q=80" alt="German Shepherd Dog" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Rex</h2>
            <div class="pet-meta">
              <span>Dog</span>
              <span>German Shepherd</span>
            </div>
            <div class="pet-price">$950</div>
            <p class="pet-description">Intelligent and loyal, trained in basic obedience.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
    
          </div>
        </div>
      </div>

      <!-- Pet 4 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="home hero image4.jpg" alt="Siamese Cat" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Luna</h2>
            <div class="pet-meta">
              <span>Cat</span>
              <span>Siamese</span>
            </div>
            <div class="pet-price">$450</div>
            <p class="pet-description">Playful and vocal kitten, great with other pets.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
            
          </div>
        </div>
      </div>

      <!-- Pet 5 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="https://images.unsplash.com/photo-1522926193341-e9ffd686c60f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" alt="Parakeet Bird" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Skye</h2>
            <div class="pet-meta">
              <span>Bird</span>
              <span>Parakeet</span>
            </div>
            <div class="pet-price">$120</div>
            <p class="pet-description">Cheerful parakeet, hand-tamed with starter cage included.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
            
          </div>
        </div>
      </div>

      <!-- Pet 6 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="rio.avif" alt="Rabbit" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Rio</h2>
            <div class="pet-meta">
              <span>Maccao</span>
              <span>Holland Lop</span>
            </div>
            <div class="pet-price">$75</div>
            <p class="pet-description">Adorable bunny, litter-trained and social.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
            
          </div>
        </div>
      </div>

      <!-- Pet 7 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="download (1).jpg" alt="Beagle Dog" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Bella</h2>
            <div class="pet-meta">
              <span>Dog</span>
              <span>Beagle</span>
            </div>
            <div class="pet-price">$700</div>
            <p class="pet-description">Friendly and curious, great with kids and other pets.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
          
          </div>
        </div>
      </div>

      <!-- Pet 8 -->
      <div class="pet-card">
        <div class="pet-image">
          <img src="home hero image3.avif" alt="Persian Cat" />
        </div>
        <div class="pet-info">
          <div>
            <h2 class="pet-name">Misty</h2>
            <div class="pet-meta">
              <span>Mouse</span>
              <span>American</span>
            </div>
            <div class="pet-price">$600</div>
            <p class="pet-description">Calm and affectionate Persian cat, perfect lap companion.</p>
          </div>
          <div class="pet-actions">
            <a href="adopt.php" class="btn">Adopt Now</a>
            
          </div>
        </div>
      </div>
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
