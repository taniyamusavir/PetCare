php<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PetCare Login</title>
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

    .login-card {
      width: 100%;
      max-width: 420px;
      background: white;
      border-radius: 15px;
      padding: 40px 30px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    .login-card img {
      width: 80px;
      margin-bottom: 15px;
    }

    .login-card h2 {
      color: orange;
      margin-bottom: 10px;
    }

    .login-card p {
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

    .login-btn {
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

    .login-btn:hover {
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

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 500px) {
      .login-card {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  
  <div class="login-card">
    <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" alt="PetCare Logo">
    <h2>Welcome Back 🐾</h2>
    <p>Login to manage your pets and appointments.</p>

    <form>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" placeholder="Enter your email" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" placeholder="Enter your password" required>
      </div>

      <button type="submit" class="login-btn">Login</button>
    </form>

    <div class="extra-links">
      <p><a href="signup.php">Don't have an Account?</a> | <a href="signup.php">signup</a></p>
    </div>
  </div>

</body>
</html>
