

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Cinepedia</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:400,700">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Kaushan+Script">
    <link rel="stylesheet" href="assets/fonts/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/untitled.css">
</head>

<body id="page-top" data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="54">
    <nav class="navbar navbar-dark navbar-expand-lg fixed-top bg-dark" id="mainNav">
        <div class="container"><a class="navbar-brand" href="page_admin.php">Cinepedia</a><button data-bs-toggle="collapse" data-bs-target="#navbarResponsive" class="navbar-toggler navbar-toggler-right" type="button" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><i class="fa fa-bars"></i></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto text-uppercase">
                <li class="nav-item"><a class="nav-link" href="modifier.php">Modifier</a></li>
					<li class="nav-item"><a class="nav-link" href="supprimer.php">Supprimer</a></li>
                    <li class="nav-item"><a class="nav-link" href="insert.php">Ajout</a></li>
					 <li class="nav-item"><a class="nav-link" href="connexion.php">Deconnexion</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="bg-light" id="portfolio">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
					<h2 class="text-uppercase section-heading">Modifier </h2>
                    <h3 class="text-muted section-subheading"></h3>
                </div>
			</div>				
	</section>
   

<?php
//connexion bdd'
{
try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}

catch(Exception $e)
{
    die('Erreur de connexion : '.$e->getMessage());
}

if(isset($_GET["rechercher"]))
{
    $code = $bdd -> prepare('INSERT FROM `film` WHERE `titre`=(:recherche)');

    $code->execute(array('recherche' => $_GET["rechercher"]))or die(print_r($code->errorInfo()));

}
echo'
			<form id="modifier">
                   Entrer le tire du film que vous voulez modifier:
				   <input class="custom-search-input research" type="search" placeholder="modifier film" name="rechercher">
                    <input type="submit">
            </form>';
}

	
////////////////////////////////////////////////////////////
//connexion bdd'
{
try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}

catch(Exception $e)
{
    die('Erreur de connexion : '.$e->getMessage());
}

if(isset($_GET["rechercher"]))
{
    $code = $bdd -> prepare('INSERT FROM `artiste` WHERE `nom`=(:recherche)');

    $code->execute(array('recherche' => $_GET["rechercher"]))or die(print_r($code->errorInfo()));

}
		echo'
			<form id="modifier1">
					Entrer le nom du producteu5r que vous voulez modifier:
                    <input class="custom-search-input research" type="search" placeholder="modifier producteur" name="rechercher1">
                    <input type="submit">
                </form>';
}


///////////////////////////////////////////////////////////////	

//connexion bdd'
{
try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}

catch(Exception $e)
{
    die('Erreur de connexion : '.$e->getMessage());
}

if(isset($_GET["rechercher"]))
{
		$code = $bdd -> prepare('INSERT FROM `internaute` WHERE `password`=(:recherche)');
		$code->execute(array('recherche' => $_GET["rechercher"]))or die(print_r($code->errorInfo()));

}
		echo'
			<form id="modifier2">
					Entrer le mot de passe de l\'utilisteur que vous voulez modifier:
                    <input class="custom-search-input research" type="search" placeholder="modifier user" name="rechercher2">
                    <input type="submit">
            </form>';
}
?>
	<script src="assets/js/s.js"></script>

	// <script src="assets/js/modifier.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/agency.js"></script>
</body>

</div>
</html>



