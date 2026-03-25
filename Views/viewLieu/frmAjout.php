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
            <span id="title">NOUVEAU LIEU</span>   
            <form method="POST" action="<?= URL ?>lieu/cajout" enctype="multipart/form-data">
                <div class="lab-in">
                    <label for="idlieu">Identifiant</label>
                    <input type="text" name="idlieu" id="idlieu" required="required">
                </div>
                <div class="lab-in">
                    <label for="design">Designation</label>
                    <input type="text" id="design" name="design" required="required">
                </div>
                <div class="lab-in">
                    <label for="province">Province</label>
                    <input type="text" id="province" name="province" required="required">
                </div>
                <div class="content-button" >
                    <button type="submit" class="button valider">Valider</button>
                    <button type="button" class="button annuler"><a href="<?= URL ?>lieu" class="btn btn-success d-block">Annuler</a></button>
                </div>
            </form>
        </div>
    </div>

    <script src="../Views\js\view.js"></script>
    <script>
        document.getElementById("lieu").classList.add("active");
    </script>
<?php
$content = ob_get_clean();
//$title = "Nouveau lieu";
require "Views/template.php";
?>