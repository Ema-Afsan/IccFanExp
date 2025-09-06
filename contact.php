<?php
include "connect.php";
?>
<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

?>
<?php
$username=''. $_SESSION['username'] .'';
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
}
$sql = "INSERT INTO contact_form (username, Name, email, message) VALUES ('$username', '$name', '$email', '$message')";
$query = mysqli_query($con,$sql);

$rs = mysqli_query($con, $sql);
if($rs)
{
    echo "Successfully posted! Thank You"."<br>";
}

// close connection
mysqli_close($con);
?>
