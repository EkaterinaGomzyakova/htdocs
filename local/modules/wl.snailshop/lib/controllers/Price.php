<?php


namespace SnailShop\Controller;


use Bitrix\Catalog\PriceTable;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Controller;
use Exception;
use WL\SnailShop;
use WLStaltorg\Tools\DaData;


class Price extends Controller
{
    public function configureActions(): array
    {
        return [
            'updatePrice' => ['prefilters' => [
                new Csrf()
            ]],
        ];
    }

    function updatePriceAction(int $price_id, float $value, int $product_id = 0)
    {
        if (!SnailShop::userIsStaff()) {
            throw new Exception('Доступ запрещен');
        }

        $price = PriceTable::getList([
            'filter' => [
                'ID' => $_REQUEST['price_id'],
                'CATALOG_GROUP_ID' => 1
            ],
            'select' => ['PRODUCT_ID', 'PRICE', 'ID']
        ])->fetch();

        if (empty($price)) {
            \Bitrix\Catalog\Model\Price::add(["PRODUCT_ID" => $_REQUEST['product_id'], "CATALOG_GROUP_ID" => 1, "PRICE" => $_REQUEST['value'], "CURRENCY" => "RUB", "PRICE_SCALE" => $_REQUEST['value']]);
        } else {
            \Bitrix\Catalog\Model\Price::update($_REQUEST['price_id'], ['PRICE' => $_REQUEST['value']]);
        }
        return null;
    }
}