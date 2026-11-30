<?php

use yii\web\View;

/* @var $this View */
/* @var $language string */
/* @var $src string */
?>
<pre><code class="<?= $language ?>"><?= $src ? htmlspecialchars($src) : null ?></code></pre>
