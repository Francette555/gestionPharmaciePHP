<?php
require_once "Models\M_achat.php";
/*require_once "Models\M_entree.php";
require_once "Models\M_medicament.php";*/
    class C_achat
    {
         //creation d'un tableau qui reçoit les données du Modele qui sera lié au View après
    private $tachat;
    private $tachat1;
    private $tachat2;

   /* private $tentree;
    private $tachat;*/

    public function __construct()
    {
        //NB: $achat === $this->tachat
        $this->tachat = new m_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5");
        $this->tachat->afficheTableachat(); //methode SELECT* du Modele et n'a pas besoin de paramètre
    /*    
        //construction du tableau qui contient les données de la recherche d'achat par son nom, ...
        $this->tachat1 = new model_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");

        $this->tachat2 = new model_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");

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
        $achat = $this->tachat->getTachat();
        require "Views/viewachat\afficheachat.php";
    }

    public function ctrl_afficheDetailById($numAchat)
    {
        $this->tachat->getTachat($numAchat);
        require "Views/viewachat/afficheDetailById.php";
    }

   /* public function ctrl_pageAjout()
    {
        $entree = $this->tentree->getTentree();
        //print_r($entree);
        require "Views/viewachat/frmAjout.php";
    }*/
    public function ctrl_ajout()
    {
            //on appelle une methode du Modele via un objet: par ex, ici l'objet c'est 
            //$_post ou $get : argument qui récupère des donnés de l'interface
            //de préference, on utilise le $_post
        $this->tachat->ajoutachat($_POST['numAchat'],$_POST['numMedoc'],$_POST['nomClient'],$_POST['nbr'],$_POST['dateAchat']);
            /*header: redirection vers la barre de l'url, reçoit 3 arguments: 
            --location (par défaut), 
            --url (constant: créé dans la view), 
            --entree: marquage de direction (de préférence: nom du table) 
            */
        header('Location: '. URL . "achat");
    }

    /*public function ctrl_pageAnnulationAjout()
    {
        $achat = $this->tachat->getTachat();
        require "Views/viewachat\afficheachat.php";
    }*/

    public function ctrl_pageModification($numAchat)
    {
            //on recupere une ligne de données par son id via un bouton pour les modifier sur une formulaire
        $achat = $this->tachat->getachatBynumAchat($numAchat);
        ///$entree = $this->tentree->getTentree();
        require "Views/viewachat/frmModification.php";
    }

    public function ctrl_modification()
    {
        $this->tachat->modificationachat($_POST['numAchat'],$_POST['numMedoc'],$_POST['nomClient'],$_POST['nbr'],$_POST['dateAchat']);
        header('Location: '. URL . "achat");
    }
   
    /*public function ctrl_pageRetourModif()
    {
        $achat = $this->tachat->getTachat();
        require "Views/viewachat\afficheachat.php";
    }*/

    public function ctrl_suppression($numAchat)
    {
        $this->tachat->suppressionachat($numAchat);
        header('Location: '. URL . "achat");
    }

    public function ctrl_rechercheachat()
    {
        $achat = $this->tachat1->rechercheachat($_POST['recherche']);
        require "Views/viewachat\afficheachat.php";
    }

    public function ctrl_empNonAffecte($numAchat)
    {
        $achat = $this->tachat2->rechercheachatNonAffecte($numAchat);
        require "Views/viewachat\afficheEmpNonAffecte.php";
    }
    }