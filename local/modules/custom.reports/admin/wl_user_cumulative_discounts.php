<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/sale/include.php");

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\Sale\Internals\StatusTable;
use Bitrix\Sale;
use \Bitrix\Sale\Exchange\Integration\Admin;
use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\PhoneNumber\Parser;

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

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

$sTableID = "tbl_user_cumulative_discounts";

$oSort = new CAdminUISorting($sTableID, "USER_ID", "DESC");
$lAdmin = new CAdminUIList($sTableID, $oSort);

global $sort_order;
$sort_order = $_REQUEST['order'];

$arResult = Array();

global $DB;
$arSaleUsers = [];
$dbSaleUsers = $DB->Query('SELECT USER_ID FROM b_sale_fuser WHERE USER_ID IS NOT NULL');
while($arSaleUser = $dbSaleUsers->Fetch()) {
	$arSaleUsers[] = $arSaleUser;
}

$arUsers = [];
$arFilter = ["ACTIVE" => "Y", "=ID" => $arSaleUsers];
$userBy = 'personal_country';
$userOrder = "desc";
$dbUsers = CUser::GetList($userBy, $userOrder, $arFilter);
while($arUser = $dbUsers->fetch()) {
	$parsedPhone = Parser::getInstance()->parse($arUser['PERSONAL_PHONE']);

	$arUsers[$arUser['ID']] = [
		"USER_ID" => $arUser['ID'],
		"NAME" => $arUser['NAME'] . " " . $arUser['LAST_NAME'],
		"PHONE" => $parsedPhone->format(Format::E164),
	];

	$tmpDiscount = CCatalogDiscountSave::GetDiscount(["USER_ID" => $arUser['ID'], "USER_GROUPS" => CUser::GetUserGroup($arUser['ID']), "SITE_ID" => "s1"]);
	if(isset($tmpDiscount[0]['VALUE'])) {
		$arUsers[$arUser['ID']]['DISCOUNT'] = $tmpDiscount[0]['VALUE'];
	} else {
		$arUsers[$arUser['ID']]['DISCOUNT'] = false;
	}

	$dbLastOrder = CSaleOrder::GetList(['DATE_INSERT' => "DESC"], ["STATUS_ID" => "F", "PAYED" => "Y", "USER_ID" => $arUser['ID']], false, ["nPageSize" => 1], ["DATE_INSERT"]);
	if($arLastOrder = $dbLastOrder->Fetch()) {
		$arUsers[$arUser['ID']]['LAST_ORDER_DATE'] = $arLastOrder['DATE_INSERT'];
	} else {
		unset($arUsers[$arUser['ID']]);
	}
}

global $by, $order;
$by = (isset($by) ? $by : "DISCOUNT");
$order = (isset($order) ? $order : "asc");
usort($arUsers, function($a, $b){
	global $by, $order;

	if($by == "LAST_ORDER_DATE") {
		if($order == "asc") {
			return strtotime($a['LAST_ORDER_DATE']) <=> strtotime($b['LAST_ORDER_DATE']);
		} else {
			return -(strtotime($a['LAST_ORDER_DATE']) <=> strtotime($b['LAST_ORDER_DATE']));
		}
	} else {
		if($order == "asc") {
			return $a[$by] <=> $b[$by];
		} else {
			return -($a[$by] <=> $b[$by]);
		}
	}

	
});

$arResult['ITEMS'] = $arUsers;


$lAdmin->AddHeaders(array(
	array("id"=>"USER_ID", "content"=>"ID", "sort"=>"USER_ID", "default"=>true),
	array("id"=>"NAME", "content"=>"Имя",  "sort"=>"NAME", "default"=>true, "align" => "left"),
	array("id"=>"PHONE", "content"=>"Телефон",  "sort"=>"PHONE", "default"=>true, "align" => "left"),
	array("id"=>"DISCOUNT", "content"=>"Скидка",  "sort"=>"DISCOUNT", "default"=>true, "align" => "left"),
	array("id"=>"LAST_ORDER_DATE", "content"=>"Последний заказ",  "sort"=>"LAST_ORDER_DATE", "default"=>true, "align" => "left"),
));
$arVisibleColumns = $lAdmin->GetVisibleHeaderColumns();

$count = count($arResult['ITEMS']);
$dbResult = new CDBResult;
$dbResult->InitFromArray($arResult['ITEMS']);

$dbResult = new CAdminUiResult($dbResult, $sTableID);

$dbResult->NavStart();
$lAdmin->NavText($dbResult->GetNavPrint(""));

while ($arResult = $dbResult->GetNext())
{
	$row =& $lAdmin->AddRow($arResult["USER_ID"], $arResult);
	if(!empty($dbResult->arResult))
	{
		$row->AddViewField("USER_ID", $arResult['USER_ID']);
		$row->AddViewField("NAME", $arResult['NAME']);
		$row->AddViewField("PHONE", $arResult['PHONE']);
		$row->AddViewField("DISCOUNT", $arResult['DISCOUNT'] ? $arResult['DISCOUNT'] . "%" : "—");
		$row->AddViewField("LAST_ORDER_DATE", $arResult['LAST_ORDER_DATE']);
	}
}

$lAdmin->AddFooter(
	array(
		array(
			"title" => GetMessage("MAIN_ADMIN_LIST_SELECTED"),
			"value" => $dbResult->SelectedRowsCount()
		),
	)
);

$lAdmin->CheckListMode();


/****************************************************************************/
/***********  MAIN PAGE  ****************************************************/
/****************************************************************************/
$APPLICATION->SetTitle("Накопительные скидки покупателей");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");
?>
<?
$lAdmin->DisplayList();
?>
<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php"); ?>