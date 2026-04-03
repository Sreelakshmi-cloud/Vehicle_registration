<?php
include 'db.php';

if(isset($_POST['vehicle_id']) && isset($_POST['amount'])){

    $vehicle_id = $_POST['vehicle_id'];
    $amount = $_POST['amount'];

    $date = date("Y-m-d");
    $expiry = date("Y-m-d", strtotime("+15 years"));

    $sql = "INSERT INTO registrations 
            (vehicle_id, registration_date, expiry_date, amount)
            VALUES
            ('$vehicle_id', '$date', '$expiry', '$amount')";

    if($conn->query($sql) === TRUE){

        header("Location: payment.php");
        exit();

    } else {
        echo "Error: " . $conn->error;
    }
}
?>
