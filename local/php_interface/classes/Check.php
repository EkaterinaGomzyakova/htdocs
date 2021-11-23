<?php


namespace Clanbeauty;
use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Json;
use CIBlockElement;
use CModule;
use CCatalogProduct;
use CSite;
use CSaleOrder;
use CIBlockSection;

class Check
{
    /**
     * Активные Товары без розничных цен
     * @return array
     */
    public static function checkGoodsWithoutPrice(){
        CModule::IncludeModule("catalog");
        CModule::IncludeModule("iblock");

        $dbProducts = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID], false, false, []);
        while($arProduct = $dbProducts->Fetch()) {

            $arPrice = CCatalogProduct::GetOptimalPrice($arProduct['ID']);
            if($arPrice['PRICE']['PRICE'] == 0.0 || empty($arPrice)) {
                $arItems[] = ['name' => $arProduct['NAME'], 'url' => $arProduct['DETAIL_PAGE_URL']];
            }

        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

    /**
     * Имя товара без анонса и детального описания
     * @return array
     */
    public static function checkGoodsWithoutDescription() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME",'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "DETAIL_TEXT" => false, "PREVIEW_TEXT" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => $arFields['DETAIL_PAGE_URL']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

    /**
     * Имя товара без картинок
     * @return array
     */
    public static function checkGoodsWithoutPicture() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME",'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "DETAIL_PICTURE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => $arFields['DETAIL_PAGE_URL']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

    /**
     * Имя товара без штрихкода
     * @return array
     */
    public static function checkGoodsWithoutBarcode() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME",'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_BARCODE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => $arFields['DETAIL_PAGE_URL']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

    /**
     * Имя товара без объема
     * @return array
     */
    public static function checkGoodsWithoutVolume() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME",'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_VOLUME" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => $arFields['DETAIL_PAGE_URL']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;

    }

    /**
     * Имя товара без минимального остатка
     * @return array
     */
    public static function checkGoodsWithoutMinRemains() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME",'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_MIN_REMAINS" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => $arFields['DETAIL_PAGE_URL']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

    /**
     *  Имя товара без списка "с этим товаров рекомендуют" и "похожие товары"
     * @return array
     */
    public static function checkGoodsWithoutSimilar() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME",'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_EXPANDABLES" => false, "PROPERTY_ASSOCIATED" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => $arFields['DETAIL_PAGE_URL']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

    /**
     * Имя товара, где не заполнен тип кожи и область применения для всех разделов кроме: Архив, Подарочные сертификаты, Аксессуары, Для волос, Для тела
     * @return array
     */
    public static function checkGoodsWithout() {
        $arItems = [];
        $arSelect = ["ID", "IBLOCK_ID", "NAME",'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "!SECTION_ID" => [152, 154, 110, 108, 107], "ACTIVE" => "Y", "PROPERTY_TIP_KOJI" => false, "PROPERTY_SCOPE_VALUE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
            $arItems[] = ['name' => $arFields['NAME'], 'url' => $arFields['DETAIL_PAGE_URL']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }


    /**
     * Статьи где, дата последней публикации старше недели
     * @return array
     */
    public static function checkArticlesLong() {
        $dateLong = 7;
        $arSelect = ["ID", "IBLOCK_ID", "NAME", "DETAIL_PAGE_URL", "TIMESTAMP_X" ];
        $arFilter = ["IBLOCK_ID" => 21, "ACTIVE" => "Y", "<=TIMESTAMP_X" => date($DB->DateFormatToPHP(CSite::GetDateFormat("FULL")), mktime(0, 0, 0, date('m'), date('d') - $dateLong, date('Y')))];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);

        while($ob = $res->GetNextElement()){
            $arFields = $ob->GetFields();
        }
        $result = [
            'isSuccess' => empty($arFields)
        ];
        dump($result);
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
            dump($ob);
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $ob['ID']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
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
            dump($ob);
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $ob['ID']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

    /**
     * Заказы с неверными суммами оплат и отсутствующим флагом оплачено
     * @return array
     */
    public static function checkOrdersIncorrectSum() {
        $arItems = [];
        $arSelect = ["ID"];
        $arFilter = array("PAYED" => N, ">SUM_PAID" => 0);
        $db_sales = CSaleOrder::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $db_sales->Fetch()){
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $ob['ID']];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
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
        $res_section = CIBlockSection::GetList([], $arFilter, false, false, $arSelect);
        while($ob = $res_section->GetNextElement()) {
            $arFields = $ob->GetFields();
            //dump($arFields);
            if(empty($arFields['DESCRIPTION']) == true) {
                $arItems[] = ['name' => $arFields['NAME'], 'url' => '/bitrix/admin/iblock_section_edit.php?IBLOCK_ID=2&type=catalog&lang=ru&ID='. $arFields['ID']];
            }

        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }


    /**
     * Заказы без чеков
     * @return array
     */
    public static function checkOrdersWithoutReceipts() {
        $arItems = [];
        $arPayments = [];
        $dbPayments = \Bitrix\Sale\PaymentCollection::getList(['select' => ['ORDER_ID'], 'filter' => ['PAID' => 'Y', 'PAY_SYSTEM_ID' => [16, 18, 19], //16 - internet acquiring, 18 - cash, 19 - bank card
        ]]);
        while ($arPayment = $dbPayments->fetch())
        {
            $arPayments[] = $arPayment;
        }

        $totalOrdersWithoutChecks = 0;
        foreach($arPayments as $payment) {
            $dbChecks = Bitrix\Sale\Cashbox\Internals\CashboxCheckTable::getList(['select' => ['ID'], 'filter' => ['ORDER_ID' => $payment['ORDER_ID'],]]);
            $checkCount = 0;
            while ($arCheck = $dbChecks->fetch()) {
                $checkCount++;
            }
            if(!$checkCount) {
                //error here
                //dump("Order without checks: " . $payment['ORDER_ID']);
                $arItems[] = ['name' => $payment['ORDER_ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID='. $payment['ORDER_ID']];
                $totalOrdersWithoutChecks++;
            }

        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];
        dump($result);
        return $result;
    }

}