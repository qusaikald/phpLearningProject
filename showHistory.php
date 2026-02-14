<?php
session_start();
include("config.php");
include("head.php");

// Check for login (session or cookie)
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['email'])) {
        $_SESSION['email'] = $_COOKIE['email']; // Restore session
    } else {
        header("Location: login.php");
        exit();
    }
}

if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];

    // Get patient basic info
    $sql_profile = "SELECT pname FROM profile WHERE pid = $pid";
    $result_profile = mysqli_query($conn, $sql_profile);
    $row_profile = mysqli_fetch_assoc($result_profile);
    $pname = $row_profile['pname'];

    echo "<h2>Full Medical History for: $pname (Patient ID: $pid)</h2>";

    // Get all unique dates where history/treatment/medication was recorded
    $sql_dates = "SELECT DISTINCT tDate FROM (
                    SELECT tDate FROM history WHERE pid = $pid
                    UNION
                    SELECT tDate FROM treatment WHERE pid = $pid
                    UNION
                    SELECT tDate FROM medications WHERE pid = $pid
                ) AS dates
                ORDER BY tDate DESC";

    $result_dates = mysqli_query($conn, $sql_dates);

    while ($row_date = mysqli_fetch_assoc($result_dates)) {
        $tDate = $row_date['tDate'];

        echo "<div style='border:1px solid black; padding:10px; margin-bottom:10px'>";
        echo "<h4>Date: $tDate</h4>";

        // History
        $sql_history = "SELECT tHistory FROM history WHERE pid = $pid AND tDate = '$tDate'";
        $res_history = mysqli_query($conn, $sql_history);
        if ($row_h = mysqli_fetch_assoc($res_history)) {
            echo "<p><strong>History:</strong> " . nl2br($row_h['tHistory']) . "</p>";
        }

        // Treatment
        $sql_treatment = "SELECT tTreatment FROM treatment WHERE pid = $pid AND tDate = '$tDate'";
        $res_treat = mysqli_query($conn, $sql_treatment);
        if ($row_t = mysqli_fetch_assoc($res_treat)) {
            echo "<p><strong>Treatment:</strong> " . nl2br($row_t['tTreatment']) . "</p>";
        }

        // Medications
        $sql_med = "SELECT tMedication FROM medications WHERE pid = $pid AND tDate = '$tDate'";
        $res_med = mysqli_query($conn, $sql_med);
        if ($row_m = mysqli_fetch_assoc($res_med)) {
            echo "<p><strong>Medications:</strong> " . nl2br($row_m['tMedication']) . "</p>";
        }

        echo "</div>";
    }

} else {
    echo "<h3>No patient selected.</h3>";
}
?>

