<?php
include("connection.php");
$id = $_GET['id'];
$sql = "DELETE FROM booking WHERE booking_id = '$id'";
$_result = mysqli_query($conn, $sql);
if($_result){
    header('location:displybook.php');
}
else{
    echo "Error" . mysqli_error($conn);
}
?>