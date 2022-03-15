<?
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
    $APPLICATION->SetPageProperty("viewed_show", "Y");
    $APPLICATION->SetTitle("ClanBeauty: Êîðåéñêàÿ êîñìåòèêà");
?>
<?php
    use Bitrix\Sale\Order;
    use Bitrix\Sale\Basket;
    global $USER;

    if (!$USER->IsAuthorized()) {
        ShowError('Äëÿ äîñòóïà ê ñïèñêó ïîêóïîê òðåáóåòñÿ àâòîðèçàöèÿ');
    }
    $orders = Order::getList([
        'filter' => ['USER_ID' => 516, 'STATUS_ID' => 'F'],
        'select' => ['ID', 'DATE_INSERT'],
        'order' => ['ID' => 'DESC']
    ])->fetchAll();

    $ordersID = array_column($orders, 'ID');

    $basketItems = Basket::getList([
        'select' => ['PRODUCT_ID', 'ORDER_ID'],
        'filter' => ['ORDER_ID' => $ordersID],
        'order' => ['ID' => 'DESC']
    ])->fetchAll();


    $uniqueUserProducts = array_unique(array_column($basketItems, 'PRODUCT_ID'));
    dump($uniqueUserProducts);

    $arSelect = array(
        "ID",
        "IBLOCK_ID",
        "NAME",
        "DATE_ACTIVE_FROM",
        "PROPERTY_*");
    $arFilter = array("IBLOCK_ID" => 32, "PROPERTY_USER" => 516);
    $res = CIBlockElement::GetList(array(), $arFilter, false, array("nPageSize" => 50), $arSelect);
    while ($ob = $res->GetNextElement()) {
        $arFields = $ob->GetFields();
        $arProps = $ob->GetProperties();
        $arProductWithÑomment[] = $arProps["OBJECT"]["VALUE"];
    }

    $arProductWithoutÑomment = array_diff($uniqueUserProducts, $arProductWithÑomment);

    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>