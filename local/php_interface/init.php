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

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/paymentRestrictions.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/paymentRestrictions.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/discountRestrictions.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/discountRestrictions.php';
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

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/catalogElementsHandlers.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/catalogElementsHandlers.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/fixArticlesSpecialChars.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/fixArticlesSpecialChars.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/excludeSearchItems.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/excludeSearchItems.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/seoFunctions.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/seoFunctions.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/eventsLog.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/eventsLog.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/vendor/autoload.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/vendor/autoload.php';
}

require_once 'autoload.php';

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'iblock',
    'OnIBlockPropertyBuildList',
    ['Clanbeauty\Properties\BasketRule', 'GetUserTypeDescription']
);

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleOrderSaved',
    '\WL\OrderHandlers::OnSaleOrderPaid'
);

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleOrderSaved',
    '\WL\OrderHandlers::setPayedAndShipped'
);

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'main',
    'OnBeforeUserRegister',
    '\WL\UserHandlers::OnBeforeUserRegister'
);

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'main',
    'OnAfterUserRegister',
    '\WL\UserHandlers::OnAfterUserRegister'
);

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'main',
    'OnAdminContextMenuShow',
    '\WL\MainHandlers::OnAdminContextMenuShow'
);

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'iblock',
    'OnAfterIBlockElementUpdate',
    ['Clanbeauty\IblockHandlers', 'OnAfterIBlockElementUpdate']
);

\Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'iblock',
    'OnAfterIBlockElementAdd',
    ['Clanbeauty\IblockHandlers', 'OnAfterIBlockElementAdd']
);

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
