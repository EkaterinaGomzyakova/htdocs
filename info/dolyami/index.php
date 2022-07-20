<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оплата Долями");
?>
<div class="dolyami-info">
	<img src="logo.svg" class="logo">
	<h2>Оплатите с Долями только 25% стоимости покупки</h2>
	<p>Оставшиеся три платежа спишутся автоматически с шагом в две недели</p>
	<div class="dolyami-info-wrapper">
		<img src="steps.svg" class="img-responsive" style="margin: 0 auto;" />
		<div class="features">
			<p>Оплачивайте покупки частями — по 25% каждые две недели</p>
			<br>
			<p>Никаких дополнительных платежей — как обычная оплата картой</p>
		</div>
	</div>
	<p style="margin-top: 10px;">Подробную информацию о работе сервиса можно посмотреть на сайте <a href="https://dolyame.ru" target="_blank">dolyame.ru</a></p>
</div>
<br>
<p>Почему выгодно оплачивать покупку «Долями»:</p>
<ul>
	<li><strong>Покупайте сразу</strong>. Можно не откладывать деньги на то, что давно хотели: получите покупку сразу, а оплачивайте потом и частями.</li>
	<li><strong>Не в кредит и не в рассрочку</strong>. Оплата «Долями» — как обычная оплата картой: нет процентной ставки, кредитного договора и комиссий. Можно позволить себе больше и при этом не переплачивать.</li>
	<li><strong>Возврат и отмена покупки</strong>. Можно вернуть всю покупку или один товар из корзины — пересчитаем платежи и вернем на карту первые 25% от стоимости возвращенной покупки.</li>
	<li><strong>Выбираете, как платить</strong>. Оплачивайте покупки, как удобно: частями — по 25% каждые две недели с зарплаты или внесите всю сумму без комиссий.</li>
	<li><strong>Экономите ваши деньги</strong>. В период оплаты «Долями» вы пользуетесь деньгами. Или храните их на карте или вкладе и получаете проценты.</li>
</ul>
<style>
	.dolyami-info {
		margin: 0 auto;
		text-align: center;
	}
	.dolyami-info h2 {
		text-align: center;
	}
	.features {
		margin-top: 20px;
    	text-align: center;
	}
	.dolyami-info {
		margin-top: 20px;
		padding: 20px 0px;
	}
	.dolyami-info-wrapper {
		background: #F6F7F8;
		padding: 20px;
	}
	.features p {
		position: relative;
    	padding-left: 20px;
		display: inline-block;
	}

	.features p::before {
		content: '';
		display: block;
		width: 16px;
		height: 16px;
		background-image: url(check.svg);
		background-repeat: no-repeat;
		background-position: center;
		background-size: 16px;
		position: absolute;
		left: 0px;
		top: 4px;
	}
</style>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>