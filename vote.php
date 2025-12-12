


<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Votoni</title>
    <link rel="stylesheet" href="vote.css" />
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
          <li>
            <a style="text-decoration:none" href="dashboard.php">
              <span><i class="bx bx-home"></i></span>
              <span>Dashboard</span>
            </a>
          </li>
          <li class="active">
            <a style="text-decoration:none" href="vote.php">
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
        <p><span>Votoni Kandidatët</span></p>
        <h3>Zgjedhjet 2025</h3>
      </div>
      <div class="vote-container">
        <form action="process_votes.php" method="post">
          <div class="candidates-grid">

            <div class="candidate-card">
              <input type="radio" id="kurti" name="candidate" value="Albin Kurti" required />
              <label for="kurti">
                <div class="card-content">
                  <img src="images/albini.jpg" alt="Albin Kurti" class="candidate-image" />
                  <h3>Albin Kurti</h3>
                  <spam>LVV</spam>
                </div>
              </label>
            </div>

            <div class="candidate-card">
              <input type="radio" id="abdixhiku" name="candidate" value="Lumir Abdixhiku" required />
              <label for="abdixhiku">
                <div class="card-content">
                  <img src="images/lumiri.jpg" alt="Lumir Abdixhiku" class="candidate-image" />
                  <h3>Lumir Abdixhiku</h3>
                  <spam>LDK</spam>
                </div>
              </label>
            </div>

            <div class="candidate-card">
              <input type="radio" id="hamza" name="candidate" value="Bedri Hamza" required />
              <label for="hamza">
                <div class="card-content">
                  <img src="images/bedri.jpg" alt="Bedri Hamza" class="candidate-image" />
                  <h3>Bedri Hamza</h3>
                  <spam>PDK</spam>
                </div>
              </label>
            </div>

            <div class="candidate-card">
              <input type="radio" id="haradinaj" name="candidate" value="Ramush Haradinaj" required />
              <label for="haradinaj">
                <div class="card-content">
                  <img src="images/ramushi.jpg" alt="Ramush Haradinaj" class="candidate-image" />
                  <h3>Ramush Haradinaj</h3>
                  <spam>AAK</spam>
                </div>
              </label>
            </div>
          </div>
          <button type="submit" class="vote-btn">Dërgo Votën</button>
        </form>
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



