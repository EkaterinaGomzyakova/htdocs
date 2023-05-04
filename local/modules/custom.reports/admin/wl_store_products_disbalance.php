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
$APPLICATION->SetTitle("Дисбаланс товаров на складах");
$arReportData = [];

define('REPORT_PRODUCT_TYPE_SIMPLE', 1);
define('REPORT_PRODUCT_TYPE_WITH_SKU', 3);
define('REPORT_PRODUCT_TYPE_SKU', 4);

// список складов
$dbResultStore = CCatalogStore::GetList(
	[],
	['ACTIVE' => 'Y'],
	false,
	false,
	['ID', 'TITLE']
);
$storages = [];
$initialStoreAmount = [];
while ($store = $dbResultStore->Fetch()) {
	$storages[] = $store;
	$initialStoreAmount[$store['ID']] = 0;
}

// разделы из инфоблока товаров
$dbSections = CIBlockSection::GetList(
	["NAME" => "ASC"],
	["IBLOCK_ID" => GOODS_IBLOCK_ID],
	false,
	["ID"]
);
while ($section = $dbSections->Fetch()) {
	$sectionData = [
		"NAME" => $section["NAME"],
		"GOODS" => [],
	];

	// товары из раздела
	$dbSectionElements = CIBlockElement::GetList(
		["name" => "ASC"],
		[
			"ACTIVE" => "Y",
			"SECTION_ID" => $section["ID"]
		],
		false,
		false,
		["IBLOCK_ID", "ID", "NAME"]
	);
	while ($dbElement = $dbSectionElements->Fetch()) {

		// свойства товара
		$arProduct = CCatalogProduct::GetByID($dbElement["ID"]);
//		dump($arProduct);

		if ($arProduct['TYPE'] != REPORT_PRODUCT_TYPE_WITH_SKU) {
			$dbStoreProduct = CCatalogStoreProduct::GetList(
				[],
				[
					'PRODUCT_ID' => $dbElement['ID'],
					'>AMOUNT' => 0,
				],
				false,
				false,
				['ID', 'AMOUNT', 'STORE_ID']
			);
			$dbStoreProductCount = $dbStoreProduct->SelectedRowsCount();
			if ($dbStoreProductCount > 0 && $dbStoreProductCount < count($storages)) {
				$storeAmount = $initialStoreAmount;
				while ($arStoreProduct = $dbStoreProduct->Fetch())
					$storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);

				$product = [
					"PRODUCT_NAME" => $dbElement["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $dbElement['ID'] . '</small>',
					"STORE_AMOUNT" => $storeAmount,
					"TYPE" => REPORT_PRODUCT_TYPE_SIMPLE
				];
				$sectionData["GOODS"][] = $product;
			}
		} else {
			$SkuProduct = [];
			$dbSKU = CIBlockElement::GetList(
				[],
				[
					'IBLOCK_ID' => SKU_IBLOCK_ID,
					'PROPERTY_CML2_LINK' => $dbElement['ID']
				],
				false,
				false,
				['ID', 'IBLOCK_ID', 'NAME']
			);
			while ($arSKU = $dbSKU->Fetch()) {

				$dbStoreProduct = CCatalogStoreProduct::GetList(
					[],
					[
						'PRODUCT_ID' => $arSKU['ID'],
						'>AMOUNT' => 0,
					],
					false,
					false,
					['ID', 'AMOUNT', 'STORE_ID']
				);
				$dbStoreProductCount = $dbStoreProduct->SelectedRowsCount();
				if ($dbStoreProductCount > 0 && $dbStoreProductCount < count($storages)) {
					$storeAmount = $initialStoreAmount;
					while ($arStoreProduct = $dbStoreProduct->Fetch())
						$storeAmount[$arStoreProduct['STORE_ID']] += intval($arStoreProduct['AMOUNT']);

					$SkuProduct[] = [
						"PRODUCT_NAME" => $arSKU["NAME"] . ' <small style="color: #a7a7a7">ID: ' . $arSKU['ID'] . '</small>',
						"STORE_AMOUNT" => $storeAmount,
						"TYPE" => REPORT_PRODUCT_TYPE_SKU
					];
				}
			}
			if (count($SkuProduct)) {
				$sectionData["GOODS"] = array_merge(
					$sectionData["GOODS"],
					[[
						"PRODUCT_NAME" => $dbElement['NAME'] . ' <small style="color: #a7a7a7">ID: ' . $dbElement['ID'] . '</small>',
						"TYPE" => REPORT_PRODUCT_TYPE_WITH_SKU,
					]],
					$SkuProduct
				);
			}
		}
	}
	if (count($sectionData["GOODS"]))
		$arReportData[] = $sectionData;
}
$storeCount = count($storages);
$tableColCount = $storeCount + 1;
?>
	<style>
        .main-table {
            background-color: white;
            border-collapse: collapse;
            width: 100%;
        }

        .main-table td, .main-table th {
            border: 1px solid gray;
            padding: 4px 8px;
        }
	</style>

	<h4>Отчет предоставляет сводку наличия товаров на складах, если товар есть хотя бы на одном из складов и также его
		нету хотя бы на одном из складов</h4>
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
		</tr>
		<?php foreach ($arReportData as $section) { ?>
			<tr>
				<td colspan="<?= $tableColCount ?>"><strong><?= $section["NAME"] ?></strong></td>
			</tr>
			<?php foreach ($section["GOODS"] as $product) { ?>
				<tr>
					<? if (in_array($product['TYPE'], [REPORT_PRODUCT_TYPE_SIMPLE, REPORT_PRODUCT_TYPE_SKU])) { ?>
						<?
						$style = 'padding-left: 15px;';
						if ($product['TYPE'] == REPORT_PRODUCT_TYPE_SKU) {
							$style = "padding-left: 40px;";
						}
						?>

						<td style="<?= $style ?>">
							<?= $product["PRODUCT_NAME"] ?>
						</td>
						<? foreach ($storages as $store) { ?>
							<td>
								<?= $product["STORE_AMOUNT"][$store["ID"]] ?>
							</td>
						<? } ?>
						</td>
					<? } else { ?>
						<td colspan="<?= $tableColCount ?>" style="padding-left: 15px;">
							<?= $product["PRODUCT_NAME"] ?>
						</td>
					<? } ?>

				</tr>
			<?php }
		} ?>
	</table>
<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");
?>