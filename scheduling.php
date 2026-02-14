<?php
session_start();
include("config.php");
include("head.php");

// Login check
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['email'])) {
        $_SESSION['email'] = $_COOKIE['email'];
        $_SESSION['role'] = $_COOKIE['role'];
    } else {
        header("Location: login.php");
        exit();
    }
}

// Role restriction
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff') {
    echo "<h3>Access Denied. Admins or Staff Only.</h3>";
    exit();
}

// Handle appointment insertion
if (isset($_POST['submit'])) {
    $pid = $_POST['pid'];
    $doctorName = $_POST['doctorName'];
    $aDate = $_POST['aDate'];
    $aTime = $_POST['aTime'];

    $sql_insert = "INSERT INTO appointments (pid, doctorName, aDate, aTime)
                   VALUES ('$pid', '$doctorName', '$aDate', '$aTime')";
    $res = mysqli_query($conn, $sql_insert);

    if ($res) {
        echo "<p style='color:green;'>Appointment scheduled successfully.</p>";
    } else {
        echo "<p style='color:red;'>Failed to schedule appointment.</p>";
    }
}
?>

<h2>Schedule an Appointment</h2>
<form method="post" action="scheduling.php">
    <label>Patient ID:</label><br>
    <input type="number" name="pid" required><br><br>

    <label>Doctor Name:</label><br>
    <input type="text" name="doctorName" required><br><br>

    <label>Date:</label><br>
    <input type="date" name="aDate" required><br><br>

    <label>Time:</label><br>
    <input type="time" name="aTime" required><br><br>

    <input type="submit" name="submit" value="Schedule">
</form>

<hr>

<h2>Appointment History</h2>
<form method="get" action="scheduling.php">
    <label>Enter Patient ID to View Appointments:</label><br>
    <input type="number" name="view_pid" required>
    <input type="submit" value="View">
</form>

<?php
if (isset($_GET['view_pid'])) {
    $view_pid = $_GET['view_pid'];

    $sql = "SELECT aDate, aTime, doctorName FROM appointments WHERE pid = $view_pid ORDER BY aDate DESC, aTime DESC";
    $result = mysqli_query($conn, $sql);

    echo "<h3>Appointments for Patient ID: $view_pid</h3>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px'>";
        echo "<strong>Date:</strong> " . $row['aDate'] . "<br>";
        echo "<strong>Time:</strong> " . $row['aTime'] . "<br>";
        echo "<strong>Doctor:</strong> " . $row['doctorName'];
        echo "</div>";
    }
}
?>
