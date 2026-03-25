<?php
require_once "Models\M_entree.php";
/*require_once "Models\M_medicament.php";
require_once "Models\M_achat.php";*/
    class C_entree
    {
         //creation d'un tableau qui reçoit les données du Modele qui sera lié au View après
    private $tentree;
    private $tentree1;
    private $tentree2;

   /* private $tentree;
    private $tachat;*/

    public function __construct()
    {
        //NB: $entree === $this->tentree
        $this->tentree = new M_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");
        $this->tentree->afficheTableentree(); //methode SELECT* du Modele et n'a pas besoin de paramètre
    /*    
        //construction du tableau qui contient les données de la recherche d'entree par son nom, ...
        $this->tentree1 = new model_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");

        $this->tentree2 = new model_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");

        //NB: $tentree === $this->tentree
        $this->tentree = new model_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");
        $this->tentree->afficheTableentree(); //methode SELECT* du Modele et n'a pas besoin de paramètre

        //NB: $tachat = $this->tachat
        $this->tachat = new model_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5");
        $this->tachat->afficheTablachat(); //methode SELECT* du Modele et n'a pas besoin de paramètre
    */
    }

    public function ctrl_affiche()
    {
        $entree = $this->tentree->getTentree();
        require "Views/viewentree\afficheentree.php";
    }

    public function ctrl_afficheDetailById($numEntree)
    {
        $this->tentree->getTentree($numEntree);
        require "Views/viewentree/afficheDetailById.php";
    }

   /* public function ctrl_pageAjout()
    {
        $entree = $this->tentree->getTentree();
        //print_r($entree);
        require "Views/viewentree/frmAjout.php";
    }*/
    public function ctrl_ajout()
    {
            //on appelle une methode du Modele via un objet: par ex, ici l'objet c'est 
            //$_post ou $get : argument qui récupère des donnés de l'interface
            //de préference, on utilise le $_post
        $this->tentree->ajoutentree($_POST['numEntree'],$_POST['numMedoc'],$_POST['stockEntree'],$_POST['dateEntree']);
            /*header: redirection vers la barre de l'url, reçoit 3 arguments: 
            --location (par défaut), 
            --url (constant: créé dans la view), 
            --entree: marquage de direction (de préférence: nom du table) 
            */
        header('Location: '. URL . "entree");
    }

    /*public function ctrl_pageAnnulationAjout()
    {
        $entree = $this->tentree->getTentree();
        require "Views/viewentree\afficheentree.php";
    }*/

    public function ctrl_pageModification($numEntree)
    {
            //on recupere une ligne de données par son id via un bouton pour les modifier sur une formulaire
        $entree = $this->tentree->getentreeBynumEntree($numEntree);
        ///$entree = $this->tentree->getTentree();
        require "Views/viewentree/frmModification.php";
    }

    public function ctrl_modification()
    {
        $this->tentree->modificationentree($_POST['numEntree'],$_POST['numMedoc'],$_POST['stockEntree'],$_POST['dateEntree']);
        header('Location: '. URL . "entree");
    }
   
    /*public function ctrl_pageRetourModif()
    {
        $entree = $this->tentree->getTentree();
        require "Views/viewentree\afficheentree.php";
    }*/

    public function ctrl_suppression($numEntree)
    {
        $this->tentree->suppressionentree($numEntree);
        header('Location: '. URL . "entree");
    }

    public function ctrl_rechercheentree()
    {
        $entree = $this->tentree1->rechercheentree($_POST['recherche']);
        require "Views/viewentree\afficheentree.php";
    }

    public function ctrl_empNonAffecte($numEntree)
    {
        $entree = $this->tentree2->rechercheentreeNonAffecte($numEntree);
        require "Views/viewentree\afficheEmpNonAffecte.php";
    }
    }