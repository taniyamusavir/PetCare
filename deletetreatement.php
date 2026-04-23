<?php
include("connection.php");
$id = $_GET['id'];
$sql = "DELETE FROM log_treatement WHERE treatement_id = '$id'";
$_result = mysqli_query($conn, $sql);
if($_result){
    header('location:displylogtreatement.php');
}
else{
    echo "Error" . mysqli_error($conn);
}
?>