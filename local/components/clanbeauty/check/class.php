<?php

namespace Clanbeauty;

use CIBlockElement;
use CModule;
use CCatalogProduct;
use CSite;
use CSaleOrder;
use CIBlockSection;
use CBitrixComponent;
use CIBlock;


class Check extends CBitrixComponent
{
    public function executeComponent()
    {
        CModule::IncludeModule("iblock");
        CModule::IncludeModule("catalog");
        
        $this->arResult["ORDERS_WITHOUT_RECEIPTS"]["NAME"] = "Заказы без чеков";
        $this->arResult["ORDERS_WITHOUT_RECEIPTS"]["VALUE"] = $this->checkOrdersWithoutReceipts();
    
        $this->arResult["UNPUBLISHED_COMMENTS"]["NAME"] = "Неопубликованные комментарии";
        $this->arResult["UNPUBLISHED_COMMENTS"]["VALUE"] = $this->checkUnpublishedComments();

        $this->arResult["ARTICLES_LATE_PUBLISHING"]["NAME"] = "Статьи не публиковались больше недели";
        $this->arResult["ARTICLES_LATE_PUBLISHING"]["VALUE"] = $this->checkArticlesLong();

        $this->arResult["ORDERS_COMPLETED_UNPAID"]["NAME"] = "Не оплаченные выполненные заказы";
        $this->arResult["ORDERS_COMPLETED_UNPAID"]["VALUE"] = $this->checkOrdersCompletedUnpaid();

        $this->arResult["ORDERS_COMPLETED_UNSHIPPED"]["NAME"] = "Не отгруженные выполненные заказы";
        $this->arResult["ORDERS_COMPLETED_UNSHIPPED"]["VALUE"] = $this->checkOrdersCompletedUnloaded();

        $this->arResult["ORDERS_INCORRECT_SUM"]["NAME"] = "Заказы с неверными суммами оплат и отсутствующим флагом оплачено";
        $this->arResult["ORDERS_INCORRECT_SUM"]["VALUE"] = $this->checkOrdersIncorrectSum();

        $this->arResult["GOODS_WITHOUT_PRICE"]["NAME"] = "Активные товары без розничных цен";
        $this->arResult["GOODS_WITHOUT_PRICE"]["VALUE"] = $this->checkGoodsWithoutPrice();

        $this->arResult["GOODS_WITH_DUPLICATED_VOLUME"]["NAME"] = "Товары с дублирующимся объемом в наименовании";
        $this->arResult["GOODS_WITH_DUPLICATED_VOLUME"]["VALUE"] = $this->checkGoodsWithRepeatingVolumeInName();

        $this->arResult["GOODS_WITHOUT_DESCRIPTION"]["NAME"] = "Активные товары без детального описания";
        $this->arResult["GOODS_WITHOUT_DESCRIPTION"]["VALUE"] = $this->checkGoodsWithoutDescription();

        $this->arResult["GOODS_WITHOUT_PICTURE"]["NAME"] = "Активные товары без картинок";
        $this->arResult["GOODS_WITHOUT_PICTURE"]["VALUE"] = $this->checkGoodsWithoutPicture();

        // $this->arResult["GOODSWITHOUTBARCODE"]["NAME"] = "Активные товары без штрихкода";
        // $this->arResult["GOODSWITHOUTBARCODE"]["VALUE"] = $this->checkGoodsWithoutBarcode();

        $this->arResult["GOODS_WITHOUT_VOLUME"]["NAME"] = "Активные товары без объема";
        $this->arResult["GOODS_WITHOUT_VOLUME"]["VALUE"] = $this->checkGoodsWithoutVolume();

        $this->arResult["BRANDS_WITHOUT_DESCRIPTION"]["NAME"] = "Бренды с пустым описанием";
        $this->arResult["BRANDS_WITHOUT_DESCRIPTION"]["VALUE"] = $this->checkBrandsWithEmptyDescription();

        /*$this->arResult["GOODS_WITHOUT_MIN_REMAINS"]["NAME"] = "Активные товары без минимального остатка";
        $this->arResult["GOODS_WITHOUT_MIN_REMAINS"]["VALUE"] = $this->checkGoodsWithoutMinRemains();*/

        $this->arResult["GOODS_WITHOUT_SIMILAR"]["NAME"] = "Активные товары без списка (с этим товаров рекомендуют) и (похожие товары)";
        $this->arResult["GOODS_WITHOUT_SIMILAR"]["VALUE"] = $this->checkGoodsWithoutSimilar();

        $this->arResult["GOODS_IN_STOCK_IN_ARCHIVE_SECTION"]["NAME"] = "Товары в архиве с положительным остатком";
        $this->arResult["GOODS_IN_STOCK_IN_ARCHIVE_SECTION"]["VALUE"] = $this->checkGoodsInStockInArchiveSection();

        $this->arResult["GOODS_WITHOUT_SCOPE_OF_APPLICATION"]["NAME"] = "Активные товары, где не заполнена область применения";
        $this->arResult["GOODS_WITHOUT_SCOPE_OF_APPLICATION"]["VALUE"] = $this->checkGoodsWithoutScopeOffApplication();

        $this->arResult["GOODS_WITHOUT_COMPONENTS"]["NAME"] = "Активные товары, где не заполнен компонент";
        $this->arResult["GOODS_WITHOUT_COMPONENTS"]["VALUE"] = $this->checkGoodsWithoutComponent();

        $this->arResult["GOODS_WITHOUT_CONTENTS"]["NAME"] = "Активные товары, где не заполнен состав";
        $this->arResult["GOODS_WITHOUT_CONTENTS"]["VALUE"] = $this->checkGoodsWithoutContents();

        $this->arResult["GOODS_WITHOUT_SKIN_TYPES"]["NAME"] = "Активные товары, где не заполнен тип кожи";
        $this->arResult["GOODS_WITHOUT_SKIN_TYPES"]["VALUE"] = $this->checkGoodsWithoutSkinTypes();

        $this->arResult["SECTIONS_WITHOUT_DESCRIPTION"]["NAME"] = "У всех активных разделов первого и второго уровня есть описания";
        $this->arResult["SECTIONS_WITHOUT_DESCRIPTION"]["VALUE"] = $this->checkSectionsWithoutDescription();

        $this->arResult["GOODS_WITH_WRONG_SYMBOLS_IN_NAME"]["NAME"] = "В названии товаров нет запрещенных символов";
        $this->arResult["GOODS_WITH_WRONG_SYMBOLS_IN_NAME"]["VALUE"] = $this->checkGoodsWithWrongSymbolsInName();
        

        usort($this->arResult, function ($a, $b) {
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
    public static function checkGoodsWithWrongSymbolsInName()
    {
        $arItems = [];

        $dbProducts = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID], false, false, ['ID', 'IBLOCK_ID', 'NAME']);
        while ($arProduct = $dbProducts->Fetch()) {

            if(!preg_match("/^[\w\p{N}&\'\’\-\,:\.\+\№\(\)\%\*\/\[\]\"\#\! ]+$/", $arProduct['NAME'])) {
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
     * Получить неопублкиованные комментарии
     * @return array
     */
    public static function checkUnpublishedComments() {
        $arItems = [];
        $dbComments = CIBlockElement::GetList(['DATE_CREATE' => 'ASC'], ['IBLOCK_ID' => REVIEWS_IBLOCK_ID, 'ACTIVE' => 'N'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'PROPERTY_OBJECT.NAME']);
        while($arComment = $dbComments->Fetch()) {
            $productName = '';
            if(!empty($arComment['PROPERTY_OBJECT_NAME'])) {
                $productName .= ' [' . $arComment['PROPERTY_OBJECT_NAME'] . ']';
            }

            $arItems[] = ['name' => $arComment['NAME'] . $productName, 'url' => CIBlock::GetAdminElementEditLink($arComment['IBLOCK_ID'], $arComment['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];

        return $result;
    }


    /**
     * Активные Товары без розничных цен
     * @return array
     */
    public static function checkGoodsWithoutPrice()
    {
        $arItems = [];

        $dbProducts = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID, "ACTIVE" => "Y", '!SECTION_ID' => [167]], false, false, ['ID', 'IBLOCK_ID', 'NAME']);
        while ($arProduct = $dbProducts->Fetch()) {

            $arPrice = CCatalogProduct::GetOptimalPrice($arProduct['ID']);
            if ($arPrice['PRICE']['PRICE'] == 0.0 || empty($arPrice)) {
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
     * Бренды с пустым описанием
     * @return array
     */
    public static function checkBrandsWithEmptyDescription()
    {
        $arItems = [];

        $dbBrands = CIBlockElement::GetList([], ['IBLOCK_ID' => BRANDS_IBLOCK_ID, "ACTIVE" => "Y", "DETAIL_TEXT" => false], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'DETAIL_TEXT']);
        while ($arBrand = $dbBrands->Fetch()) {
            $arItems[] = ['name' => $arBrand['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arBrand['IBLOCK_ID'], $arBrand['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];

        return $result;
    }

    /**
     * Товары с положительным остатком в разделе Архив
     * @return array
     */
    public static function checkGoodsInStockInArchiveSection()
    {
        $arItems = [];

        $dbProducts = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID, "SECTION_ID" => [152], ">QUANTITY" => 0], false, false, ['ID', 'IBLOCK_ID', 'NAME']);
        while ($arProduct = $dbProducts->Fetch()) {
            $arItems[] = ['name' => $arProduct['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arProduct['IBLOCK_ID'], $arProduct['ID'])];
        }
        $result = [
            'isSuccess' => empty($arItems),
            'items' => $arItems
        ];

        return $result;
    }

    /**
     * Товары с дублирующимся свойством Объем в Наименовании
     * @return array
     */
    public static function checkGoodsWithRepeatingVolumeInName()
    {
        $arItems = [];

        $dbProducts = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID, '!PROPERTY_VOLUME' => false, "PROPERTY_NOT_CHECK_VOLUME_IN_NAME" => false], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'PROPERTY_VOLUME']);
        while ($arProduct = $dbProducts->Fetch()) {
            if (intval($arProduct['PROPERTY_VOLUME_VALUE']) > 0) {

                $ipropTemplates = new \Bitrix\Iblock\InheritedProperty\ElementTemplates(GOODS_IBLOCK_ID, $arProduct['ID']);
                $arProduct['SEO_TEMPLATES']  = $ipropTemplates->findTemplates();
                if (strpos($arProduct['NAME'], (string)intval($arProduct['PROPERTY_VOLUME_VALUE'])) && strpos($arProduct['SEO_TEMPLATES']['ELEMENT_META_TITLE']['TEMPLATE'], "this.property.VOLUME")) {
                    $arItems[] = ['name' => $arProduct['NAME'], 'url' => CIBlock::GetAdminElementEditLink($arProduct['IBLOCK_ID'], $arProduct['ID'])];
                }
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
    public static function checkGoodsWithoutDescription()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "DETAIL_TEXT" => false, "!SECTION_ID" => [167]];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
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
    public static function checkGoodsWithoutPicture()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = [
            "IBLOCK_ID" => GOODS_IBLOCK_ID,
            "ACTIVE" => "Y",
            "DETAIL_PICTURE" => false,
            "!IBLOCK_SECTION_ID" => [167],
            "PROPERTY_NOT_CHECK_DETAIL_PICTURE" => false
        ];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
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
    public static function checkGoodsWithoutBarcode()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_BARCODE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
            $arFields = $ob->GetFields();
            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while ($arSection = $dbSections->Fetch()) {
                if (in_array($arSection['ID'], [135])) {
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
    public static function checkGoodsWithoutVolume()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_VOLUME" => false, "PROPERTY_NOT_CHECK_VOLUME" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
            $arFields = $ob->GetFields();

            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while ($arSection = $dbSections->Fetch()) {
                if (in_array($arSection['ID'], [110, 111, 154, 167, 171, 172, 173, 174, 175])) {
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
    public static function checkGoodsWithoutMinRemains()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_MIN_REMAINS" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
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
    public static function checkGoodsWithoutSimilar()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = [
            "IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "GLOBAL_ACTIVE" => "Y", "PROPERTY_EXPANDABLES" => false, "PROPERTY_ASSOCIATED" => false,
            "!SECTION_ID" => [111, 167,]
        ];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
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
     * Имя товара, где не заполнен тип кожи для всех разделов кроме: Патчи, Архив, Подарочные сертификаты, Аксессуары, Для волос, Для тела
     * @return array
     */
    public static function checkGoodsWithoutSkinTypes()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "IBLOCK_SECTION_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "SECTION_GLOBAL_ACTIVE" => "Y", "PROPERTY_TIP_KOJI" => false, 'PROPERTY_NOT_CHECK_SKIN_TYPE' => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
            $arFields = $ob->GetFields();
            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while ($arSection = $dbSections->Fetch()) {
                if (in_array($arSection['ID'], [106, 107, 109, 110, 111, 120, 136, 137, 138, 141, 142, 145, 146, 147, 148, 149, 150, 151, 152, 154, 156, 160, 161, 162, 163, 164, 167, 169, 172, 173, 174, 175])) {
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
     * Имя товара, где не заполнена область применения для всех разделов кроме: Патчи, Архив, Подарочные сертификаты, Аксессуары, Для волос, Для тела
     * @return array
     */
    public static function checkGoodsWithoutScopeOffApplication()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "IBLOCK_SECTION_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_SCOPE_VALUE" => false, "PROPERTY_NOT_CHECK_SCOPE" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
            $arFields = $ob->GetFields();
            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while ($arSection = $dbSections->Fetch()) {
                if (in_array($arSection['ID'], [106, 107, 108, 109, 110, 112, 113, 114, 115, 123, 136, 137, 138, 141, 142, 145, 146, 147, 148, 149, 150, 151, 152, 154, 167, 169])) {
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
     * Имя товара, где не заполнены компоненты
     * @return array
     */
    public static function checkGoodsWithoutComponent()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "IBLOCK_SECTION_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_COMPONENTS" => false, 'PROPERTY_NOT_CHECK_COMPONENTS' => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
            $arFields = $ob->GetFields();
            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while ($arSection = $dbSections->Fetch()) {
                if (in_array($arSection['ID'], [106, 107, 108, 109, 112, 111, 113, 114, 115, 116, 117, 123, 124, 152, 154, 171, 172, 173, 174, 175])) {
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
     * Имя товара, где не заполнен состав
     * @return array
     */
    public static function checkGoodsWithoutContents()
    {
        $arItems = [];

        $arSelect = ["ID", "IBLOCK_ID", "IBLOCK_SECTION_ID", "NAME", 'DETAIL_PAGE_URL'];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "PROPERTY_CONTENTS" => false, "PROPERTY_NOT_CHECK_CONTENTS" => false];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $res->GetNextElement()) {
            $arFields = $ob->GetFields();
            $dbSections = CIBlockElement::GetElementGroups($arFields['ID']);
            while ($arSection = $dbSections->Fetch()) {
                if (in_array($arSection['ID'], [111, 154, 167])) {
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
    public static function checkArticlesLong()
    {
        $dateLong = 7;
        $arSelect = ["ID", "IBLOCK_ID", "NAME", "DETAIL_PAGE_URL", "DATE_CREATE"];
        $arFilter = ["IBLOCK_ID" => 21, "ACTIVE" => "Y", ">=DATE_CREATE" => date($GLOBALS['DB']->DateFormatToPHP(CSite::GetDateFormat("FULL")), mktime(0, 0, 0, date('m'), date('d') - $dateLong, date('Y')))];
        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);

        while ($ob = $res->GetNextElement()) {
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
    public static function checkOrdersCompletedUnpaid()
    {
        $arItems = [];

        $arSelect = ["ID"];
        $arFilter = ["PAYED" => "N", "STATUS_ID" => "F", '>DATE_INSERT' => date('d.m.Y', strtotime('-1 month'))];
        $db_sales = CSaleOrder::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $db_sales->Fetch()) {
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID=' . $ob['ID']];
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
    public static function checkOrdersCompletedUnloaded()
    {
        $arItems = [];

        $arSelect = ["ID"];
        $arFilter = ["DEDUCTED" => "N", "STATUS_ID" => "F", '>DATE_INSERT' => date('d.m.Y', strtotime('-1 month'))];
        $db_sales = CSaleOrder::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $db_sales->Fetch()) {
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID=' . $ob['ID']];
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
    public static function checkOrdersIncorrectSum()
    {
        $arItems = [];

        $arSelect = ["ID"];
        $arFilter = ["PAYED" => "N", "STATUS_ID" => "F", ">SUM_PAID" => 0, '>DATE_BILL' => date('d.m.Y', strtotime('-3 month'))];
        $db_sales = CSaleOrder::GetList([], $arFilter, false, false, $arSelect);
        while ($ob = $db_sales->Fetch()) {
            $arItems[] = ['name' => $ob['ID'], 'url' => '/bitrix/admin/sale_order_view.php?ID=' . $ob['ID']];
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
    public static function checkSectionsWithoutDescription()
    {
        $arItems = [];

        $arSelect = [];
        $arFilter = ["IBLOCK_ID" => GOODS_IBLOCK_ID, "ACTIVE" => "Y", "<=DEPTH_LEVEL" => 2, "DESCRIPTION" => false];
        $res_section = CIBlockSection::GetList([], $arFilter, false, $arSelect, false);
        while ($ob = $res_section->GetNextElement()) {
            $arFields = $ob->GetFields();
            if (empty($arFields['DESCRIPTION']) == true) {
                $arItems[] = ['name' => $arFields['NAME'], 'url' => '/bitrix/admin/iblock_section_edit.php?IBLOCK_ID=2&type=catalog&lang=ru&ID=' . $arFields['ID']];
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
    public static function checkOrdersWithoutReceipts()
    {
	    $paySystemId = array_column(
			\Bitrix\Sale\PaySystem\Manager::getList([
			    'filter' => ['CAN_PRINT_CHECK' => 'Y' , 'ACTIVE' => 'Y'],
			    'select' => ['ID'],
		    ])->fetchAll(),
		    'ID'
	    );

        $dbPayments = \Bitrix\Sale\PaymentCollection::getList([
			'select' => ['ORDER_ID'],
	        'filter' => [
				'PAID' => 'Y',
		        'PAY_SYSTEM_ID' => $paySystemId,
		        '>DATE_BILL' => date('d.m.Y', strtotime('-1 month')),
	        ]
        ]);

	    $arItems = [];
	    while ($arPayment = $dbPayments->fetch()) {
            $dbChecks = \Bitrix\Sale\Cashbox\Internals\CashboxCheckTable::getList([
				'select' => ['ID'],
	            'filter' => ['ORDER_ID' => $arPayment['ORDER_ID']],
            ]);
            if (!$dbChecks->SelectedRowsCount()) {
                $arItems[] = [
					'name' => $arPayment['ORDER_ID'],
	                'url' => '/bitrix/admin/sale_order_view.php?ID=' . $arPayment['ORDER_ID'],
                ];
            }
        }

	    return [
            'isSuccess' => empty($arItems),
            'items' => $arItems,
        ];
    }
}
