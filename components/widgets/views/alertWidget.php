<?php

use yii\web\View;

/* @var $this View */
/* @var $class string */
/* @var $message string */
?>
<div class="alert alert-<?= $class ?>">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <?= $message ?>
</div>