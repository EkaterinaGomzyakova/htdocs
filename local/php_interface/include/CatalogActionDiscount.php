<?php
CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

AddEventHandler("catalog", "OnDiscountAdd", "CalculateDiscountPropertyWrapper");
AddEventHandler("catalog", "OnDiscountUpdate", "CalculateDiscountPropertyWrapper");
AddEventHandler("catalog", "OnDiscountDelete", "CalculateDiscountPropertyWrapper");

function CalculateDiscountPropertyWrapper($id, $arFields = [])
{
    CalculateDiscountProperty();
}

function CalculateDiscountProperty()
{
    CModule::IncludeModule("iblock");
    $arFilter = [
        "IBLOCK_ID" => GOODS_IBLOCK_ID,
        "ACTIVE" => "Y",
    ];
    $dbElements = CIBlockElement::GetList([], $arFilter, false, false, ["ID"]);

    while ($arElement = $dbElements->Fetch()) {
        $dbProperties = CIBlockElement::GetProperty(GOODS_IBLOCK_ID, $arElement['ID'], [], ['CODE' => "HIT"]);
        $arProperties = [];
        while ($arProperty = $dbProperties->Fetch()) {
            if (!empty($arProperty['VALUE'])) {
                $arProperties['HIT'][] = $arProperty['VALUE'];
            }
        }

        $discountList = CCatalogDiscount::GetDiscountByProduct($arElement['ID'], [2], "N", [], "s1");

        foreach($discountList as $key => $discount) {
            if($discount['XML_ID'] == "CUMULATIVE_DISCOUNT") {
                unset($discount[$key]);
            }
        }

        if (!empty($discountList)) {
            AddMessage2Log([$discountList, $arElement['ID']]);
            
            if (!in_array(CATALOG_DISCOUNT_ACTION_VALUE_ID, $arProperties['HIT'])) {
                $arProperties['HIT'][] = CATALOG_DISCOUNT_ACTION_VALUE_ID;
                CIBlockElement::SetPropertyValuesEx($arElement['ID'], GOODS_IBLOCK_ID, $arProperties);
                \Bitrix\Iblock\PropertyIndex\Manager::updateElementIndex(GOODS_IBLOCK_ID, $arElement['ID']);
            }
            
        } else {
            if (in_array(CATALOG_DISCOUNT_ACTION_VALUE_ID, $arProperties['HIT'])) {
                if (($key = array_search(CATALOG_DISCOUNT_ACTION_VALUE_ID, $arProperties['HIT'])) !== false) {
                    unset($arProperties['HIT'][$key]);
                    if (empty($arProperties['HIT'])) {
                        $arProperties['HIT'] = false;
                    }
                    CIBlockElement::SetPropertyValuesEx($arElement['ID'], GOODS_IBLOCK_ID, $arProperties);
                    \Bitrix\Iblock\PropertyIndex\Manager::updateElementIndex(GOODS_IBLOCK_ID, $arElement['ID']);
                }
            }
        }
    }
    BXClearCache(true);
    Bitrix\Main\Data\Cache::clearCache(true);
}