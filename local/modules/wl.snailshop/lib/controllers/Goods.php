<?php


namespace SnailShop\Controller;


use Bitrix\Catalog\PriceTable;
use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Controller;
use \Bitrix\Catalog\Model\Product;
use CModule;
use Exception;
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
        if (!SnailShop::userIsShopAdmin()) {
            throw new Exception('Доступ запрещен');
        }

        Cmodule::IncludeModule('catalog');

        $arRes = Product::getList([
            'filter' => ['ID' => $productId],
            'select' => ['QUANTITY', 'QUANTITY_RESERVED'],
        ])->fetch();
        if (!$arRes) {
            throw new Exception('Товар с ID=' . $productId . ' не найден');
        }
        $quantity = (int)$arRes['QUANTITY'];
        $quantityReserved = (int)$arRes['QUANTITY_RESERVED'];
        Product::Update($productId, [
            'QUANTITY' => $quantity + $quantityReserved,
            'QUANTITY_RESERVED' => 0
        ]);
    }
}