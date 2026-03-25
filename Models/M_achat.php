<?php
    require_once "M_connexion.php";

    class M_achat extends M_connexion
    {
        
         //initiation des données 
         private $numAchat;
         private $numMedoc;
         private $nomClient;
         private $nbr;
         private $dateAchat;
 
          //Tableau qui servira d'une cache pour nbrer les valeurs recuperés de la DB
          private $tachat;
          private $tachat1;
          private $tachat2;
 
         //Initialisation du constructeur
         public function __construct($numAchat,$numMedoc,$nomClient,$nbr,$dateAchat)
         {
             $this->numAchat = $numAchat;
             $this->numMedoc = $numMedoc;
             $this->nomClient = $nomClient;
             $this->nbr = $nbr;
             $this->dateAchat = $dateAchat;
         }
 
         //Initialisation des accesseurs get&set
         public function getnumAchat(){
             return $this->numAchat;
         }
         public function setnumAchat($numAchat){
             $this->numAchat = $numAchat;
         }
         public function getnumMedoc(){
             return $this->numMedoc;
         }
         public function setnumMedoc($numMedoc){
             $this->numMedoc = $numMedoc;
         }
         public function getnomClient(){
             return $this->nomClient;
         }
         public function setnomClient($nomClient){
             $this->nomClient = $nomClient;
         }
         public function getnbr(){
             return $this->nbr;
         }
         public function setnbr($nbr){
             $this->nbr = $nbr;
         }
         public function getdateAchat(){
             return $this->dateAchat;
         }
         public function setdateAchat($dateAchat){
            $this->dateAchat = $dateAchat;
         }
         public function setTachat($tachat){
             $this->tachats[] = $tachat;
         }
         public function getTachat(){
             return $this->tachats;
         }
 
         public function setTachat1($tachat1){
             $this->tachats1[] = $tachat1;
         }
         /*public function getTachat1(){
             return $this->tachats1;
         }*/
         public function setTachat2($tachat2){
             $this->tachats2[] = $tachat2;
         }
         /*public function getTachat2(){
             return $this->tachats2;
         }*/
 
         /*Récuperation des données de la table achat et on les nbre dans le tableau tachat 
         (qui servira une cache comme dit précedement) qui sera afficher sur l'interface à chaque chargement*/
         public function afficheTableachat()
         {
             $requete = $this->getcnxbd()->prepare("SELECT * FROM achat");
             $requete->execute();
                 //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
             $table_achat = $requete->fetchAll(PDO::FETCH_ASSOC);
             $requete->closeCursor();
 
                 //foreach: une boucle spéciale en php pour un tableau associatif 
             foreach($table_achat as $dtachat)
             {
                 $tachat = new model_achat($dtachat['numAchat'],$dtachat['numMedoc'],$dtachat['nomClient'],$dtachat['nbr'],$dtdateAchat['dateAchat']);
                 $this->setTachat($tachat);
             }
         }
 
         //Selection de la table achat par sa clé primaire numAchat dans le tableau tachat
         public function getTachatnumAchat($numAchat)
         {
             for($i=0; $i < count($this->tachats);$i++)
             {
                 if($this->tachats[$i]->getnumAchat() === $numAchat)
                 {
                     return $this->tachats[$i];
                 }
             }
         }
 
          /*********************AJOUTER UN NOUVEAU achat*************************/
          public function ajoutachat($numAchat,$numMedoc,$nomClient,$nbr)
          {
              $requete_ajout = "INSERT INTO achat (numAchat, numMedoc, nomClient, nbr,dateAchat) VALUES(:v_numAchat, :v_numMedoc, :v_nomClient, :v_nbr, :v_dateAchat)";
              $requete = $this->getcnxbd()->prepare($requete_ajout);
                  //PDO::PARAM_TYPE : 3eme parametre facultatif, c just pour pointer le type de la colonne (par défaut param_str) 
                  //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
              $requete->bindValue(":v_numAchat",$numAchat,PDO::PARAM_STR);
              $requete->bindValue(":v_numMedoc",$numMedoc,PDO::PARAM_STR);
              $requete->bindValue(":v_nomClient",$nomClient,PDO::PARAM_STR);
              $requete->bindValue(":v_nbr",$nbr,PDO::PARAM_STR);
              $requete->bindValue(":v_dateAchat",$dateAchat,PDO::PARAM_STR);
  
                  //execution du requete
              $resultat = $requete->execute();
              $requete->closeCursor();
        
                  //Resulat est de type booléen comme "execute", soit faux soit vrai, soit succes soit echec
              if($resultat != 0)
              {
                  $nouveauachat= new model_achat($this->getcnxbd()->$numAchat,$numMedoc,$nomClient,$nbr,);
                  $this->setTachat($nouveauachat);
                  //Au cas où la clé primaire est autoincrementé, on utilise la fonction "lastinsertId" pour l'inclure dans le tableau(cache);
              }
          }
 
                 /*********************MODIFICATION D'UN achat*******************************/
         public function modificationachat($numAchat,$numMedoc,$nomClient,$nbr)
         {
             $requete_modif = "UPDATE achat SET numMedoc = :val_numMedoc, nomClient = :val_nomClient,nbr = :val_nbr 
             WHERE numAchat = :val_numAchat";
             $requete = $this->getconnexionbd()->prepare($requete_modif);            
                 //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
             $requete->bindValue(":val_numAchat",$numAchat,PDO::PARAM_STR);
             $requete->bindValue(":val_numMedoc",$numMedoc,PDO::PARAM_STR);
             $requete->bindValue(":val_nomClient",$nomClient,PDO::PARAM_STR);
             $requete->bindValue(":val_nbr",$nbr,PDO::PARAM_STR);
             $requete->bindValue(":v_dateAchat",$dateAchat,PDO::PARAM_STR);
           
 
                 //execution du requete
             $resultat = $requete->execute();
             $requete->closeCursor();
 
             if($resultat != 0)
             {
                 $this->getachatBynumAchat($numAchat)->setnumMedoc($numMedoc);
                 $this->getachatBynumAchat($numAchat)->setnomClient($nomClient);
                 $this->getachatBynumAchat($numAchat)->setnbr($nbr);
                 $this->getachatBynumAchat($numAchat)->setnbr($dateAchat);
                
             }
         } 
 
         /***********************SUPPRESSION D'UN achat**************************/
         public function suppressionachat($numAchat)
         {
             $requetesuppr = "DELETE FROM achat WHERE numAchat = :val_numAchat";
             $requete = $this->getconnexionbd()->prepare($requetesuppr);
             
             $requete->bindValue(":val_numAchat",$numAchat,PDO::PARAM_STR);
             $resultat = $requete->execute();
             $requete->closeCursor();
 
             if($resultat != 0)
             {
                 $achat_supprime = $this->getachatBynumAchat($numAchat);
                     //fonction en php pour supprimer une ligne dans un tableau
                 unset($achat_supprime);
             }
         }
 
         /****************RECHERCHE achat PAR SON numMedoc OU SON nomClient****************/
         public function rechercheachat($donneeCherchee)
         {
             $requete_recherche_achat = "SELECT * FROM achat WHERE numMedoc LIKE '%$donneeCherchee%' OR nomClient LIKE '%$donneeCherchee%' OR nbr LIKE '%$donneeCherchee%' OR dateAchat LIKE '%$donneeCherchee%'";
             $requete = $this->getcnxbd()->prepare($requete_recherche_achat);
             $requete->execute();
                 //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
             $table_achat = $requete->fetchAll(PDO::FETCH_ASSOC);
             $requete->closeCursor();
             //print_r($table_achat);
                 //foreach: une boucle spéciale en php pour un tableau associatif 
             foreach($table_achat as $dtachat)
             {
                 $tachat1 = new model_achat($dtachat['numAchat'],$dtachat['nbr'],$dtachat['numMedoc'],$dtachat['nomClient'],$dateAchat['dateAchat']);
                 $this->setTachat1($tachat1);
             }
             return $this->tachats1;
         }
 
         /***********RECHERCHE PERSONNES PAS ENCORE ETE AFFECTES************/
         public function rechercheachatNonAffecte($numAchat)
         {
             $rechercheNonAffecte = "SELECT * FROM achat WHERE numAchat NOT IN (SELECT numAchat FROM affecter)";
             $requete = $this->getcnxbd()->prepare($rechercheNonAffecte);
             $requete->execute();
                 //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
             $table_achat = $requete->fetchAll(PDO::FETCH_ASSOC);
             $requete->closeCursor();
             //print_r($table_achat); 
 
                 //foreach: une boucle spéciale en php pour un tableau associatif 
             foreach($table_achat as $dtachat)
             {
                 $tachat2 = new model_achat($dtachat['numAchat'],$dtachat['nbr'],$dtachat['numMedoc'],$dtachat['nomClient'],$dtdateAchat['dateAchat']);
                 //print_r($tachat2);
                 $this->setTachat2($tachat2);
             }
              return $this->tachats2;
         }
    }