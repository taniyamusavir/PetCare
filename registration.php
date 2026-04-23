<?php
include('connection.php');

if(isset($_POST['submit'])){
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone_number = $_POST['phone_number'];
  $password = $_POST['password'];
  $login_pet_type = $_POST['login_pet_type'];

  
  if(isset($_FILES['pet-photo']) && $_FILES['pet-photo']['error'] == 0){
    $img = $_FILES['pet-photo']['name'];
    $temp_name = $_FILES['pet-photo']['tmp_name']; 
    move_uploaded_file($temp_name, "uploads/".$img);
  } else {
    $img = "";
  }

 
  $sql = "INSERT INTO registration (full_name, email, phone_number, password, login_pet_type, img) 
          VALUES ('$full_name','$email','$phone_number','$password','$login_pet_type','$img')";
  
  $result = mysqli_query($conn, $sql);

  if($result){
    header('Location: displayregister.php');
    exit();
  } else {
    echo "Database error: " . mysqli_error($conn);
  }
}
?>

 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: orange;
            --primary-dark: #cc6600;
            
            --gray: #555;
            --transition: 0.3s;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background:transparent;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url("home\ hero\ image2.avif");
            background-repeat:no-repeat; 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .registration-container {
            width: 100%;
            max-width: 550px;
            background: transparent;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: black;
        }

        .registration-container h2 {
            text-align: center;
            color: var(--primary-dark);
            margin-bottom: 2rem;
        }

        form {
            display: flex;
            flex-direction: column;
            background-color: transparent;
            
        }

        label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            
            
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"],
        select,
        input[type="file"] {
            padding: 10px;
            margin-bottom: 1.2rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="password"]:focus,
        select:focus,
        input[type="file"]:focus {
            border-color: var(--primary);
            outline: none;
        }

        .file-label {
            display: block;
            font-size: 0.9rem;
            color:black;
            margin-bottom: 0.3rem;
        }

        .btn-register {
            background: orange;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
        }

        .btn-register:hover {
            background: var(--primary-dark);
        }

        @media(max-width: 600px) {
            .registration-container {
                padding: 1.5rem;
                margin: 1rem;
            }
        }

        @media(max-width: 400px) {
            input[type="text"],
            input[type="email"],
            input[type="tel"],
            input[type="password"],
            select,
            input[type="file"] {
                font-size: 0.9rem;
            }

            .btn-register {
                padding: 10px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>

    <div class="registration-container">
        <h2>Register as a Pet Owner</h2>
        <form action="submit_registration.php" method="POST" enctype="multipart/form-data">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="full_name" placeholder="Enter your full name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone_number" placeholder="Enter your phone number" required>

            <label for="password" name="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Create a password" required>

            <label for="pet-type">Type of Pet</label>
            <select id="pet-type" name="login_pet_type" required>
                <option value="">Select pet type</option>
                <option value="dog">Dog</option>
                <option value="cat">Cat</option>
                <option value="rabbit">Rabbit</option>
                <option value="bird">Bird</option>
                <option value="other">Other</option>
            </select>

            <label class="file-label" for="pet-photo" name="img">Upload Pet Photo</label>
            <input type="file" id="pet-photo" name="pet-photo" accept="image/*" required>

            <button type="submit" class="btn-register" name="submit">Register</button>
        </form>
    </div>

</body>
</html>
