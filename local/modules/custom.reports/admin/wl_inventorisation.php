<?
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/sale/include.php");

$saleModulePermissions = $APPLICATION->GetGroupRight("sale");
if ($saleModulePermissions == "D")
    $APPLICATION->AuthForm(GetMessage("ACCESS_DENIED"));

if (!CBXFeatures::IsFeatureEnabled('SaleReports')) {
    require($DOCUMENT_ROOT . "/bitrix/modules/main/include/prolog_admin_after.php");

    ShowError(GetMessage("SALE_FEATURE_NOT_ALLOW"));

    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");
    die();
}

IncludeModuleLangFile(__FILE__);
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/sale/prolog.php");
require($DOCUMENT_ROOT . "/bitrix/modules/main/include/prolog_admin_after.php");
$APPLICATION->SetTitle("Инвентаризация");
$arReportData = [];

define('REPORT_PRODUCT_TYPE_SIMPLE', 1);
define('REPORT_PRODUCT_TYPE_WITH_SKU', 3);
define('REPORT_PRODUCT_TYPE_SKU', 4);

$storages = [];
$dbResultStore = CCatalogStore::GetList([], ['ACTIVE' => 'Y'], false, false, ['ID', 'TITLE', 'IS_DEFAULT']);
while ($arStore = $dbResultStore->Fetch()) {
    $storages[] = $arStore;
}

if (empty($_GET['groupBy'])) {
    $_GET['groupBy'] = 'section';
}

if ($_GET['groupBy'] == 'section') {
    $arReportData = getDataBySections();
} elseif ($_GET['groupBy'] == 'brand') {
    $arReportData = getDataByBrand();
}
?>
<style>
    .main-table {
        background-color: white;
        border-collapse: collapse;
        width: 100%;
    }

    .main-table td,
    .main-table th {
        border: 1px solid gray;
        padding: 4px 8px;
    }

    tr.red td {
        background-color: coral;
    }

    fieldset {
        display: inline-block;
        margin-bottom: 5px;
        vertical-align: top;
    }

    img {
        max-width: 100px;
    }
</style>

<form action="<?= $APPLICATION->GetCurPage() ?>" method="GET">
    <fieldset>
        <legend>Группировать товары по:</legend>
        <div>
            <input type="radio" id="section" name="groupBy" value="section" <?= $_GET['groupBy'] == 'section' ? 'checked' : '' ?>>
            <label for="section">Разделу</label>
        </div>
        <div>
            <input type="radio" id="brand" name="groupBy" value="brand" <?= $_GET['groupBy'] == 'brand' ? 'checked' : '' ?>>
            <label for="brand">Бренду</label>
        </div>
    </fieldset>

    <fieldset>
        <legend>Остатки:</legend>
        <div>
            <input type="checkbox" id="hideZeroAmount" name="hideZeroAmount" value="Y" <?= $_GET['hideZeroAmount'] == 'Y' ? 'checked' : '' ?>>
            <label for="hideZeroAmount">Скрывать нулевые остатки</label>
        </div>
    </fieldset>
    <br>
    <input type="submit" class="adm-btn adm-btn-save" value="Применить">
</form>

<table class="main-table">
    <tr>
        <th>
            Картинка
        </th>
        <th>
            Раздел/Товар
        </th>
        <? foreach ($storages as $store) { ?>
            <th style="width: 50px;">
                Склад <?= $store["TITLE"] ?>
            </th>
        <? } ?>
        <th style="width: 50px;">
            Резерв
        </th>
        <th style="width: 50px;">
            Доступный остаток
        </th>
        <th style="width: 50px;">
            Остаток <small>по данным из документов</small>
        </th>
    </tr>
    <?php foreach ($arReportData as $section) { ?>
        <tr>
            <td colspan="7"><strong><?= $section["NAME"] ?></strong></td>
        </tr>
        <?php foreach ($section["GOODS"] as $product) { ?>
            <tr <? if ($product['TOTAL_QUANTITY'] != $product['QUANTITY'] + $product['QUANTITY_RESERVED']) {
                    echo 'class="red"';
                } ?>>
                <? if (in_array($product['TYPE'], [REPORT_PRODUCT_TYPE_SIMPLE, REPORT_PRODUCT_TYPE_SKU])) { ?>
                    <?
                    $style = 'padding-left: 15px;';
                    if ($product['TYPE'] == REPORT_PRODUCT_TYPE_SKU) {
                        $style = "padding-left: 40px;";
                    }
                    ?>
                    <td style="<?= $style ?>">
                        <? if (!empty($product['IMAGE'])) { ?>
                            <img src="<?= $product['IMAGE'] ?>" loading="lazy">
                        <? } ?>
                    </td>
                    <td>
                        <?= $product["PRODUCT_NAME"] ?>
                    </td>
                    <? foreach ($storages as $store) { ?>
                        <td>
                            <? if (!empty($product["STORE_AMOUNT"][$store["ID"]])) {
                                if ($store['IS_DEFAULT'] == 'Y' && $product["QUANTITY_RESERVED"] > 0) {
                                    echo $product["STORE_AMOUNT"][$store["ID"]] . ' <small><nobr>(С резервом: ' . ($product["STORE_AMOUNT"][$store["ID"]] - $product["QUANTITY_RESERVED"]) . ')</nobr></small>';
                                } else {
                                    echo $product["STORE_AMOUNT"][$store["ID"]];
                                }
                            } else { ?>
                                0
                            <? } ?>
                        </td>
                    <? } ?>
                    <td>
                        <?= $product["QUANTITY_RESERVED"] ?>
                    </td>
                    <td>
                        <?= $product["QUANTITY"] ?>
                    </td>
                    <td>
                        <?= $product["TOTAL_QUANTITY"] ?>
                    </td>
                <? } else { ?>
                    <td colspan="7" style="padding-left: 15px;">
                        <?= $product["PRODUCT_NAME"] ?>
                    </td>
                <? } ?>

            </tr>
    <?php  }
    } ?>
</table>
<?php

function getDataBySections()
{
    $arReportData = [];
    $dbSections = CIBlockSection::GetList(["NAME" => "ASC"], ["IBLOCK_ID" => GOODS_IBLOCK_ID], false, ["ID"]);
    while ($section = $dbSections->Fetch()) {
        $dbSectionElements = CIBlockElement::GetList(["name" => "ASC"], ["ACTIVE" => "Y", "IBLOCK_SECTION_ID" => $section["ID"]], false, false, ["IBLOCK_ID", "ID", "NAME", 'PREVIEW_PICTURE']);

        $sectionData = [
            "NAME" => $section["NAME"],
            "GOODS" => [],
        ];

        while ($dbElement = $dbSectionElements->Fetch()) {
            $arProduct = CCatalogProduct::GetByID($dbElement["ID"]);

            if ($arProduct['TYPE'] != REPORT_PRODUCT_TYPE_WITH_SKU) {
                $storeAmount = [];
                $storeAmountSum = 0;
                $arStoreProductFilter = [
                    'PRODUCT_ID' => $dbElement['ID']
                ];

                $dbStoreProduct = CCatalogStoreProduct::GetList([], $arStoreProductFilter, false, false, ['ID', 'AMOUNT', 'STORE_ID']);

                while ($arStoreProduct = $dbStoreProduct->Fetch()) {
                    $storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);
                    $storeAmountSum += intval($arStoreProduct['AMOUNT']);
                }

                if ($_GET['hideZeroAmount'] == "Y" && isAllZeros($storeAmount)) {
                    continue;
                }

                $product = [
                    'IMAGE' => CFile::GetPath($dbElement['PREVIEW_PICTURE']),
                    "PRODUCT_NAME" => $dbElement["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $dbElement['ID'] . '</small>',
                    "QUANTITY" => $arProduct["QUANTITY"],
                    "QUANTITY_RESERVED" => $arProduct["QUANTITY_RESERVED"],
                    "TOTAL_QUANTITY" => $arProduct["QUANTITY"] + $arProduct["QUANTITY_RESERVED"],
                    "STORE_AMOUNT_SUM" => $storeAmountSum,
                    "STORE_AMOUNT" => $storeAmount,
                    "TYPE" => REPORT_PRODUCT_TYPE_SIMPLE
                ];

                $sectionData["GOODS"][] = $product;
            } else {

                $parentProduct = [
                    "PRODUCT_NAME" => $dbElement["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $dbElement['ID'] . '</small>',
                    "TYPE" => REPORT_PRODUCT_TYPE_WITH_SKU,
                ];
                $sectionData["GOODS"][] = $parentProduct;


                $dbSKU = CIBlockElement::GetList([], ['IBLOCK_ID' => SKU_IBLOCK_ID, 'PROPERTY_CML2_LINK' => $dbElement['ID']], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'QUANTITY', 'QUANTITY_RESERVED', 'PREVIEW_PICTURE']);
                while ($arSKU = $dbSKU->Fetch()) {
                    $storeAmount = [];
                    $storeAmountSum = 0;

                    $arStoreProductFilter = [
                        'PRODUCT_ID' => $arSKU['ID']
                    ];

                    $dbStoreProduct = CCatalogStoreProduct::GetList([], $arStoreProductFilter, false, false, ['ID', 'AMOUNT', 'STORE_ID']);

                    while ($arStoreProduct = $dbStoreProduct->Fetch()) {
                        $storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);
                        $storeAmountSum += intval($arStoreProduct['AMOUNT']);
                    }

                    if ($_GET['hideZeroAmount'] == "Y" && isAllZeros($storeAmount)) {
                        continue;
                    }

                    $product = [
                        'IMAGE' => CFile::GetPath($arSKU["PREVIEW_PICTURE"]),
                        "PRODUCT_NAME" => $arSKU["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $arSKU['ID'] . '</small>',
                        "QUANTITY" => $arSKU["QUANTITY"],
                        "QUANTITY_2" => $arSKU["QUANTITY"],
                        "QUANTITY_RESERVED" => $arSKU["QUANTITY_RESERVED"],
                        "TOTAL_QUANTITY" => $arSKU["QUANTITY"] + $arSKU["QUANTITY_RESERVED"],
                        "STORE_AMOUNT_SUM" => $storeAmountSum,
                        "STORE_AMOUNT" => $storeAmount,
                        "TYPE" => REPORT_PRODUCT_TYPE_SKU
                    ];
                    $sectionData["GOODS"][] = $product;
                }
            }
        }
        if (empty($sectionData["GOODS"])) continue;
        $arReportData[] = $sectionData;
    }
    return $arReportData;
}

function getDataByBrand()
{
    $arReportData = [];

    $dbBrands = CIBlockElement::GetList(['NAME' => 'ASC'], ['IBLOCK_ID' => BRANDS_IBLOCK_ID], false, false, ['ID', 'NAME']);
    while ($arBrand = $dbBrands->Fetch()) {
        $dbBrandElements = CIBlockElement::GetList(["NAME" => "ASC"], ["ACTIVE" => "Y", "PROPERTY_BRAND" => $arBrand["ID"]], false, false, ["IBLOCK_ID", "ID", "NAME", 'PREVIEW_PICTURE']);

        $sectionData = [
            "NAME" => $arBrand["NAME"],
            "GOODS" => [],
        ];

        while ($dbElement = $dbBrandElements->Fetch()) {
            $arProduct = CCatalogProduct::GetByID($dbElement["ID"]);

            if ($arProduct['TYPE'] != REPORT_PRODUCT_TYPE_WITH_SKU) {
                $storeAmount = [];
                $storeAmountSum = 0;

                $arStoreProductFilter = [
                    'PRODUCT_ID' => $dbElement['ID']
                ];

                $dbStoreProduct = CCatalogStoreProduct::GetList([], $arStoreProductFilter, false, false, ['ID', 'AMOUNT', 'STORE_ID']);

                while ($arStoreProduct = $dbStoreProduct->Fetch()) {
                    $storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);
                    $storeAmountSum += intval($arStoreProduct['AMOUNT']);
                }

                if ($_GET['hideZeroAmount'] == "Y" && isAllZeros($storeAmount)) {
                    continue;
                }

                $product = [
                    'IMAGE' => CFile::GetPath($dbElement['PREVIEW_PICTURE']),
                    "PRODUCT_NAME" => $dbElement["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $dbElement['ID'] . '</small>',
                    "QUANTITY" => $arProduct["QUANTITY"],
                    "QUANTITY_RESERVED" => $arProduct["QUANTITY_RESERVED"],
                    "TOTAL_QUANTITY" => $arProduct["QUANTITY"] + $arProduct["QUANTITY_RESERVED"],
                    "STORE_AMOUNT_SUM" => $storeAmountSum,
                    "STORE_AMOUNT" => $storeAmount,
                    "TYPE" => REPORT_PRODUCT_TYPE_SIMPLE
                ];

                $sectionData["GOODS"][] = $product;
            } else {

                $parentProduct = [
                    "PRODUCT_NAME" => $dbElement["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $dbElement['ID'] . '</small>',
                    "TYPE" => REPORT_PRODUCT_TYPE_WITH_SKU,
                ];
                $sectionData["GOODS"][] = $parentProduct;


                $dbSKU = CIBlockElement::GetList([], ['IBLOCK_ID' => SKU_IBLOCK_ID, 'PROPERTY_CML2_LINK' => $dbElement['ID']], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'QUANTITY', 'QUANTITY_RESERVED', 'PREVIEW_PICTURE']);
                while ($arSKU = $dbSKU->Fetch()) {
                    $storeAmount = [];
                    $storeAmountSum = 0;

                    $arStoreProductFilter = [
                        'PRODUCT_ID' => $arSKU['ID']
                    ];

                    $dbStoreProduct = CCatalogStoreProduct::GetList([], $arStoreProductFilter, false, false, ['ID', 'AMOUNT', 'STORE_ID']);

                    while ($arStoreProduct = $dbStoreProduct->Fetch()) {
                        $storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);
                        $storeAmountSum += intval($arStoreProduct['AMOUNT']);
                    }

                    if ($_GET['hideZeroAmount'] == "Y" && isAllZeros($storeAmount)) {
                        continue;
                    }

                    $product = [
                        "IMAGE" => CFile::GetPath($arSKU['PREVIEW_PICTURE']),
                        "PRODUCT_NAME" => $arSKU["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $arSKU['ID'] . '</small>',
                        "QUANTITY" => $arSKU["QUANTITY"],
                        "QUANTITY_2" => $arSKU["QUANTITY"],
                        "QUANTITY_RESERVED" => $arSKU["QUANTITY_RESERVED"],
                        "TOTAL_QUANTITY" => $arSKU["QUANTITY"] + $arSKU["QUANTITY_RESERVED"],
                        "STORE_AMOUNT_SUM" => $storeAmountSum,
                        "STORE_AMOUNT" => $storeAmount,
                        "TYPE" => REPORT_PRODUCT_TYPE_SKU
                    ];

                    $sectionData["GOODS"][] = $product;
                }
            }
        }
        if (empty($sectionData["GOODS"])) continue;
        $arReportData[] = $sectionData;
    }

    return $arReportData;
}

function isAllZeros(array $arr): bool
{
    return array_filter($arr, fn ($num) => $num !== 0) === [];
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");
?>