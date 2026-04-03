<?php
session_start();
include 'db.php';

$message = "";
$edit_mode = false;

/* ================= EDIT MODE ================= */
if(isset($_GET['edit'])) {
    $edit_mode = true;
    $owner_id = $_GET['edit'];

    $result = $conn->query("SELECT * FROM owners WHERE owner_id='$owner_id'");
    $owner = $result->fetch_assoc();
}

/* ================= REGISTER OWNER ================= */
if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $aadhar = $_POST['aadhar'];

    if(!preg_match("/^[0-9]{12}$/", $aadhar)) {
        $message = "<div class='error-msg'>Aadhar number must be exactly 12 digits.</div>";
    } else {

        $sql = "INSERT INTO owners (full_name, phone, email, address, aadhar_number)
                VALUES ('$name', '$phone', '$email', '$address', '$aadhar')";

        if($conn->query($sql) === TRUE) {

            $_SESSION['owner_id'] = $conn->insert_id;
            header("Location: index.php");
            exit();

        } else {
            $message = "<div class='error-msg'>Error: ".$conn->error."</div>";
        }
    }
}

/* ================= UPDATE OWNER ================= */
if(isset($_POST['update'])) {

    $id = $_POST['owner_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $aadhar = $_POST['aadhar'];

    if(!preg_match("/^[0-9]{12}$/", $aadhar)) {
        $message = "<div class='error-msg'>Aadhar number must be exactly 12 digits.</div>";
    } else {

        $conn->query("UPDATE owners SET
            full_name='$name',
            phone='$phone',
            email='$email',
            address='$address',
            aadhar_number='$aadhar'
            WHERE owner_id='$id'
        ");

        header("Location: my_records.php?owner_id=".$id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $edit_mode ? "Edit Owner - RTO Portal" : "Owner Registration - RTO Portal"; ?></title>
<meta charset="UTF-8">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #eef2f7;
}

/* Header */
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

/* Form */
.container {
    width: 45%;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #0b3d91;
    margin-bottom: 20px;
}

label {
    font-weight: 600;
    display: block;
    margin-top: 15px;
}

input, textarea {
    width: 100%;
    padding: 9px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input:focus, textarea:focus {
    border-color: #0b3d91;
    outline: none;
}

button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background-color: #0b3d91;
    color: white;
    border: none;
    border-radius: 4px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background-color: #062d6f;
}

.error-msg {
    background: #ffe5e5;
    color: red;
    padding: 10px;
    border-radius: 4px;
    text-align: center;
    margin-bottom: 10px;
}

.footer {
    margin-top: 60px;
    background-color: #0b3d91;
    color: white;
    text-align: center;
    padding: 10px;
    font-size: 12px;
}
</style>
</head>

<body>

<div class="top-bar">
    <h1>Government of India | Regional Transport Office</h1>
    <a href="index.php" class="back-btn">Back to Home</a>
</div>

<div class="sub-bar">
    <?php echo $edit_mode ? "Edit Owner Details" : "Owner Registration Portal"; ?>
</div>

<div class="container">

<h2><?php echo $edit_mode ? "Update Owner Information" : "Owner Registration Form"; ?></h2>

<?php echo $message; ?>

<form method="POST">

<?php if($edit_mode): ?>
<input type="hidden" name="owner_id" value="<?= $owner['owner_id']; ?>">
<?php endif; ?>

<label>Full Name</label>
<input type="text" name="name"
value="<?= $edit_mode ? $owner['full_name'] : '' ?>" required>

<label>Phone Number</label>
<input type="text" name="phone"
value="<?= $edit_mode ? $owner['phone'] : '' ?>" required>

<label>Email Address</label>
<input type="email" name="email"
value="<?= $edit_mode ? $owner['email'] : '' ?>">

<label>Residential Address</label>
<textarea name="address"><?= $edit_mode ? $owner['address'] : '' ?></textarea>

<label>Aadhar Number</label>
<input type="text"
       name="aadhar"
       id="aadhar"
       maxlength="12"
       pattern="\d{12}"
       value="<?= $edit_mode ? $owner['aadhar_number'] : '' ?>"
       placeholder="Enter 12-digit Aadhar"
       required>

<small id="counter">0 / 12 digits</small>

<?php if($edit_mode): ?>
<button type="submit" name="update">Update Owner</button>
<?php else: ?>
<button type="submit" name="submit">Register Owner</button>
<?php endif; ?>

</form>

</div>

<div class="footer">
© <?php echo date("Y"); ?> Ministry of Road Transport & Highways | All Rights Reserved
</div>

<script>
const aadharInput = document.getElementById("aadhar");
const counter = document.getElementById("counter");

aadharInput.addEventListener("input", function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 12) {
        this.value = this.value.slice(0, 12);
    }
    counter.textContent = this.value.length + " / 12 digits";
});
</script>

</body>
</html>