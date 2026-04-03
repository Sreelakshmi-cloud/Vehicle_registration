<?php
include 'db.php';

if(isset($_POST['owner_id'])){

    $owner_id = $_POST['owner_id'];
    $registration_no = $_POST['registration_no'];
    $vehicle_type = $_POST['vehicle_type'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $fuel_type = $_POST['fuel_type'];
    $manufacture_year = $_POST['manufacture_year'];
    $color = $_POST['color'];

    $sql = "INSERT INTO vehicles 
            (owner_id, registration_no, vehicle_type, brand, model, fuel_type, manufacture_year, color)
            VALUES 
            ('$owner_id', '$registration_no', '$vehicle_type', '$brand', '$model', '$fuel_type', '$manufacture_year', '$color')";

    if($conn->query($sql) === TRUE){

        // ✅ Redirect to vehicle registration page
        header("Location: registration.php");
        exit();

    } else {
        echo "Error: " . $conn->error;
    }
}
?>
