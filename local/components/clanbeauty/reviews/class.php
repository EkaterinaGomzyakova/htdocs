<?php

    namespace Clanbeauty;

    use Bitrix\Main\Loader;
    use Bitrix\Sale\Basket;
    use Bitrix\Sale\Order;
    use CBitrixComponent;
    use CCatalogProduct;
    use CFile;
    use CIBlockElement;

    class ShoppingListComponent extends CBitrixComponent
    {
        public function executeComponent()
        {
            global $USER;
            Loader::includeModule('iblock');
            Loader::includeModule('sale');
            Loader::includeModule('product');
            if (!$USER->IsAuthorized()) {
                ShowError('Äëÿ äîñòóïà ê ñïèñêó ïîêóïîê òðåáóåòñÿ àâòîðèçàöèÿ');
            }
            $orders = Order::getList([
                'filter' => ['USER_ID' => $USER->GetID(), 'STATUS_ID' => 'F'],
                'select' => ['ID', 'DATE_INSERT'],
                'order' => ['ID' => 'DESC']
            ])->fetchAll();

            $ordersID = array_column($orders, 'ID');

            $basketItems = Basket::getList([
                'select' => ['PRODUCT_ID', 'ORDER_ID'],
                'filter' => ['ORDER_ID' => $ordersID],
                'order' => ['ID' => 'DESC']
            ])->fetchAll();


            $uniqueUserProducts = array_unique(array_column($basketItems, 'PRODUCT_ID'));

            $arProductWithÑomment = [];

            $arSelect = array(
                "ID",
                "IBLOCK_ID",
                "NAME",
                "DATE_ACTIVE_FROM",
                "PROPERTY_*");
            $arFilter = array("IBLOCK_ID" => 32, "PROPERTY_USER" => $USER->GetID());
            $res = CIBlockElement::GetList(array(), $arFilter, false, array("nPageSize" => 50), $arSelect);
            while ($ob = $res->GetNextElement()) {
                $arFields = $ob->GetFields();
                $arProps = $ob->GetProperties();
                $arProductWithÑomment[] = $arProps["OBJECT"]["VALUE"];
            }

            $arProductWithoutÑomment = array_diff($uniqueUserProducts, $arProductWithÑomment);

            $this->arResult['PRODUCTS_WITHOUT_COMMENT_ID'] = $arProductWithoutÑomment;

            if(empty($this->arResult['PRODUCTS_WITHOUT_COMMENT_ID'])){
                $this->arResult['PRODUCTS_WITHOUT_COMMENT_ID'] = false;
            }

            $this->includeComponentTemplate();
        }
    }