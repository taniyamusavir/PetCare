<?php
include("connection.php");
$sql = "SELECT * FROM login";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table class="table table-bordered table-dark">
     <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone Number</th>
        <th>Pet Type</th>
        <th>Img</th>
     </tr>

     <?php
     while($data = mysqli_fetch_assoc($result)){
        echo "<tr>
                 <td>{$data['id']}</td>
                 <td>{$data['full_name']}</td>
                 <td>{$data['email']}</td>
                 <td>{$data['phone_number']}</td>
                 <td>{$data['password']}</td>
                 <td>{$data['login_pet_type']}</td>
                 <td>{$data['img']}</td>
                 <td>
                 <a href='updateregister.php?id={$data['id']}'>Update</a>
                  <a href='deleteregister.php?id={$data['id']}'>Delete</a>      
                  </td>
        </tr>";
     }
     ?>
    </table>
</body>
</html>