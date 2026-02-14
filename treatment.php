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

// Handle form
if (isset($_POST['submit'])) {
    $pid = $_POST['pid'];
    $tTreatment = $_POST['tTreatment'];
    $tDate = $_POST['tDate'];

    $sql_insert = "INSERT INTO treatment (pid, tTreatment, tDate)
                   VALUES ('$pid', '$tTreatment', '$tDate')";
    $res = mysqli_query($conn, $sql_insert);

    if ($res) {
        echo "<p style='color:green;'>Treatment added successfully.</p>";
    } else {
        echo "<p style='color:red;'>Failed to add. Possibly already exists for that date.</p>";
    }
}
?>

<h2>Add Treatment</h2>
<form method="post" action="treatment.php">
    <label>Patient ID:</label><br>
    <input type="number" name="pid" required><br><br>

    <label>Date:</label><br>
    <input type="date" name="tDate" required><br><br>

    <label>Treatment Details:</label><br>
    <textarea name="tTreatment" rows="4" cols="50" required></textarea><br><br>

    <input type="submit" name="submit" value="Add Treatment">
</form>

<hr>

<h2>Treatment History</h2>
<form method="get" action="treatment.php">
    <label>Enter Patient ID to View History:</label><br>
    <input type="number" name="view_pid" required>
    <input type="submit" value="View">
</form>

<?php
if (isset($_GET['view_pid'])) {
    $view_pid = $_GET['view_pid'];

    $sql = "SELECT tDate, tTreatment FROM treatment WHERE pid = $view_pid ORDER BY tDate DESC";
    $result = mysqli_query($conn, $sql);

    echo "<h3>Treatment Records for Patient ID: $view_pid</h3>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px'>";
        echo "<strong>Date:</strong> " . $row['tDate'] . "<br>";
        echo "<strong>Treatment:</strong><br>" . nl2br($row['tTreatment']);
        echo "</div>";
    }
}
?>
