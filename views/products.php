<?php
    session_start();
    $database_name = "pharmalivedb";
    $con = mysqli_connect("localhost","root","",$database_name,"3306");

    if (isset($_POST["add"])){
        if (isset($_SESSION["cart"]) || ($_SESSION['email'])){
            $item_array_id = array_column($_SESSION["cart"],"product_id");
            if (!in_array($_GET["id"],$item_array_id)){
                $count = count($_SESSION["cart"]);
                $item_array = array(
                    'product_id' => $_GET["id"],
                    'item_name' => $_POST["hidden_name"],
                    'product_price' => $_POST["hidden_price"],
                    'item_quantity' => $_POST["quantity"],
                );
                $_SESSION["cart"][$count] = $item_array;
                echo '<script>window.location="products.php"</script>';
            }else{
                echo '<script>alert("Produit déjà ajouté au panier")</script>';
                echo '<script>window.location="products.php"</script>';
            }
        }else{
            $item_array = array(
                'product_id' => $_GET["id"],
                'item_name' => $_POST["hidden_name"],
                'product_price' => $_POST["hidden_price"],
                'item_quantity' => $_POST["quantity"],
            );
            $_SESSION["cart"][0] = $item_array;
        }
    }

    if (isset($_GET["action"])){
        if ($_GET["action"] == "delete"){
            foreach ($_SESSION["cart"] as $keys => $value){
                if ($value["product_id"] == $_GET["id"]){
                    unset($_SESSION["cart"][$keys]);
                    echo '<script>alert("Produit supprimé du panier...!")</script>';
                    echo '<script>window.location="products.php"</script>';
                }
            }
        }
    }
?>
<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Page Icon-->
    <link rel="icon" type="image/png" href="../images/icone.png" />

    <!--Title-->
    <title>PharmaLive | Produits</title>
    
    <!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" 
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!--CSS File-->
    <link rel="stylesheet" type="text/css" href="../css/Produits.css">
    <link rel="stylesheet" type="text/css" href="../css/header_footer.css">
    
    <!--Font Awsome-->
    <script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
	<link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">

    <!---Bootstrap---->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>



</head>


<body>
<style>
    
    @import url('https://fonts.googleapis.com/css?family=Titillium+Web');

    *{
        font-family: 'Titillium Web', sans-serif;
    }
    .product{
        border: 1px solid #eaeaec;
        margin: -1px 19px 3px -1px;
        padding: 10px;
        text-align: center;
        background-color: #efefef;
    }
    table, th, tr{
        text-align: center;
    }
    .title2{
        text-align: center;
        color: #66afe9;
        background-color: #efefef;
        padding: 2%;
    }
    h2{
        text-align: center;
        color: #66afe9;
        background-color: #efefef;
        padding: 2%;
    }
    table th{
        background-color: #efefef;
    }

</style>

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
                        
                        if (isset($_SESSION['email'])) {

                            if ($_SESSION['email']=='admin@example.com') {
                                echo '<li class="nav-item">
                                    <a class="nav-link" href="../views/admin_profile.php">Espace Admin</a>
                                    </li>';
                                echo '<li class="nav-item">
                                    <a class="nav-link" href="../controllers/logout.php">Se déconnecter</a>
                                    </li>';
                            }else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="../views/client_profile.php">Espace Client</a>
                            </li>';
                            echo '<li class="nav-item">
                                <a class="nav-link" href="../controllers/logout.php">Se déconnecter</a>
                                </li>';
                        }
                            
                            }else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="../views/auth.php">Espace Client</a>
                            </li>';
                        }
                    
                        ?>
				</ul>
			</nav>

	<!--Texte de bienvenue-->
			<div class="bienvenue" w-100 text-white px-1 px-sm-0>
				
			</div>
		</div>
</header>





<div class="container" style="width: 65%">

<!----------------------------      Nos Produits    ------------------------------>
        <h2>Nos produits</h2>
        <?php
            $query = "SELECT * FROM produit ORDER BY id ASC ";
            $result = mysqli_query($con,$query);
            if(mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_array($result)) {

                    ?>
                    <div class="col-md-3">

                        <form method="post" action="cart.php?action=add&id=<?php echo $row["id"]; ?>">

                            <div class="product">
                                <img src="<?php echo $row["image"]; ?>" class="img-responsive">
                                <h5 class="text-info"><?php echo $row["libelleProduit"]; ?></h5>
                                <h5 class="text-danger"><?php echo $row["prixProduit"]; ?></h5>
                                <input type="text" name="quantity" class="form-control" value="1">
                                <input type="hidden" name="hidden_name" value="<?php echo $row["libelleProduit"]; ?>">
                                <input type="hidden" name="hidden_price" value="<?php echo $row["prixProduit"]; ?>">
                                <input type="submit" name="add" style="margin-top: 5px;" class="btn btn-success"
                                       value="Ajouter au panier">
                            </div>
                        </form>
                    </div>
                    <?php
                }
            }
        ?>


</div>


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
<!--JQuery-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>

<!--Bootstrap-->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!--Java script File-->
<script src="../js/Produits.js" type="text/javascript"></script>



    

</body>
</html>