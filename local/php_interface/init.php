<?

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/const.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/const.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/CatalogActionDiscount.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/CatalogActionDiscount.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/fillBarcodeProperty.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/fillBarcodeProperty.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/addWatermark.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/addWatermark.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/orderAdminTweaks.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/orderAdminTweaks.php';
}
AddEventHandler('main', 'OnAdminContextMenuShow', 'OrderDetailAdminContextMenuShow');
Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'sale',
    'onSalePaySystemRestrictionsClassNamesBuildList',
    'myPayFunction'
);

function myPayFunction() {
    return new \Bitrix\Main\EventResult(
        \Bitrix\Main\EventResult::SUCCESS,
        array(
            '\MyPayRestriction' => '/local/php_interface/include/paymentRestrictions.php',
        )
    );
}

function OrderDetailAdminContextMenuShow(&$items){
    if($_SERVER['PHP_SELF'] == '/bitrix/admin/sale_order_view.php' || $_SERVER['PHP_SELF'] == '/bitrix/admin/sale_order_edit.php'){
        CUtil::InitJSCore(array('window'));
        $script_string = "$.get('/local/ajax/get-order-info.php', {order_id: ".$_REQUEST['ID']."}, function(response){
            var Dialog = new BX.CDialog({title: \"Сообщение курьеру\",content: response,icon: 'head-block',resizable: true,draggable: true,height: '168',width: '400',buttons: [BX.CDialog.btnClose]}); Dialog.Show();
        })";
        $items[] = array(
            "TEXT"=>"Сообщение курьеру",
            "LINK"=>"javascript:". $script_string ,
            "TITLE"=>"Сформировать сообщение курьеру",
        );
    }
}