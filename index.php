<?php
session_start();
include("config.php");
include("head.php");




if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['email'])) {
        $_SESSION['email'] = $_COOKIE['email'];
        $_SESSION['role'] = $_COOKIE['role'];
    } else {
        echo'<a href= lofin.php > enter here for login </a> ';
        exit();
    }
}

$role = $_SESSION['role'];
$email = $_SESSION['email'];

echo "<h2>Welcome, $role</h2>";
echo "<p>You are logged in as: $email</p>";

echo "<h3>Available Actions:</h3><ul>";

if ($role == 'admin') {
    echo "
        <li><a href='showHistory.php?pid=9'>View Patient History</a></li>
        <li><a href='diagnosis.php'>Manage Diagnosis</a></li>
        <li><a href='medications.php'>Manage Medications</a></li>
        <li><a href='treatment.php'>Manage Treatments</a></li>
        <li><a href='scheduling.php'>Schedule Appointments</a></li>
        <li><a href='payments.php'>Manage Payments</a></li>
        <li><a href='addInsuranceCompany.php'>Add Insurance Company</a></li>
        <li><a href='updateInsuranceCompany.php'>Update Insurance Company</a></li>
    ";
}

if ($role == 'staff') {
    echo "
        <li><a href='diagnosis.php'>Enter Diagnosis</a></li>
        <li><a href='medications.php'>Enter Medications</a></li>
        <li><a href='treatment.php'>Enter Treatments</a></li>
        <li><a href='scheduling.php'>Schedule Appointments</a></li>
        <li><a href='showHistory.php?pid=9'>View Patient History</a></li>
    ";
}


if ($role == 'patient') {
    echo "<tr><td><a href='showHistory.php?pid=9'>View My History</a></td></tr>";
}

echo "</ul>";
echo "<br><a href='logout.php'>Logout</a>";
?>
