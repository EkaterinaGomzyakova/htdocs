<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Sale;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
?>

<?
global $USER;
global $DB;

$arUserGroups = CUser::GetUserGroup($USER->GetID());

$resultGroups = CGroup::GetList($by = "id", $order = "asc", []);
$arFullUserGroups = [];
while ($bdGroups = $resultGroups->Fetch()) {
    foreach ($arUserGroups as $key => $group) {
        if ($group == $bdGroups["ID"]) {
            $arFullUserGroups[$key]["ID"] = $bdGroups["ID"];
            $arFullUserGroups[$key]["STRING_ID"] = $bdGroups["STRING_ID"];
        }
    }
}

$showGadgetInfo = false;

foreach ($arFullUserGroups as $group) {
    if (($group["ID"] == 1) || ($group["STRING_ID"] == "sellers") || ($group["STRING_ID"] == "sale_administrator")) {
        echo("я увижу гаджетную инфу");
        $showGadgetInfo = true;
    }
}
if ($showGadgetInfo == true) {
    $dateFrom = DateTime::createFromFormat('Y-m-d', date('Y-m-d', strtotime('-1 month')))->format('Y-m-01');

    $giftCertificateIds = [
        GIFT_CERTIFICATE_PRODUCT_ID
    ];

    $dbCertificateProducts = CIBLockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID, "!PROPERTY_GIFT_CERTIFICATE" => false], false, false, ['ID', 'PROPERTY_GIFT_CERTIFICATE']);
    while($arCertificateProduct = $dbCertificateProducts->Fetch()) {
        $giftCertificateIds[] = $arCertificateProduct['ID'];
    }


    $dbRes = CSaleOrder::GetList(Array("DATE_STATUS" => "DESC"), [
        ">=DATE_STATUS" => $dateFrom,
        "RESPONSIBLE_ID" => $USER->GetID(),
        "STATUS_ID" => "F",
        "CANCELED" => "N",
        "PAYED" => "Y",
        "!PAY_SYSTEM_ID" => PAY_SYSTEMS_ID_EXCLUDE_FROM_SALARY,
    ], false, false, ["*"]);


    $arOrdersSortedByMonth = [];
    $allIdOrders = [];
    $sumGiftCertificateIds = [];

    while ($arOrder = $dbRes->fetch()) {
        $totalSum = 0.00;
        //dump("SUM_PAID " . $arOrder["SUM_PAID"]);
        $allIdOrders[] =  $arOrder["ID"];
        $month = date('m', strtotime($arOrder["DATE_STATUS"]));

        $order = Bitrix\Sale\Order::load($arOrder['ID']);

        $shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();
        foreach ($shipmentCollection as $shipment)
        {
            $systemItemCollection = $shipment->getShipmentItemCollection();
            $itemCollection = $systemItemCollection->getSellableItems();

            foreach ($itemCollection as $shipmentItem)
            {
                $basketItem = $shipmentItem->getBasketItem();
                if (in_array($basketItem->getProductId(), $giftCertificateIds) || CIBlockElement::GetIBlockByID($basketItem->getProductId()) == ADDITIONAL_CATALOG_IBLOCK_ID) {
                    continue;
                }
                $totalSum += $basketItem->getQuantity() * $basketItem->getPrice();
            }
            //dump( "totalSumItem " . $totalSum);
            $arOrder["TOTAL_SUM_ITEM"] = $totalSum;
        }

        $arOrdersSortedByMonth[$month][] = $arOrder;
    }
    //dump($arOrdersSortedByMonth);

    $res = CSaleBasket::GetList(array(), array("ORDER_ID" => $allIdOrders));
    $productsBasket = [];
    while ($arItem = $res->Fetch()) {
        $productsBasket[$arItem["ORDER_ID"]] += $arItem["QUANTITY"];
    }

    foreach ($arOrdersSortedByMonth as $key => $orderSortedByMonth) {
        $sumPrice = 0;
        $quantityProducts = 0;
        $sumPaid = 0;
        $sumPaidWithoutCertificate = 0;
        dump($key);
        foreach ($orderSortedByMonth as $order) {
            dump($order["ID"]);
            foreach ($productsBasket as $key => $item) {
                if ($key == $order["ID"]) {
                    $quantityProducts += $item;
                }
            }

            foreach ($sumGiftCertificateIds as $key => $gift) {
                if ($key == $order["ID"]) {
                    $sumCertificate += $gift;
                }
            }

            $sumPaid += $order["SUM_PAID"];
            $sumPrice += $order["PRICE"];

            $sumPaidWithoutCertificate += $order["TOTAL_SUM_ITEM"];
        }
        $averageCheck = round($sumPrice/count($orderSortedByMonth)); //средний чек
        $averageQuantityProducts =  round($quantityProducts/count($orderSortedByMonth)); //среднее количество товаров в чеке

        dump("averageCheck " . $averageCheck);
        dump("averageQuantityProducts " . $averageQuantityProducts);
        dump("sumPrice " . $sumPrice);
        dump("sumPaid " . $sumPaid);
        dump("sumPaidWithoutCertificate " . $sumPaidWithoutCertificate );

    }
}
?>
