<?php 
ob_start(); 
?>
<link rel="stylesheet" href="..\Views\css\fontawesome-free-6.5.1-web\css\all.min.css">
<style>
    <?php
        require_once "Views\css/formulaire.css";
    ?>
</style>

    <div class="main">
        <div class="form-content">
            <span id="title">NOUVEAU MEDICAMENT</span>   
            <form method="POST" action="<?= URL ?>medicament/cajout" enctype="multipart/form-data">
                <div class="lab-in">
                    <label for="numMed">Numéro Médicament</label>
                    <input type="text" name="numMed" id="numMed" required="required">
                </div>
                <div class="lab-in">
                    <label for="design">Designation</label>
                    <input type="text" id="design" name="design" required="required">
                </div>
                <div class="lab-in">
                    <label for="prix_unitaire">Prix_Unitaire</label>
                    <input type="text" id="prix_unitaire" name="prix_unitaire" required="required">
                </div>
                <div class="lab-in">
                    <label for="stock">Stock</label>
                    <input type="text" id="stock" name="stock" required="required">
                </div>
                <div class="content-button" >
                    <button type="submit" class="button valider">Valider</button>
                    <button type="button" class="button annuler"><a href="<?= URL ?>medicament" class="btn btn-success d-block">Annuler</a></button>
                </div>
            </form>
        </div>
    </div>

    <script src="../Views\js\view.js"></script>
    <script>
        document.getElementById("medicament").classList.add("active");
    </script>
<?php
$content = ob_get_clean();
//$title = "Nouveau medicament";
require "Views/template.php";
?>