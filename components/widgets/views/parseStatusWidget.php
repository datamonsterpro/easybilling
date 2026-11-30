<?php
/**
 * Created by PhpStorm.
 * User: aleksey
 * Date: 09.08.20
 * Time: 14:14
 */

use yii\web\View;

/**
 * @var $this View
 * @var array $data
 */


?>

<div class="row">
    <div class="col-md-3">
        <strong>Всего сайтов</strong>
        <p class="lead">
            <?= $data['all'] ?>
        </p>
    </div>
    <div class="col-md-3">
        <strong>Обработано</strong>
        <p class="lead">
            <?= $data['parsed'] ?>
        </p>
    </div>
    <div class="col-md-3">
        <strong>Обработано 200</strong>
        <p class="lead">
            <?= $data['parsed200'] ?>
        </p>
    </div>
    <div class="col-md-3">
        <strong>Прогресс</strong>
        <p class="lead">
            <?= $data['progress'] ?> %
        </p>
    </div>
    <div class="col-md-3">
        <strong>Не задан stream_id (is null)</strong>
        <p class="lead">
            <?= $data['streamIdNotSet'] ?>
        </p>
    </div>
    <div class="col-md-3">
        <strong>Пустой title</strong>
        <p class="lead">
            <?= $data['emptyTitle'] ?>
        </p>
    </div>
    <div class="col-md-3">
        <strong>ElasticSearch. Кол-во документов</strong>
        <p class="lead">
            <?= $data['elasticDocsCount'] ?>
        </p>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <strong>Первый парсинг</strong>
        <ol>
            <?php foreach ($data['firstParsedAt'] as $item): ?>
                <li>
                    <span>
                    <?= $item['stream_id'] ?>: <?= $item['parsed_at'] ? date('Y-m-d H:i:s', $item['parsed_at']) : '-' ?>
                    </span>

                </li>
            <?php endforeach; ?>
        </ol>
    </div>
    <div class="col-md-3">
        <strong>Последний парсинг</strong>
        <ol>
            <?php foreach ($data['lastParsedAt'] as $item): ?>
                <?php

                $diff = time() - $item['parsed_at'];
                if ($diff < 600) {
                    $class = 'text-success';
                } else {
                    $class = 'text-danger';
                }

                ?>

                <li>
                    <span class="<?= $class ?>">
                    <?= $item['stream_id'] ?>: <?= date('Y-m-d H:i:s', $item['parsed_at']) ?>
                    </span>

                </li>
            <?php endforeach; ?>
        </ol>
    </div>

    <div class="col-md-3">
        <strong>Не обработано</strong>
        <?php

        $sum = 0;

        ?>
        <ol>
            <?php foreach ($data['notParsed'] as $item): ?>
                <li>
                    <?= $item['stream_id'] ?>: <?= $item['c'] ?>
                    <?php

                    $sum += $item['c'];

                    ?>
                </li>
            <?php endforeach; ?>
        </ol>
        <p>
            Всего: <?= $sum ?>
        </p>
    </div>

    <div class="col-md-12">
        <strong>Парсинг по часам (последние сутки)</strong>
        <?php
        $id = uniqid();
        ?>
        <script type="text/javascript">
            AmCharts.makeChart("<?=$id;?>",
                {
                    "type": "serial",
                    "categoryField": "date",
                    "dataDateFormat": "YYYY-MM-DD HH",
                    "marginRight": 70,
                    "marginTop": 70,
                    "startDuration": 0,
                    "fontSize": 13,
                    "theme": "default",
                    "chartCursor": {
                        "enabled": true
                    },
                    "categoryAxis": {
                        "labelRotation": 90,
                        "minPeriod": "hh",
                        "parseDates": true,
                        "autoWrap": false,
                    },
                    "chartScrollbar": {
                        "enabled": false
                    },
                    "trendLines": [],
                    "graphs": [
                        {
                            "balloonText": "[[column-1]]",
                            "fillAlphas": 0.9,
                            "id": "AmGraph-1",
                            "title": "graph 1",
                            "type": "column",
                            "valueField": "column-1",
                        },
                    ],
                    "guides": [],
                    "valueAxes": [
                        {
                            "id": "ValueAxis-1",
//                    "title": "Количество"
                        }
                    ],
                    "allLabels": [],
                    "balloon": {},
                    "titles": [],
                    "dataProvider": [
                        <?php for($i = 0;$i <= 23; $i++): ?>
                        {
                            "date": "<?=date('Y-m-d');?> <?=str_pad($i, 2, "0", STR_PAD_LEFT);?>",
                            "column-1": <?=$data['dayStats'][$i] ?? 0;?>
                        },
                        <?php endfor; ?>
                    ]
                }
            );
        </script>
        <div id="<?= $id; ?>" style="width: 100%; height: 400px; background-color: #FFFFFF;"></div>
    </div>
</div>