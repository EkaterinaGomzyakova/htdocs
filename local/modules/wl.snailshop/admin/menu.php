<?defined('B_PROLOG_INCLUDED') and (B_PROLOG_INCLUDED === true) or die();
IncludeModuleLangFile(__FILE__);
$aMenu = [];
$aMenu[] = [
    'parent_menu' => 'global_menu_store',
    'sort'        => 600,
    'text'        => "Маркетинговые инструменты",
    'title'       => "Маркетинговые инструменты",
    'icon'        => 'sale_menu_icon_statistic',
    'page_icon'   => 'sale_menu_icon_statistic',
    'items_id'    => 'cb_marketing_tools',
    'module_id'	  => 'wl.snailshop',
    'items'       => array(
        [
            'sort'        => 100,
            'text'        => "Купоны, примененные в заказах",
            'title'       => "Купоны, примененные в заказах",
            'url'         => 'wl_order_coupons.php?lang=',
            'module_id'	  => 'wl.snailshop',
            'more_url'    => Array("wl_order_coupons.php"),
        ],
        [
            'sort'        => 110,
            'text'        => "История цен",
            'title'       => "История цен",
            'url'         => 'wl_history_price.php',
            'module_id'	  => 'wl.snailshop',
            'more_url'    => Array("wl_history_price.php"),
        ],
    )
];
