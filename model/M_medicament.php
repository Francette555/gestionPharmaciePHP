<?php
    require_once "connexion.php";

    class M_medicament extends M_connexion
    {
        //initiation des données 
        private $numMed; 
        private $design; 
        private $prix_unitaire;
        private $stock;

        //Tableau qui servira d'une cache pour stocker les valeurs recuperés de la DB
        private $tmedicament; 
        private $tmedicament1;
        private $tmedicament2;

        //Initialisation du constructeur
        public function __construct($numMed,$design,$prix_unitaire,$stock)
        {
            $this->numMed = $numMed; 
            $this->design= $design;
            $this->prix_unitaire= $prix_unitaire;
            $this->stock= $stock;
        }

        //Initialisation des accesseurs get&set
        public function getNumMed(){ 
            return $this->numMed; 
        }
        public function setNumMed($numMed){ 
            $this->numMed = $numMed;
        }
        public function getDesign(){
            return $this->design;
        }
        public function setDesign($design){
            $this->design = $design;
        }
        public function getPrix_unitaire(){
            return $this->prix_unitaire;
        }
        public function setPrix_unitaire($prix_unitaire){
            $this->prix_unitaire = $prix_unitaire;
        }
        public function getStock(){
            return $this->stock;
        }
        public function setStock($stock){
            $this->stock = $stock;
        }
        public function setTmedicament($tmedicament){
            $this->tmedicament[] = $tmedicament;
        }
        public function getTmedicament(){
            return $this->tmedicament;
        }
        public function setTmedicament1($tmedicament1){
            $this->tmedicament1[] = $tmedicament1;
        }
        /*public function getTmedicament1(){
            return $this->tmedicaments1;
        }*/
        public function setTmedicament2($tmedicament2){
            $this->tmedicament2[] = $tmedicament2;
        }

        /*Récuperation des données de la table medicament et on les stockeu tmedicament 
        (qui se comme dit précedement) qui sera afficher sur l'interface à chaque chargement*/
        public function afficheTableMedicament() 
        {
            $sql = $this->getconndb()->prepare("SELECT * FROM medicament"); 
            $sql->execute();
                //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
            $tableMedicament = $sql->fetchAll(PDO::FETCH_ASSOC); 
            $sql->closeCursor();

                //foreach: une boucle spéciale en php pour un tableau associatif 
            foreach($tableMedicament as $dtMedicament) 
            {
                $tmedicament = new M_medicament($dtMedicament['numMed'],$dtMedicament['design'],$dtMedicament['prix_unitaire'],$dtMedicament['stock']);
                $this->setTmedicament($tmedicament); //izay misy this de manondro an'le private ary zay hanondro private de ts maints misy this
            }
        }

        //Selection de la table medicament par sa clé prima le tableau t$tmedicament
        public function getTmedicamentBynumMed($numMed)
        {
            for($i=0; $i < count($this->$tmedicament);$i++)
            {
                if($this->$tmedicament[$i]->getnumMed() === $numMed)
                {
                    return $this->$tmedicament[$i];
                }
            }
        }

         /*********************AJOUTER UN NOUVEAU MEDICAMENT*************************/
         public function ajoutMedicament($numMed,$design,$prix_unitaire,$stock)
         {
             $sql_ajout = "INSERT INTO medicament (numMed, design, prix_unitaire, stock) VALUES(:v_numMed, :v_design, :v_prix_unitaire, :v_stock)";
             $sql = $this->getconndb()->prepare($sql_ajout);
                 //PDO::PARAM_TYPE : 3eme parametre facultatif, c just pour pointer le type de la colonne (par défaut param_str) 
                 //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
             $sql->bindValue(":v_numMed",$numMed,PDO::PARAM_STR);   
             $sql->bindValue(":v_design",$design,PDO::PARAM_STR);
             $sql->bindValue(":v_prix_unitaire",$prix_unitaire,PDO::PARAM_STR);
        
             $sql->bindValue(":v_stock",$stock,PDO::PARAM_INT);
            
                 //execution du sql
             $resultat = $sql->execute();
             $sql->closeCursor();
       
                 //Resulat est de type booléen comme "execute", soit faux soit vrai, soit succes soit echec
             if($resultat != 0)
             {
                 $nouveauMedicament= new model_medicament($this->getconndb()->$numMed,$design,$prix_unitaire,$stock);
                 $this->setTMedicament($nouveauMedicament);
                 //Au cas où la clé primaire est autoincrementé, on utilise la fonction "lastinsertId" pour l'inclure dans le tableau(cache);
             }        
         }

         /*********************MODIFICATION D'UN MEDICAMENT*******************************/
        public function modifMedicament($numMed,$design,$prix_unitaire,$stock)
        {
            $sql_modif = "UPDATE medicamment SET design = :val_design, $prix_unitaire = :val_prix_unitaire, $stock = :val_stock  WHERE numMed = :val_numMed";
            $sql = $this->getconndb()->prepare($sql_modif);            
                //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
            $sql->bindValue(":val_numMed",$numMed,PDO::PARAM_STR);
            $sql->bindValue(":val_design",$design,PDO::PARAM_STR);
            
            $sql->bindValue(":val_prix_unitaire",$prix_unitaire,PDO::PARAM_STR);
            $sql->bindValue(":val_stock",$stock,PDO::PARAM_INT);
            
                //execution du sql
            $resultat = $sql->execute();
            $sql->closeCursor();

            if($resultat != 0)
            {
              
                $this->getMedicamentBynumMed($numMed)->setNumMed($numMed);
            
                $this->getMedicamentBynumMed($numMed)->setPrix_unitaire($prix_unitaire);
                $this->getMedicamentBynumMed($numMed)->setDesign($design);
                $this->getMedicamentBynumMed($numMed)->setStock($stock);
            }
        } 

        /***********************SUPPRESSION D'UN MEDICAMENT**************************/
        public function supprMedicament($numMed)
        {
            $sql_suppr = "DELETE FROM medicament WHERE numMed = :val_numMed";
            $sql = $this->getconndb()->prepare($sql_suppr);
            
            $sql->bindValue(":val_numMed",$numMed,PDO::PARAM_STR);
            $resultat = $sql->execute();
            $sql->closeCursor();

            if($resultat != 0)
            {
                $medSuppr = $this->getMedicamentBynumMed($numMed);
                    //fonction en php pour supprimer une ligne dans un tableau
                unset($medSuppr);
            }
        }

        /****************RECHERCHE MEDICAMENT PAR SON DESIGNATION****************/
        public function rechercheMedicament($recherche)
        {
            $sql_recherche= "SELECT * FROM medicament WHERE design LIKE '%$recherche%' ";
            $sql = $this->getconndb()->prepare($sql_recherche);
            $sql->execute();
                //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
            $tableMedicament = $sql->fetchAll(PDO::FETCH_ASSOC);
            $sql->closeCursor();
            //print_r($tableMedicament);
                //foreach: une boucle spéciale en php pour un tableau associatif 
            foreach($tableMedicament as $dtmedicament)
            {
                $tmedicament1 = new model_medicament($dtmedicament['numMed'],$dtmedicament['design'],$dtmedicament['prix_unitaire'],$dtmedicament['stock']);
                $this->setTMedicament1($tmedicament1);
            }
            return $this->tmedicament1;
        }

    }


?>    