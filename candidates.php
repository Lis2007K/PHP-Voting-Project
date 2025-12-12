<?php 
	
  include_once('config.php');

  $sql = "SELECT * FROM candidates";
  $selectCandidates = $conn->prepare($sql);
  $selectCandidates->execute();
  $candidates_data = $selectCandidates->fetchAll();



 ?>





<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kandidatët</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="candidates.css" />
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
      <!-- SEARCH INPUT  -->
      <div class="search-input">
        <button class="toggle-menu">
          <i class="bx bx-menu"></i>
        </button>
        <div class="input-box">
          <button><i class="bx bx-search"></i></button>
          <input type="text" placeholder="Search" />
        </div>
      </div>
      <!-- SMART ICONS  -->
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
    <!-- SIDEBAR  -->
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
    <!-- MAIN CONTAINER  -->
    <div class="main-container">
      <!-- TITLE  -->
      <div class="title">
        <p>
          <span>Kandidatët</span>
        </p>
        <h3>Zgjedhjet 2025</h3>
      </div>
      <!-- main  -->

      <div class="cards-container">
      <?php foreach ($candidates_data as $candidate_data) { ?>
        <div class="card">
            <img src="images/<?php echo $candidate_data['img']; ?>" alt="<?php echo $candidate_data['name'] . ' ' . $candidate_data['surname']; ?>">
            <div class="card-content">
                <h3><?php echo $candidate_data['name'] . ' ' . $candidate_data['surname']; ?></h3>
                <p>Party: <?php echo $candidate_data['party']; ?></p>
                <p><?php echo $candidate_data['bio']; ?></p>
            </div>
        </div>
      <?php	} ?>
      </div>

    
      <!-- FOOTER  -->
      <footer>
        <p>
        Copyright © 2024 <strong>Republika e Kosovës</strong>All rights reserved
        </p>
      </footer>
    </div>
    <!-- BACKDROP FILTER  -->
    <div class="backdrop-filter"></div>
    <!-- CHART JS SCRIPT CDN LINK   -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <!-- SCRIPT LINK  -->
    <script src="dashboard.js"></script>
  </body>
</html>