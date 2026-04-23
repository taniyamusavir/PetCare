<?php
include("connection.php");
$id = $_GET['id'];
$sql = "DELETE FROM pet_treatement WHERE pet_treatement_id = '$id'";
$_result = mysqli_query($conn, $sql);
if($_result){
    header('location:displyviewmedical.php');
}
else{
    echo "Error" . mysqli_error($conn);
}
?>