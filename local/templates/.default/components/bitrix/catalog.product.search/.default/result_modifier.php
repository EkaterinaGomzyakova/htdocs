<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}

use \Bitrix\Main\Localization\Loc;

$arResult['CREATE_PAGE'] = '/bitrix/admin/sale_order_create.php';
$arResult['EDIT_PAGE'] = '/bitrix/admin/sale_order_edit.php';

if ((strpos($_SERVER['HTTP_REFERER'], $arResult['CREATE_PAGE']) > 0)
    || (strpos($_SERVER['HTTP_REFERER'], $arResult['EDIT_PAGE']) > 0)) {

    $arResult['HEADERS'][] = [
        'id' => 'RESERVED',
        'content' => Loc::getMessage('PRODUCT_FIELD_RESERVE'),
        'default' => true,
    ];

    /**
     * Получаем склады
     */
    $arStores = [];

    $res = CCatalogStore::GetList(
        [],
        ['ACTIVE' => 'Y'],
        false,
        false,
        ['ID', 'STORE_ID', 'TITLE', 'IS_DEFAULT']
    );
    while ($arFields = $res->Fetch()) {
        $arStores[$arFields['ID']] = $arFields;
    }

    foreach ($arStores as $arStore) {
        $arResult['HEADERS'][] = [
            'id' => 'STORE' . $arStore['ID'],
            'content' => $arStore['TITLE'],
            'default' => true,
        ];

        foreach ($arResult['PRODUCTS'] as $p => $arProduct) {
            if ($arProduct['TYPE'] != 'S') {
                $arResult['PRODUCTS'][$p]['PRODUCT']['QUANTITY_RESERVED'] = 0;
                $arResult['PRODUCTS'][$p]['PRODUCT']['AMOUNT'][$arStore['ID']] = [
                    'STORE_ID' => $arStore['STORE_ID'],
                    'IS_DEFAULT' => $arStore['IS_DEFAULT'],
                    'QUANTITY' => 0,
                ];
            }
        }
    }

    /**
     * Получаем остатки по складам
     */
    $res = CCatalogStoreProduct::GetList(
        ["STORE_ID" => "ASC"],
        ["PRODUCT_ID" => array_column($arResult['PRODUCTS'], 'ID')],
        false,
        false,
        ['ID', 'PRODUCT_ID', 'STORE_ID', 'AMOUNT']
    );
    while ($arFields = $res->Fetch()) {
        foreach ($arResult['PRODUCTS'] as $p => $arProduct) {
            if ($arProduct['ID'] == $arFields['PRODUCT_ID']) {
                $arResult['PRODUCTS'][$p]['PRODUCT']['AMOUNT'][$arFields['STORE_ID']]['QUANTITY'] = $arFields['AMOUNT'];
            }
        }
    }

    /**
     * Получаем резервы по складам
     */
    $res = CCatalogProduct::GetList([],
        [
            'ID' => array_column($arResult['PRODUCTS'], 'ID')
        ],
        false,
        false,
        ['ID', 'QUANTITY_RESERVED', 'QUANTITY']
    );
    while ($arFields = $res->Fetch()) {
        foreach ($arResult['PRODUCTS'] as $p => $arProduct) {
            if ($arProduct['TYPE'] != 'S') {
                if ($arFields['ID'] == $arProduct['ID']) {
                    $arResult['PRODUCTS'][$p]['PRODUCT']['QUANTITY_RESERVED'] = $arFields['QUANTITY_RESERVED'];
                }
            }
        }
    }
}
