<?php
include("config.php");
include("head.php");


if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['email'])) {
        $_SESSION['email'] = $_COOKIE['email'];
        $_SESSION['role'] = $_COOKIE['role'];
    } else {
        header("Location: login.php");
        exit();
    }
}

if (isset($_POST['submit'])) {
    $pid = $_POST['pid'];
    $tMedication = $_POST['tMedication'];
    $tDate = $_POST['tDate'];

    $sql_insert = "INSERT INTO medications (pid, tMedication, tDate)
                   VALUES ('$pid', '$tMedication', '$tDate')";
    $res = mysqli_query($conn, $sql_insert);

    if ($res) {
        echo "Medication added successfully";
    } else {
        echo "Failed to add.";
    }
}
?>

<h2>Add Medication</h2>
<form method="post" action="medications.php">
    <label>Patient ID:</label><br>
    <input type="number" name="pid" >

    <label>Date:</label><br>
    <input type="date" name="tDate">

    <label>Medication:</label><br>
    <textarea name="tMedication" ></textarea>

    <input type="submit" name="submit" value="Add Medication">
</form>



<h2>Medication History</h2>
<form method="get" action="medications.php">
    <label>Enter Patient ID to View History:</label>
    <input type="number" name="view_pid">
    <input type="submit" value="View">
</form>

<?php
if (isset($_GET['view_pid'])) {
    $view_pid = $_GET['view_pid'];

    $sql = "SELECT tDate, tMedication FROM medications WHERE pid = $view_pid ORDER BY tDate DESC";
    $result = mysqli_query($conn, $sql);

    echo "<h3>Medication Records for Patient ID: $view_pid</h3>";

    while ($row = mysqli_fetch_assoc($result)) {

        echo "Date:" . $row['tDate'];
        echo "Medication:". $row['tMedication'];
       
    }
}
?>
