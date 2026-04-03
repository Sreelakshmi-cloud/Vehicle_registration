<?php
session_start();
include 'db.php';

// Prevent browser caching of this page
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies

$error = '';

// If RTO is already logged in, redirect immediately
if(isset($_SESSION['rto_id'])) {
    header("Location: view.php");
    exit();
}

// Handle login
if(isset($_POST['login'])) {
    $rto_id = $_POST['rto_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM rto_users WHERE rto_id=? AND password=?");
    $stmt->bind_param("ss", $rto_id, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $_SESSION['rto_id'] = $rto_id; // set session
        header("Location: view.php"); // redirect to view.php
        exit();
    } else {
        $error = "Invalid RTO ID or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>RTO Login Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin:0; font-family: Arial,sans-serif; background-color:#eef2f7; }
        .top-bar { background-color:#0b3d91; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
        .top-bar h1 { margin:0; font-size:20px; }
        .back-btn { text-decoration:none; background:white; color:#0b3d91; padding:8px 16px; border-radius:4px; font-weight:bold; font-size:15px; }
        .back-btn:hover { background-color:#ff9933; color:white; }
        .sub-bar { background-color:#ff9933; color:white; padding:8px; text-align:center; font-size:14px; }
        .container { width:400px; margin:50px auto; background:white; padding:30px; border:1px solid #ccc; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#0b3d91; margin-bottom:20px; }
        label { display:block; font-weight:bold; margin-top:15px; font-size:14px; }
        input { width:100%; padding:8px; margin-top:5px; border:1px solid #999; font-size:14px; border-radius:4px; }
        button { margin-top:20px; padding:10px 20px; background:#0b3d91; color:white; border:none; font-size:15px; cursor:pointer; width:100%; border-radius:4px; }
        button:hover { background:#062a63; }
        .error { color:red; margin-top:15px; text-align:center; }
        .footer { text-align:center; font-size:12px; color:#555; margin:40px 0 20px 0; }
    </style>
</head>
<body>

<div class="top-bar">
    <h1>Government of India | Regional Transport Office</h1>
    <a href="index.php" class="back-btn">Back to Home</a>
</div>

<div class="sub-bar">RTO Login Portal</div>

<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <label>RTO ID</label>
        <input type="text" name="rto_id" value="" autocomplete="off" required>

        <label>Password</label>
        <input type="password" name="password" value="" autocomplete="off" required>

        <button type="submit" name="login">Login</button>

        <?php if($error != ''): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
    </form>
</div>

<div class="footer">
    © <?php echo date("Y"); ?> Government of India | All Rights Reserved
</div>

</body>
</html>
