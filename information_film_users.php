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
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/agency.js"></script>
</head>

<body id="page-top" data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="54">
    <nav class="navbar navbar-dark navbar-expand-lg fixed-top bg-dark" id="mainNav">
        <div class="container"><a class="navbar-brand" href="page_users.php">Cinepedia</a><button data-bs-toggle="collapse" data-bs-target="#navbarResponsive" class="navbar-toggler navbar-toggler-right" type="button" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><i class="fa fa-bars"></i></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto text-uppercase">
				    <li class="nav-item"><a class="nav-link" href="page_users.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="producteur_users.php">Producteur</a></li>
                    <li class="nav-item"><a class="nav-link" href="connexion.php">Deconnexion</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="bg-light" id="portfolio">
        <div class="container">
            <div class="row">
                <h3 class="text-muted section-subheading"></h3>
<?php
//Connexion bdd
//try{$bdd = new PDO('mysql:host=172.16.202.101;dbname=cinema','djamel','1+1=deux');}
	try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}
    catch(Exception $e) {die('Erreur de connexion : ' . $e->getMessage());}
    $id=$_GET['id'];
    $result= $bdd->prepare('SELECT * FROM film INNER JOIN artiste ON Artiste_idRealisateur=artiste.idArtiste INNER JOIN genre ON Genre_idGenre=idGenre where idFilm='.$id.';');
    $result->execute();
    $tableaux = $result->fetchAll();
    foreach ($tableaux as $key)
        {
            echo '
            <div class="col-lg-12 text-center">
			<a class="nav-link" href="film_users.php">Page précédente</a>
			<h2 class="text-uppercase section-heading">'.$key['titre'].'</h2>
            <div class="row">
			<div class="col-sm-6 col-md-4 portfolio-item" style="alignment: center"><img src="'.$key['imag'].'"/></div>
			<div class="col-sm-6 col-md-4 portfolio-item" style="alignment: center"><img src="'.$key['image'].'"/></div>';
			
		
            echo "Titre: " .$key['titre']."</br>";
            echo "<br>";
            echo  "Genre: " .$key['libelle'] . "</br>";
            echo "<br>";
            echo "Année de sortie:" .$key['annee']."</br>";
            echo "<br>";
			echo "Acteurs ou Realisateur notable: ".$key['prenom']." ".$key['nom']."</br>";
            echo "<br>";
            echo "resumer: <br>".$key['resumer']."</br>";
            echo "</br>";
			
        }
/////////////////////////////////////////////////////////////////////////////////////////////
//pour noter
session_start();
try {$bdd = new PDO('mysql:host=localhost;dbname=cinema', 'root', '');}
catch (Exception $e)
{
    die('Erreur de connexion : ' . $e->getMessage());
}
$id = $_GET['id'];
//liste deroulante pour choisir une note de 0 à 10
echo '<div>
    <form action="information_film_users.php?id=' . $id . '" method="post" accept-charset="UTF-8">
        Mon commentaire</br>
        <textarea name="commentaire" rows="4" cols="50"></textarea></br>
          </select></td>
            </tr>
            <tr>
                <td><label>Note</label></td>
                <td ><select name="note">
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option>
                <option value="10">10</option>
          </select></td>
            </tr>
        <input type="button" value="Poster" onclick="this.form.submit()">
    </form>
</div></body></html>';

$user = $_SESSION['donnee']['idInternaute'];
if (isset($_POST['commentaire'])) {
    $commentaire = utf8_decode($_POST['commentaire']);
    $note        = $_POST['note'];
    $req         = $bdd->prepare('INSERT IGNORE INTO cinema.noter(Internaute_idInternaute,Film_idFilm,note,commentaire) VALUES (?, ?, ?,?)');//marque directement bdd
    $req->execute([$user, $id, $note, $commentaire]) or die(print_r($req->errorInfo()));
    header('Location: information_film_users.php?id=' . $id . '');//voir lien envoyer sur discord 
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////

?>
			</div>
			</div>
        </div>
    </section>
</html>

<?php
//pour voir commentaire
try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}
catch(Exception $e) {die('Erreur de connexion : ' . $e->getMessage());}
    
    $id = $_SESSION['donnee']['idInternaute'];
    $result= $bdd->prepare('SELECT * FROM noter INNER JOIN internaute on Internaute_idInternaute = idInternaute where Film_idFilm='.$id.';');
    $result->execute();
    $tableaux = $result->fetchAll();

   // echo $tableaux['prenom'];
   foreach ($tableaux as $key)
        {
            echo '
            <div class="col-lg-12 text-right">';
            echo " <b>" .$key['prenom']."</b> :".$key['commentaire']."</br>";
            echo "<br>";
        }
?>
