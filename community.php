<?php
include "connect.php";
?>
<?php
// database details
$host = "localhost";
$username = "root";
$password = "";
$dbname = "iccfanexp";

// creating a connection
$con = mysqli_connect($host, $username, $password, $dbname);

// to ensure that the connection is made
if (!$con)
{
 die("Connection failed!" . mysqli_connect_error());
}
//else{
 //echo "Connected successfully"."<br>";
//}

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $username = $_POST['username'];
    $content = $_POST['content'];
}
$sql = "INSERT INTO community_forum (postTitle, author, content) VALUES ('$title', '$username', '$content')";
$query = mysqli_query($con,$sql);

$rs = mysqli_query($con, $sql);
if($rs)
{
    echo "Post added!"."<br>";
}

// close connection
mysqli_close($con);
?>
