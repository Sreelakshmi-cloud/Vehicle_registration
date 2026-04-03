<?php
session_start();
include 'db.php';

if(!isset($_SESSION['rto_id'])) {
    header("Location: rto_login.php");
    exit();
}

/* ================= DELETE OPERATION ================= */
if(isset($_GET['delete'])) {
    $vehicle_id = $_GET['delete'];

    // Delete related registrations first
    $conn->query("DELETE FROM registrations WHERE vehicle_id='$vehicle_id'");

    // Delete vehicle
    $conn->query("DELETE FROM vehicles WHERE vehicle_id='$vehicle_id'");

    header("Location: view.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>RTO Vehicle Records</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #eef2f7;
}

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

.logout-btn {
    text-decoration: none;
    background: #ff4d4d;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    font-weight: bold;
}

.logout-btn:hover {
    background-color: #cc0000;
}

.sub-bar {
    background-color: #ff9933;
    color: white;
    padding: 8px;
    text-align: center;
}

.container {
    width: 95%;
    margin: 30px auto;
    background: white;
    padding: 20px;
    border-radius: 6px;
}

h2 {
    text-align: center;
    color: #0b3d91;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}

th {
    background-color: #0b3d91;
    color: white;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

.status-paid {
    color: green;
    font-weight: bold;
}

.status-pending {
    color: red;
    font-weight: bold;
}

.delete-btn {
    text-decoration: none;
    background: #dc3545;
    color: white;
    padding: 6px 10px;
    border-radius: 4px;
}

.delete-btn:hover {
    background: #a71d2a;
}

.footer {
    text-align: center;
    font-size: 12px;
    margin-top: 40px;
}
</style>
</head>
<body>

<div class="top-bar">
    <h1>Government of India | Regional Transport Office</h1>
    <div>
        <a href="index.php" class="back-btn">Back to Home</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="sub-bar">
Vehicle Records Portal
</div>

<div class="container">
<h2>Complete Vehicle Records</h2>

<table>
<tr>
    <th>Owner</th>
    <th>Registration No</th>
    <th>Brand</th>
    <th>Model</th>
    <th>Registration Date</th>
    <th>Expiry Date</th>
    <th>Payment Status</th>
    <th>Action</th>
</tr>

<?php
$sql = "SELECT 
            v.vehicle_id,
            o.full_name,
            v.registration_no,
            v.brand,
            v.model,
            r.registration_date,
            r.expiry_date,
            r.payment_status
        FROM vehicles v
        JOIN owners o ON v.owner_id = o.owner_id
        LEFT JOIN registrations r ON v.vehicle_id = r.vehicle_id";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {

    $statusClass = ($row['payment_status'] == 'Paid') ? 
                    "status-paid" : "status-pending";

    echo "<tr>
        <td>".$row['full_name']."</td>
        <td>".$row['registration_no']."</td>
        <td>".$row['brand']."</td>
        <td>".$row['model']."</td>
        <td>".$row['registration_date']."</td>
        <td>".$row['expiry_date']."</td>
        <td class='$statusClass'>".$row['payment_status']."</td>
        <td>
            <a href='view.php?delete=".$row['vehicle_id']."' 
               class='delete-btn'
               onclick=\"return confirm('Are you sure you want to delete this record?');\">
               Delete
            </a>
        </td>
    </tr>";
}
?>

</table>
</div>

<div class="footer">
© <?php echo date("Y"); ?> Government of India | All Rights Reserved
</div>

</body>
</html>