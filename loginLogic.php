<?php 



	include_once('config.php');

	if(isset($_POST['submit']))
	{

		$email = $_POST['email'];


		$password = $_POST['password'];


		if (empty($email) || empty($password)) {


			echo "fill all fields";

		}
		else{

			
			$sql = "SELECT id, name, surname, email, password FROM users WHERE email=:email";

			
			$selectUser = $conn->prepare($sql);

		

			$selectUser->bindParam(":email", $email);

		

			$selectUser->execute();

			

			$data = $selectUser->fetch();

		
			if ($data == false) {
				

				echo "The user does not exist
				";
			}else{

				if (password_verify($password, $data['password'])) {
					
					$_SESSION['id'] = $data['id'];
					$_SESSION['email'] = $data['email'];
					$_SESSION['name'] = $data['name'];
					$_SESSION['surname'] = $data['surname'];
					//$_SESSION['isadmin'] = $data['isadmin'];   nese duhet edhe ndatabaz me hy me shtu

				
					header('Location: dashboard.php');
				}
				else{
				
					echo "The password is not valid
					";
				}

			}

		}


	}


 ?>