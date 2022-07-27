<?php

class GenerateCertificateWidget
{

    public static function execute(){
        $arResult = [];
        \Bitrix\Main\Loader::includeModule('catalog');
        $arResult["COUPONS"] = [];
        $rows = CCatalogDiscountCoupon::GetList([], ['ACTIVE' => 'Y']);
        while ($row = $rows->fetch()){
            $arResult["COUPONS"][$row['ID']] = $row;
        }

        $arResult["DISCOUNTS"] = [];
        $rows = CCatalogDiscount::GetList([], ['ACTIVE' => 'Y', 'ID' => array_column($arResult["COUPONS"], 'DISCOUNT_ID')]);
        while ($row = $rows->fetch()){
            $arResult["DISCOUNTS"][$row['ID']] = $row;
        }
        return $arResult;
    }
}