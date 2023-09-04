<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arParams
 * @var array $arResult
 */

if (is_array($arResult['LOG'])) {
    ?>
    <h2><?= $arResult['LOG']['TITLE'] ?></h2>
    <h3><?= $arResult['LOG']['DATETIME'] ?></h3>
    <p>
        <a href="#" onclick="logViewerIndex('<?=  $arParams['PATH'] ?>');">
            <?= Loc::getMessage('BACK_TO_LIST') ?>
        </a>
        &emsp;
        <a href="#" class="log_viewer__delete_link"
           onclick="return logViewerDelete('<?= $arParams['PATH'] ?>', ['<?= $arParams['FILE_ID'] ?>']);">
            <?= Loc::getMessage('DELETE') ?>
        </a>
    </p>
    <br>
    <?php
    if (count($arResult['LOG']['HEADERS'])) {
        ?>
        <table class="log_viewer__row_table">
            <tr class="log_viewer__row_table_header">
                <?php
                foreach ($arResult['LOG']['HEADERS'] as $key => $header) { ?>
                    <th data-var="<?= $key ?>"><?= $header ?></th>
                    <?php
                }
                ?>
            </tr>
            <?php
            foreach ($arResult['LOG']['CONTENT'] as $rowKey => $arContent) { ?>
                <tr class="log_viewer__row_table_content">
                    <?php
                    foreach (array_keys($arResult['LOG']['HEADERS']) as $colKey) { ?>
                        <td class="log_viewer__row_table_cell"
                            data-var="<?= $key ?>"><?= $arContent[$colKey] ?></td>
                        <?php
                    }
                    ?>
                </tr>
                <?php
            }
            ?>
        </table>
        <?php
    } else {
        foreach ($arResult['LOG']['CONTENT'] as $content) { ?>
            <div class="log_viewer__row_string"><p><?= $content ?></p></div>
            <?php
        }
    }
    ?>
    <p>
        <a href="#" onclick="logViewerIndex('<?=  $arParams['PATH'] ?>');">
            <?= Loc::getMessage('BACK_TO_LIST') ?>
        </a>
        &emsp;
        <a href="#" class="log_viewer__delete_link"
           onclick="return logViewerDelete('<?= $arParams['PATH'] ?>', ['<?= $arParams['FILE_ID'] ?>']);">
            <?= Loc::getMessage('DELETE') ?>
        </a>
    </p>
    <?php
}

