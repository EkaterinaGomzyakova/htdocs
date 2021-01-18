<?require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");
IncludeModuleLangFile(__FILE__);
$APPLICATION->SetTitle("Пользовательская аудитория Facebook");
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");
\Bitrix\Main\Loader::includeModule('sale');
$gridID = 'cb_facebook_audience';
?>
<div style="display: flex; align-items: center; justify-content: space-between">
    <div>
        <? $APPLICATION->IncludeComponent(
            'bitrix:main.ui.filter',
            '',
            [
                'FILTER_ID' => $gridID,
                'GRID_ID' => $gridID,
                'FILTER' => [
                    ['id' => 'DATE', 'name' => 'Дата последнего заказа', 'type' => 'date'],
                ],
                'ENABLE_LIVE_SEARCH' => false,
                'ENABLE_LABEL' => false
            ]
        ); ?>
    </div>
    <div class="ui-btn-primary">
        <a class="ui-btn-main" style="color: white" download="most_sale_products.xls"
           href="?export_excel=Y&grid_id=<?= $gridID ?>">Выгрузить</a>
    </div>
</div>
