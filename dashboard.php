<?php 

include_once('config.php');

session_start();

if (empty($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


$sql = "SELECT * FROM users";
$selectUsers = $conn->prepare($sql);
$selectUsers->execute();
$users_data = $selectUsers->fetchAll();


$sql_count = "SELECT COUNT(*) as total_users FROM users";
$countUsers = $conn->prepare($sql_count);
$countUsers->execute();
$total_users = $countUsers->fetch(PDO::FETCH_ASSOC)['total_users'];

$sql = "SELECT * FROM candidates";
$selectCandidates = $conn->prepare($sql);
$selectCandidates->execute();
$candidates_data = $selectCandidates->fetchAll();

$sql_count2 = "SELECT COUNT(*) as total_candidates FROM candidates";
$countCandidates = $conn->prepare($sql_count2);
$countCandidates->execute();
$total_candidates = $countCandidates->fetch(PDO::FETCH_ASSOC)['total_candidates'];

$sql = "SELECT * FROM votes";
$selectVotes = $conn->prepare($sql);
$selectVotes->execute();
$votes_data = $selectVotes->fetchAll();

$sql_count3 = "SELECT COUNT(*) as total_votes FROM votes";
$countVotes = $conn->prepare($sql_count3);
$countVotes->execute();
$total_votes = $countVotes->fetch(PDO::FETCH_ASSOC)['total_votes']; 

// sdcudgguy


// Fetching votes and grouping by candidates


?>
<?php 

$query = "
    SELECT candidate, COUNT(*) as votes 
    FROM votes 
    GROUP BY candidate
";
$stmt = $conn->prepare($query);
$stmt->execute();

$vote_data = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $vote_data[] = [
        'candidate' => $row['candidate'],
        'votes' => $row['votes']
    ];
}

// Calculate percentages
$total_votes = array_sum(array_column($vote_data, 'votes'));

foreach ($vote_data as &$candidate_data) {
    $candidate_data['percentage'] = round(($candidate_data['votes'] / $total_votes) * 100, 2);
}

// Convert to JSON
$vote_data_json = json_encode($vote_data);


?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css" />
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <!-- fduhvuvhdudi -->
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const voteData = <?php echo $vote_data_json; ?>;
        console.log("Vote Data:", voteData);

        if (voteData && voteData.length > 0) {
            const labels = voteData.map(data => data.candidate);
            const percentages = voteData.map(data => data.percentage);

            const canvas = document.getElementById('voteChart');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: percentages,
                            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'],
                            hoverBackgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        const percentage = tooltipItem.raw.toFixed(2);
                                        return `${tooltipItem.label}: ${percentage}%`;
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                console.error('Canvas element #voteChart not found.');
            }
        } else {
            console.error('No vote data available to render chart.');
        }
    });
</script>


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
        <p>
          <span>Dashboard</span>
        </p>
        <h3>Zgjedhjet 2025</h3>
      </div>

      <div class="cards">

        <div class="card card-1">
          <div class="card-text">
            <span>Numri i antareve</span>
            <h4><?php echo $total_users; ?></h4>
          </div>
          <div class="card-icon">
            <span><i class="bx bx-group"></i></span>
          </div>
        </div>

        <div class="card card-2">
          <div class="card-text">
            <span>Numri i votave</span>
            <h4><?php echo $total_votes; ?></h4>
          </div>
          <div class="card-icon">
            <span><i class="bx bx-select-multiple"></i></span>
          </div>
        </div>

        <div class="card card-3">
          <div class="card-text">
            <span>Kryesuesi i votimeve</span>
            <h4>Albin Kurti</h4>
          </div>
          <div class="card-icon">
            <span><i class="bx bx-chart"></i></span>
          </div>
        </div>

        <div class="card card-4">
          <div class="card-text">
            <span>Numri i kandidatëve</span>
            <h4><?php echo $total_candidates; ?></h4>
          </div>
          <div class="card-icon">
            <span><i class="bx bx-group"></i></span>
          </div>
        </div>
      </div>
      
      <div id="madhsia" style="width:500px; margin-left:auto; margin-right:auto; position: relative;" >
      <div class="charts">

        <!-- <div class="chart">
          <div class="chart-top">
            <h4>Sales Overview</h4>
            <select>
              <option selected>Sort By</option>
              <option>This Week</option>
              <option>Last Week</option>
              <option>This Month</option>
            </select>
          </div>
          <div class="chart-bottom">
            <canvas id="barChart" height="300" width="500"></canvas>
          </div>
        </div>

        <div class="chart">
          <div class="chart-top">
            <h4>Order Statistics</h4>
            <span> <i class="bx bx-dots-vertical-rounded"></i></span>
          </div>
          <div class="chart-bottom">
            <canvas id="douChart" height="300" width="500"></canvas>
          </div>
        </div> -->
        <canvas id="voteChart" style="width:200px; height:200px;"></canvas>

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="dashboard.js"></script>
  </body>
</html>