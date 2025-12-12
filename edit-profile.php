<?php

    
include_once('config.php');



$email = $_SESSION['email'];


$sql = "SELECT * FROM users WHERE email = :email";
$selectUser = $conn->prepare($sql);


$selectUser->bindParam(':email', $email);


$selectUser->execute();


$user_data = $selectUser->fetch();

?>




<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="edit-profile.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
  </head>
  <body>
    
    <div class="profile-section">
        <div class="profile-header">
            <h1>Edit User</h1>
        </div>
        <div class="table-responsive">
        
        <form action="editLogic.php" method="POST">
    
        <div class="form-floating">
          <input type="text" class="form-control" id="floatingInput" placeholder="Name" name="name" value="<?php echo  $user_data['name'] ?>">
          <label for="floatingInput">Name</label>
        </div>
        <div class="form-floating">
          <input type="text" class="form-control" id="floatingInput" placeholder="Surname" name="surname" value="<?php echo  $user_data['surname'] ?>">
          <label for="floatingInput">Surname</label>
        </div>
        <div class="form-floating">
          <input type="email" class="form-control" id="floatingInput" placeholder="Email" name="email" value="<?php echo  $user_data['email'] ?>">
          <label for="floatingInput">Email</label>
        </div>
        <br>
        <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit" style="background-color:#202947;">Change</button>
      </form>


      </div>
    </div>
      
      
    <script src="dashboard.js"></script>
  </body>
</html>