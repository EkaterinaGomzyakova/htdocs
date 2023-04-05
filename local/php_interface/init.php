<?php

use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;

Loader::includeModule('sale');
Loader::includeModule('wl.snailshop');
Loader::includeModule('wl.delivery_area');
Loader::includeModule('shestpa.lastmodified');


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

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/searchTweaks.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/searchTweaks.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/seoFunctions.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/seoFunctions.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/eventsLog.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/eventsLog.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/restrictMoreThanOneCoupon.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/restrictMoreThanOneCoupon.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/vendor/autoload.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/vendor/autoload.php';
}

require_once 'autoload.php';

EventManager::getInstance()->addEventHandler(
    'iblock',
    'OnIBlockPropertyBuildList',
    ['Clanbeauty\Properties\BasketRule', 'GetUserTypeDescription']
);

EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleOrderPaid',
    '\WL\Handlers\Sale::OnSaleOrderPaid'
);

EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleStatusOrder',
    '\WL\Handlers\Sale::OnSaleStatusOrder'
);

EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleOrderBeforeSaved',
    '\WL\Handlers\Sale::OnSaleOrderBeforeSaved'
);

EventManager::getInstance()->addEventHandler(
    'main',
    'OnBeforeUserRegister',
    '\WL\UserHandlers::OnBeforeUserRegister'
);

EventManager::getInstance()->addEventHandler(
    'main',
    'OnAfterUserRegister',
    '\WL\UserHandlers::OnAfterUserRegister'
);

EventManager::getInstance()->addEventHandler(
    'main',
    'OnAdminContextMenuShow',
    '\WL\MainHandlers::OnAdminContextMenuShow'
);

EventManager::getInstance()->addEventHandler(
    'iblock',
    'OnAfterIBlockElementUpdate',
    ['Clanbeauty\IblockHandlers', 'OnAfterIBlockElementUpdate']
);

EventManager::getInstance()->addEventHandler(
    'iblock',
    'OnAfterIBlockElementAdd',
    ['Clanbeauty\IblockHandlers', 'OnAfterIBlockElementAdd']
);

EventManager::getInstance()->addEventHandler(
    'main',
    'OnAfterUserAdd',
    '\WL\UserHandlers::OnAfterUserAdd'
);

EventManager::getInstance()->addEventHandler('catalog', '\Bitrix\Catalog\Price::OnAfterAdd', [WL\Handlers\Catalog::class, 'onPriceUpdate']);
EventManager::getInstance()->addEventHandler('catalog', '\Bitrix\Catalog\Price::OnAfterUpdate', [WL\Handlers\Catalog::class, 'onPriceUpdate']);
EventManager::getInstance()->addEventHandler('catalog', 'Bitrix\Catalog\Model\Product::OnAfterAdd', [WL\Handlers\Catalog::class, 'onProductUpdate']);
EventManager::getInstance()->addEventHandler('catalog', 'Bitrix\Catalog\Model\Product::OnAfterUpdate', [WL\Handlers\Catalog::class, 'onProductUpdate']);
EventManager::getInstance()->addEventHandler('main', 'OnBeforeProlog', [WL\Handlers\Main::class, 'OnBeforeProlog']);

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
