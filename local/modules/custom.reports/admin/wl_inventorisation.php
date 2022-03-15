<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/sale/include.php");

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

$dbSections = CIBlockSection::GetList(["NAME"=>"ASC"], ["IBLOCK_ID" => GOODS_IBLOCK_ID], false, ["ID"]);

while ($section = $dbSections->Fetch()) {
    $dbSectionElements = CIBlockElement::GetList(["name" => "ASC"], ["ACTIVE" => "Y", "SECTION_ID" => $section["ID"]], false, false, ["IBLOCK_ID", "ID", "NAME"]);

    $sectionData = [
        "NAME" => $section["NAME"],
        "GOODS" => [],
    ];

    while ($dbElement = $dbSectionElements->Fetch()) {
        $arProduct = CCatalogProduct::GetByID($dbElement["ID"]);

        $storeAmount = 0;
        $dbStoreProduct = CCatalogStoreProduct::GetList([], ['PRODUCT_ID' => $dbElement['ID']], false, false, ['ID', 'AMOUNT']);
        while($arStoreProduct = $dbStoreProduct->Fetch()) {
            $storeAmount += intval($arStoreProduct['AMOUNT']);
        }

        $product = [
            "PRODUCT_NAME" => $dbElement["NAME"],
            "QUANTITY" => $arProduct["QUANTITY"],
            "QUANTITY_RESERVED" => $arProduct["QUANTITY_RESERVED"],
            "TOTAL_QUANTITY" => $arProduct["QUANTITY"] + $arProduct["QUANTITY_RESERVED"],
            "STORE_AMOUNT" => $storeAmount,
        ];
        $sectionData["GOODS"][] = $product;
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
        <th style="width: 50px;">
            Склад
        </th>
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
            <tr <? if($product['TOTAL_QUANTITY'] != $product['STORE_AMOUNT']) { echo 'class="red"';}?>>
                <td>
                    <?= $product["PRODUCT_NAME"] ?>
                </td>
                <td>
                    <?= $product["TOTAL_QUANTITY"] ?>
                </td>
                <td>
                    <?= $product["QUANTITY_RESERVED"] ?>
                </td>
                <td>
                    <?= $product["QUANTITY"] ?>
                </td>
                <td>
                    <?= $product["STORE_AMOUNT"] ?>
                </td>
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