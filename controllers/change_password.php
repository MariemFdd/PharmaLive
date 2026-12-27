<?php
session_start();  


/*********cnx avec bd*********/

$con=mysqli_connect('localhost','root','','pharmalivedb','3306');


/******************Tester la cnx avec la bd*******************/

/*if(!$con){
	echo "failed";
}else{
	echo "yeeeeey, cnx OK";
}*/


$pass = $_POST['password'];
$pass1 = $_POST['password1'];
$pass2 = $_POST['password2'];


/******************Modiffication des infos*******************/

if ($pass1 == $pass2) {

	$s = "UPDATE client SET password_client= '$pass1' WHERE password_client='$pass' AND email_client='{$_SESSION['email']}';";

$result = mysqli_query($con, $s);

if($result){
	header('location:../views/client_profile.php');
}else{
	echo "oops ....";
}
}else{
	echo "Mot de passe incorrect";
}



?>