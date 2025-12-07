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
        <div class="container"><a class="navbar-brand" href="index.php">Cinepedia</a><button data-bs-toggle="collapse" data-bs-target="#navbarResponsive" class="navbar-toggler navbar-toggler-right" type="button" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><i class="fa fa-bars"></i></button>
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
                    <h2 class="text-uppercase section-heading">Ajout</h2>
                    <h3 class="text-muted section-subheading"></h3>
                </div>
							
		
		 
<fieldset>
	<div id="Film" style="display: block">
    <form action="insert_creation.php" method="post">
	   <table>
	        <tr>
            <td><label for="idFilm">idFilm</label></td> <td><input type="text" name="idFilm" id="idFilm" /><br/></td>
            </tr> 
			
            <tr>
            <td><label for="Titre">Titre</label></td> <td><input type="text" name="Titre" id="Titre" /><br/></td>
            </tr>
            
			<tr>
            <td><label for="Date">Année</label></td> <td><input type="text" name="Date"  id="Date"/><br/></td>
            </tr>
           
            <tr>
            <td><label for="Resumer">Resumer</label></td> <td><textarea name="Resumer" id="Resumer"></textarea><br/></td>
            </tr>
			
			<tr>
            <td><label for="Artiste_idRealisateur">Artiste_idRealisateur</label></td> <td><input type="text" name="Artiste_idRealisateur" id="Artiste_idRealisateur" /><br/></td>
            </tr> 
			
			<tr>
            <td><label for="Genre_idGenre">Genre_idGenre</label></td> <td><input type="text" name="Genre_idGenre" id="Genre_idGenre" /><br/></td>
            </tr> 
			
			<tr>
            <td><label for="imag">Image</label></td> <td><input type="text" name="imag" id="imag" /><br/></td>
            </tr> 



   		    <tr>
            <td><button type="submit" class="btn btn-primary">Envoyer</br></td>
            </tr>
        </table>
	</form>
	</div>

</fieldset>

<p><a class="nav-link" href="film.php">Voire page film<a><p>
</div>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/agency.js"></script>
</div>
</html>
<!--dja-->
