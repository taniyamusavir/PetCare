<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PetCare Navbar</title>
  <!-- Font Awesome CDN for footer icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-dark: #e65c00;
      --primary-light: #ffb380;
      --primary: #ff7f32;
      --transition: all 0.3s ease;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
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
      background: url("home\ hero\ image1.avif") no-repeat center center/cover;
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
/* Reviews Section */
.reviews-section {
  background: #fff;
  color: #0b1220;
  padding: 60px 20px;
  text-align: center;
}
.reviews-wrap {
  max-width: 1100px;
  margin: 0 auto;
}
.reviews-section h2 {
  font-size: 28px;
  margin-bottom: 40px;
  font-weight: 700;
  color: #ff7f32; /* theme orange */
}
.reviews-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
.review-card {
  background: #fdf4ec;
  border-radius: 14px;
  padding: 20px;
  box-shadow: 0 8px 20px rgba(2,6,23,0.08);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.review-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 30px rgba(2,6,23,0.12);
}
.review-card img {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  margin-bottom: 16px;
  object-fit: cover;
}
.review-text {
  font-size: 16px;
  line-height: 1.6;
  margin-bottom: 12px;
  color: #333;
}
.review-author {
  font-size: 14px;
  font-weight: 600;
  color: #ff7f32;
}

/* Responsive */
@media (max-width: 1000px) {
  .reviews-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (max-width: 640px) {
  .reviews-grid {
    grid-template-columns: 1fr;
  }
  .reviews-section h2 {
    font-size: 22px;
  }
  .review-text {
    font-size: 14px;
  }
}
/* Footer */
        footer {
            background: orange;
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
          <a href="managea ppointments.php">Manage Appointments Page</a>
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

  <section class="hero">
    <div class="hero-content">
      <h1>Welcome to PetCare</h1>
      <p>Because every pet deserves love & care </p>
      <a href="adopt.php">
      <button>Adopt Now!</button>
    </a>
    </div>
  </section>
  <!-- Info Section under Hero -->
<section class="info-section">
  <div class="info-wrap">
    <h2>Your furry friend’s home away from home:</h2>
    <p>
      We offer doggie daycare, overnight dog boarding, a dog grooming salon, and puppy training. 
      Located in the South End of Boston, we are easy to access from 93, The Mass Pike, and Logan Airport. 
      With certified dog trainers on staff and 24-hour supervised care 365 days a year, you know your dog is 
      always in a safe and loving environment. Check out our services below to see what fits your needs.
    </p>
  </div>
</section>
<!-- Contact / Buy Buttons -->
  <div class="contact-buttons">
    <a href="mailto:info@petcare.com" class="btn-contact">📧 Email Us</a>
    <a href="tel:+1234567890" class="btn-contact">📞 Call Now</a>
    <a href="https://wa.me/1234567890" target="_blank" class="btn-contact">💬 WhatsApp</a>
    <a href="adopt.php" class="btn-contact">Adopt Now</a>
  </div>
</section>
<!-- Reviews Section -->
<section class="reviews-section">
  <div class="reviews-wrap">
    <h2>What Pet Owners Say</h2>
    <div class="reviews-grid">
      
      <div class="review-card">
        <img src="person1.jpg" alt="Owner 1">
        <p class="review-text">“PetCare has been a life saver! I booked my dog's grooming and everything was so smooth. Highly recommend.”</p>
        <p class="review-author">— Sarah M. & Bella 🐶</p>
      </div>

      <div class="review-card">
        <img src="person2.jpeg" alt="Owner 2">
        <p class="review-text">“The boarding service is wonderful. My cat felt safe and loved even when I was away for a week.”</p>
        <p class="review-author">— James P. & Luna 🐱</p>
      </div>

      <div class="review-card">
        <img src="person3.jpeg" alt="Owner 3">
        <p class="review-text">“Easy appointments and trustworthy vets. PetCare really cares about pets and owners alike.”</p>
        <p class="review-author">— Emily R. & Max 🐾</p>
      </div>

      <div class="review-card">
        <img src="person5.jpg" alt="Owner 4">
        <p class="review-text">“I used PetCare’s puppy training program. My little Cooper is so well-behaved now. Great trainers!”</p>
        <p class="review-author">— Daniel S. & Cooper 🐕</p>
      </div>

      <div class="review-card">
        <img src="person4.jpeg" alt="Owner 5">
        <p class="review-text">“The 24-hour supervision gave me peace of mind. I know Daisy is always safe and cared for.”</p>
        <p class="review-author">— Laura K. & Daisy 🐩</p>
      </div>

      <div class="review-card">
        <img src="owner3.jpeg" alt="Owner 6">
        <p class="review-text">“Adopting through PetCare was so easy! The shelter coordination was amazing. Thank you!”</p>
        <p class="review-author">— Michael B. & Rocky 🐕</p>
      </div>

    </div>
  </div>
</section>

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
    const menuToggle = document.getElementById("menu-toggle");
    const navLinks = document.getElementById("nav-links");

    menuToggle.addEventListener("click", () => {
      navLinks.classList.toggle("active");
    });
  </script>
  
</body>
</html>
