<?php
session_start();
include("config.php");
include("head.php");

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<h3>Access Denied. Staff Only.</h3>";
    exit();
}

echo "<h2>Welcome, Staff Member!</h2>";
echo "<p>You are logged in as: " . $_SESSION['email'] . "</p>";

echo "<ul>
    <li><a href='diagnosis.php'>Enter Diagnosis</a></li>
    <li><a href='medications.php'>Enter Medications</a></li>
    <li><a href='treatment.php'>Enter Treatment</a></li>
    <li><a href='logout.php'>Logout</a></li>
</ul>";
?>
