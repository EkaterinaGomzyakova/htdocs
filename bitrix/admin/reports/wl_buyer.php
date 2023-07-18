<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
CModule::IncludeModule('iblock');
CModule::IncludeModule('sale');

$d7order = \Bitrix\Sale\Order::load($ORDER_ID);

$shipmentCollection = $d7order->getShipmentCollection();
$paymentCollection = $d7order->getPaymentCollection();
$objBasket = \Bitrix\Sale\Basket::loadItemsForOrder($d7order);
$basketItems = $objBasket->getBasketItems();


$objShipment = false;
foreach ($shipmentCollection as $shipment) {
	$objShipment = $shipment;
	break;
}

$primaryPaysystem = false;
$sumLeftToPayMoney = 0.0;
$sumLeftToPayBonuses = 0.0;
foreach ($paymentCollection as $payment) {
	$primaryPaysystem = $payment;
	if (!$payment->isPaid() && !$payment->isInner()) {
		$sumLeftToPayMoney += $payment->getSum();
	} else if (!$payment->isPaid() && $payment->isInner()) {
		$sumLeftToPayBonuses += $payment->getSum();
	}
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">

<head>
	<meta http-equiv=Content-Type content="text/html; charset=<?= LANG_CHARSET ?>">
	<title langs="ru">Покупателю</title>
	<style>
		body {
			margin: 0 auto;
			font-size: 11px;
			font-family: Arial, sans-serif;
			page-break-inside: avoid;
		}

		h1 {
			margin-top: 20px;
			font-size: 1.5em;
		}

		p {
			margin-bottom: 0px;
			margin-top: 0px;
		}

		table {
			font-size: 1em;
		}

		.heading-table {
			border-collapse: collapse;
			margin-bottom: 10px;
			margin-top: 10px;
		}

		.heading-table td:nth-child(2) {
			padding-bottom: 7px;
			font-weight: 600;
		}

		.heading-table td {
			padding-bottom: 7px;
			min-width: 140px;

		}

		.goods-table {
			border-collapse: collapse;
			width: 100%;
			border: 2px solid black;
		}

		.goods-table td,
		.goods-table th {
			border: 1px solid black;
			padding: 5px;
		}

		.goods-table th {
			padding: 10px 5px;
			font-size: 0.8em;
		}

		.goods-table-bottom {
			margin-top: 10px;
			margin-bottom: 10px;
			width: 100%;
			text-align: right;
		}

		.table-footer {
			margin: 0 auto;
			text-align: center;
		}

		.sign-table {
			margin: 20px auto 100px auto;
			width: 100%;
		}

		.header-block:after {
			content: '';
			display: table;
			clear: both;
		}

		.header-block .left-block {
			float: left;
			margin-top: 13px;
		}

		.header-block .right-block {
			float: right;
			text-align: right;
		}

		.header-contacts {
			list-style-type: none;
			margin: 0;
			padding: 0;
			text-align: left;
		}

		.left-block img {
			width: 100px;
		}

		.header-contacts li {
			font-size: 1.1em;
			line-height: 1.5em;
		}

		.info-table {
			line-height: 1.6;
		}

		table {
			page-break-inside: auto
		}

		tr {
			page-break-inside: avoid;
			page-break-after: auto
		}

		td {
			page-break-inside: avoid;
			page-break-after: auto
		}

		thead {
			display: table-header-group
		}

		tfoot {
			display: table-footer-group
		}
		img {
			max-width: 100%;
		}

	</style>
</head>

<body>
	<div class="header-block">
		<div class="left-block">
			<img src="/upload/square-light-logo.svg">
		</div>
		<div class="right-block">
			<h1>Заказ №<?= $_GET['ORDER_ID'] ?> от <?= explode(' ', $arOrder['DATE_INSERT'])[0] ?></h1>
			<ul class="header-contacts">
				<li>Instagram: @<?= \COption::GetOptionString("askaron.settings", "UF_INSTAGRAM_NAME"); ?></li>
				<li>г. Липецк, пр. Победы, 61Б</li>
				<li><?= $_SERVER['HTTP_HOST'] ?></li>
			</ul>
		</div>
	</div>
	<hr class="bold">
	<table class="heading-table">
		<tr>
			<td>Покупатель:</td>
			<?
			$parsedPhoneObject = Bitrix\Main\PhoneNumber\Parser::getInstance()->parse($arOrderProps['PHONE']);
			$parsedPhone = $parsedPhoneObject->format(Bitrix\Main\PhoneNumber\Format::INTERNATIONAL);
			?>
			<td><?= $arOrderProps['FIO'] ?> (<?= $parsedPhone ?>)</td>
		</tr>

		<? if (!in_array($arOrder['DELIVERY_ID'], [false, DELIVERY_PICKUP_ID])) { ?>
			<tr>
				<td>Адрес доставки:</td>
				<?
				$address = "";
				if(!empty($arOrderProps['WL_DELIVERY_ADDRESS'])) {
					$address = $arOrderProps['WL_DELIVERY_ADDRESS'];
				} else if (!empty($arOrderProps['LOCATION_CITY'])) {
					$address = $arOrderProps['LOCATION_COUNTRY'] . ', ' . $arOrderProps['LOCATION_REGION'] . ', ' . $arOrderProps['LOCATION_CITY'];
				}

				if(!empty($arOrderProps['ADDRESS'])) {
					$address .=  ', ' . $arOrderProps['ADDRESS'];
				}
				?>
				<td><?= $address?></td>
			</tr>
		<? } ?>
		<? if (!empty($arOrderProps['DATE_DELIVERY'])) { ?>
			<tr>
				<td>Планируемая дата доставки:</td>
				<td><?= $arOrderProps['DATE_DELIVERY'] ?></td>
			</tr>
		<? } ?>
		<tr>
			<td>Способ доставки:</td>
			<td><?= $objShipment->getDeliveryName() ?></td>
		</tr>
		<? if ($objShipment->getPrice() > 0) { ?>
			<tr>
				<td>Стоимость доставки:</td>
				<td><?= CurrencyFormat($objShipment->getPrice(), "RUB") ?></td>
			</tr>
		<? } ?>
		<tr>
			<td>Статус оплаты:</td>
			<td><?= $d7order->isPaid() ? "Оплачено" : "Не оплачено" ?></td>
		</tr>
		<? if (!$d7order->isPaid()) { ?>
			<tr>
				<td>К оплате:</td>
				<td><?= CurrencyFormat($sumLeftToPayMoney, "RUB"); ?></td>
			</tr>
		<? } ?>
		<? if ($sumLeftToPayBonuses > 0) { ?>
			<tr>
				<td>Спишется в счет заказа:</td>
				<td><?= number_format($sumLeftToPayBonuses); ?> бьюти-балла (-ов)</td>
			</tr>
		<? } ?>
	</table>
	<table class="goods-table">
		<tr>
			<th>№</th>
			<th>Картинка</th>
			<th style="width: 600px">Товар</th>
			<th style="width: 60px">Кол-во</th>
			<th>Цена</th>
			<th>Скидка</th>
			<th>Сумма</th>
		</tr>
		<?
		$index = 0;
		$sumDiscount = 0;
		$sumWithoutDiscount = 0;
		?>
		<? foreach ($objBasket as $basketItem) { ?>
			<tr>
				<td><?= ++$index ?></td>
				<?
					$arElement = CIBlockElement::GetByID($basketItem->getField('PRODUCT_ID'))->fetch();
					$image = CFile::GetPath($arElement['PREVIEW_PICTURE']);
				?>
				<td style="width: 100px"><img src="<?= $image ?>"></td>
				<td><?= $basketItem->getField('NAME') ?></td>
				<td style="text-align: center;"><?= $basketItem->getQuantity() ?></td>
				<td style="text-align: right;">
					<nobr><?= CurrencyFormat($basketItem->getPrice() + $basketItem->getDiscountPrice(), "RUB"); ?></nobr>
				</td>
				<td style="text-align: right;">
					<? if ($basketItem->getDiscountPrice() != $basketItem->getPrice()) { ?>
						<nobr><?= ceil(($basketItem->getDiscountPrice() / ($basketItem->getPrice() + $basketItem->getDiscountPrice())) * 100) ?>%</nobr>
					<? } ?>
				</td>
				<td style="text-align: right;">
					<nobr><?= CurrencyFormat($basketItem->getFinalPrice(), "RUB"); ?></nobr>
				</td>
			</tr>
		<?
			$sumDiscount += $basketItem->getDiscountPrice() * $basketItem->getQuantity();
			$sumWithoutDiscount += $basketItem->getPrice() * $basketItem->getQuantity();
		} ?>
	</table>
	<table class="goods-table-bottom">
		<tr>
			<td colspan="6"><strong>Стоимость товаров: <?= CurrencyFormat($objBasket->getPrice(), "RUB"); ?></strong></td>
		</tr>
		<? if ($objShipment->getPrice() > 0) { ?>
			<tr>
				<td colspan="6"><strong>Итого с доставкой: <?= CurrencyFormat($objBasket->getPrice() + $objShipment->getPrice(), "RUB"); ?></strong></td>
			</tr>
		<? } ?>
	</table>
	<table class="info-table">
		<tr>
			<td><strong>Благодарим за заказ!</strong> С уважением, коллектив магазина <strong><?= $_SERVER['HTTP_HOST'] ?></strong>.</td>
		</tr>
	</table>
	<script>
		window.print();
	</script>
</body>

</html>