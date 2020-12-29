<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if(!$USER->IsAdmin()){
    throw new Exception('Доступ запрещен');
}

$price = \Bitrix\Catalog\PriceTable::getList([
    'filter' => [
        'ID' => $_REQUEST['price_id'],
        'CATALOG_GROUP_ID' => 1
    ],
    'select' => ['PRODUCT_ID', 'PRICE', 'ID']
])->fetch();
if(empty($price)){
    throw new Exception('Цена не найдена');
}

\Bitrix\Catalog\PriceTable::update($_REQUEST['price_id'], ['PRICE' => $_REQUEST['value']]);

echo \Bitrix\Main\Web\Json::encode(['success' => true]);

