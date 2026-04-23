<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PetCare Signup</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, orange, #fff);
    }

    .signup-card {
      width: 100%;
      max-width: 450px;
      background: white;
      border-radius: 15px;
      padding: 40px 30px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    .signup-card img {
      width: 80px;
      margin-bottom: 15px;
    }

    .signup-card h2 {
      color: orange;
      margin-bottom: 10px;
    }

    .signup-card p {
      color: #666;
      font-size: 14px;
      margin-bottom: 25px;
    }

    .form-group {
      text-align: left;
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
      color: #333;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: 0.3s;
    }

    .form-group input:focus {
      border: 1px solid orange;
      outline: none;
      box-shadow: 0 0 5px rgba(255,165,0,0.4);
    }

    .signup-btn {
      width: 100%;
      padding: 12px;
      background: orange;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
      margin-top: 10px;
    }

    .signup-btn:hover {
      background: darkorange;
    }

    .extra-links {
      margin-top: 20px;
      font-size: 14px;
    }

    .extra-links a {
      color: orange;
      text-decoration: none;
      margin: 0 5px;
    }

    .extra-links a:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      font-size: 13px;
      margin-top: -8px;
      margin-bottom: 10px;
      display: none;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 500px) {
      .signup-card {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  
  <div class="signup-card">
    <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" alt="PetCare Logo">
    <h2>Create Account 🐾</h2>
    <p>Join PetCare and take better care of your pets.</p>

    <form id="signupForm">
      <div class="form-group">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" placeholder="Enter your full name" required>
        <div class="error" id="nameError">Name must be at least 3 characters.</div>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" placeholder="Enter your email" required>
        <div class="error" id="emailError">Enter a valid email address.</div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" placeholder="Enter your password" required>
        <div class="error" id="passwordError">Password must be at least 6 characters.</div>
      </div>

      <div class="form-group">
        <label for="confirmPassword">Confirm Password</label>
        <input type="password" id="confirmPassword" placeholder="Re-enter your password" required>
        <div class="error" id="confirmError">Passwords do not match.</div>
      </div>

      <button type="submit" class="signup-btn">Sign Up</button>

      <div class="extra-links">
        <p>Already have an account? <a href="login.php">Login</a></p>
      </div>
    </form>
  </div>

  <script>
    const form = document.getElementById("signupForm");
    const nameInput = document.getElementById("fullname");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const confirmInput = document.getElementById("confirmPassword");

    form.addEventListener("submit", function(e) {
      e.preventDefault();
      let valid = true;

      // Hide errors
      document.querySelectorAll(".error").forEach(err => err.style.display = "none");

      if (nameInput.value.trim().length < 3) {
        document.getElementById("nameError").style.display = "block";
        valid = false;
      }

      const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
      if (!emailInput.value.match(emailPattern)) {
        document.getElementById("emailError").style.display = "block";
        valid = false;
      }

      if (passwordInput.value.length < 6) {
        document.getElementById("passwordError").style.display = "block";
        valid = false;
      }

      if (passwordInput.value !== confirmInput.value) {
        document.getElementById("confirmError").style.display = "block";
        valid = false;
      }

      if (valid) {
        alert("Signup Successful 🎉");
        form.reset();
      }
    });
  </script>

</body>
</html>
