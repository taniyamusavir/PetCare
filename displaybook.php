<?php
include("connection.php");
$sql = "SELECT * FROM booking";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
    <table class="table table-bordered table-dark">
     <tr>
        <th>ID</th>
        <th>Pet Name</th>
        <th>Pet Type</th>
        <th>Service</th>
        <th>Veterinarian</th>
        <th>Date</th>
        <th>Time</th>
        <th>Additional Notes</th>
     </tr>

     <?php
     while($data = mysqli_fetch_assoc($result)){
        echo "<tr>
                 <td>{$data['booking_id']}</td>
                 <td>{$data['booking_pet_name']}</td>
                 <td>{$data['booking_pet_type']}</td>
                 <td>{$data['booking_services']}</td>
                 <td>{$data['booking_vet']}</td>
                 <td>{$data['booking_date']}</td>
                 <td>{$data['booking_time']}</td>
                 <td>{$data['booking_notes']}</td>
                 <td>
                 <a href='updatebook.php?id={$data['booking_id']}' class='btn btn-success'>Update</a>
                  <a href='deletebook.php?id={$data['booking_id']}'  class='btn btn-danger'>Delete</a>      
                  </td>
        </tr>";
     }
     ?>
    </table>
</body>
</html>