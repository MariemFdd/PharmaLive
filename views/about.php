<!doctype html>
<html xmlns:th="hhtp://www.w3.org/1999/xhtml" xmlns:sec="hhtp://www.w3.org/1999/xhtml" >
<head>
    <meta charset="UTF-8" >

    <!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" >
    <meta http-equiv="X-UA-Compatible" content="ie=edge" >

    <!--Page Icon-->
    <link rel="icon" type="image/png" href="../images/icone.png" />

    <!--Title-->
    <title>PharmaLive | A propos de nous</title>

    <!--Bootstrap-->

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <!--CSS File-->
    <link rel="stylesheet" href="../css/Apropos.css" />
    <link rel="stylesheet" href="../css/header_footer.css" />
</head>

<body>


<!--Header------------------------------------------------------->

    <header id="home">
        <div class="container">
	<!--Hamburger menu-->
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
				
				<p class="leadapropos mb-4" data-aos="fade-left">Vos besoins, votre confort et votre satisfaction est notre priorité c’est pour cela que nous nous sommes assurés que vous aurez une belle expérience avec nos produits</p>

			</div>
		</div>
    </header>

    <main>
<!--Presentation-------------------------------------------------->
        <section class="presentation" id="presentation"> 

            	<!--Bienvenue à PharmaLive-->
            <div class="container">
                <div class="row align-items-lg-center">
                    <div class="col-12 col-md-6 order-sm-1 order-xl-1 order-md-1"   data-aos="fade-right">
                        <img class="img-fluid" src="../images/para1.jpg" alt="">
                    </div>
                    <div class="col-12 col-md-6 order-sm-2 order-xl-2 order-md-2 text-center text-md-left" data-aos="fade-left">
                        <div class="section-presentation mb-3">
                                <h4>Bienvenue à</h4>
                                <h1 class="display-4">PharmaLive</h1>
                        </div>
                        <p>Vous n’avez pas le temps d’aller à la parapharmacie, ou vous n’êtes pas à proximité, PharmaLive vous livre jusqu’à chez vous.<br>
                        Sur notre site : www.pharmalive.com vous trouverez les meilleures références de la parapharmacie au meilleur prix.<br>
                        Votre pharmacienne d’une expérience de plus de 10 ans ainsi que des dermo- conseillères  sont à l’écoute de vos besoins et vous livrent les meilleurs conseils pour couvrir toutes vos attentes.</p>
                    </div>
                </div>
            </div>
<hr>
<hr>
            	<!--Belle expérience -->
            <div class="container">
                <div class="row align-items-lg-center">
                    <div class="col-12 col-md-6 order-sm-1 order-xl-2 order-md-2" data-aos="fade-right">
                        <img class="img-fluid" src="../images/para2.jpg" alt="">
                    </div>
                    <div class="col-12 col-md-6 order-sm-2 order-xl-1 order-md-1 text-center text-md-left" data-aos="fade-left">
                        <div class="section-presentation mb-3">
                        <h4>Une belle</h4>
                        <h1 class="display-4">expérience</h1>
                        </div>
                            <p>Passez commande en quelques secondes seulement et en toute sécurité et choisissez vos produits à l’aide des catégories, sous catégories, types de peaux ainsi que selon différentes marques proposées pour une recherche bien ciblée.<br>
                            En cas de besoin , contactez-nous (0522363737/ contact.pharmalive@gmail.com) pour vous guider dans le choix de vos produits .<br>
                            N’attendez plus, faites-vous plaisir en passant vos commandes sur www.pharmalive.com  et profitez des conseils de nos experts ainsi que de nos promotions..</p>
                    </div>
                </div>
            </div>
        </section>


<!--Top Services-------------------------------------------------->
<hr class="solid">
<hr class="solid">
    <section class="menu" id="menu">
            <div class="container">

        

        <!--livraison/remises/support-->
                <div class="row text-center text-white">
                    <div class="col-12 col-md-3 mb-4 mb-md-0" >
                        <div class="livraison">
                            <i class="fas fa-headset mb-3" ></i>
                            <h1 class="mb-1">Support 24/7</h1>
                            <p>Contactez-nous à tout moment (whatsapp, appel, en ligne)</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 mb-4 mb-md-0">
                        <div class="livraison">
                            <i class="fas fa-percent mb-3"></i>
                            <h1 class="mb-1">Offres spéciales</h1>
                            <p>Des remises attrayantes allant jusqu'à 75%, des miniatures ou goodies dans chacune de vos commandes</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 mb-4 mb-md-0">
                        <div class="livraison">
                            <i class="fas fa-truck mb-3"></i>
                            <h1 class="mb-1">Livraison gratuite</h1>
                            <p>Pour les commandes de 200 Dh et plus, partout où vous êtes, avec une livraison de 24h ou 48h max</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 mb-4 mb-md-0">
                        <div class="livraison">
                            <i class="fa fa-user-md mb-3"></i>
                            <h1 class="mb-1">Conseils d'experts</h1>
                            <p>Des conseils d'experts pour vous guider et définir le traitement adéquat</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr class="solid">
        <hr class="solid">

</main>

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


<!--Scripts------------------------------------------------------->

	<!--FontAwesome-->
<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>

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