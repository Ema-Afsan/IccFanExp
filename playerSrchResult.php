<?php
include "connect.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Information - ICC Men's Cricket World Cup 2023 Fan Experience Application</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }
        header {
            background-color: #004953;
            color: #fff;
            text-align: center;
            padding: 20px 0;
        }
        nav {
            background-color: #7ebdb4;
            text-align: center;
            padding: 10px 0;
        }
        nav a {
            text-decoration: none;
            padding: 10px 20px;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
        }
        nav a:hover {
            background-color: #005e63;
        }
        section {
            padding: 50px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            align-items: flex-start;
            position: relative;
            min-height: 400px;
        }
        section::before {
            content: "";
            background: url('background.jpg') no-repeat center center/cover;
            filter: blur(5px);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        section h2 {
            color: #ffffff;
            margin-bottom: 20px;
            width: 100%;
            text-align: center;
        }
        .search-bar {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        .search-bar form {
            display: flex;
            width: 60%;
        }
        .search-bar input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px 0 0 5px;
        }
        .search-bar select{
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px 0 0 5px;
        }
        .search-bar input[type="submit"] {
            padding: 10px 20px;
            background-color: #004953;
            color: #fff;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }
        .custom-button {
            display: block;
            text-align: center;
            margin-top: 10px;
        }
        .custom-button a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #004953;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .custom-button a:hover {
            background-color: #005b96; 
        }
        .player-card {
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            width: 40%;
            max-width: 300px;
            flex: 1 0 auto;
        }
        .player-card img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .player-card h3 {
            color: #004953;
            margin: 10px 0;
            text-align: center;
        }
        .player-card p {
            color: #666;
            margin: 5px 0;
            text-align: center;
        }
        
        
        footer {
            background-color: #004953;
            color: #fff;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        /* Apply general styles to the table */
table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
  background-color: #fff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Style for table headers (th) */
th {
  background-color: #004953;
  color: #fff;
  font-weight: bold;
  padding: 10px;
  text-align: left;
}

/* Style for even rows (tbody > tr:nth-child(even)) */
tbody > tr:nth-child(even) {
  background-color: #f2f2f2;
}

/* Style for odd rows (tbody > tr:nth-child(odd)) */
tbody > tr:nth-child(odd) {
  background-color: #ffffff;
}

/* Style for table cells (td) */
td {
  padding: 10px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

/* Hover effect for table rows */
tbody > tr:hover {
  background-color: #c4e4e2;
}

    </style>
</head>
<body>
    <header>
        <h1>ICC Men's Cricket World Cup 2023 Fan Experience Application</h1>
    </header>
    <nav>
        <a href="home.html">Home</a>
        <a href="liveupdates.html">Live Updates</a>
        <a href="playerinfo.html">Player Information</a>
        <a href="teaminfo.html">Team Information</a>
        <a href="communityforum.html">Community Forum</a>
        <a href="statistics.html">Statistics and Standings</a>
        <a href="aboutus.html">About Us</a>
        <a href="contactus.html">Contact Us</a>
        <a href="login.html">Login</a>
    </nav>
    <section>
        <h2>Player Information - ICC Men's Cricket World Cup 2023</h2>
        <div class="search-bar">
        <table class="table">
        <?php
        if(isset($_POST['submit'])){
            $player=$_POST['player'];

            $sql= "SELECT * FROM players p where p.playerName= '$player'";
            $rs=mysqli_query($con,$sql);
            if($rs){
                if(mysqli_num_rows($rs)>0){
                    echo "<thead>
                    <tr>
                    <th>Player Name</th>
                    <th>Team Name</th>
                    <th>Role</th>
                    <th>Batting Average</th>
                    <th>Bowling Economy</th>
                    </tr>
                    </thead>";
                    //$row=mysqli_fetch_assoc($rs);
                    foreach($rs as $row){
                        echo "<tbody>
                        <tr>
                        <td>".$row["PlayerName"]."</td>
                        <td>".$row["TeamName"]."</td>
                        <td>".$row["Role"]."</td>
                        <td>".$row["BattingAverage"]."</td>
                        <td>".$row["BowlingEconomy"]."</td>
                        </tr>
                        </tbody>";
                    }
                    
                }
                else{
                    echo "<h1>No Player Found</h1>";
                }
            }
        }
        ?>    
        
    </table>
        </div>      
    </section>
    <footer>
        <p>&copy; CSE327 Summer 2023 - Group 7. All rights reserved.</p>
    </footer>
</body>
</html>
