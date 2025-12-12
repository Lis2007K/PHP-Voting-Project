<?php 

include_once('config.php');




// $sql = "SELECT * FROM users";
// $selectUsers = $conn->prepare($sql);
// $selectUsers->execute();
// $users_data = $selectUsers->fetchAll();


// $sql_count = "SELECT COUNT(*) as total_users FROM users";
// $countUsers = $conn->prepare($sql_count);
// $countUsers->execute();
// $total_users = $countUsers->fetch(PDO::FETCH_ASSOC)['total_users'];

// $sql = "SELECT * FROM candidates";
// $selectCandidates = $conn->prepare($sql);
// $selectCandidates->execute();
// $candidates_data = $selectCandidates->fetchAll();

// $sql_count2 = "SELECT COUNT(*) as total_candidates FROM candidates";
// $countCandidates = $conn->prepare($sql_count2);
// $countCandidates->execute();
// $total_candidates = $countCandidates->fetch(PDO::FETCH_ASSOC)['total_candidates'];

// $sql = "SELECT * FROM votes";
// $selectVotes = $conn->prepare($sql);
// $selectVotes->execute();
// $votes_data = $selectVotes->fetchAll();

// $sql_count3 = "SELECT COUNT(*) as total_votes FROM votes";
// $countVotes = $conn->prepare($sql_count3);
// $countVotes->execute();
// $total_votes = $countVotes->fetch(PDO::FETCH_ASSOC)['total_votes']; 

// sdcudgguy


// Fetching votes and grouping by candidates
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


echo "<pre>";
print_r($vote_data);
echo "</pre>";
?>


