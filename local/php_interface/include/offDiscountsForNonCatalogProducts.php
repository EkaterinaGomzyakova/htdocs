<?

AddEventHandler('catalog', 'OnGetDiscountResult', ['DisableCumulativeDiscounts', 'OnGetDiscountResultHandler']);
AddEventHandler('catalog', 'OnGetDiscount', ['DisableCumulativeDiscounts', 'OnGetDiscountHandler']);

class DisableCumulativeDiscounts {
    static private $iblockID = false;

    function OnGetDiscountResultHandler(&$arResult) {
        if(self::$iblockID == ADDITIONAL_CATALOG_IBLOCK_ID) {
            foreach($arResult as $key => $arDiscount) {
                if($arDiscount['XML_ID'] == "CUMULATIVE_DISCOUNT") {
                    unset($arResult[$key]);
                }
            }
        }
    }

    function OnGetDiscountHandler($intProductID, $intIBlockID, $arCatalogGroups, $arUserGroups, $strRenewal, $siteID, $arDiscountCoupons, $boolSKU, $boolGetIDS) {
        self::$iblockID = $intIBlockID;
        return true;
    }
}