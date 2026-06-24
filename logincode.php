<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "fooddb");

$email = $_POST['email'];
$pass = $_POST['pass'];

$sel = "SELECT * FROM signup WHERE email='$email'";
$r = mysqli_query($conn, $sel);

if ($res = mysqli_fetch_array($r, MYSQLI_ASSOC)) {
    if ($res['pass'] == $pass) {
        $_SESSION['user'] = $res['email'];  // ✅ 'user' key me id store
        header("Location: userdashboard.php");
        exit();
    } else {
        echo "<script>alert('❌ Incorrect password'); window.location.href='login.php';</script>";
    }
} else {
    echo "<script>alert('❌ Email not found'); window.location.href='login.php';</script>";
}
?>
