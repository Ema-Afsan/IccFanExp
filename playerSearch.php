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
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        .search-bar form {
            display: flex;
            width: 100%; 
            justify-content: center; 
        }
        .search-bar input[type="text"],

        .search-bar select {
            flex: 1; 
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .search-bar input[type="submit"] {
            padding: 10px 20px;
            background-color: #004953;
            color: #fff;
            border: none;
            border-radius: 5px;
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
    </style>
</head>
<body>
    <header>
        <h1>ICC Men's Cricket World Cup 2023 Fan Experience Application</h1>
    </header>
    <nav>
        <a href="home.html">Home</a>
        <a href="liveupdates.html">Live Updates</a>
        <a href="playerSearch.php">Player Information</a>
        <a href="teamSearch.php">Team Information</a>
        <a href="login.html">Community Forum</a>
        <a href="statistics.html">Statistics and Standings</a>
        <a href="aboutus.html">About Us</a>
        <a href="login.html">Contact Us</a>
        <a href="login.html">Login</a>
    </nav>
    <section>
        <h2>Player Information - ICC Men's Cricket World Cup 2023</h2>
        <div class="search-bar">
            <form action="playerSrchResult.php" method="post">
                <div>
                    <select name="player">
                        <option value="">Search Player</option>
                        <?php
                        $sql= "SELECT DISTINCT PlayerName FROM players ORDER BY PlayerName ASC";
                        $rs=mysqli_query($con,$sql);
                        foreach($rs as $row){
                            echo '<option>' . $row['PlayerName'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <input type="submit" name="submit" value="Search">
            </form>
        </div>
        <div class="player-card">
            <div class="custom-button">
                <h3><a href="shakib.html">Shakib Al Hasan</a></h3>
            </div>
            <p>Team: Bangladesh</p>
            <p>Role: All-rounder</p>
            <p>Batting Average: 45.25</p>
            <p>Bowling Economy: 4.50</p>
        </div>
        <div class="player-card">
            <div class="custom-button">
                <h3><a href="virat.html">Virat Kohli</a></h3>
            </div>
            <p>Team: India</p>
            <p>Role: Batsman</p>
            <p>Batting Average: 80.75</p>
            <p>Bowling Economy: 0.00</p>
        </div>
        <div class="player-card">
            <div class="custom-button">
                <h3><a href="williamson.html">Kane Williamson</a></h3>
            </div>
            <p>Team: New Zealand</p>
            <p>Role: Batsman</p>
            <p>Batting Average: 70.00</p>
            <p>Bowling Economy: 0</p>
        </div>
        <div class="player-card">
            <div class="custom-button">
                <h3><a href="afridi.html">Shaheen Afridi</a></h3>
            </div>
            <p>Team: Pakistan</p>
            <p>Role: Bowler</p>
            <p>Batting Average: 12.00</p>
            <p>Bowling Economy: 3.55</p>
        </div>
    
    </section>
    <footer>
        <p>&copy; CSE327 Summer 2023 - Group 7. All rights reserved.</p>
    </footer>
</body>
</html>
