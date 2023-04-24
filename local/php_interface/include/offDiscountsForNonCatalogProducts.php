<?

use WL\Handlers\Catalog;

AddEventHandler('catalog', 'OnGetDiscountResult', ['DisableCumulativeDiscounts', 'OnGetDiscountResultHandler']);
AddEventHandler('catalog', 'OnGetDiscount', ['DisableCumulativeDiscounts', 'OnGetDiscountHandler']);

class DisableCumulativeDiscounts {
    static private $iblockID = false;
    static private $productID = false;

    function OnGetDiscountResultHandler(&$arResult) {
        if (self::$iblockID == ADDITIONAL_CATALOG_IBLOCK_ID) {
            foreach($arResult as $key => $arDiscount) {
                if($arDiscount['XML_ID'] == "CUMULATIVE_DISCOUNT") {
                    unset($arResult[$key]);
                }
            }
        }

        if (self::$productID > 0) {
            /**
             * Если торговое предложение и подарочный сертификат, то убираем скидки
             */
            if (self::$iblockID == SKU_IBLOCK_ID) {
                $product = Catalog::getProductBySku(self::$productID);
                if (!empty($product)) {
                    $arResult = [];
                }
            } else {
                $product = \CIBlockElement::GetList(
                    [],
                    ['ID' => self::$productID, 'IBLOCK_ID' => self::$iblockID],
                    false,
                    false,
                    ['ID', 'PROPERTY_GIFT_CERTIFICATE', 'IBLOCK_SECTION_ID', 'PROPERTY_DISABLE_CUMULATIVE_DISCOUNT', 'PROPERTY_BRAND']
                )->fetch();

                if ($product['PROPERTY_GIFT_CERTIFICATE_VALUE'] > 0 || $product['PROPERTY_DISABLE_CUMULATIVE_DISCOUNT_VALUE'] == "Y") {
                    foreach($arResult as $key => $arDiscount) {
                        unset($arResult[$key]);
                    }
                }

                if(in_array($product['PROPERTY_BRAND_VALUE'], CUMULATIVE_DISCOUNT_EXCLUDE_BRANDS_ID_ARRAY)) {
                    foreach($arResult as $key => $arDiscount) {
                        if($arDiscount['XML_ID'] == "CUMULATIVE_DISCOUNT") {
                            unset($arResult[$key]);
                        }
                    }
                }

                // if($product['IBLOCK_SECTION_ID'] == NEW_YEAR_SECTION_ID) {
                //     foreach($arResult as $key => $arDiscount) {
                //         if($arDiscount['XML_ID'] == "CUMULATIVE_DISCOUNT") {
                //             unset($arResult[$key]);
                //         }
                //     }
                // }
            }
        }
    }

    function OnGetDiscountHandler($intProductID, $intIBlockID, $arCatalogGroups, $arUserGroups, $strRenewal, $siteID, $arDiscountCoupons, $boolSKU, $boolGetIDS) {
        self::$iblockID = $intIBlockID;
        self::$productID = $intProductID;
        return true;
    }
}