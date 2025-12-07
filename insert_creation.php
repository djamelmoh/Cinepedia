<?php

echo'<p><a class="nav-link" href="insert.php">Page précédente<a><p>';

session_start();
$idFilm = $_POST['idFilm'];
$titre = $_POST['Titre'];
$annee = $_POST['Date'];
$resumer = $_POST['Resumer'];
$Artiste_idRealisateur = $_POST['Artiste_idRealisateur'];
$Genre_idGenre = $_POST['Genre_idGenre'];
$imag = $_POST['imag'];


echo 'idFilm = '.$idFilm. 'titre = '. $titre .'annee = '. $annee.'resumer = '. $resumer.'Artiste_idRealisateur = '. $Artiste_idRealisateur.'Genre_idGenre = '. $Genre_idGenre. $imag .'imag = ';

//connexion bdd
try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}
catch(Exception $e){die('Erreur de connexion : '.$e->getMessage());}
   

    //preparation de la requête                                                            
    $req = $bdd -> prepare('INSERT INTO film (idFilm,titre,annee,resumer,Artiste_idRealisateur,Genre_idGenre,imag) VALUES (?, ?, ?,?,?,?,?)');
    $req->execute([$idFilm,$titre,$annee,$resumer,$Artiste_idRealisateur,$Genre_idGenre,$imag]) or die(print_r($req->errorInfo()));

   

?>
<!--dja-->

