<?php
session_start();
include 'db.php';

/* ===== GET SELECTED OWNER ===== */
$selected_owner_id = null;

if(isset($_GET['owner_id'])) {
    $selected_owner_id = $_GET['owner_id'];
}

/* ===== DELETE OWNER ===== */
if(isset($_GET['delete_owner']) && isset($_GET['owner_id'])) {
    $oid = $_GET['owner_id'];

    $conn->query("DELETE FROM vehicles WHERE owner_id='$oid'");
    $conn->query("DELETE FROM owners WHERE owner_id='$oid'");

    header("Location: my_records.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Owner Records - RTO Portal</title>
<link rel="stylesheet" href="style.css">
<style>
.container {
    width: 90%;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 6px;
}

select {
    padding: 8px;
    width: 300px;
}

.table-title {
    margin-top: 30px;
    color: #0b3d91;
}

.action-btn {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 13px;
}

.edit-btn {
    background: #ffc107;
    color: black;
}

.delete-btn {
    background: #dc3545;
    color: white;
}
</style>
</head>

<body>

<header class="main-header">
    <div class="logo">
        <span>Government of India | RTO Owner Records</span>
    </div>
    <div class="nav-buttons">
        <a href="index.php" class="btn">Back to Home</a>
    </div>
</header>

<div class="container">

<h2>Select Owner</h2>

<form method="GET">
    <select name="owner_id" onchange="this.form.submit()">
        <option value="">-- Select Owner --</option>

        <?php
        $owners = $conn->query("SELECT * FROM owners");

        while($row = $owners->fetch_assoc()) {
            $selected = ($selected_owner_id == $row['owner_id']) ? "selected" : "";
            echo "<option value='".$row['owner_id']."' $selected>
                    ".$row['full_name']." (".$row['email'].")
                  </option>";
        }
        ?>
    </select>
</form>

<?php
if($selected_owner_id) {

    $owner = $conn->query("SELECT * FROM owners WHERE owner_id='$selected_owner_id'")->fetch_assoc();
?>

<h2 class="table-title">Owner Details</h2>

<table border="1" width="100%" cellpadding="10">
<tr>
    <th>Full Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Address</th>
    <th>Aadhar</th>
    <th>Action</th>
</tr>

<tr>
    <td><?= $owner['full_name']; ?></td>
    <td><?= $owner['phone']; ?></td>
    <td><?= $owner['email']; ?></td>
    <td><?= $owner['address']; ?></td>
    <td><?= $owner['aadhar_number']; ?></td>
    <td>
        <a href="owner.php?id=<?= $owner['owner_id']; ?>" class="action-btn edit-btn">Edit</a>
        <a href="my_records.php?delete_owner=1&owner_id=<?= $owner['owner_id']; ?>"
           onclick="return confirm('Are you sure?');"
           class="action-btn delete-btn">Delete</a>
    </td>
</tr>
</table>

<?php
}
?>

</div>

<footer>
    <p style="text-align:center; padding:20px;">
        © <?php echo date("Y"); ?> Ministry of Road Transport & Highways
    </p>
</footer>

</body>
</html>