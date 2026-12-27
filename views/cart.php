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
                echo '<script>window.location="cart.php"</script>';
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
                    echo '<script>window.location="cart.php"</script>';
                }
            }
        }
    }
?>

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
    <title>PharmaLive | Panier</title>

    <!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!--CSS File-->
	<link rel="stylesheet" type="text/css" href="../css/myProfile.css">

	<!--Font Awsome-->
	<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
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
        color: #50e043;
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
    .containerbtn {
      display: flex;
      align-items: center;
      justify-content: center;
	}

	.btn{
		width: 200px;
	}

</style>

<!----Header------------------------------------------------------->

	<header id="homeadmin">

	<!--Hamburger menu-->
		<div class="container">
			<div class="hamburger-menu">
				<i class="fas fa-bars toggle"></i>
				<i class="fas fa-times toggle"></i>
			</div>

	<!--Navigation bar + Logo-->
			<nav class="d-flex align-items-center justify-content-center justify-content-lg-between">
				<a class="navbar-brand" href="home.php">
					<img class="img-fluid" src="../images/logo1.png">	
				</a>
				<ul class="nav-list text-center p-0">
					<li class="nav-item">
						<a class="nav-link" href="home.php">Acceuil</a>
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

			
		</div>
	</header>

	<main>

<!--Middle section us---------------------------------------------------->
		
	<section class="about" id="about">
			<div class="container ">
				<!----------------------------      Les details du panier    ------------------------------>
        <div style="clear: both"></div>
        <h3 class="title2">Les Details du panier</h3>
        <div class="table-responsive">
            <table class="table table-bordered">
            <tr>
                <th width="30%">Nom du produit</th>
                <th width="10%">Quantité</th>
                <th width="13%">Prix unitaire</th>
                <th width="10%">Total</th>
                <th width="17%">Supprimer</th>
            </tr>

            <?php
                if(!empty($_SESSION["cart"])){
                    $total = 0;
                    foreach ($_SESSION["cart"] as $key => $value) {
                        ?>
                        <tr>
                            <td><?php echo $value["item_name"]; ?></td>
                            <td><?php echo $value["item_quantity"]; ?></td>
                            <td> <?php echo $value["product_price"]; ?> dhs</td>
                            <td>
                                 <?php echo number_format($value["item_quantity"] * $value["product_price"], 2); ?> dhs</td>
                            <td><a href="cart.php?action=delete&id=<?php echo $value["product_id"]; ?>"><span
                                        class="text-danger">Supprimer</span></a></td>

                        </tr>
                        <?php
                        $total = $total + ($value["item_quantity"] * $value["product_price"]);
                    }
                        ?>
                        <tr> <!-- Total panier  -->
                            <td colspan="3" align="right">Total</td>
                            <th align="right"> <?php echo number_format($total, 2); ?> dhs</th>
                            <td></td>
                        </tr>
                        <?php
                    }
                ?>
            </table>
        </div>
        <div class="containerbtn">
        	<a class="btn mt-4 mb-5 mb-md-0 mr-4" href="auth.php">Valider ma commande</a>
        	<a class="btn mt-4 mb-5 mb-md-0" href="products.php">Continuer mes achats</a>
        </div>
      	</div>
		</section>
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