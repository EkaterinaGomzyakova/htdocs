<?
namespace WL\OnecLoyalty;

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses("wl.onec_loyalty", [
    "WL\OnecLoyalty\Loyalty" => "lib/Loyalty.php"
]);