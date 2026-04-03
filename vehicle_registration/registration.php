<?php
include 'db.php';

$current_date = date("Y-m-d");
$expiry_date = date("Y-m-d", strtotime("+15 years"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicle Registration - RTO Portal</title>

<style>
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #eef2f7;
}

/* Top Government Header */
.top-bar {
    background-color: #0b3d91;
    color: white;
    padding: 18px;
    text-align: center;
    font-size: 22px;
    font-weight: bold;
}

.sub-bar {
    background-color: #ff9933;
    color: white;
    padding: 8px;
    text-align: center;
    font-size: 14px;
}

/* Main Card */
.container {
    width: 55%;
    margin: 50px auto;
    background: white;
    padding: 35px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #0b3d91;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}

select, input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input[readonly] {
    background-color: #f1f1f1;
}

button {
    background-color: #0b3d91;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 4px;
    width: 100%;
    font-weight: bold;
    cursor: pointer;
    font-size: 15px;
}

button:hover {
    background-color: #062d6f;
}

.footer {
    text-align: center;
    padding: 12px;
    background-color: #0b3d91;
    color: white;
    margin-top: 50px;
    font-size: 12px;
}

.back-btn {
    text-decoration: none;
    background: white;
    color: #0b3d91;
    padding: 8px 16px; /* same size as owner.php */
    border-radius: 4px;
    font-weight: bold;
    font-size: 15px;
    position: relative;
    top: -5px; /* moves it slightly up */
}

.back-btn:hover {
    background-color: #ff9933;
    color: white;
}

</style>

</head>
<body>

<div class="top-bar">
    Government of India | Regional Transport Office
    <a href="index.php" class="back-btn" style="float:right;">Back to Home</a>
</div>


<div class="sub-bar">
    Vehicle Registration Portal – Initial Validity: 15 Years
</div>

<div class="container">

<h2>Vehicle Registration Application</h2>

<form method="POST" action="registration_insert.php">

<div class="form-group">
<label>Select Vehicle Registration Number</label>
<select name="vehicle_id" id="vehicle_select" required>
<option value="">-- Select Registration Number --</option>

<?php
$result = $conn->query("SELECT vehicle_id, registration_no, vehicle_type FROM vehicles");

while($row = $result->fetch_assoc()){
    echo "<option value='".$row['vehicle_id']."' 
            data-type='".$row['vehicle_type']."'>
            ".$row['registration_no']."
          </option>";
}
?>

</select>
</div>

<div class="form-group">
<label>Registration Date</label>
<input type="text" value="<?php echo $current_date; ?>" readonly>
</div>

<div class="form-group">
<label>Expiry Date (After 15 Years)</label>
<input type="text" value="<?php echo $expiry_date; ?>" readonly>
</div>

<div class="form-group">
<label>Initial Registration Fee (₹)</label>
<input type="text" id="amount" name="amount" readonly placeholder="Amount will appear after selecting vehicle">
</div>

<button type="submit">Proceed to Payment</button>

</form>

</div>

<div class="footer">
© 2026 Ministry of Road Transport & Highways | All Rights Reserved
</div>

<script>
document.getElementById("vehicle_select").addEventListener("change", function() {

    var selectedOption = this.options[this.selectedIndex];
    var type = selectedOption.getAttribute("data-type");
    var amountField = document.getElementById("amount");

    if(type === "Two Wheeler") {       // matches your DB
        amountField.value = 3000;
    } 
    else if(type === "Car") {
        amountField.value = 5000;
    } 
    else if(type === "Heavy Vehicle") {
        amountField.value = 8000;
    } 
    else {
        amountField.value = "";
    }

});

</script>

</body>
</html>
