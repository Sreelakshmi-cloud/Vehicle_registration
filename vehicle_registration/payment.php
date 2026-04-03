<?php
session_start();
include 'db.php';

$currentDate = date("Y-m-d");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicle Payment Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background:#f4f6f9;
}

.top-bar{
    background:#ff9933;
    color:white;
    text-align:center;
    padding:6px;
    font-size:13px;
}

.header{
    background:#0b3d91;
    color:white;
    padding:15px;
    text-align:center;
    font-size:20px;
    font-weight:bold;
}

.container{
    width:700px;
    margin:40px auto;
    background:white;
    padding:30px;
    border:1px solid #ccc;
}

.section-title{
    font-size:18px;
    font-weight:bold;
    border-left:5px solid #0b3d91;
    padding-left:10px;
    margin-bottom:20px;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
    font-size:14px;
}

select,input{
    width:100%;
    padding:8px;
    margin-top:5px;
    border:1px solid #999;
    font-size:14px;
}

button{
    margin-top:20px;
    padding:10px 20px;
    background:#0b3d91;
    color:white;
    border:none;
    font-size:15px;
    cursor:pointer;
}

button:hover{
    background:#062a63;
}

.qr-box{
    margin-top:20px;
    text-align:center;
    display:none;
}

.success{
    color:green;
    font-weight:bold;
    margin-top:20px;
    display:none;
    text-align:center;
}

.footer{
    text-align:center;
    font-size:12px;
    color:#555;
    margin:40px 0 20px 0;
}

.back-btn {
    text-decoration: none;
    background: white;
    color: #0b3d91;
    padding: 8px 15px; /* bigger button */
    border-radius: 4px;
    font-weight: bold;
    font-size: 15px; /* larger text */
    position: relative;
    top: -50px; /* moves button slightly up */
}

.back-btn:hover {
    background-color: #ff9933;
    color: white;
}


</style>

<script>

function updateAmount(){

    const amounts = {
        "Car":5000,
        "Two Wheeler":3000,
        "Heavy Vehicle":8000
    };

    let select = document.getElementById("registration_no");
    let selectedOption = select.options[select.selectedIndex];

    let vehicleType = selectedOption.getAttribute("data-type");

    if(vehicleType){
        document.getElementById("amount").value = amounts[vehicleType];
    }
}

function showQR(){
    let paymentMode = document.getElementById("payment_mode").value;

    if(paymentMode === "UPI"){
        document.getElementById("qrBox").style.display = "block";
    }else{
        document.getElementById("qrBox").style.display = "none";
    }
}

function completePayment(){
    document.getElementById("successMsg").style.display = "block";

    setTimeout(function(){
        window.location.href = "index.php";
    }, 3000);
}

</script>

</head>
<body>
<div class="header">
Vehicle Registration Payment Portal
</div>

<div class="top-bar">
    Ministry of Road Transport & Highways | Government of India
    <a href="index.php" class="back-btn" style="float:right;">Back to Home</a>
</div>




<div class="container">

<div class="section-title">Payment Details</div>

<form>

<label>Select Registration Number</label>
<select id="registration_no" onchange="updateAmount()" required>
<option value="">Select Registration</option>

<?php
$result = $conn->query("SELECT registration_no, vehicle_type FROM vehicles");
while($row = $result->fetch_assoc()){
    echo "<option data-type='".$row['vehicle_type']."' value='".$row['registration_no']."'>".$row['registration_no']."</option>";
}
?>

</select>

<label>Date</label>
<input type="text" value="<?php echo $currentDate; ?>" readonly>

<label>Amount (₹)</label>
<input type="text" id="amount" readonly>

<label>Payment Mode</label>
<select id="payment_mode" onchange="showQR()" required>
<option value="">Select Mode</option>
<option>UPI</option>
<option>Debit Card</option>
<option>Credit Card</option>
<option>Net Banking</option>
</select>

<div class="qr-box" id="qrBox">
<h4>Scan QR Code to Pay</h4>
<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=DummyPayment" alt="QR Code">
<br><br>
<button type="button" onclick="completePayment()">I Have Completed Payment</button>
</div>

<div class="success" id="successMsg">
Payment Successful ✅ <br>
Redirecting to Home Page...
</div>

</form>

</div>

<div class="footer">
© <?php echo date("Y"); ?> Government of India | All Rights Reserved
</div>

</body>
</html>
