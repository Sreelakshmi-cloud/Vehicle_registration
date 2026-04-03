<?php
session_start();
include 'db.php';
$currentYear = date("Y");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicle Registration Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #eef2f7;
}

/* Government Header */
.top-bar {
    background-color: #0b3d91;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.top-bar h1 {
    margin: 0;
    font-size: 20px;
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
    width:750px;
    margin:40px auto;
    background:white;
    padding:30px;
    border:1px solid #ccc;
    position:relative;
}

.back-btn {
    text-decoration: none;
    background: white;
    color: #0b3d91;
    padding: 8px 16px;
    border-radius: 4px;
    font-weight: bold;
}

.back-btn:hover {
    background-color: #ff9933;
    color: white;
}

.sub-bar {
    background-color: #ff9933;
    color: white;
    padding: 8px;
    text-align: center;
    font-size: 14px;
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
    margin-top:25px;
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

.footer{
    text-align:center;
    font-size:12px;
    color:#555;
    margin:40px 0 20px 0;
}
</style>

<script>
// (Your existing JS remains unchanged)
const data = {

"Car":{
    "Maruti":["Swift","Baleno"],
    "Hyundai":["Creta","i20"],
    "Toyota":["Innova","Fortuner"]
},

"Two Wheeler":{
    "Yamaha":["R15","FZ"],
    "Honda":["Shine","Activa"],
    "Royal Enfield":["Classic 350","Hunter"]
},

"Heavy Vehicle":{
    "Tata":["LPT 1613","Signa 4825"],
    "Ashok Leyland":["Dost","Boss"]
}

};

const colors = {

"Swift":["White","Black","Red"],
"Baleno":["Blue","Grey","Silver"],
"Creta":["White","Black","Blue"],
"i20":["Red","Grey"],
"Innova":["White","Silver"],
"Fortuner":["Black","White"],

"R15":["Blue","Black"],
"FZ":["Red","Grey"],
"Shine":["Black","Red"],
"Activa":["White","Blue"],
"Classic 350":["Black","Green"],
"Hunter":["Red","White"],

"LPT 1613":["White"],
"Signa 4825":["Yellow"],
"Dost":["White"],
"Boss":["Blue"]

};

function loadBrands(){
    let type = document.getElementById("vehicle_type").value;
    let brandSelect = document.getElementById("brand");
    brandSelect.innerHTML = "<option value=''>Select Brand</option>";

    if(data[type]){
        for(let brand in data[type]){
            brandSelect.innerHTML += `<option value="${brand}">${brand}</option>`;
        }
    }

    document.getElementById("model").innerHTML = "<option value=''>Select Model</option>";
    document.getElementById("color").innerHTML = "<option value=''>Select Color</option>";
}

function loadModels(){
    let type = document.getElementById("vehicle_type").value;
    let brand = document.getElementById("brand").value;
    let modelSelect = document.getElementById("model");
    modelSelect.innerHTML = "<option value=''>Select Model</option>";

    if(data[type] && data[type][brand]){
        data[type][brand].forEach(model=>{
            modelSelect.innerHTML += `<option value="${model}">${model}</option>`;
        });
    }

    document.getElementById("color").innerHTML = "<option value=''>Select Color</option>";
}

function loadColors(){
    let model = document.getElementById("model").value;
    let colorSelect = document.getElementById("color");
    colorSelect.innerHTML = "<option value=''>Select Color</option>";

    if(colors[model]){
        colors[model].forEach(color=>{
            colorSelect.innerHTML += `<option value="${color}">${color}</option>`;
        });
    }
}
</script>

</head>
<body>

<div class="top-bar">
    <h1>Government of India | Regional Transport Office</h1>
    <a href="index.php" class="back-btn">Back to Home</a>
</div>

<div class="sub-bar">
    Vehicle Registration Portal
</div>


<div class="container">


<div class="section-title">Vehicle Registration Details</div>

<form method="POST" action="vehicle_insert.php">

<label>Select Owner</label>
<select name="owner_id" required>
<option value="">-- Select Owner --</option> <!-- Default placeholder -->
<?php
$result = $conn->query("SELECT owner_id, full_name FROM owners");
while($row = $result->fetch_assoc()){
    echo "<option value='".$row['owner_id']."'>".$row['full_name']."</option>";
}
?>
</select>

<label>Registration Number</label>
<input type="text" 
       name="registration_no" 
       required 
       maxlength="10" 
       minlength="10" 
       pattern="[A-Za-z0-9]{10}" 
       title="Registration number must be exactly 10 alphanumeric characters">


<label>Vehicle Type</label>
<select name="vehicle_type" id="vehicle_type" onchange="loadBrands()" required>
<option value="">Select Type</option>
<option value="Car">Car</option>
<option value="Two Wheeler">Two Wheeler</option>
<option value="Heavy Vehicle">Heavy Vehicle</option>
</select>

<label>Brand</label>
<select name="brand" id="brand" onchange="loadModels()" required>
<option value="">Select Brand</option>
</select>

<label>Model</label>
<select name="model" id="model" onchange="loadColors()" required>
<option value="">Select Model</option>
</select>

<label>Fuel Type</label>
<select name="fuel_type" required>
<option value="">Select Fuel</option>
<option>Petrol</option>
<option>Diesel</option>
<option>Electric</option>
<option>CNG</option>
</select>

<label>Manufacture Year</label>
<select name="manufacture_year" required>
<option value="">Select Year</option>
<?php
for($year=$currentYear; $year>=1995; $year--){
    echo "<option value='$year'>$year</option>";
}
?>
</select>

<label>Color</label>
<select name="color" id="color" required>
<option value="">Select Color</option>
</select>

<button type="submit">Submit Application</button>

</form>

</div>

<div class="footer">
© <?php echo date("Y"); ?> Government of India | All Rights Reserved
</div>

</body>
</html>
