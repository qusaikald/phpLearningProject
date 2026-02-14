<?php
include("config.php");
include("head.php");


if (isset($_SESSION['email']) || isset($_COOKIE['email'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $md5password = md5($password);

    $sql = "SELECT * FROM login WHERE email='$email' AND md5password='$md5password'";
    $result = mysqli_query($conn, $sql);

    if ( mysqli_num_rows($result)) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $row['role'];

        if (isset($_POST['remember'])) {
            setcookie("email", $email, time() + (86400 * 7));
            setcookie("role", $row['role'], time() + (86400 * 7));
        }

 
        if ($row['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } elseif ($row['role'] == 'staff') {
            header("Location: staff_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        echo "Invalid login credentials";
    }
}
?>

<form method="post" action="login.php">
    <h2>Login</h2>
    <label>Email:</label><br>
    <input type="text" name="email" >

    <label>Password:</label><br>
    <input type="password" name="password" >

    <input type="checkbox" name="remember"> Remember Me

    <input type="submit" name="submit" value="Login">
</form>
