<?php

IncludeModuleLangFile(__FILE__);
global $USER;
if($USER->isAdmin())
{
	$aMenu = array();
	$aMenu[] = array(
		'parent_menu' => 'global_menu_store',
		'sort'        => 600,
		'text'        => "Дополнительные отчеты",
		'title'       => "Дополнительные отчеты",
		'icon'        => 'sale_menu_icon_statistic',
		'page_icon'   => 'sale_menu_icon_statistic',
		'items_id'    => 'menu_adev',
		'module_id'	  => 'adev.reports',
		'items'       => array(
			0 => Array(
				'sort'        => 100,
				'text'        => "Купоны, примененные в заказах",
				'title'       => "Купоны, примененные в заказах",
				'url'         => 'wl_order_coupons.php?lang='.LANG,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_order_coupons.php"),
			),		
		)
	);
}

return !empty($aMenu) ? $aMenu : false;
?>