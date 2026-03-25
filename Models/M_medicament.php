<?php
    require_once "M_connexion.php";
    class M_medicament extends M_connexion
    {
        //initiation des données 
        private $numMedoc;
        private $Design;
        private $prix_unitaire;
        private $Stock;

         //Tableau qui servira d'une cache pour stocker les valeurs recuperés de la DB
         private $tmedicament;
         private $tmedicament1;
         private $tmedicament2;

        //Initialisation du constructeur
        public function __construct($numMedoc,$Design,$prix_unitaire,$Stock)
        {
            $this->numMedoc = $numMedoc;
            $this->Design = $Design;
            $this->prix_unitaire = $prix_unitaire;
            $this->Stock = $Stock;
        }

        //Initialisation des accesseurs get&set
        public function getnumMedoc(){
            return $this->numMedoc;
        }
        public function setnumMedoc($numMedoc){
            $this->numMedoc = $numMedoc;
        }
        public function getDesign(){
            return $this->Design;
        }
        public function setDesign($Design){
            $this->Design = $Design;
        }
        public function getprix_unitaire(){
            return $this->prix_unitaire;
        }
        public function setprix_unitaire($prix_unitaire){
            $this->prix_unitaire = $prix_unitaire;
        }
        public function getStock(){
            return $this->Stock;
        }
        public function setStock($Stock){
            $this->Stock = $Stock;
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
        /*public function getTmedicament2(){
            return $this->tmedicaments2;
        }*/

        /*Récuperation des données de la table medicament et on les stocke dans le tableau tmedicament 
        (qui servira une cache comme dit précedement) qui sera afficher sur l'interface à chaque chargement*/
        public function afficheTablemedicament()
        {
            $requete = $this->getcnxbd()->prepare("SELECT * FROM medicament");
            $requete->execute();
                //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
            $table_medicament = $requete->fetchAll(PDO::FETCH_ASSOC);
            $requete->closeCursor();

                //foreach: une boucle spéciale en php pour un tableau associatif 
            foreach($table_medicament as $dtmedicament)
            {
                $tmedicament = new M_medicament($dtmedicament['numMedoc'],$dtmedicament['Design'],$dtmedicament['prix_unitaire'],$dtmedicament['Stock']);
                $this->setTmedicament($tmedicament);
            }
        }

        //Selection de la table medicament par sa clé primaire numMedoc dans le tableau tmedicament
        public function getTmedicamentnumMedoc($numMedoc)
        {
            for($i=0; $i < count($this->tmedicament);$i++)
            {
                if($this->tmedicament[$i]->getnumMedoc() === $numMedoc)
                {
                    return $this->tmedicament[$i];
                }
            }
        }

         /*********************AJOUTER UN NOUVEAU medicament*************************/
         public function ajoutmedicament($numMedoc,$Design,$prix_unitaire,$Stock)
         {
             $requete_ajout = "INSERT INTO medicament (numMedoc, Design, prix_unitaire, Stock) VALUES(:v_numMedoc, :v_Design, :v_prix_unitaire, :v_Stock)";
             $requete = $this->getcnxbd()->prepare($requete_ajout);
                 //PDO::PARAM_TYPE : 3eme parametre facultatif, c just pour pointer le type de la colonne (par défaut param_str) 
                 //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
             $requete->bindValue(":v_numMedoc",$numMedoc,PDO::PARAM_STR);
             $requete->bindValue(":v_Design",$Design,PDO::PARAM_STR);
             $requete->bindValue(":v_prix_unitaire",$prix_unitaire,PDO::PARAM_INT);
             $requete->bindValue(":v_Stock",$Stock,PDO::PARAM_INT);
            
 
                 //execution du requete
             $resultat = $requete->execute();
             $requete->closeCursor();
       
                 //Resulat est de type booléen comme "execute", soit faux soit vrai, soit succes soit echec
             if($resultat != 0)
             {
                 $nouveaumedicament= new M_medicament($this->getcnxbd()->$numMedoc,$Design,$prix_unitaire,$Stock,);
                 $this->setTmedicament($nouveaumedicament);
                 //Au cas où la clé primaire est autoincrementé, on utilise la fonction "lastinsertId" pour l'inclure dans le tableau(cache);
             }
         }

                /*********************MODIFICATION D'UN medicament*******************************/
        public function modificationmedicament($numMedoc,$Design,$prix_unitaire,$Stock)
        {
            $requete_modif = "UPDATE medicament SET Design = :val_Design, prix_unitaire = :val_prix_unitaire,Stock = :val_Stock 
            WHERE numMedoc = :val_numMedoc";
            $requete = $this->getcnxbd()->prepare($requete_modif);            
                //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
            $requete->bindValue(":val_numMedoc",$numMedoc,PDO::PARAM_STR);
            $requete->bindValue(":val_Design",$Design,PDO::PARAM_STR);
            $requete->bindValue(":val_prix_unitaire",$prix_unitaire,PDO::PARAM_STR);
            $requete->bindValue(":val_Stock",$Stock,PDO::PARAM_STR);
          

                //execution du requete
            $resultat = $requete->execute();
            $requete->closeCursor();

            if($resultat != 0)
            {
                $this->getmedicamentBynumMedoc($numMedoc)->setDesign($Design);
                $this->getmedicamentBynumMedoc($numMedoc)->setprix_unitaire($prix_unitaire);
                $this->getmedicamentBynumMedoc($numMedoc)->setStock($Stock);
               
            }
        } 

        /***********************SUPPRESSION D'UN medicament**************************/
        public function suppressionmedicament($numMedoc)
        {
            $requetesuppr = "DELETE FROM medicament WHERE numMedoc = :val_numMedoc";
            $requete = $this->getcnxbd()->prepare($requetesuppr);
            
            $requete->bindValue(":val_numMedoc",$numMedoc,PDO::PARAM_STR);
            $resultat = $requete->execute();
            $requete->closeCursor();

            if($resultat != 0)
            {
                $medicament_supprime = $this->getmedicamentBynumMedoc($numMedoc);
                    //fonction en php pour supprimer une ligne dans un tableau
                unset($medicament_supprime);
            }
        }

        /****************RECHERCHE medicament PAR SON Design OU SON prix_unitaire****************/
        public function recherchemedicament($donneeCherchee)
        {
            $requete_recherche_medicament = "SELECT * FROM medicament WHERE Design LIKE '%$donneeCherchee%' OR prix_unitaire LIKE '%$donneeCherchee%' OR Stock LIKE '%$donneeCherchee%'";
            $requete = $this->getcnxbd()->prepare($requete_recherche_medicament);
            $requete->execute();
                //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
            $table_medicament = $requete->fetchAll(PDO::FETCH_ASSOC);
            $requete->closeCursor();
            //print_r($table_medicament);
                //foreach: une boucle spéciale en php pour un tableau associatif 
            foreach($table_medicament as $dtmedicament)
            {
                $tmedicament1 = new M_medicament($dtmedicament['numMedoc'],$dtmedicament['Stock'],$dtmedicament['Design'],$dtmedicament['prix_unitaire']);
                $this->setTmedicament1($tmedicament1);
            }
            return $this->tmedicaments1;
        }

        /***********RECHERCHE PERSONNES PAS ENCORE ETE AFFECTES************/
        public function recherchemedicamentNonAffecte($numMedoc)
        {
            $rechercheNonAffecte = "SELECT * FROM medicament WHERE numMedoc NOT IN (SELECT numMedoc FROM affecter)";
            $requete = $this->getcnxbd()->prepare($rechercheNonAffecte);
            $requete->execute();
                //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
            $table_medicament = $requete->fetchAll(PDO::FETCH_ASSOC);
            $requete->closeCursor();
            //print_r($table_medicament); 

                //foreach: une boucle spéciale en php pour un tableau associatif 
            foreach($table_medicament as $dtmedicament)
            {
                $tmedicament2 = new M_medicament($dtmedicament['numMedoc'],$dtmedicament['Stock'],$dtmedicament['Design'],$dtmedicament['prix_unitaire']);
                //print_r($tmedicament2);
                $this->setTmedicament2($tmedicament2);
            }
             return $this->tmedicaments2;
        }

    }