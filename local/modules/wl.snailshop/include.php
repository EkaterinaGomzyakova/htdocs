<?
use Bitrix\Main\Loader;
$arClasses = array(
    "WL\\SnailShop" => "lib/snailshop.php",
);

Loader::registerAutoLoadClasses("wl.snailshop", $arClasses);