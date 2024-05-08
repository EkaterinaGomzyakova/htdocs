<?
use WL\SnailShop;
?>
<? if (!SnailShop::userIsShopAdmin() && intval($_GET['ID']) > 0) {
    CModule::IncludeModule("sale");
    $arOrder = CSaleOrder::GetByID(intval($_GET['ID']));
    if ($arOrder['PAYED'] == "Y" && $arOrder['DEDUCTED'] == "Y" && $arOrder['STATUS_ID'] == "F") {
        echo "<style data-custom>";
        echo file_get_contents(__DIR__ . '/hideFinishedOrderBlocks.css');
        echo "</style>";
    }
} ?>