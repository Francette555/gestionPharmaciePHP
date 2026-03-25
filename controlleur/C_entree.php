<?php

require_once "Models\M_entree.php";

    class C_entree
    {
        //creation d'un tableau qui reçoit les données du Modele qui sera lié au View après
    private $entree;
    private $entree1;
    private $entree2;

   

    public function __construct()
    {
        //NB: $entree === $this->entree
        $this->entree = new model_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");
        $this->entree->afficheTableentree(); //methode SELECT* du Modele et n'a pas besoin de paramètre
        
        //construction du tableau qui contient les données de la recherche d'entree par son stockEntree, ...
      /*  $this->entree1 = new model_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");

        $this->entree2 = new model_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");

        //NB: $tlieux === $this->tlieux
        $this->tlieux = new model_lieu("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3");
       // $this->tlieux->afficheTableLieu(); //methode SELECT* du Modele et n'a pas besoin de paramètre
    */}


    public function ctrl_affiche()
    {
        $entree = $this->entree->getEntree();
        require "Views/viewentree\afficheentree.php";
    }

    public function ctrl_afficheDetailById($numEntree)
    {
        $this->entree->getEntree($numEntree);
        require "Views/viewentree/afficheDetailById.php";
    }

    public function ctrl_pageAjout()
    {
       
        //print_r($Lieux);
        require "Views/viewentree/frmAjout.php";
    }

    public function ctrl_ajout()
    {
            //on appelle une methode du Modele via un objet: par ex, ici l'objet c'est 
            //$_post ou $get : argument qui récupère des donnés de l'interface
            //de préference, on utilise le $_post
        $this->entree->ajouEntree($_POST['numEntree'],
        $_POST['numMed'],$_POST['stockEntree'],
        $_POST['dateEntree']);
            /*header: redirection vers la barre de l'url, reçoit 3 arguments: 
            --location (par défaut), 
            --url (constant: créé dans la view), 
            --lieu: marquage de direction (de préférence: stockEntree du table) 
            */
        header('Location: '. URL . "entree");
    }

    /*public function ctrl_pageAnnulationAjout()
    {
        $entree = $this->entree->getentree();
        require "Views/viewentree\afficheentree.php";
    }*/

    public function ctrl_pageModification($numEntree)
    {
            //on recupere une ligne de données par son id via un bouton pour les modifier sur une formulaire
        $entree = $this->entree->geentreeBynumEntree($numEntree);
        
        require "Views/viewentree/frmModification.php";
    }

    public function ctrl_modification()
    {
        $this->entree->modificationEntree($_POST['numEntree'],$_POST['numMed'],$_POST['stockEntree'],$_POST['stock']);
        header('Location: '. URL . "entree");
    }
   
    /*public function ctrl_pageRetourModif()
    {
        $entree = $this->entree->getentree();
        require "Views/viewentree\afficheentree.php";
    }*/

    public function ctrl_suppression($numEntree)
    {
        $this->entree->suppressionentree($numEntree);
        header('Location: '. URL . "entree");
    }

    public function ctrl_rechercheentree()
    {
        $entree = $this->entree1->rechercheentree($_POST['recherche']);
        require "Views/viewentree\afficheEntree.php";
    }

    
    }
?>    