<?php


include_once('templates/header.php');
include_once ('config/connection.php');
include_once('config/process.php');

?>

<div class="container" id="view-contact-container">
    <?php include_once ('templates/backbtn.php'); ?>
    <H1 id="main-title"> <?=htmlspecialchars($contac['name'],ENT_QUOTES,'UTF-8')  ?> </H1>
    <p class="bold">Telefone:</p>
    <p> <?= htmlspecialchars($contac['phone'],ENT_QUOTES,'UTF-8') ?> </p>
    <p class="bold">Observações:</p>
    <p>  <?=htmlspecialchars($contac['observations'],ENT_QUOTES,'UTF-8') ?> </p>

</div>


<?php
include_once('templates/footer.php');

?>