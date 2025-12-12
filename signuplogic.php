<?php
 
	include_once('config.php');

	if(isset($_POST['submit']))
	{

		$name = $_POST['name'];
		$surname = $_POST['surname'];
		$email = $_POST['email'];

		$tempPass = $_POST['password'];
		$password = password_hash($tempPass, PASSWORD_DEFAULT);



		$tempConfirm = $_POST['confirm'];
		$confirm = password_hash($tempConfirm, PASSWORD_DEFAULT);


		if(empty($name) || empty($surname) || empty($email) || empty($password) || empty($confirm))
		{
			echo "You have not filled in all the fields.";
		}
		else
		{

			$sql = "INSERT INTO users(name,surname,email,password, confirm) VALUES (:name, :surname, :email, :password, :confirm)";

			$insertSql = $conn->prepare($sql);
			

			$insertSql->bindParam(':name', $name);
			$insertSql->bindParam(':surname', $surname);
			$insertSql->bindParam(':email', $email);
			$insertSql->bindParam(':password', $password);
			$insertSql->bindParam(':confirm', $confirm);

			$insertSql->execute();

			header("Location: login.php");


		}



	}


?>