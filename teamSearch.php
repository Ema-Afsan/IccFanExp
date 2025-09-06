<?php
include "connect.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Information - ICC Men's Cricket World Cup 2023 Fan Experience Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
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
        .team-card {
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
        .team-card img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .team-card a {
            display: block;
            text-align: center;
            padding: 2px 6px;
            background-color: #004953;
            color: #fff;
            border: none;
            border-radius: 5px;
            margin-top: 10px;
            text-decoration: none;
        }
        .team-card a:hover {
            background-color: #005e63;
        }
        .team-card p {
            color: #666;
            margin: 5px 0;
        }
        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 80%;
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
        <a href="login.html">Community Forum</a>
        <a href="statistics.html">Statistics and Standings</a>
        <a href="aboutus.html">About Us</a>
        <a href="login.html">Contact Us</a>
        <a href="login.html">Login</a>
    </nav>
    <section>

        <h2>Team Information - ICC Men's Cricket World Cup 2023</h2>
    
        <div class="search-bar">
            <form action="teamSrchResult.php" method="post">
            <select name="team">
                                <option value = "">Search Team</option>
                                <?php
                                $sql= "SELECT DISTINCT TeamName
                                        From teams
                                        ORDER BY TeamName ASC";
                                $rs=mysqli_query($con,$sql);
                                foreach($rs as $row){
                                    echo '<option>' . $row['TeamName'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                <input type="submit" name= "submit" value="Search">
            </form>
        </div>
        <h2>               </h2>
        <div class="team-card">
            <a href="bangladesh.html">
                <h3>Bangladesh</h3>
            </a>
            <p>Captain: Shakib Al Hasan</p>
            <p>Coach: Hathurusing</p>
            <p>Total World Cup Wins: 0</p>
            <p>Current Ranking: 8</p>
        </div>
        <div class="team-card">
            <a href="india.html">
                <h3>India</h3>
            </a>
            <p>Captain: Rohit Sharma</p>
            <p>Coach: Rahul Dravid</p>
            <p>Total World Cup Wins: 2</p>
            <p>Current Ranking: 1</p>
        </div>
        <div class="team-card">
            <a href="pakistan.html">
                <h3>Pakistan</h3>
            </a>
            <p>Captain: Babar Azom</p>
            <p>Coach: Shoeb Akhter</p>
            <p>Total World Cup Wins: 3</p>
            <p>Current Ranking: 5</p>
        </div>
        <div class="team-card">
            <a href="southafrica.html">
                <h3>South Africa</h3>
            </a>
            <p>Captain: Quinton Kock</p>
            <p>Coach: Jack Callis</p>
            <p>Total World Cup Wins: 0</p>
            <p>Current Ranking: 3</p>
        </div>
        <div class="team-card">
            <a href="australia.html">
                <h3>Australia</h3>
            </a>
            <p>Captain: David Warner</p>
            <p>Coach: Rickey Ponting</p>
            <p>Total World Cup Wins: 5</p>
            <p>Current Ranking: 2</p>
        </div>
        <div class="team-card">
            <a href="newzealand.html">
                <h3>Newzealand</h3>
            </a>
            <p>Captain: Kane Williamson</p>
            <p>Coach: Daniel Vettory</p>
            <p>Total World Cup Wins: 1</p>
            <p>Current Ranking: 4</p>
        </div>
        <div class="team-card">
            <a href="srilanka.html">
                <h3>Sri Lanka</h3>
            </a>
            <p>Captain: Dasun Shanaka</p>
            <p>Coach: Sangakara</p>
            <p>Total World Cup Wins: 2</p>
            <p>Current Ranking: 7</p>
        </div>
        <div class="team-card">
            <a href="afghanistan.html">
                <h3>Afghanistan</h3>
            </a>
            <p>Captain: Rashid Khan</p>
            <p>Coach: Sachin Tendulkar</p>
            <p>Total World Cup Wins: 0</p>
            <p>Current Ranking: 6</p>
        </div>

    </section>
    <footer>
        <p>&copy; CSE327 Summer 2023 - Group 7. All rights reserved.</p>
    </footer>
</body>
</html>
