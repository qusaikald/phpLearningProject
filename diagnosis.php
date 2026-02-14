<?php
session_start();
include("config.php");
include("head.php");


if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['email'])) {
        $_SESSION['email'] = $_COOKIE['email'];
    } else {
        header("Location: login.php");
        exit();
    }
}


if (isset($_POST['submit'])) {
    $pid = $_POST['pid'];
    $tDiagnosis = $_POST['tDiagnosis'];
    $tDate = $_POST['tDate'];

    $sql_insert = "INSERT INTO diagnosis (pid, tDiagnosis, tDate) 
                   VALUES ('$pid', '$tDiagnosis', '$tDate')";
    $res = mysqli_query($conn, $sql_insert);

    if ($res) {
        echo "<p style='color:green;'>Diagnosis saved successfully.</p>";
    } else {
        echo "<p style='color:red;'>Failed to save. May already exist for that date.</p>";
    }
}
?>

<h2>Add Diagnosis</h2>
<form method="post" action="diagnosis.php">
    <label>Patient ID:</label><br>
    <input type="number" name="pid" required><br><br>

    <label>Date:</label><br>
    <input type="date" name="tDate" required><br><br>

    <label>Diagnosis:</label><br>
    <textarea name="tDiagnosis" rows="4" cols="50" required></textarea><br><br>

    <input type="submit" name="submit" value="Add Diagnosis">
</form>

<hr>

<h2>Diagnosis History</h2>
<form method="get" action="diagnosis.php">
    <label>Enter Patient ID to View History:</label><br>
    <input type="number" name="view_pid" required>
    <input type="submit" value="View">
</form>

<?php
if (isset($_GET['view_pid'])) {
    $view_pid = $_GET['view_pid'];

    $sql = "SELECT tDate, tDiagnosis FROM diagnosis WHERE pid = $view_pid ORDER BY tDate DESC";
    $result = mysqli_query($conn, $sql);

    echo "<h3>Diagnosis for Patient ID: $view_pid</h3>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px'>";
        echo "<strong>Date:</strong> " . $row['tDate'] . "<br>";
        echo "<strong>Diagnosis:</strong><br>" . nl2br($row['tDiagnosis']);
        echo "</div>";
    }
}
?>
