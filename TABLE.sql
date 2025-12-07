-- MySQL dump 10.13  Distrib 8.0.16, for Win64 (x86_64)
--
-- Host: localhost    Database: cinema
-- ------------------------------------------------------
-- Server version	5.7.19

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
 SET NAMES utf8 ;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `artiste`
--

DROP TABLE IF EXISTS `artiste`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `artiste` (
  `idArtiste` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(45) DEFAULT NULL,
  `prenom` varchar(45) DEFAULT NULL,
  `dateNaiss` varchar(45) DEFAULT NULL,
  `dateMort` varchar(45) DEFAULT NULL,
  `image` longtext,
  PRIMARY KEY (`idArtiste`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artiste`
--

LOCK TABLES `artiste` WRITE;
/*!40000 ALTER TABLE `artiste` DISABLE KEYS */;
INSERT INTO `artiste` VALUES (1,'Scott','Ridley','30-11-1937','est vivant.','assets/img/prod/ridley.png'),(2,'Hitchcock','Alfred','13-08-1899','est mort le 13-08-1980.','assets/img/prod/alfred.png'),(3,'Kurosawa','Akira','23-03-1910','est mort le  23-09-1998.','assets/img/prod/akira.png'),(4,'Woo','John','01-05-1946','est vivant.','assets/img/prod/john.png'),(5,'Tarantino','Quentin','27-03-1963','est vivant.','assets/img/prod/quentin.png'),(6,'Cameron','James','16-08-1954','est vivant.','assets/img/prod/james.png'),(7,'Tarkovski','Andrei','04-04-1932','est mort le 29-12-1986.','assets/img/prod/andrei.png'),(9,' Jun-Soo','Park','inconnu','est vivant.','assets/img/prod/park.png'),(13,'Henry','Thomas','09-09-1971','est vivant.','assets/img/prod/thomas.png'),(14,'James','Stewart','20-05-1908','est mort le  02-07-1997.','assets/img/prod/stewart.png'),(15,'Rowling ','Joanne ','31-07-1965','est vivant.','assets/img/prod/jk.png'),(16,'Christopher ','Nolan ','30-07-1970','est vivant.','assets/img/prod/nolan.png'),(17,'ex','ex','1','ex',NULL);
/*!40000 ALTER TABLE `artiste` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `film`
--

DROP TABLE IF EXISTS `film`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `film` (
  `idFilm` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `titre` varchar(45) DEFAULT NULL,
  `annee` varchar(4) DEFAULT NULL,
  `resumer` varchar(512) DEFAULT NULL,
  `Artiste_idRealisateur` int(10) unsigned NOT NULL,
  `Genre_idGenre` int(10) unsigned NOT NULL,
  `imag` longtext,
  PRIMARY KEY (`idFilm`),
  KEY `fk_Film_Artiste_idx` (`Artiste_idRealisateur`),
  KEY `fk_Film_Genre1_idx` (`Genre_idGenre`),
  CONSTRAINT `fk_Film_Artiste` FOREIGN KEY (`Artiste_idRealisateur`) REFERENCES `artiste` (`idArtiste`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_Film_Genre1` FOREIGN KEY (`Genre_idGenre`) REFERENCES `genre` (`idGenre`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `film`
--

LOCK TABLES `film` WRITE;
/*!40000 ALTER TABLE `film` DISABLE KEYS */;
INSERT INTO `film` VALUES (1,'Alien','1979','Durant le voyage de retour d\'un immense cargo spatial en mission commerciale de routine, ses passagers, cinq hommes et deux femmes plonges en hibernation, sont tires de leur lethargie dix mois plus tot que prevu par Mother, l\'ordinateur de bord. Ce dernier a en effet capte dans le silence interplanetaire des signaux sonores, et suivant une certaine clause du contrat de navigation, les astronautes sont charges de prospecter tout indice de vie dans l\'espace.',1,6,'assets/img/film/alien.png'),(2,'Vertigo','1958','Scottie, inspecteur de police, a ete limoge parce qu\'il est sujet au vertige. Un de ses vieux amis le charge de surveiller sa tres belle femme, Madeleine, dont le comportement etrange lui fait craindre qu\'elle ne se suicide. Scottie la prend en filature, la sauve d\'une noyade volontaire puis s\'eprend d\'elle. Cependant, en raison de sa peur du vide, il ne parvient pas a l\'empecher de se precipiter du haut d\'un clocher.',2,8,'assets/img/film/vertigo.png'),(3,'Psychose','1960','Phoenix, Arizona. Marion Crane et Sam Loomis sont amants mais le manque d\'argent compromet leur mariage. Sam doit verser une pension alimentaire a son ex-femme et eponger les dettes de son pere. Marion supporte de plus en plus mal cet amour se limitant a des rencontres furtives. De retour au bureau, elle assiste a une transaction immobiliere entre un riche client et son patron, qui la charge de deposer a la banque 40.000 dollars.',2,3,'assets/img/film/psycose.png'),(4,'Kagemusha','1980','En 1573, le Japon est le theatre de guerres incessantes entre clans rivaux. Le plus puissant de ces clans est commande par Shingen Takeda. Au cours du siege du chateau de Noda, Takeda est blesse a mort par un tireur embusque.',3,9,'assets/img/film/kagemusha.png'),(5,'Kill Bill','2003','Au cours d\'une ceremonie de mariage en plein desert, un commando fait irruption dans la chapelle et tire sur les convives. Laissee pour morte, la mariee enceinte retrouve ses esprits apres un coma de quatre ans. Celle qui a auparavant exerce les fonctions de tueuse a gages au sein du Detachement international des Viperes assassines n\'a alors plus qu\'une seule idee en tete: venger la mort de ses proches en eliminant tous les membres de cette organisation criminelle.',5,1,'assets/img/film/kill.png'),(6,'Avatar','2009','Malgre sa paralysie, Jake Sully, un ancien marine immobilise dans un fauteuil roulant, est reste un combattant au plus profond de son etre. Il est recrute pour se rendre a des annees-lumiere de la Terre, sur Pandora, ou de puissants groupes industriels exploitent un minerai rarissime destine a resoudre la crise energetique sur Terre.',6,6,'assets/img/film/avatar.png'),(9,'lesBTS','2019','L\'histoire d\'un groupe de KPOP.',15,1,'assets/img/film/bts.png'),(15,'Harry Potter','2001','Le jour de ses onze ans, Harry Potter, un orphelin eleve par un oncle et une tante qui le detestent, voit son existence bouleversee. Un geant vient le chercher pour l\'emmener au college Poudlard, ecole de sorcellerie ou une place l\'attend depuis toujours.',15,10,'assets/img/film/harry.png'),(16,'The Dark Knight, Le Chevalier Noir','2008','Batman est plus que jamais determine a eradiquer le crime organise qui seme la terreur en ville. Epaule par le lieutenant Jim Gordon et par le procureur de Gotham City, Harvey Dent, Batman voit son champ d\'action s\'elargir. La collaboration des trois hommes s\'avere tres efficace et ne tarde pas a porter ses fruits jusqu\'a ce qu\'un criminel redoutable vienne plonger la ville de Gotham City dans le chaos.',16,1,'assets/img/film/batman.png'),(17,'d','1','ex',1,1,NULL),(19,'col','2021','col',1,3,NULL),(20,'xx','10','z',1,1,NULL);
/*!40000 ALTER TABLE `film` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `genre`
--

DROP TABLE IF EXISTS `genre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `genre` (
  `idGenre` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `libelle` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idGenre`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `genre`
--

LOCK TABLES `genre` WRITE;
/*!40000 ALTER TABLE `genre` DISABLE KEYS */;
INSERT INTO `genre` VALUES (1,'Action'),(2,'Comique'),(3,'Horreur'),(4,'Comedie'),(5,'Dramatique'),(6,'Fiction'),(7,'Peplum'),(8,'Thriller'),(9,'Guerre'),(10,'Fantasy');
/*!40000 ALTER TABLE `genre` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `internaute`
--

DROP TABLE IF EXISTS `internaute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `internaute` (
  `idInternaute` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `prenom` varchar(45) DEFAULT NULL,
  `nom` varchar(45) DEFAULT NULL,
  `email` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `admin` int(1) DEFAULT NULL,
  PRIMARY KEY (`idInternaute`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internaute`
--

LOCK TABLES `internaute` WRITE;
/*!40000 ALTER TABLE `internaute` DISABLE KEYS */;
INSERT INTO `internaute` VALUES (1,'djamel','mohammedi','djamel@gmail.com','1234',0),(2,'julien','loir','julien','12345',0),(3,'Admin','admin','admin','1234',1),(4,'Internaute','Test','internaute','1234',0),(5,'exemple','exemple','exemple@gmail.com','1234',0),(6,'a','a','a@gmail.com','12345',0);
/*!40000 ALTER TABLE `internaute` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jouer`
--

DROP TABLE IF EXISTS `jouer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `jouer` (
  `Artiste_idArtiste` int(10) unsigned NOT NULL,
  `Film_idFilm` int(10) unsigned NOT NULL,
  `role` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`Artiste_idArtiste`,`Film_idFilm`),
  KEY `fk_Jouer_idFilm_idx` (`Film_idFilm`),
  KEY `fk_Jouer_idArtiste_idx` (`Artiste_idArtiste`),
  CONSTRAINT `fk_Jouer_idArtiste` FOREIGN KEY (`Artiste_idArtiste`) REFERENCES `artiste` (`idArtiste`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_Jouer_idFilm` FOREIGN KEY (`Film_idFilm`) REFERENCES `film` (`idFilm`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jouer`
--

LOCK TABLES `jouer` WRITE;
/*!40000 ALTER TABLE `jouer` DISABLE KEYS */;
INSERT INTO `jouer` VALUES (13,1,'Eliott'),(14,2,'Scottie');
/*!40000 ALTER TABLE `jouer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `noter`
--

DROP TABLE IF EXISTS `noter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `noter` (
  `Internaute_idInternaute` int(10) unsigned NOT NULL,
  `Film_idFilm` int(10) unsigned NOT NULL,
  `note` int(11) NOT NULL,
  `commentaire` varchar(128) NOT NULL,
  PRIMARY KEY (`Internaute_idInternaute`,`Film_idFilm`),
  KEY `fk_Noter_idFilm_idx` (`Film_idFilm`),
  KEY `fk_Noter_idInternaute_idx` (`Internaute_idInternaute`),
  CONSTRAINT `fk_Noter_idFilm` FOREIGN KEY (`Film_idFilm`) REFERENCES `film` (`idFilm`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_Noter_idInternaute` FOREIGN KEY (`Internaute_idInternaute`) REFERENCES `internaute` (`idInternaute`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `noter`
--

LOCK TABLES `noter` WRITE;
/*!40000 ALTER TABLE `noter` DISABLE KEYS */;
INSERT INTO `noter` VALUES (1,3,5,'Bof, la fin n\'est pas a la hauteur du reste du film'),(1,5,7,'xcoo'),(2,1,7,'J\'ai adorer le film !');
/*!40000 ALTER TABLE `noter` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-01-15 23:28:50
