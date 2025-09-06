<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICC Men's Cricket World Cup 2023 Fan Experience Application</title>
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
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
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
        .home-content {
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #ddd;
            padding: 40px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 800px;
        }
        .home-content h2 {
            color: #004953;
            margin-bottom: 30px;
            text-align: center;
        }
        .home-content p {
            color: #333;
            line-height: 1.6;
            margin-bottom: 20px;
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
        <a href="playerSearch.html">Player Information</a>
        <a href="teamSearch.html">Team Information</a>
        <a href="communityforum.html">Community Forum</a>
        <a href="statistics.html">Statistics and Standings</a>
        <a href="aboutus.html">About Us</a>
        <a href="contactus.html">Contact Us</a>
        <a href="login.html">Login</a>
    </nav>
    <section>
        <div class="home-content">
            <h2>ICC Men's Cricket World Cup 2023 Fan Experience Application</h2>
            <?php
                echo"<h1>Welcome " . $_SESSION['username'] . "</font></h1>";
            ?>
            <nav>
                <a href="communityforum.html">Community Forum</a>
                <a href="contactus.html">Contact Us</a>
            </nav>
        </div>
    </section>
    <footer>
        <p>&copy; CSE327 Summer 2023 - Group 7. All rights reserved.</p>
    </footer>
</body>
</html>
