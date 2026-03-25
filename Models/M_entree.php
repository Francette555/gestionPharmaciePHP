<?php
    require_once "M_connexion.php";

    class M_entree extends M_connexion
    {
        
         //initiation des données 
         private $numEntree;
         private $numMedoc;
         private $stockEntree;
         private $dateEntree;
 
          //Tableau qui servira d'une cache pour stocker les valeurs recuperés de la DB
          private $tentree;
          private $tentree1;
          private $tentree2;
 
         //Initialisation du constructeur
         public function __construct($numEntree,$numMedoc,$stockEntree,$dateEntree)
         {
             $this->numEntree = $numEntree;
             $this->numMedoc = $numMedoc;
             $this->stockEntree = $stockEntree;
             $this->dateEntree = $dateEntree;
         }
 
         //Initialisation des accesseurs get&set
         public function getnumEntree(){
             return $this->numEntree;
         }
         public function setnumEntree($numEntree){
             $this->numEntree = $numEntree;
         }
         public function getnumMedoc(){
             return $this->numMedoc;
         }
         public function setnumMedoc($numMedoc){
             $this->numMedoc = $numMedoc;
         }
         public function getstockEntree(){
             return $this->stockEntree;
         }
         public function setstockEntree($stockEntree){
             $this->stockEntree = $stockEntree;
         }
         public function getdateEntree(){
             return $this->dateEntree;
         }
         public function setdateEntree($dateEntree){
             $this->dateEntree = $dateEntree;
         }
         public function setTentree($tentree){
             $this->tentrees[] = $tentree;
         }
         public function getTentree(){
             return $this->tentrees;
         }
 
         public function setTentree1($tentree1){
             $this->tentrees1[] = $tentree1;
         }
         /*public function getTentree1(){
             return $this->tentrees1;
         }*/
         public function setTentree2($tentree2){
             $this->tentrees2[] = $tentree2;
         }
         /*public function getTentree2(){
             return $this->tentrees2;
         }*/
 
         /*Récuperation des données de la table entree et on les stocke dans le tableau tentree 
         (qui servira une cache comme dit précedement) qui sera afficher sur l'interface à chaque chargement*/
         public function afficheTableentree()
         {
             $requete = $this->getcnxbd()->prepare("SELECT * FROM entree");
             $requete->execute();
                 //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
             $table_entree = $requete->fetchAll(PDO::FETCH_ASSOC);
             $requete->closeCursor();
 
                 //foreach: une boucle spéciale en php pour un tableau associatif 
             foreach($table_entree as $dtentree)
             {
                 $tentree = new model_entree($dtentree['numEntree'],$dtentree['numMedoc'],$dtentree['stockEntree'],$dtentree['dateEntree']);
                 $this->setTentree($tentree);
             }
         }
 
         //Selection de la table entree par sa clé primaire numEntree dans le tableau tentree
         public function getTentreenumEntree($numEntree)
         {
             for($i=0; $i < count($this->tentrees);$i++)
             {
                 if($this->tentrees[$i]->getnumEntree() === $numEntree)
                 {
                     return $this->tentrees[$i];
                 }
             }
         }
 
          /*********************AJOUTER UN NOUVEAU entree*************************/
          public function ajoutentree($numEntree,$numMedoc,$stockEntree,$dateEntree)
          {
              $requete_ajout = "INSERT INTO entree (numEntree, numMedoc, stockEntree, dateEntree) VALUES(:v_numEntree, :v_numMedoc, :v_stockEntree, :v_dateEntree)";
              $requete = $this->getcnxbd()->prepare($requete_ajout);
                  //PDO::PARAM_TYPE : 3eme parametre facultatif, c just pour pointer le type de la colonne (par défaut param_str) 
                  //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
              $requete->bindValue(":v_numEntree",$numEntree,PDO::PARAM_STR);
              $requete->bindValue(":v_numMedoc",$numMedoc,PDO::PARAM_STR);
              $requete->bindValue(":v_stockEntree",$stockEntree,PDO::PARAM_STR);
              $requete->bindValue(":v_dateEntree",$dateEntree,PDO::PARAM_STR);
             
  
                  //execution du requete
              $resultat = $requete->execute();
              $requete->closeCursor();
        
                  //Resulat est de type booléen comme "execute", soit faux soit vrai, soit succes soit echec
              if($resultat != 0)
              {
                  $nouveauentree= new model_entree($this->getcnxbd()->$numEntree,$numMedoc,$stockEntree,$dateEntree,);
                  $this->setTentree($nouveauentree);
                  //Au cas où la clé primaire est autoincrementé, on utilise la fonction "lastinsertId" pour l'inclure dans le tableau(cache);
              }
          }
 
                 /*********************MODIFICATION D'UN entree*******************************/
         public function modificationentree($numEntree,$numMedoc,$stockEntree,$dateEntree)
         {
             $requete_modif = "UPDATE entree SET numMedoc = :val_numMedoc, stockEntree = :val_stockEntree,dateEntree = :val_dateEntree 
             WHERE numEntree = :val_numEntree";
             $requete = $this->getconnexionbd()->prepare($requete_modif);            
                 //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
             $requete->bindValue(":val_numEntree",$numEntree,PDO::PARAM_STR);
             $requete->bindValue(":val_numMedoc",$numMedoc,PDO::PARAM_STR);
             $requete->bindValue(":val_stockEntree",$stockEntree,PDO::PARAM_STR);
             $requete->bindValue(":val_Stock",$dateEntree,PDO::PARAM_STR);
           
 
                 //execution du requete
             $resultat = $requete->execute();
             $requete->closeCursor();
 
             if($resultat != 0)
             {
                 $this->getentreeBynumEntree($numEntree)->setnumMedoc($numMedoc);
                 $this->getentreeBynumEntree($numEntree)->setstockEntree($stockEntree);
                 $this->getentreeBynumEntree($numEntree)->setdateEntree($dateEntree);
                
             }
         } 
 
         /***********************SUPPRESSION D'UN entree**************************/
         public function suppressionentree($numEntree)
         {
             $requetesuppr = "DELETE FROM entree WHERE numEntree = :val_numEntree";
             $requete = $this->getconnexionbd()->prepare($requetesuppr);
             
             $requete->bindValue(":val_numEntree",$numEntree,PDO::PARAM_STR);
             $resultat = $requete->execute();
             $requete->closeCursor();
 
             if($resultat != 0)
             {
                 $entree_supprime = $this->getentreeBynumEntree($numEntree);
                     //fonction en php pour supprimer une ligne dans un tableau
                 unset($entree_supprime);
             }
         }
 
         /****************RECHERCHE entree PAR SON numMedoc OU SON stockEntree****************/
         public function rechercheentree($donneeCherchee)
         {
             $requete_recherche_entree = "SELECT * FROM entree WHERE numMedoc LIKE '%$donneeCherchee%' OR stockEntree LIKE '%$donneeCherchee%' OR dateEntree LIKE '%$donneeCherchee%'";
             $requete = $this->getcnxbd()->prepare($requete_recherche_entree);
             $requete->execute();
                 //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
             $table_entree = $requete->fetchAll(PDO::FETCH_ASSOC);
             $requete->closeCursor();
             //print_r($table_entree);
                 //foreach: une boucle spéciale en php pour un tableau associatif 
             foreach($table_entree as $dtentree)
             {
                 $tentree1 = new model_entree($dtentree['numEntree'],$dtentree['dateEntree'],$dtentree['numMedoc'],$dtentree['stockEntree']);
                 $this->setTentree1($tentree1);
             }
             return $this->tentrees1;
         }
 
         /***********RECHERCHE PERSONNES PAS ENCORE ETE AFFECTES************/
         public function rechercheentreeNonAffecte($numEntree)
         {
             $rechercheNonAffecte = "SELECT * FROM entree WHERE numEntree NOT IN (SELECT numEntree FROM affecter)";
             $requete = $this->getcnxbd()->prepare($rechercheNonAffecte);
             $requete->execute();
                 //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
             $table_entree = $requete->fetchAll(PDO::FETCH_ASSOC);
             $requete->closeCursor();
             //print_r($table_entree); 
 
                 //foreach: une boucle spéciale en php pour un tableau associatif 
             foreach($table_entree as $dtentree)
             {
                 $tentree2 = new model_entree($dtentree['numEntree'],$dtentree['dateEntree'],$dtentree['numMedoc'],$dtentree['stockEntree']);
                 //print_r($tentree2);
                 $this->setTentree2($tentree2);
             }
              return $this->tentrees2;
         }
    }