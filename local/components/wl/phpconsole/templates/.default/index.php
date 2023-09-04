<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arParams
 * @var array $arResult
 */

?>
<div id="log_viewer__index">
    <h2><?= Loc::getMessage('MAIN_TITLE') ?>&nbsp;
        <a href="#" onclick="logViewerIndex('<?= $arParams['PATH'] ?>');"><i class="fa fa-refresh"></i></a>
    </h2>
    <p>
        <a href="#" onclick="return logViewerCheckAll();"><?= Loc::getMessage('CHECK_ALL') ?></a>
        &emsp;
        <a href="#" onclick="return logViewerCheckNone();"><?= Loc::getMessage('CHECK_NONE') ?></a>
        &emsp;
        <a href="#" class="log_viewer__delete_link"
           onclick="return logViewerCheckDelete('<?= $arParams['PATH'] ?>');"><?= Loc::getMessage('DELETE_CHECKED') ?></a>
    </p>
    <hr>
    <?php
    if (is_array($arResult['INDEX'])) {
        foreach ($arResult['INDEX'] as $fileKey => $arIndex) {
            ?>
            <ul class="log_viewer__index_list">
                <li class="log_viewer__index_item">
                    <input class="log_viewer__index_item_checkbox" type="checkbox" data-file_id="<?= $fileKey ?>"/>
                    &nbsp;
                    <span><?= $arIndex['DATETIME'] ?></span>
                    &emsp;
                    <a href="#" onclick="logViewerGotoFile('<?= $arParams['PATH'] ?>', '<?= $fileKey ?>');">
                        <?= $arIndex['TITLE'] ?>
                    </a>
                </li>
            </ul>
            <?php
        }
    }
    if (is_array($arResult['INDEX']) && count($arResult['INDEX']) > 15) {
        ?>
        <hr>
        <p>
            <a href="#" onclick="return logViewerCheckAll();"><?= Loc::getMessage('CHECK_ALL') ?></a>
            &emsp;
            <a href="#" onclick="return logViewerCheckNone();"><?= Loc::getMessage('CHECK_NONE') ?></a>
            &emsp;
            <a href="#" class="log_viewer__delete_link"
               onclick="return logViewerCheckDelete('<?= $arParams['PATH'] ?>');"><?= Loc::getMessage('DELETE_CHECKED') ?></a>
        </p>
        <?php
    }
    ?>
</div>
