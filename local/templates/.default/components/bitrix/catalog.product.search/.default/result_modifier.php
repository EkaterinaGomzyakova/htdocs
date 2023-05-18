<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}

use \Bitrix\Main\Localization\Loc;

if ((strpos($_SERVER['HTTP_REFERER'], 'sale_order_create') > 0)
    || (strpos($_SERVER['HTTP_REFERER'], 'sale_order_edit') > 0)) {

    $arStores = [];

    $res = CCatalogStore::GetList(
        [],
        ['ACTIVE' => 'Y'],
        false,
        false,
        ['*']
    );
    while ($arFields = $res->Fetch()) {
        $arStores[$arFields['ID']] = $arFields;
    }

    foreach ($arStores as $arStore) {
        $arResult['HEADERS'][] = [
            'id' => 'STORE' . $arStore['ID'],
            'content' => $arStore['TITLE']
        ];
    }

    $arResult['HEADERS'][] = [
        'id' => 'RESERVE',
        'content' => Loc::getMessage('PRODUCT_FIELD_RESERVE'),
    ];

    $res = CCatalogStoreProduct::GetList(
        ["STORE_ID" => "ASC"],
        ["PRODUCT_ID" => array_column($arResult['PRODUCTS'], 'ID')],
        false,
        false,
        ['*']
    );
    while ($arFields = $res->Fetch()) {
        foreach ($arResult['PRODUCTS'] as $p => $arProduct) {
            if ($arProduct['TYPE'] != 'S') {
                if (!isset($arResult['PRODUCTS'][$p]['PRODUCT']['AMOUNT'])) {
                    $arResult['PRODUCTS'][$p]['PRODUCT']['AMOUNT'] = [];
                }

                if ($arFields['PRODUCT_ID'] == $arProduct['ID']) {
                    $arResult['PRODUCTS'][$p]['PRODUCT']['QUANTITY_RESERVED'] = $arFields['QUANTITY_RESERVED'];
                    $arResult['PRODUCTS'][$p]['PRODUCT']['AMOUNT'][$arFields['STORE_ID']] = [
                        'STORE_ID' => $arFields['STORE_ID'],
                        'IS_DEFAULT' => $arStores[$arFields['STORE_ID']]['IS_DEFAULT'],
                        'QUANTITY' => $arFields['AMOUNT'],
                    ];
                }
            }
        }
    }
}