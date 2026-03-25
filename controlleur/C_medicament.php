<?php

require_once "model\M_medicament.php";

    class C_medicament
    {
        //creation d'un tableau qui reçoit les données du Modele qui sera lié au View après
    private $tmedicament;
    private $tmedicament1;
    private $tmedicament2;

    

    public function __construct()
    {
        //NB: $medicament === $this->tmedicament
        $this->tmedicament = new M_medicament("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");
        $this->tmedicament->afficheTableMedicament(); //methode SELECT* du Modele et n'a pas besoin de paramètre
        
        //construction du tableau qui contient les données de la recherche d'medicament par son prix_unitaire, ...
       /* $this->tmedicament1 = new model_medicament("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");

        $this->tmedicament2 = new model_medicament("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5", "DonnéeFictif6", "DonnéeFictif7");
*/
    }

    public function ctrl_affiche()
    {
        $medicament = $this->tmedicament->getTmedicament();
        require "Views/viewmedicament\affichemedicament.php";
    }

    public function ctrl_afficheDetailById($numMed)
    {
        $this->tmedicament->getTmedicament($numMed);
        require "Views/viewmedicament/afficheDetailById.php";
    }

    public function ctrl_pageAjout()
    {
       
        require "Views/viewmedicament/frmAjout.php";
    }

    public function ctrl_ajout()
    {
            //on appelle une methode du Modele via un objet: par ex, ici l'objet c'est 
            //$_post ou $get : argument qui récupère des donnés de l'interface
            //de préference, on utilise le $_post
        $this->tmedicament->ajoutmedicament($_POST['numMed'],$_POST['design'],$_POST['prix_unitaire'],$_POST['stock']);
            /*header: redirection vers la barre de l'url, reçoit 3 arguments: 
            --location (par défaut), 
            --url (constant: créé dans la view), 
            --lieu: marquage de direction (de préférence: prix_unitaire du table) 
            */
        header('Location: '. URL . "medicament");
    }

    /*public function ctrl_pageAnnulationAjout()
    {
        $medicament = $this->tmedicament->getTmedicament();
        require "Views/viewmedicament\affichemedicament.php";
    }*/

    public function ctrl_pageModification($numMed)
    {
            //on recupere une ligne de données par son id via un bouton pour les modifier sur une formulaire
        $medicament = $this->tmedicament->getMedicamentBynumMed($numMed);
     
        require "Views/viewmedicament/frmModification.php";
    }

    public function ctrl_modification()
    {
        $this->tmedicament->modificationMedicament($_POST['numMed'],$_POST['design'],$_POST['prix_unitaire'],$_POST['stock']);
        header('Location: '. URL . "medicament");
    }
   
    /*public function ctrl_pageRetourModif()
    {
        $medicament = $this->tmedicament->getTmedicament();
        require "Views/viewmedicament\affichemedicament.php";
    }*/

    public function ctrl_suppression($numMed)
    {
        $this->tmedicament->suppressionMedicament($numMed);
        header('Location: '. URL . "medicament");
    }

    public function ctrl_rechercheMedicament()
    {
        $medicament = $this->tmedicament1->recherchemedicament($_POST['recherche']);
        require "Views/viewmedicament\affichemedicament.php";
    }

    
}
    
?>    