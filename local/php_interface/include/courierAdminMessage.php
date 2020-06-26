<?
AddEventHandler('main', 'OnAdminContextMenuShow', 'OrderDetailAdminContextMenuShow');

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