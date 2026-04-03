<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to RTO login page
header("Location: rto_loginpage.php");
exit();
?>
