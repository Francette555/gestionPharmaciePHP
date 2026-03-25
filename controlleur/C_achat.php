<?php

require_once "model\M_achat.php";

    class C_achat 
    {
         //creation d'un tableau qui reçoit les données du Modele qui sera lié au View après
    private $tachat;
    private $tachat1;
    private $tachat2;


    public function __construct()
    {
        //NB: $achat === $this->tachat
        $this->tachat = new M_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");
        $this->tachat->afficheTableAchat(); //methode SELECT* du Modele et n'a pas besoin de paramètre
        
        //construction du tableau qui contient les données de la recherche d'achat par son prix_unitaire, ...
      /*  $this->tachat1 = new model_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");

        $this->tachat2 = new model_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");
*/
    }

    public function ctrl_affiche() //interface achat
    {
        $achat = $this->tachat->getTAchat();
        require "Views/viewachat\afficheAchat.php";
    }

    public function ctrl_afficheDetailById($numAchat)
    {
        $this->tachat->getTAchat($numAchat);
        require "Views/viewachat/afficheDetailById.php";
    }

    public function ctrl_pageAjout() //page ajout
    {
        
        //print_r($Lieux);
        require "views/frmAcht.php";
    }

    public function ctrl_ajout() //mandefa requete
    {
            //on appelle une methode du Modele via un objet: par ex, ici l'objet c'est 
            //$_post ou $get : argument qui récupère des donnés de l'interface
            //de préference, on utilise le $_post
        $this->tachat->ajoutAchat($_POST['numAchat'],$_POST['numMed'],$_POST['prix_unitaire'],$_POST['stock']);
            /*header: redirection vers la barre de l'url, reçoit 3 arguments: 
            --location (par défaut), 
            --url (constant: créé dans la view), 
            --lieu: marquage de direction (de préférence: prix_unitaire du table) 
            */
        header('Location: '. URL . "achat");
    }

    /*public function ctrl_pageAnnulationAjout()
    {
        $achat = $this->tachat->getTachat();
        require "Views/viewachat\afficheachat.php";
    }*/

    public function ctrl_pageModification($numAchat)  //page modif
    {
            //on recupere une ligne de données par son id via un bouton pour les modifier sur une formulaire
        $achat = $this->tachat->getachatBynumAchat($numAchat);
        //$Lieux = $this->tlieux->getTLieux();
        require "Views/viewachat/frmModification.php";
    }

    public function ctrl_modification()
    {
        $this->tachat->modifAchat($_POST['numAchat'],$_POST['numMed'],$_POST['prix_unitaire'],$_POST['stock']);
        header('Location: '. URL . "achat");
    }
   
    /*public function ctrl_pageRetourModif()
    {
        $achat = $this->tachat->getTachat();
        require "Views/viewachat\afficheachat.php";
    }*/

    public function ctrl_suppression($numAchat) //mandefa suppresion
    {
        $this->tachat->suppressionAchat($numAchat);
        header('Location: '. URL . "achat");
    }

    public function ctrl_rechercheAchat()
    {
        $achat = $this->tachat1->rechercheAchat($_POST['recherche']);
        require "Views/viewachat\afficheachat.php";
    }

    /*public function ctrl_empNonAffecte($numAchat)
    {
        $achat = $this->tachat2->rechercheachatNonAffecte($numAchat);
        require "Views/viewachat\afficheEmpNonAffecte.php";
    }*/

    }
?>    