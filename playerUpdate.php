<?php
include "connect.php";
?>
<?php
if(isset($_POST['submit']))
{
    $player = $_POST['player'];
    $team = $_POST['team'];
    $teamID = $_POST['teamID'];
    $role = $_POST['role'];
    $avg = $_POST['avg'];
    $economy = $_POST['economy'];
    
// using sql to create a data entry query
$sql = "INSERT INTO players (PlayerName, TeamID, TeamName, Role, BattingAverage, BowlingEconomy) VALUES ('$player', '$teamID', '$team', '$role', '$avg', '$economy')";
// send query to the database to add values and confirm if successful
$rs = mysqli_query($con, $sql);
if($rs)
{
    echo "Entries added!"."<br>";
}
else{
   echo "Something went wrong!!!";
}

// close connection
mysqli_close($con);
}

if(isset($_POST['delsubmit']))
{
    $playerID = $_POST['playerID'];
    
// using sql to create a data entry query
$sql = "delete from players where PlayerID = '$playerID'";
// send query to the database to add values and confirm if successful
$rs = mysqli_query($con, $sql);
if($rs)
{
    echo " Deleted Successfully!"."<br>";
}
else{
   echo "Something went wrong!!!";
}

// close connection
mysqli_close($con);
}

if(isset($_POST['upsubmit']))
{
    $playerID = $_POST['playerID'];
    $navg = $_POST['navg'];
    $neconomy = $_POST['neconomy'];
    
// using sql to create a data entry query
$sql = "update players 
        SET 
        BattingAverage = '$navg',
        BowlingEconomy = '$neconomy'
        where PlayerID= '$playerID'";
// send query to the database to add values and confirm if successful
$rs = mysqli_query($con, $sql);
if($rs)
{
    echo " Updated Successfully!"."<br>";
}
else{
   echo "Something went wrong!!!";
}

// close connection
mysqli_close($con);
}
?>