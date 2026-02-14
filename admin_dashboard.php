<?php
session_start();
include("config.php");
include("head.php");

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    echo "<h3>Access Denied. Admins Only.</h3>";
    exit();
}

echo "<h2>Welcome, Admin!</h2>";
echo "<p>You are logged in as: " . $_SESSION['email'] . "</p>";

// Admin options
echo "<ul>
    <li><a href='diagnosis.php'>Manage Diagnosis</a></li>
    <li><a href='medications.php'>Manage Medications</a></li>
    <li><a href='treatment.php'>Manage Treatments</a></li>
    <li><a href='showHistory.php?pid=9'>View Patient History</a></li>
    <li><a href='logout.php'>Logout</a></li>
</ul>";
?>
