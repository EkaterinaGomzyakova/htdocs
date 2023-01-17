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
$oSort = new CAdminSorting($sTableID, "ID", "DESC");
$lAdmin = new CAdminList($sTableID, $oSort);

global $sort_order;
$sort_order = $_REQUEST['order'];

$arFilterFields = array(
	"filter_insert_date_from",
	"filter_insert_date_to",
	"filter_id_from",
	"filter_id_to",
);

if($lAdmin->IsDefaultFilter())
{
	$filter_insert_date_from_DAYS_TO_BACK = COption::GetOptionString("sale", "order_list_date", 2);
	$filter_insert_date_from = GetTime(time()-86400*COption::GetOptionString("sale", "order_list_date", 2));
	
	$filter_id_from = 0;
	$filter_id_to = 0;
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

if (strlen($filter_id_from)>0)
{
	$arFilter[">=ID"] = Trim($filter_id_from);
}

if (strlen($filter_id_to)>0)
{
	$arFilter["<=ID"] = Trim($filter_id_to);
}

if (strlen($filter_id_from)>0)
	$filter_id_from = Trim($filter_id_from);
else
	$filter_id_from = 0;

if (strlen($filter_id_to)>0)
	$filter_id_to = Trim($filter_id_to);
else
	$filter_id_to = 0;


$arResult = Array();

$arFilter['CANCELED'] = "N";
$arFilter['PAYED'] = "Y";

$arSelectedFields = Array("ID");
$dbOrder = CSaleOrder::GetList(Array("ID" => "DESC"), $arFilter, false, false, $arSelectedFields);

while($arOrder = $dbOrder->Fetch())
{
	$basket = Bitrix\Sale\Order::load($arOrder['ID'])->getBasket();
	foreach ($basket as $basketItem) {
		$productId = $basketItem->getProductId();
		$arElement = CIBlockElement::GetByID($productId)->fetch();
		$imagePath = CFile::GetPath($arElement['PREVIEW_PICTURE']);

		$arResult['ITEMS'][] = [
			'ORDER_ID' => $arOrder['ID'],
			'PICTURE' => $imagePath,
			'NAME' => $basketItem->getField('NAME'),
			'URL' => CIBlock::GetAdminElementEditLink(GOODS_IBLOCK_ID, $productId),
			'QUANTITY' => $basketItem->getQuantity(),
			'PRICE' => $basketItem->getPrice(),
			'PRICE_FORMATED' => CurrencyFormat($basketItem->getPrice(), 'RUB'),
			'FINAL_PRICE' => $basketItem->getFinalPrice(),
			'FINAL_PRICE_FORMATED' => CurrencyFormat($basketItem->getFinalPrice(), 'RUB'),
		];
	}
}

if(isset($_REQUEST['by'])) {
	usort($arResult['ITEMS'], function($a, $b) {
		if($_REQUEST['order'] == 'asc') {
			return $a[$_REQUEST['by']] <=> $b[$_REQUEST['by']];
		} else {
			return -($a[$_REQUEST['by']] <=> $b[$_REQUEST['by']]);
		}
	});
}

$arHeaders = array(
	array("id"=>"ORDER_ID", "content"=>"Номер заказа", "sort"=>"ORDER_ID", "default"=>true),
	array("id"=>"PICTURE", "content"=>"Картинка",  "sort"=>"PICTURE", "default"=>true, "align" => "left"),
	array("id"=>"NAME", "content"=>"Наименование",  "sort"=>"NAME", "default"=>true, "align" => "left"),
	array("id"=>"PRICE", "content"=>"Цена за шт.",  "sort"=>"PRICE", "default"=>true, "align" => "left"),
	array("id"=>"QUANTITY", "content"=>"Кол-во",  "sort"=>"QUANTITY", "default"=>true, "align" => "left"),
	array("id"=>"FINAL_PRICE", "content"=>"Сумма",  "sort"=>"FINAL_PRICE", "default"=>true, "align" => "left"),
);

$lAdmin->AddHeaders($arHeaders);
$arVisibleColumns = $lAdmin->GetVisibleHeaderColumns();

$count = count($arResult['ITEMS']);
$dbResult = new CDBResult;
$dbResult->InitFromArray($arResult['ITEMS']);

$dbResult = new CAdminResult($dbResult, $sTableID);

$dbResult->NavStart(200);
$lAdmin->NavText($dbResult->GetNavPrint(""));

$priceOnPage = 0.0;

while ($arResult = $dbResult->GetNext())
{
	$row =& $lAdmin->AddRow($arResult["DATE"], $arResult);
	if(!empty($dbResult->arResult))
	{
		$row->AddViewField("ORDER_ID", $arResult['ORDER_ID']);
		$row->AddViewField("PICTURE", '<img loading="lazy" style="max-width: 100px; max-height: 100px" src="' . $arResult['PICTURE'] . '"/>');
		$row->AddViewField("NAME", '<a href="' . $arResult['URL'] . '">' . $arResult['NAME'] . '</a>');
		$row->AddViewField("PRICE", $arResult['PRICE_FORMATED']);
		$row->AddViewField("QUANTITY", $arResult['QUANTITY']);
		$row->AddViewField("FINAL_PRICE", $arResult['FINAL_PRICE_FORMATED']);
		$priceOnPage += $arResult["FINAL_PRICE"];
	}
	$key++;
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
$APPLICATION->SetTitle("Продажи за период");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");
?>

<form name="find_form" method="GET" action="<?echo $APPLICATION->GetCurPage()?>?">
	<?
$oFilter = new CAdminFilter(
	$sTableID."_filter",
	array(
	"Дата создания заказа",
	"Дата присвоения статуса Выполнен",
	"ID"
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
		<td>ID заказа:</td>
		<td>
			<script language="JavaScript">
				function filter_id_from_Change() {
					if (document.find_form.filter_id_to.value.length <= 0) {
						document.find_form.filter_id_to.value = document.find_form.filter_id_from.value;
					}
				}
			</script>
			с
			<input type="text" name="filter_id_from" OnChange="filter_id_from_Change()" value="<?echo (IntVal($filter_id_from)>0)?IntVal($filter_id_from):""?>" size="10">
			по
			<input type="text" name="filter_id_to" value="<?echo (IntVal($filter_id_to)>0)?IntVal($filter_id_to):""?>" size="10">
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
CAdminMessage::ShowNote("Сумма товаров в выборке: " . CurrencyFormat($priceOnPage, "RUB"));
?>
<script>
	document.body.addEventListener('DOMSubtreeModified', function(e) {

		if (e.target.id == "tbl_coupons_orders_result_div") {
			var element = document.getElementsByClassName('adm-info-message-title');
			var items = document.querySelectorAll('.adm-list-table-row > td:nth-child(4)');
			var sum = 0.0;
			for (var i = 0; i < items.length; i++) {
				sum += parseFloat(items[i].innerHTML.replace(" руб.", "").replace(" ", ""));
				console.log(sum);
			}
			element[0].innerHTML = "Сумма товаров на странице: " + sum.toLocaleString('ru-RU', {
				style: 'currency',
				currency: 'RUB'
			});
		}
	});
</script>
<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");
?>