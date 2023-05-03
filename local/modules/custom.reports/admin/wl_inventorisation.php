<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/sale/include.php");

use Bitrix\Main\Diag;

$saleModulePermissions = $APPLICATION->GetGroupRight("sale");
if ($saleModulePermissions == "D")
    $APPLICATION->AuthForm(GetMessage("ACCESS_DENIED"));

if(!CBXFeatures::IsFeatureEnabled('SaleReports'))
{
    require($DOCUMENT_ROOT."/bitrix/modules/main/include/prolog_admin_after.php");

    ShowError(GetMessage("SALE_FEATURE_NOT_ALLOW"));

    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");
    die();
}

IncludeModuleLangFile(__FILE__);
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/sale/prolog.php");
require($DOCUMENT_ROOT."/bitrix/modules/main/include/prolog_admin_after.php");
$APPLICATION->SetTitle("Инвентаризация");
$arReportData = [];

define('REPORT_PRODUCT_TYPE_SIMPLE', 1);
define('REPORT_PRODUCT_TYPE_WITH_SKU', 3);
define('REPORT_PRODUCT_TYPE_SKU', 4);

$dbSections = CIBlockSection::GetList(["NAME"=>"ASC"], ["IBLOCK_ID" => GOODS_IBLOCK_ID], false, ["ID"]);

$dbResultStore = CCatalogStore::GetList(
    [],
    ['ACTIVE' => 'Y'],
    false,
    false,
    ['ID', 'TITLE']
);

$storages = [];

while ($store = $dbResultStore->Fetch()) {
    $storages[] = $store;
}

while ($section = $dbSections->Fetch()) {
    $dbSectionElements = CIBlockElement::GetList(["name" => "ASC"], ["ACTIVE" => "Y", "SECTION_ID" => $section["ID"]], false, false, ["IBLOCK_ID", "ID", "NAME"]);

    $sectionData = [
        "NAME" => $section["NAME"],
        "GOODS" => [],
    ];

    while ($dbElement = $dbSectionElements->Fetch()) {
        $arProduct = CCatalogProduct::GetByID($dbElement["ID"]);

        if($arProduct['TYPE'] != REPORT_PRODUCT_TYPE_WITH_SKU) {
            $storeAmount = [];
            $storeAmountSum = 0;
            $dbStoreProduct = CCatalogStoreProduct::GetList([], ['PRODUCT_ID' => $dbElement['ID']], false, false, ['ID', 'AMOUNT', 'STORE_ID']);

            while($arStoreProduct = $dbStoreProduct->Fetch()) {
                $storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);
                $storeAmountSum += intval($arStoreProduct['AMOUNT']);
            }

            $product = [
                "PRODUCT_NAME" => $dbElement["NAME"] . ' <small style="color: #a7a7a7">ID: '. $dbElement['ID'].'</small>',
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
                "PRODUCT_NAME" => $dbElement["NAME"] . ' <small style="color: #a7a7a7">ID: '. $dbElement['ID'].'</small>',
                "TYPE" => REPORT_PRODUCT_TYPE_WITH_SKU,
            ];
            $sectionData["GOODS"][] = $parentProduct;


            $dbSKU = CIBlockElement::GetList([], ['IBLOCK_ID' => SKU_IBLOCK_ID, 'PROPERTY_CML2_LINK' => $dbElement['ID']], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'QUANTITY', 'QUANTITY_RESERVED']);
            while($arSKU = $dbSKU->Fetch()) {
                $storeAmount = [];
                $storeAmountSum = 0;
                $dbStoreProduct = CCatalogStoreProduct::GetList([], ['PRODUCT_ID' => $arSKU['ID']], false, false, ['ID', 'AMOUNT', 'STORE_ID']);

                while($arStoreProduct = $dbStoreProduct->Fetch()) {
                    $storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);
                    $storeAmountSum += intval($arStoreProduct['AMOUNT']);
                }

                $product = [
                    "PRODUCT_NAME" => $arSKU["NAME"] . ' <small style="color: #a7a7a7">ID: '. $arSKU['ID']. '</small>',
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
?>
<style>
    .main-table {
        background-color: white;
        border-collapse: collapse;
        width: 100%;
    }
    .main-table td, .main-table th{
        border: 1px solid gray;
        padding: 4px 8px;
    }
</style>


<table class="main-table">
    <tr>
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
        <tr><td colspan="5"><strong><?= $section["NAME"] ?></strong></td></tr>
        <?php foreach ($section["GOODS"] as $product) { ?>
            <tr <? if($product['TOTAL_QUANTITY'] != $product['STORE_AMOUNT_SUM']) { echo 'class="red"';}?>>
                <? if(in_array($product['TYPE'], [REPORT_PRODUCT_TYPE_SIMPLE, REPORT_PRODUCT_TYPE_SKU])) {?>
                    <?
                    $style = 'padding-left: 15px;';
                    if($product['TYPE'] == REPORT_PRODUCT_TYPE_SKU) {
                        $style = "padding-left: 40px;";
                    }
                    ?>

                    <td style="<?=$style?>">
                        <?= $product["PRODUCT_NAME"] ?>
                    </td>
                    <? foreach ($storages as $store) { ?>
                        <td>
                            <? if (!empty($product["STORE_AMOUNT"][$store["ID"]])) { ?>
                                <?= $product["STORE_AMOUNT"][$store["ID"]] ?>
                            <? } else { ?>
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
                    <td colspan="5" style="padding-left: 15px;">
                        <?= $product["PRODUCT_NAME"] ?>
                    </td>
                <? } ?>
                
            </tr>
        <?php  } 
    } ?>
</table>
<style>
    tr.red td {
        background-color: coral;
    }
</style>
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");
?>