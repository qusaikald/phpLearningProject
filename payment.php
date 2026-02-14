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

// Admin-only restriction
if ($_SESSION['role'] != 'admin') {
    echo "<h3>Access Denied. Admins Only.</h3>";
    exit();
}

// Handle payment form
if (isset($_POST['submit'])) {
    $pid = $_POST['pid'];
    $amount = $_POST['amount'];
    $method = $_POST['method'];
    $pDate = $_POST['pDate'];

    $sql_insert = "INSERT INTO payments (pid, amount, method, pDate)
                   VALUES ('$pid', '$amount', '$method', '$pDate')";
    $res = mysqli_query($conn, $sql_insert);

    if ($res) {
        echo "<p style='color:green;'>Payment recorded successfully.</p>";
    } else {
        echo "<p style='color:red;'>Failed to record payment.</p>";
    }
}
?>

<h2>Record a Payment</h2>
<form method="post" action="payments.php">
    <label>Patient ID:</label><br>
    <input type="number" name="pid" required><br><br>

    <label>Amount (JOD):</label><br>
    <input type="number" step="0.01" name="amount" required><br><br>

    <label>Payment Method:</label><br>
    <select name="method" required>
        <option value="Cash">Cash</option>
        <option value="Credit Card">Credit Card</option>
        <option value="CliQ Transfer">CliQ Transfer</option>
        <option value="Insurance">Insurance</option>
    </select><br><br>

    <label>Date:</label><br>
    <input type="date" name="pDate" required><br><br>

    <input type="submit" name="submit" value="Add Payment">
</form>

<hr>

<h2>Payment History</h2>
<form method="get" action="payments.php">
    <label>Enter Patient ID to View Payments:</label><br>
    <input type="number" name="view_pid" required>
    <input type="submit" value="View">
</form>

<?php
if (isset($_GET['view_pid'])) {
    $view_pid = $_GET['view_pid'];

    $sql = "SELECT amount, method, pDate FROM payments WHERE pid = $view_pid ORDER BY pDate DESC";
    $result = mysqli_query($conn, $sql);

    echo "<h3>Payments for Patient ID: $view_pid</h3>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px'>";
        echo "<strong>Date:</strong> " . $row['pDate'] . "<br>";
        echo "<strong>Amount:</strong> " . $row['amount'] . " JOD<br>";
        echo "<strong>Method:</strong> " . $row['method'];
        echo "</div>";
    }
}
?>
