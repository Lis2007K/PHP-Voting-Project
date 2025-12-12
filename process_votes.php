<?php
require_once('config.php');

// Get the selected candidate
$candidate = $_POST['candidate'];

// Prepare SQL statement
$sql = "INSERT INTO votes (candidate, timestamp) VALUES (?, NOW())";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(1, $candidate, PDO::PARAM_STR);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;
?>