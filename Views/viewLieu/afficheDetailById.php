<?php 
ob_start(); 
?>

<div class="row">
    <div class="col-6">
        <p>Identifiant : <?= $this->tlieux->getIdlieu(); ?></p>
        <p>Designation : <?= $this->tlieux->getDesign(); ?></p>
        <p>Province : <?= $this->tlieux->getProvince(); ?></p>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = $this->tlieux->getIdLieu();
require "Views/template.php";
?>