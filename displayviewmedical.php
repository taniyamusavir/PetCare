<?php
include("connection.php");
$sql = "SELECT * FROM pet_treatement";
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
        <th>Pet Name</th>
        <th>Pet Age</th>
        <th>Pet Treatement Type</th>
        <th>Pet Details</th>
     </tr>

     <?php
     while($data = mysqli_fatech_assoc($result)){
        echo "<tr>
                 <td>{$data['pet_treatement_id']}</td>
                 <td>{$data['pet_name']}</td>
                 <td>{$data['pet_age']}</td>
                 <td>{$data['pet_treatement_type']}</td>
                 <td>{$data['pet_details']}</td>
                 <td>
                 <a href='updatemedical.php?id={$data['treatement_id']}'>Update</a>
                  <a href='deletemedical.php?id={$data['treatement_id']}'>Delete</a>      
                  </td>
        </tr>";
     }
     ?>
    </table>
</body>
</html>