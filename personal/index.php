<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Личный кабинет");
?>
<?
global $USER;
if(!$USER->isAuthorized() && empty($_REQUEST['access'])){
	LocalRedirect(SITE_DIR.'auth/?backurl='.SITE_DIR.'personal/');
}
else{
	if($USER->isAuthorized()){
		$arUserDiscount = CCatalogDiscountSave::GetDiscount(["USER_ID" => $USER->GetId(), "USER_GROUPS" => [8], "SITE_ID" => "s1"])[0];
		if($arUserDiscount['ID'] > 0) {
			$dbSaveDiscountRanges = CCatalogDiscountSave::GetRangeByDiscount($arUserDiscount['ID']);
			$arRanges = [];
			$sumToNextLevel = 0;

			while($arRange = $dbSaveDiscountRanges->Fetch()) {
				$arRanges[] = $arRange;
				if($arUserDiscount['SUMM'] < $arRange['RANGE_FROM'] && $sumToNextLevel == 0) {
					$sumToNextLevel = $arRange['RANGE_FROM'] - $arUserDiscount['SUMM'];
				}
			}
		}
		if(!empty($arRanges) && !empty($arUserDiscount)) { ?>
			<h3>Скидка по накопительной программе</h3>
			<p>Накапливайте скидку за каждый выполненный заказ.</p>
			<table style="width: auto;" class="table table-striped">
				<?foreach($arRanges as $arRange) {?>
					<tr><td>От <strong><?= CurrencyFormat($arRange['RANGE_FROM'], "RUB")?></strong> — скидка <strong><?=$arRange['VALUE']?>%</strong>.</td></tr>
				<? } ?>
			</table>

			<p>Сумма выполненных заказов: <strong><?= CurrencyFormat($arUserDiscount['SUMM'], "RUB")?></strong> До следующего уровня скидки нужно заказов на сумму <strong><?=CurrencyFormat($sumToNextLevel, "RUB")?></strong></p>
			<p>Ваша персональная скидка: <strong class="discount-highlight"><?= $arUserDiscount['VALUE']?>%</strong></p>
		<? } ?>
		<?$APPLICATION->IncludeComponent("bitrix:sale.personal.account", "personal", array(), false);?>
	<?} ?>

	<?$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.section", 
	"main", 
	array(
		"ACCOUNT_PAYMENT_ELIMINATED_PAY_SYSTEMS" => array(
			0 => "0",
		),
		"ACCOUNT_PAYMENT_PERSON_TYPE" => "1",
		"ACCOUNT_PAYMENT_SELL_SHOW_FIXED_VALUES" => "Y",
		"ACCOUNT_PAYMENT_SELL_TOTAL" => array(
			0 => "100",
			1 => "200",
			2 => "500",
			3 => "1000",
			4 => "5000",
			5 => "",
		),
		"ACCOUNT_PAYMENT_SELL_USER_INPUT" => "N",
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"CHECK_RIGHTS_PRIVATE" => "N",
		"COMPATIBLE_LOCATION_MODE_PROFILE" => "N",
		"CUSTOM_PAGES" => "",
		"CUSTOM_SELECT_PROPS" => array(
		),
		"NAV_TEMPLATE" => "",
		"ORDER_HISTORIC_STATUSES" => array(
			0 => "CA",
			1 => "CE",
			2 => "F",
		),
		"PATH_TO_BASKET" => "/basket/",
		"PATH_TO_CATALOG" => "/catalog/",
		"PATH_TO_CONTACT" => "/contacts",
		"PATH_TO_PAYMENT" => "/order/payment/",
		"PER_PAGE" => "20",
		"PROP_1" => array(
			0 => "8",
			1 => "9",
			2 => "10",
			3 => "11",
		),
		"PROP_2" => "",
		"SAVE_IN_SESSION" => "N",
		"SEF_FOLDER" => "/personal/",
		"SEF_MODE" => "Y",
		"SEND_INFO_PRIVATE" => "N",
		"SET_TITLE" => "Y",
		"SHOW_ACCOUNT_COMPONENT" => "Y",
		"SHOW_ACCOUNT_PAGE" => "N",
		"SHOW_ACCOUNT_PAY_COMPONENT" => "N",
		"SHOW_BASKET_PAGE" => "N",
		"SHOW_CONTACT_PAGE" => "N",
		"SHOW_ORDER_PAGE" => "Y",
		"SHOW_PRIVATE_PAGE" => "Y",
		"SHOW_PROFILE_PAGE" => "N",
		"SHOW_SUBSCRIBE_PAGE" => "N",
		"USER_PROPERTY_PRIVATE" => "",
		"USE_AJAX_LOCATIONS_PROFILE" => "N",
		"COMPONENT_TEMPLATE" => "main",
		"ACCOUNT_PAYMENT_SELL_CURRENCY" => "RUB",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"ORDER_HIDE_USER_INFO" => array(
			0 => "0",
		),
		"ORDER_RESTRICT_CHANGE_PAYSYSTEM" => array(
			0 => "CA",
			1 => "CE",
			2 => "P",
			3 => "F",
		),
		"ORDER_DEFAULT_SORT" => "STATUS",
		"ALLOW_INNER" => "N",
		"ONLY_INNER_FULL" => "N",
		"ORDERS_PER_PAGE" => "20",
		"PROFILES_PER_PAGE" => "20",
		"MAIN_CHAIN_NAME" => "Мой кабинет",
		"ORDER_REFRESH_PRICES" => "N",
		"ORDER_DISALLOW_CANCEL" => "N",
		"SEF_URL_TEMPLATES" => array(
			"index" => "index.php",
			"orders" => "orders/",
			"account" => "account/",
			"subscribe" => "subscribe/",
			"profile" => "profiles/",
			"profile_detail" => "profiles/#ID#/",
			"private" => "private/",
			"order_detail" => "orders/#ID#/",
			"order_cancel" => "cancel/#ID#/",
		)
	),
	false
);?>
<?}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>