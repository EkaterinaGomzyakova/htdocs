<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Доставка и оплата");?>

<h1><?=$APPLICATION->ShowTitle();?></h1>
<strong>Доставка</strong>
<p>Адрес нашего магазина: <?require($_SERVER['DOCUMENT_ROOT'] . '/include/contacts-site-address.php')?></p>
<p>Вы можете воспользоваться следующими способами доставки при оформлении заказа:</p>
<ul>
    <li>Самвывоз в г. Липецк</li>
    <li>Курьерская доставка в г. Липецк</li>
    <li>Доставка по России Почтой РФ, BoxBerry, CDEK</li>
</ul>

<strong>Оплата</strong>
<p>В зависимости от выбранного способа доставки вам будут доступны варианты оплаты заказа:</p>
<ul>
    <li>Наличными</li>
    <li>Переводом на Сбербанк.Онлайн</li>
    <li>Банковской картой</li>
</ul>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>