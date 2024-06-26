<?php

use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;

//disable webp optimize for admin panel
if(strpos($_SERVER['REQUEST_URI'], '/bitrix/') === 0) {
	$_SERVER['HTTP_ACCEPT'] = str_replace('image/webp', '', $_SERVER['HTTP_ACCEPT']);
}

Loader::includeModule('sale');
Loader::includeModule('wl.snailshop');
Loader::includeModule('wl.delivery_area');
Loader::includeModule('shestpa.lastmodified');

$include_files = ['const', 'CatalogActionDiscount', 'fillBarcodeProperty', 'paymentRestrictions',
	'discountRestrictions', 'adminAdditionalMenus', 'offDiscountsForNonCatalogProducts',
	'fixShipmentQuantity', 'catalogElementsHandlers', 'fixArticlesSpecialChars', 'searchTweaks',
	'seoFunctions', 'eventsLog', 'restrictMoreThanOneCoupon', 'onSdekSend'];
foreach ($include_files as $include_file) {
	if (file_exists($_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/' . $include_file . '.php')) {
		require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/' . $include_file . '.php';
	}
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
    'sale',
    'OnSaleOrderSaved',
    '\WL\Handlers\Sale::OnSaleOrderSaved'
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
EventManager::getInstance()->addEventHandler("main", "OnBeforeEventAdd", [WL\Handlers\Catalog::class, 'sendOnSubscribeSubmit']);

if (!function_exists('dump')) {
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
}

register_shutdown_function('shutdown_callback');

function shutdown_callback(){
    $error = error_get_last();

    if($error !== NULL) {
        $errno   = $error["type"];
        $errfile = $error["file"];
        $errline = $error["line"];
        $errstr  = $error["message"];

        switch($errno){
            case E_WARNING:
                return;
                break;
            case E_NOTICE:
                return;
                break;
            case E_DEPRECATED:
                return;
                break;
        }

        AddMessage2Log(['type' => $errno, 'message' => $errstr, 'file' => $errfile, 'line' => $errline]);
        mail('director@weblipka.ru', 'Clanbeauty PHP error', 'Смотри лог: https://clanbeauty.ru/dev_log.txt');
    }
}
