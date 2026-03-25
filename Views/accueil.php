<?php 
ob_start(); //initiation du memoire tampon ou empilage(memoire pile)
?>
    <style>
        <?php
            //require_once "Views\css/fontawesome-free-6.5.1-web\css\all.min.css";
            require_once "Views\css\accueil.css";
        ?>
    </style>
    <div class="main">
        <div class="gestion-info">
            <div class="info-container"><span class="span-info-numb">4</span><span class="span-info-descr">Médicaments</span></div>
            <div class="info-container red"><span class="span-info-numb">2</span><span class="span-info-descr"></span>Entrees</div>
            <div class="info-container orange"><span class="span-info-numb">6</span><span class="span-info-descr">Achats</span></div>
        </div>
        <div class="contenu-accueil">
            BIENVENUE
        </div>
        <div class="description">
            PROJET SUR LA GESTION D'UNE PHARMACIE
        </div>

    </div>

    <script>
        document.getElementById("accueil").classList.add("active");
    </script>
<?php
$content = ob_get_clean(); //affecte le memoire pile dans $content et l'efface 
//$title = "";
require "template.php";
?>