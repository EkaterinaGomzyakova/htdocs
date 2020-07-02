<?include($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");?>
<?
CModule::IncludeModule("wl.snailshop");
CModule::IncludeModule("iblock");

if (WL\SnailShop::userIsStaff()) {
    $arRawIds = $_REQUEST['ID'];

    if (!empty($arRawIds)) {
        $arIds = [];
        $arIds = str_replace('E', '', $arRawIds);
        $rsElement = CIBlockElement::GetList([], ["=ID" =>$arIds], false, false, ["ID", "IBLOCK_ID", "NAME"]);
        while($obElement = $rsElement->GetNextElement()) {
            $arElement = $obElement->GetFields();
            $arElement['PROPERTIES'] = $obElement->GetProperties();
            
            $arElement['PROPERTIES']['STICKER_DETAIL'] = CIBlockFormatProperties::GetDisplayValue($arElement, $arElement['PROPERTIES']['STICKER_DETAIL'], false);
            $arElement['PROPERTIES']['STICKER_MANUFACTURER'] = CIBlockFormatProperties::GetDisplayValue($arElement, $arElement['PROPERTIES']['STICKER_MANUFACTURER'], false);
            $arElement['PROPERTIES']['STICKER_IMPORTER'] = CIBlockFormatProperties::GetDisplayValue($arElement, $arElement['PROPERTIES']['STICKER_IMPORTER'], false);

            ?>
            <div class="stickerTable">
                <div class="row name">
                    <?=$arElement['NAME']?>
                </div>
                <div class="row description">
                    <?= $arElement['PROPERTIES']['STICKER_DETAIL']['VALUE']?>
                </div>
                <div class="row manufacturer">
                    Произв.: <?= $arElement['PROPERTIES']['STICKER_MANUFACTURER']['DISPLAY_VALUE']?>
                </div>
                <div class="row importer-row">
                    <div class="importer">Импортер: <?= $arElement['PROPERTIES']['STICKER_IMPORTER']['DISPLAY_VALUE']?></div>
                    <div class="eac"><img src="/local/templates/aspro_next_custom/images/eac-icon.svg" /></div>
                </div>
                <div class="row seller">
                    Продавец: snail-shop.ru
                </div>
            </div>
            <?
            
        }
    }
}
?>
<style>
    body {
        padding: 0px;
        margin: 0px;
    }
    .stickerTable {
        border-collapse: collapse;
        border: 1px solid black;
        font-size: 10px;
        font-family: 'Helvetica Neue', 'Helvetica', Arial, sans-serif;
        width: 58mm;
        height: 40mm;
        page-break-after: always;
        page-break-inside: avoid;
    }
    .stickerTable .row {
        border-collapse: collapse;
        padding: 1.5px 4px;
    }
    .stickerTable .name {
        font-weight: 600;
        font-size: 1.1em;
        padding-top: 4px;
        text-align: center;
    }
    .stickerTable .manufacturer{
        font-size: 0.9em;
        height: 0.6cm;
        overflow: hidden;
        text-overflow: ellipsis;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        display: -webkit-box;
    }
    .stickerTable .importer-row {
        display: flex;
    }
    .stickerTable .importer {
        flex-grow: 1;
    }
    .stickerTable .description {
        font-size: 0.9em;
        height: 0.9cm;
        overflow: hidden;
        text-overflow: ellipsis;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        display: -webkit-box;
    }
    .stickerTable .eac img {
        width: 25px;
    }
</style>
