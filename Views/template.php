<!DOCTYPE html>            
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Views\css\fontawesome-free-6.5.1-web\css\all.min.css">
    <title>Ge-Pharmacie</title>
    <style>
        <?php
            require_once "Views\css\sidebar_navbar.css";
        ?>
    </style>
</head>
<body>

    <div id="date" style="display:none; z-index:100;">
        <div class="form-content">
            <p style="font-size: 16px; font-weight:800; text-align:center;">RECHERCHE</p>
            <!--<form method="POST" action="<?= URL ?>affecter/cajout" enctype="multipart/form-data">-->
            <form method="POST" action="<?= URL ?>affecter/listParDate" enctype="multipart/form-data">
                <div id="div-dates">
                    <label for="debut">Début    :</label>
                    <input type="date" name="debut" id="debut" required="required">
                </div>
                <div id="div-dates">
                    <label for="fin">Fin    :</label>
                    <input type="date" name="fin" id="fin" required="required">
                </div>
                <div class="content-button" style="margin-top: 16px">
                    <button type="submit" class="button valider">Valider</button>
                    <button type="button" class="button annuler" onclick="document.getElementById('date').style.display='none';">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <input type="checkbox" name="check" id="check">
    <section class="sidebar">
        <div class="sidebar-title"><i class="fas fa-briefcase-clock"></i><span class="indic" id="sidebarTitle">Ge-PHARMACIE</span></div>
        <div class="sidebar-list">
            <ul> 
                <div class="sidebar-list-content" id="accueil">
                    <li>
                        <a href="<?= URL ?>accueil"><i class="fas fa-home"></i><span class="indic" id="sidebarList">ACCUEIL</span></a>
                    </li>
                </div>
                <div class="sidebar-list-content" id="lieu">
                    <li>
                        <a href="<?= URL ?>medicament"><i class="fas fa-map-marker"></i><span class="indic" id="sidebarList">MEDICAMENT</span></a>
                    </li>
                </div>
                <div class="sidebar-list-content" id="employe">
                    <li>
                        <a href="<?= URL ?>achat"><i class="fas fa-users"></i><span class="indic" id="sidebarList">ACHAT</span></a>
                    </li>
                </div>
                <div class="sidebar-list-content" id="affectation">
                    <li>
                        <a href="<?= URL ?>entree"><i class="fas fa-tasks"></i><span class="indic" id="sidebarList">ENTREE</span></a>
                    </li>
                </div>
            </ul>
        </div>
    </section>

        <!--?= $title ?>-->
        <?= $content ?>        
    </div>
</body>
</html>