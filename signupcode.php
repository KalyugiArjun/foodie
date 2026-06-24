<?php
$a = $_POST['fname'];
$b = $_POST['lname'];
$c = $_POST['uname'];
$d = $_POST['mob'];
$e = $_POST['email'];
$f = $_POST['pass'];


$conn = mysqli_connect("localhost", "root", "", "fooddb");

$ins = "insert into signup(fname,lname,uname,mob,email,pass) values('$a','$b','$c','$d','$e','$f')";
if(mysqli_query($conn,$ins))
{
    header("location:login.php");
}
else{
    echo "data not save";
}
?>
