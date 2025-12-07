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
	<script src="assets/js/javascript.js"></script>
</head>

<body id="page-top" data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="54">
    <nav class="navbar navbar-dark navbar-expand-lg fixed-top bg-dark" id="mainNav">
        <div class="container"><a class="navbar-brand" href="index.php">Cinepedia</a><button data-bs-toggle="collapse" data-bs-target="#navbarResponsive" class="navbar-toggler navbar-toggler-right" type="button" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><i class="fa fa-bars"></i></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto text-uppercase">
				
                </ul>
            </div>
        </div>
    </nav>
    <section class="bg-light" id="portfolio">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="text-uppercase section-heading">Connexion</h2>
                    <h3 class="text-muted section-subheading"></h3>
                </div>
							
		
		 
<fieldset>
	<button id="sign_button" onclick="sign()">S'inscrire</button> 
	<div id="connexion" style="display: block">
    <form action="redirection.php" method="post">
	   <table>
            <tr>
            <td><label for="login">Mail</label></td> <td><input type="text" name="login" id="login" /><br/></td>
            </tr>
            
			<tr>
            <td><label for="mdp">Mot de passe</label></td> <td><input type="password" name="mdp"  id="mdp"/><br/></td>
            </tr>
           
   		    <tr>
            <td><input type="button" value="Valider" onclick="VerifierLogin(this.form)"/></br></td>
            </tr>
        </table>
	</form>
	</div>

</fieldset>


<div id="inscription" style="display: none">
    <form action="creation.php" method="post">
	<fieldset>
        <table>
            <tr>
                <td><label for="login">Mail</label></td> <td><input type="text" name="login" id="login" /></td>
            </tr>
           
		   <tr>
                <td><label for="mdp">Mot de passe</label></td> <td><input type="password" name="mdp"  id="mdp"/></td>
            </tr>
            
			<tr>
                <td><label>Confirmation</label></td><td><input type="password" name="conf"  id="conf"/></td>
            </tr>

            <tr>
                <td><label for="mdp">Prénom</label></td> <td><input type="text" name="prenom"  id="prenom"/><br/></td>
            </tr>
            
			<tr>
                <td><label for="mdp">Nom</label></td> <td><input type="text" name="nom"  id="nom"/></td>
            </tr>
            
			<tr>
                <td></td> <td><input type="button" value="Valider mes informations" onclick="VerifierInscription(this.form)"/></td>
            </tr>
       
	   </table>
	 </fieldset>
    </form>
</div>

</div>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/agency.js"></script>
</div>
</html>