<?php
include_once('config.php');

// Check if the form was submitted
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $newEmail = $_POST['email'];

    // Retrieve the logged-in user's email from the session
    $currentEmail = $_SESSION['email'];

    // Update query to change the user's details
    $sql = "UPDATE users SET name=:name, surname=:surname, email=:newEmail WHERE email=:currentEmail";
    $prep = $conn->prepare($sql);

    // Bind the parameters
    $prep->bindParam(":name", $name);
    $prep->bindParam(":surname", $surname);
    $prep->bindParam(":newEmail", $newEmail);
    $prep->bindParam(":currentEmail", $currentEmail);

    // Execute the query
    if ($prep->execute()) {
        // Update the session email if it was changed
        $_SESSION['email'] = $newEmail;

        // Redirect to the profile page
        header("Location: profile.php");
        exit;
    } else {
        echo "Failed to update the user details.";
    }
}
?>
