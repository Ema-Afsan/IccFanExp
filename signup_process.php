<?php
include "connect.php";

if(isset($_POST['submit']))
{
    $fname = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['new-username'];
    $upassword = $_POST['new-password'];
}

$sql = "INSERT INTO user (Name, Email, Username, password) VALUES ('$fname', '$email', '$username', '$upassword')";

$rs = mysqli_query($con, $sql);
if($rs)
{
    echo "YOUR ACCOUNT IS CREATED SUCCESSFULLY!"."<br>";
}

mysqli_close($con);
?>