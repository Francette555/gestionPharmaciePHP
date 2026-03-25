<?php
require_once "Models\M_medicament.php";
/*require_once "Models\M_entree.php";
require_once "Models\M_achat.php";*/
    class C_medicament
    {
                //creation d'un tableau qui reçoit les données du Me qui sera lié au View après
            private $tmedicament;
            private $tmedicament1;
            private $tmedicament2;

        /* private $tentree;
            private $tachat;*/

            public function __construct()
            {
                //NB: $medicament === $this->tmedicament
                $this->tmedicament = new M_medicament("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");
                $this->tmedicament->afficheTablemedicament(); //methode SELECT* du Me et n'a pas besoin de paramètre
               
                //construction du tableau qui contient les données de la recherche d'medicament par son nom, ...
                $this->tmedicament1 = new M_medicament("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");

                $this->tmedicament2 = new M_medicament("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");
            /*
                //NB: $tentree === $this->tentree
                $this->tentree = new M_entree("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4");
                $this->tentree->afficheTableentree(); //methode SELECT* du Me et n'a pas besoin de paramètre

                //NB: $tachat = $this->tachat
                $this->tachat = new M_achat("DonnéeFictif1", "DonnéeFictif2", "DonnéeFictif3", "DonnéeFictif4", "DonnéeFictif5");
                $this->tachat->afficheTablachat(); //methode SELECT* du Me et n'a pas besoin de paramètre
            */
            }

            public function ctrl_affiche()
            {
                $medicament = $this->tmedicament->getTmedicament();
                require "Views/viewmedicament/affichemedicament.php";
            }

            public function ctrl_afficheDetailById($numMedoc)
            {
                $this->tmedicament->getTmedicament($numMedoc);
                require "Views/viewmedicament/afficheDetailById.php";
            }

         public function ctrl_pageAjout()
            {
                $entree = $this->tmedicament->getTmedicament();
                //print_r($entree);
                require "Views/viewmedicament/frmAjout.php";
            }
            public function ctrl_ajout()
            {
                    //on appelle une methode du Me via un objet: par ex, ici l'objet c'est 
                    //$_post ou $get : argument qui récupère des donnés de l'interface
                    //de préference, on utilise le $_post
                $this->tmedicament->ajoutmedicament($_POST['numMedoc'],$_POST['Design'],$_POST['prix_unitaire'],$_POST['Stock']);
                    /*header: redirection vers la barre de l'url, reçoit 3 arguments: 
                    --location (par défaut), 
                    --url (constant: créé dans la view), 
                    --entree: marquage de direction (de préférence: nom du table) 
                    */
                header('Location: '. URL . "medicament");
            }

            /*public function ctrl_pageAnnulationAjout()
            {
                $medicament = $this->tmedicament->getTmedicament();
                require "Views/viewmedicament\affichemedicament.php";
            }*/

            public function ctrl_pageModification($numMedoc)
            {
                    //on recupere une ligne de données par son id via un bouton pour les modifier sur une formulaire
                $medicament = $this->tmedicament->getmedicamentBynumMedoc($numMedoc);
                ///$entree = $this->tentree->getTentree();
                require "Views/viewmedicament/frmModification.php";
            }

            public function ctrl_modification()
            {
                $this->tmedicament->modificationmedicament($_POST['numMedoc'],$_POST['Design'],$_POST['prix_unitaire'],$_POST['Stock']);
                header('Location: '. URL . "medicament");
            }
        
            /*public function ctrl_pageRetourModif()
            {
                $medicament = $this->tmedicament->getTmedicament();
                require "Views/viewmedicament\affichemedicament.php";
            }*/

            public function ctrl_suppression($numMedoc)
            {
                $this->tmedicament->suppressionmedicament($numMedoc);
                header('Location: '. URL . "medicament");
            }

            public function ctrl_recherchemedicament()
            {
                $medicament = $this->tmedicament1->recherchemedicament($_POST['recherche']);
                require "Views/viewmedicament\affichemedicament.php";
            }

            public function ctrl_empNonAffecte($numMedoc)
            {
                $medicament = $this->tmedicament2->recherchemedicamentNonAffecte($numMedoc);
                require "Views/viewmedicament\afficheEmpNonAffecte.php";
            }
    }