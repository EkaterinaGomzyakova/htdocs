<?php

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/const.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/const.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/CatalogActionDiscount.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/CatalogActionDiscount.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/fillBarcodeProperty.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/fillBarcodeProperty.php';
}

//if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/orderAdminTweaks.php')) {
//    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/orderAdminTweaks.php';
//}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/paymentRestrictions.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/paymentRestrictions.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/courierAdminMessage.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/courierAdminMessage.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/adminAdditionalMenus.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/adminAdditionalMenus.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/offDiscountsForNonCatalogProducts.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/offDiscountsForNonCatalogProducts.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/fixShipmentQuantity.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/fixShipmentQuantity.php';
}


require_once 'autoload.php';
//Оплата заказа
//Начисление бонусов
//События заказов
\Bitrix\Main\EventManager::getInstance()->addEventHandler('sale', 'OnSaleOrderSaved', '\WL\OrderHandlers::OnSaleOrderPaid');
\Bitrix\Main\EventManager::getInstance()->addEventHandler('sale', 'OnSaleOrderSaved', '\WL\OrderHandlers::setPayedAndShipped');
\Bitrix\Main\EventManager::getInstance()->addEventHandler('sale', '\Bitrix\Sale\Cashbox\Internals\CashboxCheck::OnBeforeAdd', '\WL\OrderHandlers::onBeforeAddCheck');
//События пользователей
\Bitrix\Main\EventManager::getInstance()->addEventHandler('main', 'OnBeforeUserRegister', '\WL\UserHandlers::OnBeforeUserRegister');
\Bitrix\Main\EventManager::getInstance()->addEventHandler('main', 'OnAfterUserRegister', '\WL\UserHandlers::OnAfterUserRegister');

//AddEventHandler("sale", "OnSaleCheckPrepareData", "CheckProductPrint");
//AddEventHandler("sale", "OnCheckCollateDocuments", "OnCheckCollateDocuments");
//
function CheckProductPrint($a, $type)
{
    $a['DELIVERY'] = [];
//    AddMessage2Log($a);
//    AddMessage2Log($type);
//    unset($a);
//    return new \Bitrix\Main\EventResult(
//        \Bitrix\Main\EventResult::ERROR,
//        []
//    );
    return $a;
}
//
function OnCheckCollateDocuments($entities){
    AddMessage2Log($entities);
    return false;
}


function dump($data, $allUsers = false, $die = false)
{
    global $USER;

    if ($USER->IsAdmin() || $allUsers) {
        echo '<pre style="padding: 10px; background: #fff; color: #000; border: 1px solid #777; border-radius: 4px; text-align: left;">';
        print_r($data);
        echo '</pre>';
    }

    if ($die) {
        die();
    }
}