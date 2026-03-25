<?php
        require_once "connexion.php";
    class M_achat extends M_connexion
    {
        //initiation des données 
        private $numAchat; 
        private $numMed; 
        private $nomClient; 
        private $nbr;
        private $dateAchat;
       
        //Tableau qui servira d'une cache pour stocker les valeurs recuperés de la DB
        private $tachat; 
        private $tachat1;
        private $tachat2;

        //Initialisation du constructeur
        public function __construct($numAchat,$numMed,$nomClient,$nbr,$dateAchat)
        {
            $this->numAchat= $numAchat;
            $this->numMed = $numMed; 
            $this->nomClient= $nomClient;
            $this->nbr= $nbr;
            $this->dateAchat= $dateAchat;
          
        }

        //Initialisation des accesseurs get&set
        public function getNumAchat(){
           return $this->numAchat;
       }
       public function setNumAchat($numAchat){
           $this->numAchat= $numAchat;
       }
        public function getNumMed(){ 
            return $this->numMed; 
        }
        public function setNumMed($numMed){ 
            $this->numMed = $numMed;
        }
        public function getNomClient(){
            return $this->nomClient;
        }
        public function setNomClient($nomClient){
            $this->nomClient = $nomClient;
        }
        public function getNbr(){
            return $this->nbr;
        }
        public function setNbr($nbr){
            $this->nbrt = $nbr;
        }
        
        public function getDateAchat(){
            return $this->dateAchat;
        }
        public function setDateAchat($dateAchat){
            $this->dateAchat = $dateAchat;
        }
        
        public function setTAchat($tachat){
            $this->tachat[] = $tachat;
        }
        public function getTAchat(){
            return $this->tachat;
        }
        public function setTAchat1($tachat1){
            $this->tachat1[] = $tachat1;
        }
        /*public function getTachat1(){
            return $this->tachats1;
        }*/
        public function setTAchat2($tachat2){
            $this->tachat2[] = $tachat2;
        }

        /*Récuperation des données de la table achat et on les stocke dans le tableau tachat 
        (qui servira une cache comme dit précedement) qui sera afficher sur l'interface à chaque chargement*/
        public function afficheTableAchat() 
        {
            $sql = $this->getconndb()->prepare("SELECT * FROM achat"); 
            $sql->execute();
                //FETCH_ASSOC: Paramètre de remplissage d'un tableau en PDO pour une bonne visibilité 
            $tableAchat = $sql->fetchAll(PDO::FETCH_ASSOC); 
            $sql->closeCursor();

                //foreach: une boucle spéciale en php pour un tableau associatif 
            foreach($tableAchat as $dtachat) 
            {
                $tachat = new M_achat($dtachat['numAchat'],$dtachat['numMed'],$dtachat['nomClient'],$dtachat['nbr'],$dtachat['dateAchat']);
                $this->setTachat($tachat); 
            }
        }

        //Selection de la table achat par sa clé primaire numAchat dans le tableau t$tachat
        public function getAchatBynumAchat($numAchat)
        {
            for($i=0; $i < count($this->$tachat);$i++)
            {
                if($this->$tachat[$i]->getNumAchat() === $numAchat)
                {
                    return $this->$tachat[$i];
                }
            }
        }

         /*********************AJOUTER UN NOUVEAU ACHAT*************************/
         public function ajoutAchat($numAchat,$numMed,$nomClient,$nbr,$dateAchat)
         {
             $sql_ajout = "INSERT INTO achat (numAchat, numMed, nomClient,nbr, dateAchat) VALUES(:v_numAchat, :v_numMed, :v_nomClient, :v_nbr, :v_dateAchat)";
             $sql = $this->getconndb()->prepare($sql_ajout);
                 //PDO::PARAM_TYPE : 3eme parametre facultatif, c just pour pointer le type de la colonne (par défaut param_str) 
                 //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
                
             $sql->bindValue(":v_numAchat",$numAchat,PDO::PARAM_STR);   
             
             $sql->bindValue(":v_numMed",$numMed,PDO::PARAM_STR);   
             $sql->bindValue(":v_nomClient",$nomClient,PDO::PARAM_STR);

             $sql->bindValue(":v_nbr",$nbr,PDO::PARAM_INT);
        
             
             $sql->bindValue(":v_dateAchat",$dateAchat,PDO::PARAM_STR);
        
            
                 //execution du sql
             $resultat = $sql->execute();
             $sql->closeCursor();
       
                 //Resulat est de type booléen comme "execute", soit faux soit vrai, soit succes soit echec
             if($resultat != 0)
             {
                 $nouveauAchat= new model_achat($this->getconndb()->$numAchat,$numMed,$nomClient,$nbr,$dateAchat);
                 $this->setTachat($nouveauAchat);
                 //Au cas où la clé primaire est autoincrementé, on utilise la fonction "lastinsertId" pour l'inclure dans le tableau(cache);
             }        
         }

         /*********************MODIFICATION D'UN ACHAT*******************************/
        public function modifAchat($numAchat,$numMed,$nomClient,$nbr,$dateAchat)
        {
            $sql_modif = "UPDATE achat SET nomClient = :val_nomClient, $dateAchat = :val_dateAchat  WHERE numAchat = :val_numAchat";
            $sql = $this->getconndb()->prepare($sql_modif);            
                //recuperation des données saisies sur le formulaire par les variables et on les affecte dans les values
            $sql->bindValue(":val_numAchat",$numAchat,PDO::PARAM_STR);
            $sql->bindValue(":val_numMed",$numMed,PDO::PARAM_STR);
            $sql->bindValue(":val_nomClient",$nomClient,PDO::PARAM_STR);
            $sql->bindValue(":val_nbr",$nbr,PDO::PARAM_INT);
            
            $sql->bindValue(":val_dateAchat",$dateAchat,PDO::PARAM_STR);
            
            
                //execution du sql
            $resultat = $sql->execute();
            $sql->closeCursor();

            if($resultat != 0)
            {
                
                $this->getachatByNumAchat($numAchat)->setNumAchat($numAchat);
                
               $this->getachatByNumAchat($numMed)->setNumMed($numMed);
                $this->getachatByNumAchat($numAchat)->setNomClient($nomClient);
                $this->getachatByNumAchat($numAchat)->setNbr($nbr);
                
                $this->getachatByNumAchat($numAchat)->setDateAchat($dateAchat);
                
            }
        } 

        /***********************SUPPRESSION D'ACHAT**************************/
        public function supprAchat($numAchat)
        {
            $sql_suppr = "DELETE FROM achat WHERE numAchat = :val_numAchat";
            $sql = $this->getconndb()->prepare($sql_suppr);
            
            $sql->bindValue(":val_numAchat",$numAchat,PDO::PARAM_STR);
            $resultat = $sql->execute();
            $sql->closeCursor();

            if($resultat != 0)
            {
                /*achtSuppr = $this->getAchatBynumAchat($numAchat);
                    //fonction en php pour supprimer une ligne dans un tableau
                unset(achtSuppr);*/
            }
        }

        

   }
    
?>    