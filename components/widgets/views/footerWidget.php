<div class="container">
    <footer class="pt-4 my-md-5 pt-md-5 border-top">
        <div class="row">
            <div class="col-12 col-md">
                <?= Yii::$app->name ?>
                <small class="d-block mb-3 text-muted"><?= date('Y') ?></small>
            </div>
            <div class="col-3 col-md">
                <a href="<?= Yii::$app->params['tgChannel'] ?>">Телеграм-канал</a>
            </div>
            <div class="col-3 col-md">
                Поддержка &mdash; <a
                        href="mailto:<?= Yii::$app->params['ticketEmail'] ?>"><?= Yii::$app->params['ticketEmail'] ?></a>
            </div>
            <div class="col-3 col-md">
                Разработчик &mdash; <a href="https://datamonster.pro/">datamonster.pro</a>
            </div>
            <div class="col-3 col-md">
                Отзывы &mdash; <a href="https://crmindex.ru/services/osint_monster">crmindex.ru</a>
            </div>
        </div>
    </footer>
</div>
