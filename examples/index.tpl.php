<?php
    require('header.inc.php'); ?>

<?php $this->RenderBegin(); ?>

<div class="instructions">
    <h1 class="instruction_title" style="padding-bottom: 15px;">Accordion näide</h1>
</div>
<div class="container" style="width: 70%; margin: 0 auto;">
    <?= _r($this->objAccordion); ?>
</div>

<?php $this->RenderEnd(); ?>

<?php require('footer.inc.php'); ?>
