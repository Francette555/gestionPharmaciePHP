<?php 
ob_start(); 
?>

<link rel="stylesheet" href="..\Views\css\fontawesome-free-6.5.1-web\css\all.min.css">
<style>
    <?php
        //require_once "Views\css/formulaire.css";
    ?>
</style>

    <div class="main">
        <div class="form-content">
            <span id="title">NOUVEAU medicament</span>   
            <form method="POST" action="<?= URL ?>medicament/cajout" enctype="multipart/form-data">
                <div class="lab-in">
                    <label for="numMedoc">Numéro médicament</label>
                    <input type="text" name="numMedoc" id="numMedoc" required="required">
                </div>
                <div class="lab-in">
                    <label for="design">Designation</label>
                    <input type="text" id="design" name="design" required="required">
                </div>
                <div class="lab-in">
                    <label for="prix-unitaire">Prix-unitaire</label>
                    <input type="text" id="prix-unitaire" name="prix-unitaire" required="required">
                </div>
                <div class="lab-in">
                    <label for="Stock">Stock</label>
                    <input type="text" id="Stock" name="Stock" required="required">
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