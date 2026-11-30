<?php

use app\components\helpers\ArrayHelper;

?>

<!-- Chart code -->
<script>
    var chart = AmCharts.makeChart("<?= $this->context->chartId ?>", {
        "type": "serial",
        "theme": "none",
        "legend": {
            "horizontalGap": 10,
            "maxColumns": 1,
            "position": "bottom",
            "useGraphSettings": true,
            "markerSize": 10
        },
        "dataProvider": [
            <?php foreach ($data as $ts => $item): ?>
            {
                "year": "<?= date('M Y', $ts) ?>",
                <?php foreach ($projectList as $project): ?>
                "p<?=$project->id ?>": <?= ArrayHelper::getValue($item, $project->id, 0) ?>,
                <?php endforeach; ?>
            },
            <?php endforeach; ?>
        ],
        "valueAxes": [{
            "stackType": "regular",
            "axisAlpha": 0.3,
            "gridAlpha": 0
        }],
        "graphs": [
            <?php foreach ($projectList as $project): ?>
            {
                "balloonText": "[[title]] - [[value]]",
                "fillAlphas": 0.8,
                "labelText": "[[value]]",
                "lineAlpha": 0.3,
                "title": "<?=$project->name ?>",
                "type": "column",
                "color": "#000000",
                "valueField": "p<?=$project->id ?>"
            },
            <?php endforeach; ?>
        ],
        "categoryField": "year",
        "categoryAxis": {
            "gridPosition": "start",
            "axisAlpha": 0,
            "gridAlpha": 0,
            "position": "left"
        },
        "export": {
            "enabled": true
        }

    });
</script>

<!-- HTML -->
<div id="<?= $this->context->chartId ?>" style="width: 100%;height: 500px"></div>

