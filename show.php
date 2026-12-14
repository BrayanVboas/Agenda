<?php


include_once('templates/header.php');
include_once ('config/connection.php');
include_once('config/process.php');

?>

<div class="container" id="view-contact-container">
    <?php include_once ('templates/backbtn.php'); ?>
    <H1 id="main-title"> <?= $contac['name'] ?> </H1>
    <p class="bold">Telefone:</p>
    <p> <?= $contac['phone'] ?> </p>
    <p class="bold">Observações:</p>
    <p>  <?= $contac['observations'] ?> </p>

</div>


<?php
include_once('templates/footer.php');

?>