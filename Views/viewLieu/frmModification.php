<?php 
ob_start(); 
?>
    <link rel="stylesheet" href="..\..\Views\css\fontawesome-free-6.5.1-web\css\all.min.css">
    <style>
        <?php
            require_once "Views\css/formulaire.css";
        ?>
    </style>

    <div class="main">
        <div class="form-content">
            <span id="title">MODIFICATION DU LIEU: <?= $Lieux->getIdlieu(); ?></span> 
            <form method="POST" action="<?= URL ?>lieu/cmodif" enctype="multipart/form-data">
                <input type="hidden" name="idlieu" value="<?= $Lieux->getIdlieu(); ?>">
                <div class="lab-in">
                    <label >Designation</label>
                    <input type="text" id="design" name="design" value="<?= $Lieux->getDesign() ?>">
                </div>
                <div class="lab-in">
                    <label >Province</label>
                    <input type="text" name="province" id="province" value="<?= $Lieux->getProvince() ?>">
                </div>
                <div class="content-button" >
                    <button type="submit" class="button valider">Confirmer</button>
                    <button type="button" class="button annuler"><a href="<?= URL ?>lieu">Annuler</a></button>
                </div>
            </form>
        </div>
    </div>
    <script src="view.js"></script>
    <script>
        document.getElementById("lieu").classList.add("active");
    </script>
<?php
$content = ob_get_clean();
//$title = "Modification du lieu :" .$Lieux->getIdlieu();
require "Views/template.php";
?>