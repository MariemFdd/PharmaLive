<?php  

session_start();


$con=mysqli_connect('localhost','root','','pharmalivedb','3306');


$mail = $_POST['email'];
$pass = $_POST['password'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$adresse = $_POST['adresse'];
$tel = $_POST['tel'];


if ($mail == 'admin@example.com' && $pass == 'CHANGEZ_MOI') {
	$_SESSION['email'] = $mail;
	header('location:../views/admin_profile.php');

	}else{

		$s = "SELECT * FROM client WHERE email_client = '$mail' && password_client = '$pass'";

		$result = mysqli_query($con, $s);

		$num = mysqli_num_rows($result);


		if($num == 1){
			$_SESSION['email'] = $mail;
			header('location:../views/client_profile.php');
		}else{
			header('location:../views/auth.php');
		}

	}
	



?>

