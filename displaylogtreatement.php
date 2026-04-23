<?php
include("connection.php");
$sql = "SELECT * FROM log_treatement";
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
        <th>Pet</th>
        <th>Doctor</th>
        <th>Treatement Date</th>
        <th>Treatement Type</th>
        <th>Details</th>
        <th>Medication</th>
        <th>Appointment</th>
     </tr>

     <?php
     while($data = mysqli_fatech_assoc($result)){
        echo "<tr>
                 <td>{$data['treatement_id']}</td>
                 <td>{$data['select_pet']}</td>
                 <td>{$data['select_doctor']}</td>
                 <td>{$data['treatement_date']}</td>
                 <td>{$data['treatement_type']}</td>
                 <td>{$data['treatement_details']}</td>
                 <td>{$data['medication']}</td>
                 <td>{$data['next_appointment']}</td>
                 <td>
                 <a href='updatetreatement.php?id={$data['treatement_id']}'>Update</a>
                  <a href='deletetreatement.php?id={$data['treatement_id']}'>Delete</a>      
                  </td>
        </tr>";
     }
     ?>
    </table>
</body>
</html>