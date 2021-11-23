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

$oSort = new CAdminSorting($sTableID, "USER_ID", "DESC");
$lAdmin = new CAdminList($sTableID, $oSort);

global $sort_order;
$sort_order = $_REQUEST['order'];

$arFilterFields = array(
	"filter_insert_date_from",
	"filter_insert_date_to",
);

if($lAdmin->IsDefaultFilter())
{
	$filter_insert_date_from_DAYS_TO_BACK = COption::GetOptionString("sale", "order_list_date", 30);
	$filter_insert_date_from = GetTime(time()-86400*COption::GetOptionString("sale", "order_list_date", 30));
	
	$set_filter = "Y";
}

$lAdmin->InitFilter($arFilterFields);

$arFilter = array();

if (strlen($filter_insert_date_from)>0)
{
	$arFilter["DATE_INSERT_FROM"] = Trim($filter_insert_date_from);
}

if (strlen($filter_insert_date_to)>0)
{
	$arFilter["DATE_INSERT_TO"] = Trim($filter_insert_date_to);
}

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

	$tmpDiscount = end(CCatalogDiscountSave::GetDiscount(["USER_ID" => $arUser['ID'], "USER_GROUPS" => CUser::GetUserGroup($arUser['ID']), "SITE_ID" => "s1"]));
	if(isset($tmpDiscount['VALUE'])) {
		$arUsers[$arUser['ID']]['DISCOUNT'] = $tmpDiscount['VALUE'];
	} else {
		$arUsers[$arUser['ID']]['DISCOUNT'] = false;
	}

	$dbUserOrders = CSaleOrder::GetList([], ["STATUS_ID" => "F", "PAYED" => "Y", "USER_ID" => $arUser['ID']], ['SUM' => "SUM_PAID"], false, ['ID', 'SUM_PAID', 'USER_ID']);
	if($arUserOrder = $dbUserOrders->Fetch()) {
		$arUsers[$arUser['ID']]['TOTAL_SUM'] = $arUserOrder['SUM_PAID'];
	}

	$dbLastOrder = CSaleOrder::GetList(['DATE_INSERT' => "DESC"], ["STATUS_ID" => "F", "PAYED" => "Y", "USER_ID" => $arUser['ID']], false, ["nPageSize" => 1], ["DATE_INSERT", "SUM_PAID"]);
	if($arLastOrder = $dbLastOrder->Fetch()) {
		if($_REQUEST['set_filter'] == "Y" && isset($_REQUEST["filter_insert_date_from"]) && isset($_REQUEST["filter_insert_date_to"])) {
			if(strtotime($arLastOrder['DATE_INSERT']) > strtotime($_REQUEST['filter_insert_date_from'] . " 00:00:00") && strtotime($arLastOrder['DATE_INSERT']) < strtotime($_REQUEST['filter_insert_date_to'] . " 23:59:59")) {
				$arUsers[$arUser['ID']]['LAST_ORDER_DATE'] = $arLastOrder['DATE_INSERT'];
			} else {
				unset($arUsers[$arUser['ID']]);
			}
		} else {
			$arUsers[$arUser['ID']]['LAST_ORDER_DATE'] = $arLastOrder['DATE_INSERT'];
		}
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
	array("id"=>"TOTAL_SUM", "content"=>"Сумма покупок",  "sort"=>"TOTAL_SUM", "default"=>true, "align" => "left"),
));
$arVisibleColumns = $lAdmin->GetVisibleHeaderColumns();

$count = count($arResult['ITEMS']);
$dbResult = new CDBResult;
$dbResult->InitFromArray($arResult['ITEMS']);

$dbResult = new CAdminResult($dbResult, $sTableID);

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
		$row->AddViewField("TOTAL_SUM", $arResult['TOTAL_SUM']);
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

$lAdmin->AddAdminContextMenu();

$lAdmin->CheckListMode();


/****************************************************************************/
/***********  MAIN PAGE  ****************************************************/
/****************************************************************************/
$APPLICATION->SetTitle("Накопительные скидки покупателей");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");
?>
<form name="find_form" method="GET" action="<?echo $APPLICATION->GetCurPage()?>?">
	<?
		$oFilter = new CAdminFilter(
			$sTableID."_filter",
			array(
			"Дата создания",
			)
		);

		$oFilter->Begin();
	?>
	<tr>
		<td>Дата создания заказа:</td>
		<td>
			<?echo CalendarPeriod("filter_insert_date_from", $filter_insert_date_from, "filter_insert_date_to", $filter_insert_date_to, "find_form", "Y")?>
		</td>
	</tr>
	<?
	$oFilter->Buttons(
		array(
			"table_id" => $sTableID,
			"url" => $APPLICATION->GetCurPage(),
			"form" => "find_form"
		)
	);
	$oFilter->End();
	?>
</form>
<?
$lAdmin->DisplayList();
?>
<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php"); ?>