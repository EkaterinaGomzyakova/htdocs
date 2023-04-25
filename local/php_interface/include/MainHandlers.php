<?php

namespace WL;

use Bitrix\Main\Loader;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\UserTable;
use Bitrix\Main\Localization\Loc;
use CCatalogStoreDocsElement;
use CCatalogDocs;
use CUtil;

class MainHandlers
{
    function OnAdminContextMenuShow(&$items)
    {
        if ($_SERVER['PHP_SELF'] == '/bitrix/admin/sale_order_view.php' || $_SERVER['PHP_SELF'] == '/bitrix/admin/sale_order_edit.php') {
            CUtil::InitJSCore(array('window'));
            Asset::getInstance()->addJs("/local/admin/js/sale_order.js");
            self::showMsgCourier($items);
            self::showConsentProcessingPersonalData($items);
        }
    }

    static function showMsgCourier(&$items)
    {
        $orderID = $_REQUEST['ID'];
        $items[] = array(
            "TEXT" => "—ообщение курьеру",
            "LINK" => "javascript:showCourierMsgDialog($orderID)",
            "TITLE" => "—формировать сообщение курьеру",
        );
    }

    static function showConsentProcessingPersonalData(&$items)
    {
        if ($_REQUEST['ID'] > 0) {
            $orderID = $_REQUEST['ID'];
            Loader::includeModule('sale');
            $order = \Bitrix\Sale\Order::load($orderID);
            $user = UserTable::getList([
                'filter' => ['ID' => $order->getField('USER_ID')],
                'select' => ['ID', 'UF_CONSENT_PROCESSING']
            ])->fetch();

            if(!empty($user) && empty($user['UF_CONSENT_PROCESSING'])){
                $userID = $user["ID"];
                $items[] = array(
                    "TEXT" => "—огласие на обработку",
                    "LINK" => "javascript:showConsentProcesssingPersonalDataDialog($userID)",
                    "TITLE" => "—огласие на обработку персональных данных",
                    "LINK_PARAM" =>  'style="color: #bf4444;"'
                );
            }
        }
    }

    /**
     * ћетод провер€ет есть ли непроведенные документы прихода дл€ товара и мен€ет отобрежение остатка
     *
     * @param $arItems - массив товаров
     * @param $mess - сообщение вывода
     * @return void
     */
    public static function checkCommingSoon(array &$arItems, string $mess = '')
    {
        if (empty($mess)) {
            $mess = Loc::getMessage('COMING_SOON');
        }

        $arItemsId = [0];

        foreach ($arItems as $i => $arItem) {
            $arItems[$i]['COMING_SOON'] = 'N';
            $arItems[$i]['COMING_SOON_TEXT'] = '';
            $arItems[$i]['COMING_SOON_HTML'] = '';

            if (intval($arItem['CATALOG_QUANTITY']) === 0) {
                $arItemsId[] = $arItem['ID'];
            }
        }

        $res = CCatalogStoreDocsElement::getList(
            ['ID' => 'DESC'],
            [
                'ELEMENT_ID' => $arItemsId,
            ],
            false,
            false
            ['*']
        );
        while ($arFields = $res->Fetch()) {
            $arDocs[$arFields['DOC_ID']]['ITEMS'][$arFields['ID']] = $arFields;
        }

        $res = CCatalogDocs::getList([],
            [
                'ID' => array_keys($arDocs),
                'DOC_TYPE' => 'A',
                'STATUS' => 'N'
            ],
            false,
            []
        );
        while ($arFields = $res->Fetch()) {
            foreach ($arDocs[$arFields['ID']]['ITEMS'] as $arDocItem) {
                foreach ($arItems as $i => $arItem) {
                    if ($arDocItem['ELEMENT_ID'] == $arItem['ID']) {
                        $arItems[$i]['COMING_SOON'] = 'Y';
                        $arItems[$i]['COMING_SOON_TEXT'] = $mess;
                        $arItems[$i]['COMING_SOON_HTML'] = '<div class="item-stock" ><span class="icon order"></span><span class="value">' . $mess .'</span></div>';
                    }
                }
            }
        }
    }
}