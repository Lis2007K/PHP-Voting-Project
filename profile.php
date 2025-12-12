<?php

include_once('config.php');


if (empty($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


$email = $_SESSION['email'];


$sql = "SELECT * FROM users WHERE email = :email";
$selectUser = $conn->prepare($sql);


$selectUser->bindParam(':email', $email);


$selectUser->execute();

$user_data = $selectUser->fetch(); 

if ($user_data) {

    echo "Welcome, " . htmlspecialchars($user_data['name']) . "!";
} else {

    echo "User not found.";
}



?>




<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profili</title>
    <link rel="stylesheet" href="profile.css" />
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="header">
      <div class="logo">
        <img src="images/kosovo.png" class="lg-logo" />
        <h2 id="textKS">Republika e Kosovës</h2>
      </div>

      <div class="search-input">
        <button class="toggle-menu">
          <i class="bx bx-menu"></i>
        </button>
        <div class="input-box">
          <button><i class="bx bx-search"></i></button>
          <input type="text" placeholder="Search" />
        </div>
      </div>

      <div class="smart-icons">
        <a style="text-decoration: none; color:black;" href="profile.php">
          <span class="user">
            <i class="bx bx-user"></i>
          </span>
        </a>
        <a style="text-decoration: none; color:black;" href="logout.php">
          <span class="exit">
            <i class="bx bx-exit"></i>
          </span>
        </a>
      </div>
    </div>

    <div class="sidebar">
      <div class="align-element">
        <ul>
        <li class="active">
            <a style="text-decoration:none" href="dashboard.php">
              <span><i class="bx bx-home"></i></span>
              <span>Dashboard</span>
            </a>
          </li>
          <li>
            <a style="text-decoration:none" href="#.php">
              <span><i class='bx bx-select-multiple'></i></span>
              <span>Votoni</span>
            </a>
          </li>
          <li>
            <a style="text-decoration:none" href="candidates.php">
              <span><i class='bx bxs-group'></i></span>
              <span>Kandidatët</span>
            </a>
          </li>
          <li>
            <a style="text-decoration:none" href="#.php">
              <span><i class="bx bx-chart"></i></span>
              <span>Analiza</span>
          </a>
          </li>
          
        </ul>
      </div>
    </div>

    <div class="main-container">

      <div class="title">
        <p>
          <span>Profili</span>
        </p>
        <h3>Zgjedhjet 2025</h3>
      </div>


    <div class="profile-section">
        <div class="profile-header">
            <h1>User Profile</h1>
        </div>
        <?php if ($user_data) { ?>
        <div class="profile-details">
            <h2><strong>ID:</strong> <span id="user-id"><?php echo $user_data['id']; ?></span></h2>
            <h2><strong>Name:</strong> <span id="user-name"><?php echo $user_data['name']; ?></span></h2>
            <h2><strong>Surname:</strong> <span id="user-surname"><?php echo $user_data['surname']; ?></span></h2>
            <h2><strong>Email:</strong> <span id="user-email"><?php echo $user_data['email']; ?></span></h2>
        </div>
        <?php } else { ?>
        <p>No user data available.</p>
        <?php } ?>

        <div class="profile-actions">
            <a href="edit-profile.php" class="edit-profile-btn">Edit Profile</a>
        </div>
    </div>
      

      <footer>
        <p>
        Copyright © 2024 <strong>Republika e Kosovës</strong>All rights reserved
        </p>
      </footer>
    </div>

    <div class="backdrop-filter"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>

    <script src="dashboard.js"></script>
  </body>
</html>