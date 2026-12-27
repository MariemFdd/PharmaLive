<!doctype html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">

    <!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Page Icon-->
    <link rel="icon" type="image/png" href="../images/icone.png" />

    <!--Title-->
    <title>PharmaLive | Contact</title>

    <!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!--CSS Files-->
    <link rel="stylesheet" type="text/css" href="../css/Contact.css">
    <link rel="stylesheet" type="text/css" href="../css/header_footer.css">
</head>


<body>  
<!--Header------------------------------------------------------->
<header id="home">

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
				<h5 class="display-4" data-aos="fade-right">Contactez nous</h5>
				<p class="lead mb-4" data-aos="fade-left">Vous savez pas ou commencer notre équipe du service client est à votre entiere disposition pour répondre à vos questions</p>
			</div>
		</div>
	</header>


<main>
<!--Cordonnées (Horaires + Adresse + Contact) ------------------------------------------------->

    <section class="cordonnees" id="menu">
        <div class="container">
            <div class="row text-center text-white">
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="info">
                        <i class="far fa-clock mb-3"></i>
                        <h1 class="mb-4">Horaires d'ouverture</h1>
                        <p>Lundi à Vendredi: 9:00 - 20:30</p>
                        <p>Samedi: 10:00 - 21:30</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="info">
                        <i class="fas fa-map-marked-alt mb-3"></i>
                        <h1 class="mb-4">Notre Adresse</h1>
                        <p>lot 53 n 290 hay chriffa</p>
                        <p>Casablanca, Maroc</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="info">
                        <i class="fas fa-mobile-alt mb-3"></i>
                        <h1 class="mb-4">Contact</h1>
                        <p>Telephone:  05-22-36-37-37</p>
                        <p>Email: contact.pharmalive@gmail.com</p>
                    </div>
                </div>
            </div>
            <hr class="mt-5">
        </div>
    </section>

<!--Google map---------------------------------------------------->

    <section class="map" >
    <div class="container-map">
        <div  class="row align-items-lg-center">
            <div class="map1 col-12" data-aos="fade-up">
                <div id="map-container-google-1" class="z-depth-1-half map-container" style="height: 300px">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d53211.348097977534!2d-7.679398278320333!3d33.534944100000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda6329ea0744297%3A0xa515bf6e44a3792e!2sPARAPHARMACIE%20Notre%20Para!5e0!3m2!1sfr!2sma!4v1688262481610!5m2!1sfr!2sma" frameborder="0" style="border:5px solid #686868;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                </div>
            </div>
        </div> 
    </div>
</section>


<!--Formulaire du Contact------------------------------------------------->

    <section class="formulaire"> 
        <div class="container">
            <div class="row align-items-lg-center">
                <div class="col-12 col-md-6 text-center text-md-left">
                    <div class="formulaire-heading mb-3">
                            <h4>Avez-vous des questions ?</h4>
                            <h1 class="display-4">Nous avons les réponses</h1>

                    <p  class="mb-4">Besoin d'informations supplémentaires, vous avez une question ou une réclamation ? <br>
                        N'hésitez pas à laisser un message et nous vous répondrons dans les plus brefs délais<br></p><br>
                    </div>
                </div>
                <div class="col-12 col-md-6 text-center text-md-left">
                    <form class="formul">
                        <input  id="name"  placeholder="Nom complet" class="myInput" >
                        <br>
                        <br>
                        <input id="email" placeholder="Adresse mail" class="myInput" >
                        <br>
                        <br>
                        <input  id="subject" placeholder="Sujet du contact" class="myInput">
                        <br>
                        <br>
                        <textarea  id="body" placeholder="Votre message" class="myInput" rows="5"></textarea>
                        <br>
                        <br>
                        <input type="button" onclick="sendEmail()" value="Envoyer" class="btn btn-primary">                         
                    </form>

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


<script
  src="http://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="  crossorigin="anonymous">
</script>
<script type="text/javascript">
    function sendEmail(){
        var name = $("#name");
        var email = $("#email");
        var subject = $("#subject");
        var body = $("#body");

        if (isNotEmpty(name) && isNotEmpty(email) && isNotEmpty(subject) && isNotEmpty(body)){
            $.ajax({
                url:'../controllers/send_contact_email.php',
                method:'POST',
                dataType:'json',
                data: {
                    name: name.val(),
                    email: email.val(),
                    subject: subject.val(),
                    body: body.val()
                }, success: function (response) {
                if (response.status  == "success")
                    alert ("l'email a été envoyé !");
                else  {
                    alert("Veuillez réessayer s'il vous plaît !");
                    console.log(response);
                 }
                }
            });
        }
    }
    function isNotEmpty(caller){
        if (caller.val() == ""){
            caller.css('border', '1px solid red');
            return false;
        } else
            caller.css('border', '');
        return true;
    }
</script>

<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="../js/scripts.js" type="text/javascript"></script>

    </body>
</html>