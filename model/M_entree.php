<?php
        require_once "connexion.php";

    class M_entree extends M_connexion
    {
         //initiation des données 
         private $numEntree; 
         private $numMed; 
         private $stockEntree; 
         private $dateEntree;
        
         //Tableau qui servira d'une cache pour stocker les valeurs recuperés de la DB
         private $tentree; 
         private $tentree1;
         private $tentree2;
 
         //Initialisation du constructeur
         public function __construct($numEntree,$numMed,$stockEntree,$dateEntree)
         {
             $this->numEntree= $numEntree;
             $this->numMed = $numMed; 
             $this->stockEntree= $stockEntree;
             $this->dateEntree= $dateEntree;
           
         }
 
         //Initialisation des accesseurs get&set
         public function getNumEntree(){
            return $this->numEntree;
        }
        public function setNumEntree($numEntree){
            $this->numEntree= $numEntree;
        }
         public function getNumMed(){ 
             return $this->numMed; 
         }
         public function setNumMed($numMed){ 
             $this->numMed = $numMed;
         }
         public function getStockEntree(){
             return $this->stockEntree;
         }
         public function setStockEntree($stockEntree){
             $this->stockEntree = $stockEntree;
         }
         public function getDateEntree(){
             return $this->dateEntree;
         }
         public function setDateEntree($dateEntree){
             $this->dateEntree = $dateEntree;
         }
         
         public function setTEntree($tentree){
             $this->tentree[] = $tentree;
         }
         public function getTEntree(){
             return $this->tentree;
         }
         public function setTEntree1($tentree1){
             $this->tentree1[] = $tentree1;
         }
         /*public function getTentree1(){
             return $this->tentrees1;
         }*/
         public function setTEntree2($tentree2){
             $this->tentree2[] = $tentree2;
         }
 
         /*Récuperation des données de la table entree et on les stocke dans le tableau tentree 
         (qui servira une cache comme dit précedement) qui sera afficher sur l'interface à chaque chargement*/
         public function afficheTableEntree() 
         {
             $sql = $this->getconndb()->prepare("SELECT * FROM entree"); 
             $sql->execute();
                 //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
             $tableEntree = $sql->fetchAll(PDO::FETCH_ASSOC); 
             $sql->closeCursor();
 
                 //foreach: une boucle spéciale en php pour un tableau associatif 
             foreach($tableEntree as $dtentree) 
             {
                 $tentree = new model_entree($dtentree['numEntree'],$dtentree['numMed'],$dtentree['stockEntree'],$dtentree['dateEntree']);
                 $this->setTentree($tentree); 
             }
         }
 
         //Selection de la table entree par sa clé primaire numEntree dans le tableau t$tentree
         public function get$tentreeBynumEntree($numEntree)
         {
             for($i=0; $i < count($this->$tentree);$i++)
             {
                 if($this->t$tentree[$i]->getnumEntree() === $numEntree)
                 {
                     return $this->t$tentree[$i];
                 }
             }
         }
 
          /*********************AJOUTER UN NOUVEAU ENTREE*************************/
          public function ajoutEntree($numEntree,$numMed,$stockEntree,$dateEntree)
          {
              $sql_ajout = "INSERT INTO entree (numEntree, numMed, stockEntree, dateEntree) VALUES(:v_numEntree, :v_numMed, :v_stockEntree, :v_dateEntree)";
              $sql = $this->getconndb()->prepare($sql_ajout);
                  //PDO::PARAM_TYPE : 3eme parametre facultatif, c just pour pointer le type de la colonne (par défaut param_str) 
                  //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
                 
              $sql->bindValue(":v_numEntree",$numEntree,PDO::PARAM_STR);   
              
              $sql->bindValue(":v_numMed",$numMed,PDO::PARAM_STR);   
              
              $sql->bindValue(":v_dateEntree",$dateEntree,PDO::PARAM_STR);
         
              $sql->bindValue(":v_stockEntree",$stockEntree,PDO::PARAM_INT);
                  //execution du sql
              $resultat = $sql->execute();
              $sql->closeCursor();
        
                  //Resulat est de type booléen comme "execute", soit faux soit vrai, soit succes soit echec
              if($resultat != 0)
              {
                  $nouveauEntree= new model_entree($this->getconndb()->$numEntree,$numMed,$stockEntree,$dateEntree);
                  $this->setTentree($nouveauEntree);
                  //Au cas où la clé primaire est autoincrementé, on utilise la fonction "lastinsertId" pour l'inclure dans le tableau(cache);
              }        
          }
 
          /*********************MODIFICATION D'UN ENTREE*******************************/
         public function modifEntree($numEntree,$numMed,$stockEntree,$dateEntree)
         {
             $sql_modif = "UPDATE entree SET stockEntree = :val_stockEntree, $dateEntree = :val_dateEntree  WHERE numEntree = :val_numEntree";
             $sql = $this->getconndb()->prepare($sql_modif);            
                 //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
             $sql->bindValue(":val_numEntree",$numEntree,PDO::PARAM_STR);
             $sql->bindValue(":val_numMed",$numMed,PDO::PARAM_STR);
             $sql->bindValue(":val_stockEntree",$stockEntree,PDO::PARAM_INT);
             
             $sql->bindValue(":val_dateEntree",$dateEntree,PDO::PARAM_STR);
             
             
                 //execution du sql
             $resultat = $sql->execute();
             $sql->closeCursor();
 
             if($resultat != 0)
             {
                 
                 $this->getEntreeBynumEntree($numEntree)->setNumEntree($numEntree);
                 
                $this->getEntreeBynumEntree($numMed)->setNumMed($numMed);
                 $this->getEntreeBynumEntree($numEntree)->setStockEntree($stockEntree);
                 
                 $this->getEntreeBynumEntree($numEntree)->setDateEntree($dateEntree);
                 
             }
         } 
 
         /***********************SUPPRESSION D'ENTREE**************************/
         public function supprEntree($numEntree)
         {
             $sql_suppr = "DELETE FROM entree WHERE numEntree = :val_numEntree";
             $sql = $this->getconndb()->prepare($sql_suppr);
             
             $sql->bindValue(":val_numEntree",$numEntree,PDO::PARAM_STR);
             $resultat = $sql->execute();
             $sql->closeCursor();
 
             if($resultat != 0)
             {
                 entrSuppr = $this->getEntreeBynumEntree($numEntree);
                     //fonction en php pour supprimer une ligne dans un tableau
                 unset(entrSuppr);
             }
         }
 
         
 
    }
?>    