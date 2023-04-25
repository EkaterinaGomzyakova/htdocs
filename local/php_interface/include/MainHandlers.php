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
            "TEXT" => "Сообщение курьеру",
            "LINK" => "javascript:showCourierMsgDialog($orderID)",
            "TITLE" => "Сформировать сообщение курьеру",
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
                    "TEXT" => "Согласие на обработку",
                    "LINK" => "javascript:showConsentProcesssingPersonalDataDialog($userID)",
                    "TITLE" => "Согласие на обработку персональных данных",
                    "LINK_PARAM" =>  'style="color: #bf4444;"'
                );
            }
        }
    }
}