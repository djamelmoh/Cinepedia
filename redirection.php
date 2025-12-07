<?php

//conferre 1er tp
session_start();

$email = $_POST['login'];
$password = $_POST['mdp'];

//connexion bdd
//try{$bdd = new PDO('mysql:host=172.16.202.101;dbname=cinema','djamel','1+1=deux');} 
try{$bdd = new PDO('mysql:host=localhost;dbname=cinema','root','');}
catch(Exception $e){die('Erreur de connexion : '.$e->getMessage());}

//preparation de la requête pour formulaire formulaire
$req = $bdd -> prepare('SELECT * FROM internaute WHERE password=:password AND email=:email');
$req->execute(array('password' => $password,'email' => $email)) or die(print_r($req->errorInfo()));

$donnee = $req->fetch();
$req->closeCursor();

switch($donnee['admin']){

    case '1' 	:	
        $_SESSION['admin']=true;
        $_SESSION['admin']= $donnee['admin'];
        header('Location: page_admin.php');//envoie vers page_admin.php
        break;

    case '0'		:	
        $_SESSION['admin']=false;
        $_SESSION['nom']= $donnee['nom'];
        header('Location: page_users.php');//envoie vers page_users.php
		echo "Bonjour", $donnee['nom'];
        break;

    default			:	
        $_SESSION['nom']='';
        header('Location: connexion.php');//envoie vers index.php
        break;
}


?>