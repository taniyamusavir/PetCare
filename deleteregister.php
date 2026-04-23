<?php
include("connection.php");
$id = $_GET['id'];
$sql = "DELETE FROM login WHERE id = '$id'";
$_result = mysqli_query($conn, $sql);
if($_result){
    header('location:displyregister.php');
}
else{
    echo "Error" . mysqli_error($conn);
}
?>