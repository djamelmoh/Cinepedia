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
    <div class="container"><a class="navbar-brand" href="page_users.php">Cinepedia</a><button data-bs-toggle="collapse" data-bs-target="#navbarResponsive" class="navbar-toggler navbar-toggler-right" type="button" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><i class="fa fa-bars"></i></button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto text-uppercase">
                <li class="nav-item"><a class="nav-link" href="page_users.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="film_users.php">Film</a></li>
                <li class="nav-item"><a class="nav-link" href="connexion.php">Deconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>
<section class="bg-light" id="portfolio">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2 class="text-uppercase section-heading">Producteur</h2>
                <h3 class="text-muted section-subheading"></h3>
            </div>
        </div>

        <div class="row">

<?php
    try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}
    catch(Exception $e) {die('Erreur de connexion : ' . $e->getMessage());}
    $result= $bdd->prepare('SELECT * FROM artiste  ');
    $result->execute();
    $tableaux = $result->fetchAll();
    foreach ($tableaux as $key)
    {
        echo "
		

		<div class='col-sm-6 col-md-4 portfolio-item'> <a href='information_producteur_users.php?id=". $key['idArtiste']."'>
		<div> 
		<img src='".$key['image']."'></a></div>
		<span>".$key['nom']." ".$key['prenom']."</span>
		</div>
		";

    }
?>
        </div>
		</div>
</html>
