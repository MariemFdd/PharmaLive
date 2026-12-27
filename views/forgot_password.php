<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">

	<!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Page Icon-->
    <link rel="icon" type="image/png" href="../images/icone.png" />

    <!--Title-->
	<title>PharmaLive | Mot de passe oublié</title>

	<!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

	<!--CSS File-->
	<link rel="stylesheet" type="text/css" href="../css/Signup.css">

	<!--Font Awsome-->
	<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
</head>

<body>
	<div class="container">
		<div class="row rowdivs">
			<div class="col-12 col-md-7">
				<a class="navbar-brand" href="home.php">
					<img class="img-fluid" src="../images/logop2.png">
				</a>
				<p class="text-center">Vous n'avez pas encore un compte ? Qu'attendez-vous ? <br> Inscrivez-vous vite pour bénéficier de nos tarifs promotionnelles, offres exdptionnelles, livraison gratuite à partir de 200 Dh et contactez-nous à tout moment pour demander conseils ...</p>
			</div>
			<div class="col-12 col-md-5">
				<form action="../controllers/forgot_password_request.php" method="post">			
				<div id="login" class="container">

					<?php 
						if (isset($_GET["reset"])) {
							if ($_GET["reset"] == "success") {
					?>
								<div class="alert alert-success">
									<p>Lien envoyé.<br>
									Veuillez consulter votre boîte mail</p>
								</div>
					<?php
							}
						}
					?>

					<div class="row">
						<p class="text-center p_mdp ">
							Saisissez l'adresse e-mail associée à votre Espace Client. Nous vous enverrons un lien sur cette adresse e-mail pour réinitialiser votre mot de passe.
						</p>
						<div class="col-12 mt-3 mb-3">
							<input type="Email" class="champs" name="email" placeholder="Adresse e-mail">
						</div>
					</div>
					
					<button type="submit" name="send_pass" class="btn btncnx mt-3 mb-3">Envoyer</button>
				</div>
				</form>

			</div>
		</div>
	</div>
	
	
<!----------------------------------------------------------------Scripts------------------------------------------------------->

	<!--FontAwesome-->
	<script src="https://kit.fontawesome.com/ba33ab971e.js"></script>

	<!--JQuery-->
	<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>


	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>

	<!--Bootstrap-->
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

	


</body>
</html>