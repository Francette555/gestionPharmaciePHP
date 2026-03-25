<?php


define("URL", str_replace("index.php","",(isset($_SERVER['HTTPS']) ? "https" : "http"). 
"://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]"));



require_once "Controlleur\C_medicament.php";  //includevana ny controlleur rehetra
$C_medicament = new C_medicament ;


try{
    if(empty($_GET['page']))
    {
        var_dump("fandeani");
        require "views/accueil.php";
        
    } 
    else 
    {
        $url = explode("/", filter_var($_GET['page']),FILTER_SANITIZE_URL);

            //on utilise les marquage pour naviguer vers la page souhaité
        if($url[0]=="accueil") 
        {
            require "views/accueil.php";
        }
        /*elseif($url[0]=="achat") 
        {
            if(empty($url[1]))
            {
                $controller_achat->ctrl_affiche();
            } 
            /*else if($url[1] === "cdetail") 
            {
                $controller_achat->ctrl_afficheDetailById($url[2]);
            }
            else if($url[1] === "cpajout" )  //frmajout
            {
                $controller_achat->ctrl_pageAjout();
            }
            else if($url[1] === "cajout") 
            {
                $controller_achat->ctrl_ajout();
            } 
            /*else if($url[1] === "cprajout") 
            {
                $controller_achat->ctrl_pageAnnulationAjout();
            }
            else if($url[1] === "cpmodif")  //page modif formulaire
            {
                $controller_achat->ctrl_pageModification($url[2]);
            } 
            else if($url[1] === "cmodif") //requete any am modele
            {
                $controller_achat->ctrl_modification();
            }
            /*else if($url[1] === "cprmodif") 
            {
                $controller_achat->ctrl_pageRetourModification();
            }
            else if($url[1] === "csuppr") 
            {
                $controller_achat->ctrl_suppression($url[2]);
            } 
            else
            {
                throw new Exception("La page n'existe pas");
            }
        }
        /*elseif($url[0]=="entree") 
        {
            if(empty($url[1]))
            {
                $controller_entree->ctrl_affiche();
            } 
            else if($url[1] === "cdetail")   //tsmisy
            {
                $controller_entree->ctrl_afficheDetailById($url[2]);
            } 
            else if($url[1] === "cpajout")  //frmajout de entree
            {
                $controller_entree->ctrl_pageAjout();
            }
            else if($url[1] === "cajout") 
            {
                $controller_entree->ctrl_ajout();
            } 
            /*else if($url[1] === "cprajout") 
            {
                $controller_entree->ctrl_pageAnnulationAjout();
            }
            else if($url[1] === "cpmodif") 
            {
                $controller_entree->ctrl_pageModification($url[2]);
            } 
            else if($url[1] === "cmodif") 
            {
                $controller_entree->ctrl_modification();
            }
            else if($url[1] === "cprmodif") 
            {
                $controller_entree->ctrl_pageRetourModification();
            }
            else if($url[1] === "csuppr") 
            {
                $controller_entree->ctrl_suppression($url[2]);
            } 
            else if($url[1] === "recherche")
            {
                $controller_entree->ctrl_rechercheentree();
            }
            
            else if($url[1] === "")
            {
                $controller_entree->ctrl_empNonAffecte($url[2]);
            }
            else
            {
                throw new Exception("La page n'existe pas");
            }
        }*/
        elseif($url[0]=="medicament") 
        {
            if(empty($url[1]))
            {
                $controller_medicament->ctrl_affiche();
            } 
            /*else if($url[1] === "cdetail") 
            {
                $controller_medicament->ctrl_afficheDetailById($url[2]);
            }*/ 
            else if($url[1] === "cpajout") 
            {
                $controller_medicament->ctrl_pageAjout();
            }
            else if($url[1] === "cajout") 
            {
                $controller_medicament->ctrl_ajout();
            } 
            /*else if($url[1] === "cprajout") 
            {
                $controller_medicament->ctrl_pageAnnulationAjout();
            }*/
            else if($url[1] === "cpmodif") 
            {
                $controller_medicament->ctrl_pageModification($url[2]);
            } 
            else if($url[1] === "cmodif") 
            {
                $controller_medicament->ctrl_modification();
            }
            /*else if($url[1] === "cprmodif") 
            {
                $controller_medicament->ctrl_pageRetourModification();
            }*/
            else if($url[1] === "csuppr") 
            {
                $controller_medicament->ctrl_suppression($url[2]);
            } 
            else if($url[1] === "cpdf")
            {
                $controller_medicament->ctrl_arretePdf($url[2]);
            }
           /* else if($url[1] === "chistory")
            {
                $controller_medicament->ctrl_historiqueAffectation($url[2]);
            }
            else if($url[1] === "listParDate")
            {
                $controller_medicament->ctrl_affectationEntreDeuxDates();
            }
            else if($url[1] === "cpmail")
            {
                $controller_medicament->ctrl_pageMail($url[2]);
            }
            else if($url[1] === "mail")
            {
                $controller_medicament->ctrl_notifMail();
            }*/
            else
            {
                throw new Exception("La page n'existe pas");
            }
        }
    }
}
catch(Exception $e)
{
    echo "Erreur : " . $e->getMessage();
}
