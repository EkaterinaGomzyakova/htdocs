<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<ul class="check-wrapper">
    <? foreach ($arResult as $arCheck) { ?>
        <li>
            <?
            $checkClass = "";
            if (!empty($arCheck["VALUE"]["isSuccess"])) {
                $checkClass = "check-success";
            } else {
                $checkClass = "check-error";
            }
            ?>
            <div class="<?= $checkClass ?>">
                <div class="check-heading">
                    <div>
                        <i class="icon"></i>
                        <span class="check-title"><?= $arCheck['NAME'] ?></span>
                    </div>
                    <a href="#" data-method="<?= $arCheck['VALUE']['methodName'] ?>">Повторить</a>
                </div>
                <? if ($arCheck["VALUE"]["items"]) { ?>
                    <div class="check-errors">
                        <? $i = 0; ?>
                        <? foreach ($arCheck['VALUE']["items"] as $error) { ?>
                            <?
                            $i++;
                            if ($i > COUNT_PROBLEMS) break;
                            ?>
                            <a href="<?= $error['url'] ?>" target="_blank"><?= $error['name'] ?></a><br>
                        <? } ?>
                        <div class="show-items">показаны первые <?= (count($arCheck['VALUE']["items"]) < COUNT_PROBLEMS) ? count($arCheck['VALUE']["items"]) : COUNT_PROBLEMS ?> проблем. Всего <?= count($arCheck['VALUE']["items"]); ?> шт.</div>
                    </div>
                <? } ?>
            </div>
            <div class="time">Время: <?= round($arCheck['TIME'], 2) ?></div>
        </li>
    <? } ?>
</ul>