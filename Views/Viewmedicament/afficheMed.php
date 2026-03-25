<?php 
ob_start();  //dans content
?>
<style>
    <?php
        //require_once "Views\css/fontawesome-free-6.5.1-web\css\all.min.css";
        require_once "Views\css/views.css";
    ?>
</style>
<div class="main">
    <br><p style="font-size: 22px; margin: 12px 24px; font-weight:700;">LISTE DES MEDICAMENTS</p> 
    <div class="add"><a href="<?= URL ?>medicament/cpajout" class="btn btn-success d-block"><button type="button"><i class="fas fa-plus"></i>AJOUTER</button></a></div><br>
    <div class="table" id="table" >
        <table>
            <thead id="thead">
                <tr>
                    <td style="min-width: 150px">Numéro médicament</td>    
                    <td style="min-width: 200px">Désignation</td>
                    <td style="min-width: 200px">Prix_unitaire</td>
                    <td style="min-width: 200px">Stock</td>
                    <!--<td>Actions</td>-->
                    <td colspan="2", style="width:150px;">Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($medicament)) : ?>
                    <?php for($i=0; $i < count($medicament);$i++) : // : == { ?>
                        <tr>
                            <td><?= $medicament[$i]->getNumMed(); ?></td>
                            <td><?= $medicament[$i]->getDesign(); ?></td>
                            <td><?= $medicament[$i]->getPrix_unitaire(); ?></td>
                            <td><?= $medicament[$i]->getStock(); ?></td>
                            <td><a href="<?= URL ?>medicament/cpmodif/<?= $medicament[$i]->getNumMed(); ?>" class="btn btn-warning"><i class="fas fa-edit"></i></a></td>
                            <td>
                                <form method="POST" action="<?= URL ?>medicament/csuppr/<?= $medicament[$i]->getNumMed(); ?>" onSubmit="return confirm('Voulez-vous vraiment supprimer le medicament ?')">
                                    <button class="btn" type="submit"><i class="fas fa-trash"></i></button>
                                </form> 
                            </td>
                        </tr>
                    <?php endfor; // endfor == } ?>
                <?php else : ?>
                    <tr>
                        <td colspan = "5">Aucune donnée</td>
                    </tr>
                <?php endif; ?>   
            </tbody>
        </table>
    </div>
</div>
<script src="Views\js\view.js"></script> 
<script>
    document.getElementById("medicament").classList.add("active");
</script> 

<?php
$content = ob_get_clean();
//$title = "";
require "views/template.php";
?>