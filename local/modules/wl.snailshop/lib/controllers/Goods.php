<?php
namespace SnailShop\Controller;


use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Controller;
use \Bitrix\Catalog\Model\Product;
use WL\SnailShop;


class Goods extends Controller
{
    public function configureActions(): array
    {
        return [
            'flushReserve' => ['prefilters' => [
                new Csrf(),
                new Authentication()
            ]],
        ];
    }

    function flushReserveAction(int $productId)
    {
        \CModule::IncludeModule("wl.snailshop");

        if (!SnailShop::userIsStaff()) {
            throw new Exception('Доступ запрещен');
        }

        \CModule::IncludeModule('catalog');

        $arProduct = Product::getList([
            'filter' => ['ID' => $productId],
            'select' => ['QUANTITY', 'QUANTITY_RESERVED', 'TYPE'],
        ])->fetch();
        if (!$arProduct) {
            throw new \Exception('Товар с ID=' . $productId . ' не найден');
        }


        if($arProduct['TYPE'] == 3 ) {//has SKU
            $dbChildProducts = \CIBlockElement::GetList([], ['PROPERTY_CML2_LINK' => $productId], false, false, ['ID', 'IBLOCK_ID']);
            while($arChildProduct = $dbChildProducts->Fetch()) {
                $arProduct = Product::getList([
                    'filter' => ['ID' => $arChildProduct['ID']],
                    'select' => ['ID', 'QUANTITY', 'QUANTITY_RESERVED'],
                ])->fetch();

                $quantity = (int)$arProduct['QUANTITY'];
                $quantityReserved = (int)$arProduct['QUANTITY_RESERVED'];
                Product::Update($arChildProduct['ID'], [
                    'QUANTITY' => $quantity + $quantityReserved,
                    'QUANTITY_RESERVED' => 0
                ]);
                dump($arProduct);
            }

        } else {
            $quantity = (int)$arProduct['QUANTITY'];
            $quantityReserved = (int)$arProduct['QUANTITY_RESERVED'];
            Product::Update($productId, [
                'QUANTITY' => $quantity + $quantityReserved,
                'QUANTITY_RESERVED' => 0
            ]);
        }
    }
}