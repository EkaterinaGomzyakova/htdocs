<?php

namespace Clanbeauty;
use CIBlockElement;
use CModule;
use CCatalogProduct;
use CSite;
use CSaleOrder;
use CIBlockSection;
use CBitrixComponent;
use \Bitrix\Sale\PaymentCollection;
use CIBlock;


class Check extends CBitrixComponent
{
    public function executeComponent(){
        $this->arResult["GOODSWITHOUTPRICE"]["NAME"] = "Активные товары без розничных цен";
        $this->arResult["GOODSWITHOUTPRICE"]["VALUE"] = $this->checkGoodsWithoutPrice();

        $this->arResult["GOODSWITHOUTDESCRIPTION"]["NAME"] = "Активные товары без детального описания";
        $this->arResult["GOODSWITHOUTDESCRIPTION"]["VALUE"] = $this->checkGoodsWithoutDescription();

        $this->arResult["GOODSWITHOUTPICTURE"]["NAME"] = "Активные товары без картинок";
        $this->arResult["GOODSWITHOUTPICTURE"]["VALUE"] = $this->checkGoodsWithoutPicture();

        // $this->arResult["GOODSWITHOUTBARCODE"]["NAME"] = "Активные товары без штрихкода";
        // $this->arResult["GOODSWITHOUTBARCODE"]["VALUE"] = $this->checkGoodsWithoutBarcode();

        $this->arResult["GOODSWITHOUTVOLUME"]["NAME"] = "Активные товары без объема<br><small>Для всех разделов кроме: Сертификаты, Аксессуары</small>";
        $this->arResult["GOODSWITHOUTVOLUME"]["VALUE"] = $this->checkGoodsWithoutVolume();

        $this->arResult["GOODSWITHOUTMINREMAINS"]["NAME"] = "Активные товары без минимального остатка";
        $this->arResult["GOODSWITHOUTMINREMAINS"]["VALUE"] = $this->checkGoodsWithoutMinRemains();

        $this->arResult["GOODSWITHOUTSIMILAR"]["NAME"] = "Активные товары без списка (с этим товаров рекомендуют) и (похожие товары)";
        $this->arResult["GOODSWITHOUTSIMILAR"]["VALUE"] = $this->checkGoodsWithoutSimilar();

        $this->arResult["GOODSWITHOUTSKINTYPESSCOPEOFFAPPLICATION"]["NAME"] = "Активные товары, где не заполнен тип кожи и область применения<br><small>Исключая разделы, к которым это свойство не применимо</small>";
        $this->arResult["GOODSWITHOUTSKINTYPESSCOPEOFFAPPLICATION"]["VALUE"] = $this->checkGoodsWithoutSkinTypesScopeOffApplication();

        $this->arResult["ARTICLESLONG"]["NAME"] = "Статьи не публиковались больше недели";
        $this->arResult["ARTICLESLONG"]["VALUE"] = $this->checkArticlesLong();

        $this->arResult["ORDERSCOMPLETEDUNPAID"]["NAME"] = "Не оплаченные выполненные заказы";
        $this->arResult["ORDERSCOMPLETEDUNPAID"]["VALUE"] = $this->checkOrdersCompletedUnpaid();

        $this->arResult["ORDERSCOMPLETEDUNLOADED"]["NAME"] = "Не отгруженные выполненные заказы";
        $this->arResult["ORDERSCOMPLETEDUNLOADED"]["VALUE"] = $this->checkOrdersCompletedUnloaded();

        $this->arResult["ORDERSINCORRECTSUM"]["NAME"] = "Заказы с неверными суммами оплат и отсутствующим флагом оплачено";
        $this->arResult["ORDERSINCORRECTSUM"]["VALUE"] = $this->checkOrdersIncorrectSum();

        $this->arResult["SECTIONSWITHOUTDESCRIPTION"]["NAME"] = "У всех активных разделов первого и второго уровня есть описания";
        $this->arResult["SECTIONSWITHOUTDESCRIPTION"]["VALUE"] = $this->checkSectionsWithoutDescription();

        $this->arResult["ORDERSWITHOUTRECEIPTS"]["NAME"] = "Заказы без чеков";
        $this->arResult["ORDERSWITHOUTRECEIPTS"]["VALUE"] = $this->checkOrdersWithoutReceipts();

        usort($this->arResult, function($a, $b) {
            if ($a["VALUE"]['isSuccess'] == $b["VALUE"]['isSuccess']) {
                return 0;
            }
            return ($a["VALUE"]['isSuccess'] < $b["VALUE"]['isSuccess']) ? -1 : 1;
        });

        $this->includeComponentTemplate();
    }


    /**
     * Активные Товары без розничных цен
     * @return array
     */
    public static function checkGoodsWithoutPrice(){
        CModule::IncludeModule("catalog");
        CModule::IncludeModule("iblock");

        $dbProducts = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID, "ACTIVE" => "Y"], false, false, ['ID', 'IBLOCK_ID', 'NAME']);
        while($arProduct = $dbProducts->Fetch()) {

            $arPrice = CCatalogProduct::GetOptimalPrice($arProduct['ID']);
            if($arPrice['PRICE']['PRICE'] == 0.0 || empty($arPrice)) {
                $arItems[] = ['name' => $arProduct['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arProduct['IBLOCK_ID'], $arProduct['ID'])];
            }

        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     * Имя товара без детального описания
     * @return array
     */
    public static function checkGoodsWithoutDescription() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "DETAIL_TEXT" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arFields['IBLOCK_ID'], $arFields['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     * Имя товара без картинок
     * @return array
     */
    public static function checkGoodsWithoutPicture() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "DETAIL_PICTURE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arFields['IBLOCK_ID'], $arFields['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     * Имя товара без штрихкода, кроме раздела Миниатюры
     * @return array
     */
    public static function checkGoodsWithoutBarcode() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_BARCODE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while($arSection = $dbSections->Fetch()) {
                if(in_array($arSection['ID'], [135] )) {
                    continue 2;
                }
            }
            $arItems[] = ['name' => $arFields['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arFields['IBLOCK_ID'], $arFields['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     * Имя товара без объема
     * @return array
     */
    public static function checkGoodsWithoutVolume() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_VOLUME" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();

            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while($arSection = $dbSections->Fetch()) {
                if(in_array($arSection['ID'], [110, 154] )) {
                    continue 2;
                }
            }

            $arItems[] = ['name' => $arFields['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arFields['IBLOCK_ID'], $arFields['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;

    }

    /**
     * Имя товара без минимального остатка
     * @return array
     */
    public static function checkGoodsWithoutMinRemains() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_MIN_REMAINS" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arFields['IBLOCK_ID'], $arFields['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     *  Имя товара без списка "с этим товаров рекомендуют" и "похожие товары"
     * @return array
     */
    public static function checkGoodsWithoutSimilar() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_EXPANDABLES" => false, "PROPERTY_ASSOCIATED" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arFields['IBLOCK_ID'], $arFields['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     * Имя товара, где не заполнен тип кожи и область применения для всех разделов кроме: Патчи, Архив, Подарочные сертификаты, Аксессуары, Для волос, Для тела
     * @return array
     */
    public static function checkGoodsWithoutSkinTypesScopeOffApplication() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "IBLOCK_SECTION_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_TIP_KOJI" => false, "PROPERTY_SCOPE_VALUE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while($arSection = $dbSections->Fetch()) {
                if(in_array($arSection['ID'], [106, 107, 108, 110, 136, 137, 138, 141, 142, 145, 146, 147, 148, 149, 150, 151, 152, 154] )) {
                    continue 2;
                }
            }
            $arItems[] = ['name' => $arFields['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arFields['IBLOCK_ID'], $arFields['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }


    /**
     * Статьи, где дата последней публикации старше недели
     * @return array
     */
    public static function checkArticlesLong() {
        $dateLong = 7;
        $arSelect = ["ID", "IBLOCK_ID", "NAME", "DETAIL_PAGE_URL", "DATE_CREATE" ];
        $arFilter = ["IBLOCK_ID" => 21, "ACTIVE" => "Y", ">=DATE_CREATE" => date($GLOBALS['DB']->DateFormatToPHP(CSite::GetDateFormat("FULL")), mktime(0, 0, 0, date('m'), date('d') - $dateLong, date('Y')))];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);

        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
        }
        $result = [
            'isSuccess' => !empty($arFields)
        ];
        return $result;
    }


    /**
     * Не оплаченные выполненные заказы
     * @return array
     */
    public static function checkOrdersCompletedUnpaid(){
        $arItems = [];
        $arSelect = ["ID"];
        $arFilter = array("PAYED" => N, "STATUS_ID" => F);
        $db_sales = CSaleOrder::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $db_sales->Fetch()){
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $ob['ID']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }


    /**
     * Не отгруженные выполненные заказы
     * @return array
     */
    public static function checkOrdersCompletedUnloaded() {
        $arItems = [];
        $arSelect = ["ID"];
        $arFilter = array("DEDUCTED" => N, "STATUS_ID" => F);
        $db_sales = CSaleOrder::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $db_sales->Fetch()){
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $ob['ID']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     * Заказы с неверными суммами оплат и отсутствующим флагом оплачено
     * @return array
     */
    public static function checkOrdersIncorrectSum() {
        $arItems = [];
        $arSelect = ["ID"];
        $arFilter = array("PAYED" => N, "STATUS_ID" => F, ">SUM_PAID" => 0);
        $db_sales = CSaleOrder::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $db_sales->Fetch()){
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $ob['ID']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

    /**
     * У всех активных разделов первого и второго уровня есть описания
     * @return array
     */
    public static function checkSectionsWithoutDescription() {
        $arItems = [];
        $arSelect = [];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => Y,"<=DEPTH_LEVEL" => 2, "DESCRIPTION" => false];
        $res_section = CIBlockSection::GetList([], $arFilter, false, $arSelect, false);
        while($ob = $res_section->GetNextElement()) {
            $arFields = $ob->GetFields();
            if(empty($arFields['DESCRIPTION']) == true) {
                $arItems[] = ['name' => $arFields['NAME'], 'url' => '/bitrix/admin/iblock_section_edit.php?IBLOCK_ID=2&type=catalog&lang=ru&ID='. $arFields['ID']];
            }

        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }


    /**
     * Заказы без чеков
     * @return array
     */
    public static function checkOrdersWithoutReceipts() {
        $arItems = [];
        $arPayments = [];
        $dbPayments = \Bitrix\Sale\PaymentCollection::getList(['select' => ['ORDER_ID'], 'filter' => ['PAID' => 'Y', 'PAY_SYSTEM_ID' => [16, 18, 19],]]);
        while ($arPayment = $dbPayments->fetch())
        {
            $arPayments[] = $arPayment;
        }

        $totalOrdersWithoutChecks = 0;
        foreach($arPayments as $payment) {
            $dbChecks = \Bitrix\Sale\Cashbox\Internals\CashboxCheckTable::getList(['select' => ['ID'], 'filter' => ['ORDER_ID' => $payment['ORDER_ID'],]]);
            $checkCount = 0;
            while ($arCheck = $dbChecks->fetch()) {
                $checkCount++;
            }
            if(!$checkCount) {
                $arItems[] = ['name' => $payment['ORDER_ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $payment['ORDER_ID']];
                $totalOrdersWithoutChecks++;
            }

        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        return $result;
    }

}