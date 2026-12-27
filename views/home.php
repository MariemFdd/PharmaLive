<!doctype html>
<html>

<head>
    <meta charset="UTF-8"/>

    <!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>

    <!--Page Icon-->
    <link rel="icon" type="image/png" href="../images/icone.png" />

    <!--Title-->
    <title>PharmaLive | Votre pharmacie en ligne</title>

    <!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!--CSS File-->
	<link rel="stylesheet" type="text/css" href="../css/Accueil.css">
	<link rel="stylesheet" type="text/css" href="../css/header_footer.css">

	<!--Font Awsome-->
	<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
</head>

<body>

<!--Header------------------------------------------------------->

	<header>
	
		<!--Hamburger menu-->
			<div class="container">
				<div class="hamburger-menu">
					<i class="fas fa-bars toggle"></i>
					<i class="fas fa-times toggle"></i>
				</div>
	
		<!--Navigation bar + Logo-->
				<nav class="d-flex align-items-center justify-content-center justify-content-lg-between">
					<a class="navbar-brand" href="home.php">
						PharmaLive
					</a>
					<ul class="nav-list text-center p-0">
						<li class="nav-item">
							<a class="nav-link" href="home.php">Accueil</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="products.php">Produits</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="about.php">A propos</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="contact.php">Contact</a>
						</li>
						<?php 
                        session_start(); 
                        if (isset($_SESSION['email'])) {

                        	if ($_SESSION['email']=='admin@example.com') {
                        		echo '<li class="nav-item">
		                            <a class="nav-link" href="admin_profile.php">Espace Admin</a>
		                            </li>';
	                            echo '<li class="nav-item">
									<a class="nav-link" href="../controllers/logout.php">Se déconnecter</a>
									</li>';
                        	}else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="client_profile.php">Espace Client</a>
                            </li>';
                            echo '<li class="nav-item">
								<a class="nav-link" href="../controllers/logout.php">Se déconnecter</a>
								</li>';
                        }
                        	
                        	}else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="auth.php">Espace Client</a>
                            </li>';
                        }
                    
                    	?>
					</ul>
				</nav>
	
		<!--Texte de bienvenue-->
				<div class="bienvenue" w-100 text-white px-1 px-sm-0>
					<h5 class="display-4" data-aos="fade-right">Bienvenue</h5>
					<p class="lead mb-4" data-aos="fade-left">Découvrez nos produits et commandez vite</p>
					<a class="btn px-5 mr-2" href="products.php" data-aos="fade-right">Produits</a>
					<a class="btn px-5 ml-2" href="auth.php" data-aos="fade-left">Se connecter</a>
				</div>
			</div>
		</header>

	<main>

<!--About us---------------------------------------------------->
		
		<section class="about" id="about">
			<div class="container">
				<div class="row align-items-lg-center">
					<div class="col-12 col-md-7 text-center text-md-left">
						<div class="section-heading mb-3">	
							<h1 class="display-4">Découvrez notre pharmacie</h1>
						</div>
							<p>Vous n’avez pas le temps d’aller à la parapharmacie, ou vous n’êtes pas à proximité, PharmaLive vous livre jusqu’à chez vous.<br>
							Votre pharmacienne d’une expérience de plus de 10 ans ainsi que des dermo-conseillères sont à l’écoute de vos besoins et vous livrent les meilleurs conseils pour couvrir toutes vos attentes.
							</p>
							<a class="btn mt-4 mb-5 mb-md-0" href="about.php">En savoir plus</a>
						</div>
					<div class="col-12 col-md-5">
						<img class="img-about img-fluid" src="../images/para2.jpg" alt="">
					</div>
				</div>
			</div>	
		</section>

<!--Livraison------------------------------------------------------->

		<section class="menu" id="menu">
			<div class="container">

		

		<!--livraison/remises/support-->
				<div class="row text-center text-white">
					<div class="col-12 col-md-3 mb-4 mb-md-0" data-aos="fade-down">
						<div class="livraison">
							<i class="fas fa-headset mb-3" ></i>
							<h1 class="mb-1">Support 24/7</h1>
							<p>Contactez-nous à tout moment (whatsapp, appel, en ligne)</p>
						</div>
					</div>
					<div class="col-12 col-md-3 mb-4 mb-md-0" data-aos="fade-up">
						<div class="livraison">
							<i class="fas fa-percent mb-3"></i>
							<h1 class="mb-1">Offres spéciales</h1>
							<p>Des remises attrayantes allant jusqu'à 75%, des miniatures ou goodies dans chacune de vos commandes</p>
						</div>
					</div>
					<div class="col-12 col-md-3 mb-4 mb-md-0" data-aos="fade-down">
						<div class="livraison">
							<i class="fas fa-truck mb-3"></i>
							<h1 class="mb-1">Livraison gratuite</h1>
							<p>Pour les commandes de 200 Dh et plus, partout où vous êtes, avec une livraison de 24h ou 48h max</p>
						</div>
					</div>
					<div class="col-12 col-md-3 mb-4 mb-md-0" data-aos="fade-up">
						<div class="livraison">
							<i class="fa fa-user-md mb-3"></i>
							<h1 class="mb-1">Conseils d'experts</h1>
							<p>Des conseils d'experts pour vous guider et définir le traitement adéquat</p>
						</div>
					</div>
				</div>
			</div>
		</section>

<!--Nos best sellers---------------------------------------------------->
		
		<section class="best" id="best">

		<!--Title div bests-->
			<div class="container">
				<div class="section-heading my-5 text-center">
					<h4>Nos</h4>
					<h1 class=" nos display-4">Meilleures ventes</h1>
				</div>

		<!--images bests-->
				<div class="row text-center">
					<div class="col-12 col-md-3">
						<img class="im1 img-fluid" src="../images/eucerinsun.jpg" alt="">
						<div class="card-body">
							<h1>220 dh</h1>
							<h6>Eucerin écran solaire</h6>
							<p>Ecran solaire teinté SPF50</p>
						</div>
					</div>
					<div class="col-12 col-md-3">
						<img class="im2 img-fluid" src="../images/effaclarduo.jpg" alt="">
						<div class="card-body">
							<h1>175 dh</h1>
							<h6>Effaclar Duo plus</h6>
							<p>ingredients de la panna cotta</p>
						</div>
					</div>
					<div class="col-12 col-md-3">
						<img class="im3 img-fluid" src="../images/nuxehuile.jpg" alt="">
						<div class="card-body">
							<h1>255 dh</h1>
							<h6>Nuxe huile prodigieuse</h6>
							<p>Nourrit, répare, sublime Visage, Corps, Cheveux</p>
						</div>
					</div>
					<div class="col-12 col-md-3">
						<img class="im4 img-fluid" src="../images/nuxerose.jpg" alt="">
						<div class="card-body">
							<h1>148 dh</h1>
							<h6>Nuxe very rose</h6>
							<p>Hydrate et sublime les lèvres sèches à très sèches</p>
						</div>
					</div>
				</div>			
					

				<div class="row text-center">
					<div class="col-12 col-md-3">
						<img class="im5 img-fluid" src="../images/rpserum.jpg" alt="">
						<div class="card-body">
							<h1>310 dh</h1>
							<h6>la roche posay sérum</h6>
							<p>Hydrate, éclarcit et unifie le grain de peau</p>
						</div>
					</div>
					<div class="col-12 col-md-3">
						<img class="im6 img-fluid" src="../images/vichygel.jpg" alt="">
						<div class="card-body">
							<h1>160 dh</h1>
							<h6>Gel purifiant intense</h6>
							<p>Nettoie la peau en profondeur</p>
						</div>
					</div>
					<div class="col-12 col-md-3">
						<img class="im7 img-fluid" src="../images/vichynettoyant.jpg" alt="">
						<div class="card-body">
							<h1>280 dh</h1>
							<h6>frais nettoyant Vichy</h6>
							<p>Nettoie la peau et élimine les impuretés</p>
						</div>
					</div>
					<div class="col-12 col-md-3">
						<img class="im8 img-fluid" src="../images/vichydeo.jpg" alt="">
						<div class="card-body">
							<h1>102 dh</h1>
							<h6>Déodorant Vichy</h6>
							<p>déodorant Vichy détranspirant</p>
						</div>
					</div>
				</div>

			</div>
		</section>


<!--Footer------------------------------------------------------->

		<footer class="text-center py-5">

	<!--Contact info-->		
			<div class="container">
				<div class="row text-center ">

					<div class="col-12 col-md-4 mb-4" data-aos="fade-right">
						<h3>PharmaLive</h3>
						<p>PharmaLive est le plus grand site E-commerce de livraison de produits parapharmaceutiques au Maroc. Nous livrons les produits de parapharmacie partout au Maroc</p>
						<div class="socials">
							<a href="#"><i class="fab fa-facebook"></i></a>
							<a href="#"><i class="fab fa-instagram"></i></a>	
							<a href="#"><i class="fab fa-twitter"></i></a>
							<a href="#"><i class="fab fa-youtube"></i></a>
						</div>
					</div>

					<div class="col-12 col-md-4 mb-4" data-aos="fade-down">
						<h3>Contact Infos</h3>
						<span><i class="fas fa-phone"></i><br>&nbsp; 05-22-36-37-37</span><br>
						<span><i class="fas fa-envelope"></i><br>&nbsp; contact.pharmalive@gmail.com</span><br>
						<span><i class="fas fa-map-marker-alt"></i><br>&nbsp; lot 53 n 290 hay chriffa, Casablanca, Maroc</span><br>	
					</div>

					<div class="col-12 col-md-4 mb-4" data-aos="fade-left">
						<h3>Horaires d'ouverture</h3>
						<p>Lundi au Vendredi</p>
						<p>09h00 || 20h30</p>
						<p>Samedi </p>
						<p>10h00 || 21h30</p>
					</div>			
			</div>

			<hr class="solid">

	<!--Copyright-->
			<div class="footer-bottom text-center">
				COPYRIGHT &copy; 2023 - pharmalive.com - TOUS LES DROITS RÉSERVÉS
			</div>
		</footer>

	</main>



<!--Scripts------------------------------------------------------->

	<!--FontAwesome-->
		<script src="https://kit.fontawesome.com/ba33ab971e.js"></script>
	
		<!--JQuery-->
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	
	
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
	
		<!--Bootstrap-->
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
	
		<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	
		<!--JS File-->
		<script src="../js/Accueil.js" type="text/javascript"></script>


</body>
</html>