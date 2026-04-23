<?php
include("connection.php");
$id = $_GET['id'];
$sql = "SELECT * FROM pet_treatement WHERE pet_treatement_id = $id";
$esult = mysqli_query($conn,$sql);
$data = mysqli_fatech_assoc($result);

if(isset($_POST['update'])){
    $pet_name = $_POST['pet_name'];
    $pet_age = $_POST['pet_age'];
    $pet_treatement_type = $_POST['pet_treatement_type'];
    $treatement_details = $_POST['treatement_details'];
    $query = "UPDATE pet_treatement SET pet_name = '$pet_name', pet_age = '$pet_age', pet_treatement_type = '$pet_treatement_type', treatement_details = '$treatement_details' WHERE pet_treatement_id = '$id' ";
    $results = mysqli_query($conn,$query);
    if($results){
        header("location:displayviewmedical.php");
    }
    else {
       echo "record not update" . mysqli_error($conn);
    }

}
?>
    



       <!-- Main content -->
    <div class="main-content">

        <h2 class="section-title">Add Pet Treatment</h2>
        <form class="treatment-form" method="post">
            <div class="form-row">
                <div class="form-group">
                    <label name="pet_name">Pet Name</label>
                    <input type="text" placeholder="Enter Pet Name">
                </div>
                <div class="form-group">
                    <label name="pet_age">Pet Age</label>
                    <input type="number" placeholder="Enter Age">
                </div>
            </div>
            <div class="form-group">
                <label name="pet_treatement_type">Treatment Type</label>
                <select>
                    <option>Vaccination</option>
                    <option>Check-up</option>
                    <option>Dental</option>
                    <option>Surgery</option>
                </select>
            </div>
            <div class="form-group">
                <label name="treatement_description">Treatment Description</label>
                <textarea rows="4" placeholder="Describe the treatment"></textarea>
            </div>
            <button type="submit" class="btn" name="update">Submit Treatment</button>
        </form>
