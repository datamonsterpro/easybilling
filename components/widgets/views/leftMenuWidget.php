<?php

?>

<div class="sidebar border border-right col-md-3 col-lg-2 p-0">
    <div class="flex-shrink-0 p-3" style="width: 280px;"><a href="/"
                                                            class="d-flex align-items-center pb-3 mb-3 link-body-emphasis text-decoration-none border-bottom">
            <svg class="bi pe-none me-2" width="30" height="24" aria-hidden="true">
                <use xlink:href="#bootstrap"></use>
            </svg>
            <span class="fs-5 fw-semibold"><?= Yii::$app->name ?></span> </a>
        <ul class="list-unstyled ps-0">
            <?php foreach ($items as $key => $item): ?>
                <?php if ($item === '-'): ?>
                    <li class="border-top my-3"></li>
                <?php else: ?>
                    <?php
                    $domId = 'dom-' . $key;
                    ?>
                    <li class="mb-1">
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed"
                                data-bs-toggle="collapse" data-bs-target="#<?= $domId ?>" aria-expanded="true">
                            <?= $item['title'] ?>
                        </button>
                        <div class="collapse show" id="<?= $domId ?>">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                <?php foreach ($item['items'] as $subItem): ?>
                                    <?php

                                    $isActive = isset($subItem['is_active']) && $subItem['is_active'];

                                    ?>
                                    <li>
                                        <?php if ($subItem === '-'): ?>
                                            <hr style="width: 100px;margin-left: 28px">
                                        <?php else: ?>
                                            <?php if ($isActive): ?>
                                                <strong>
                                                    <a href="<?= $subItem['url'] ?>"
                                                       class="link-body-emphasis d-inline-flex text-decoration-none rounded text-primary"><?= $subItem['label'] ?></a>
                                                </strong>
                                            <?php else: ?>
                                                <a href="<?= $subItem['url'] ?>"
                                                   class="link-body-emphasis d-inline-flex text-decoration-none rounded"><?= $subItem['label'] ?></a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif ?>

            <?php endforeach; ?>
        </ul>
    </div>
</div>
