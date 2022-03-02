<?
use Bitrix\Main\Loader;
$arClasses = array(
    "WL\\SnailShop" => "lib/snailshop.php",
    'WL\HistoryPrice' => 'lib/HistoryPrice.php',
    'WL\HL' => 'lib/HL.php',
);

Loader::registerAutoLoadClasses("wl.snailshop", $arClasses);