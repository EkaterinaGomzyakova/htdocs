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

$sTableID = "tbl_sales_for_the_period";
$lAdmin = new CAdminList($sTableID);

global $sort_order;
$sort_order = $_REQUEST['order'];

$arFilterFields = array(
	"filter_insert_date_from",
	"filter_insert_date_to",
	"filter_responsible_id"
);

if($lAdmin->IsDefaultFilter())
{
	$filter_insert_date_from_DAYS_TO_BACK = COption::GetOptionString("sale", "order_list_date", 2);
	$filter_insert_date_from = GetTime(time()-86400*COption::GetOptionString("sale", "order_list_date", 2));
	
	$set_filter = "Y";
}


$lAdmin->InitFilter($arFilterFields);

$arFilter = array();

if (strlen($filter_insert_date_from)>0)
{
	$arFilter["DATE_INSERT_FROM"] = Trim($filter_insert_date_from) . ' 00:00:00';
} else {
	$filter_insert_date_from_DAYS_TO_BACK = 1;
	$filter_insert_date_from = GetTime(time() - 86400);
	$arFilter["DATE_INSERT_FROM"] = Trim($filter_insert_date_from) . ' 00:00:00';
}

if (strlen($filter_insert_date_to)>0)
{
	$arFilter["DATE_INSERT_TO"] = Trim($filter_insert_date_to) . ' 23:59:59';
} else {
	$filter_insert_date_to_DAYS_TO_BACK = 1;
	$filter_insert_date_to = GetTime(time() - 86400) . ' 23:59:59';
	$arFilter["DATE_INSERT_TO"] = Trim($filter_insert_date_to) . ' 23:59:59';
}

if(strlen($filter_responsible_id) > 0) {
	$arFilter['RESPONSIBLE_ID'] = $filter_responsible_id;
}


$arResult = Array();

$arFilter['CANCELED'] = "N";
$arFilter['PAYED'] = "Y";


$arResponsible = [];
$rsUsers = CUser::GetList(($by = "personal_country"), ($order = "desc"), ["ACTIVE"  => "Y", "GROUPS_ID" => [1, 9, 10, 14]]);
while($arUser = $rsUsers->fetch()){
	$arResponsible[$arUser['ID']] = $arUser;
}


$arResult['ORDERS'] = [];
$dbOrder = CSaleOrder::GetList(Array("ID" => "DESC"), $arFilter,false, false, ["ID"]);
$totalSum = 0.0;
$totalProductCount = 0;
$totalOrdersCount = 0;
while($arOrder = $dbOrder->Fetch())
{
	$order = Bitrix\Sale\Order::load($arOrder['ID']);
	$basket = $order->getBasket();

	foreach ($basket as $basketItem) {
		$totalProductCount += $basketItem->getQuantity();
	}

	$totalSum += $order->getSumPaid();
	$totalOrdersCount++;
}

$arResult['ITEMS'][] = [
	'MEDIAN_CHECK_SUM' => CurrencyFormat(round($totalSum / $totalOrdersCount, 2), "RUB"),
	'MEDIAN_PRODUCT_COUNT' => round($totalProductCount / $totalOrdersCount, 2) . " шт"
];


$arHeaders = array(
	array("id"=>"MEDIAN_CHECK_SUM", "content"=>"Средний чек", "sort"=>"MEDIAN_CHECK_SUM", "default"=>true),
	array("id"=>"MEDIAN_PRODUCT_COUNT", "content"=>"Среднее кол-во товаров в чеке",  "sort"=>"MEDIAN_PRODUCT_COUNT", "default"=>true, "align" => "left"),
);

$lAdmin->AddHeaders($arHeaders);
$arVisibleColumns = $lAdmin->GetVisibleHeaderColumns();

$count = count($arResult['ITEMS']);
$dbResult = new CDBResult;
$dbResult->InitFromArray($arResult['ITEMS']);

$dbResult = new CAdminResult($dbResult, $sTableID);

while ($arResult = $dbResult->GetNext())
{
	$row =& $lAdmin->AddRow('', $arResult);
	$key++;
}

$lAdmin->CheckListMode();


/****************************************************************************/
/***********  MAIN PAGE  ****************************************************/
/****************************************************************************/
$APPLICATION->SetTitle("Средний чек и кол-во товаров за период");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");
?>

<form name="find_form" method="GET" action="<?echo $APPLICATION->GetCurPage()?>?">
	<?
$oFilter = new CAdminFilter(
	$sTableID."_filter",
	array(
	"Дата создания заказа",
	"Наименование товара",
	"Ответственный",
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
	<tr>
		<td>Ответственный</td>
		<td><?echo FindUserID("filter_responsible_id", $filter_responsible_id, "", "find_form");?></td>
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
<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");
?>