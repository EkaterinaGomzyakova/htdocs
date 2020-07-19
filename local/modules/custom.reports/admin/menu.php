<?php

IncludeModuleLangFile(__FILE__);
global $USER;
if($USER->isAdmin())
{
	$aMenu = array();
	$salary_filter = '?set_filter=Y&filter_status_date_from_FILTER_PERIOD=month&filter_status_date_from_FILTER_DIRECTION=current&filter_status_date_from='.date('01.m.Y');
	$aMenu[] = array(
		'parent_menu' => 'global_menu_store',
		'sort'        => 600,
		'text'        => "Дополнительные отчеты",
		'title'       => "Дополнительные отчеты",
		'icon'        => 'sale_menu_icon_statistic',
		'page_icon'   => 'sale_menu_icon_statistic',
		'items_id'    => 'menu_wl',
		'module_id'	  => 'custom.reports',
		'items'       => array(
			0 => Array(
				'sort'        => 100,
				'text'        => "Купоны, примененные в заказах",
				'title'       => "Купоны, примененные в заказах",
				'url'         => 'wl_order_coupons.php?lang='.LANG,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_order_coupons.php"),
			),
			1 => Array(
				'sort'        => 100,
				'text'        => "История складских остатков",
				'title'       => "История складских остатков",
				'url'         => 'wl_products_quantity.php?lang='.LANG,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_products_quantity.php"),
			),
			2 => Array(
				'sort'        => 100,
				'text'        => "Сравнение отгрузок и заказов",
				'title'       => "Сравнение отгрузок и заказов",
				'url'         => 'wl_shipments.php?lang='.LANG,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_shipments.php"),
			),
			3 => Array(
				'sort'        => 100,
				'text'        => "Продажи сотрудников за период",
				'title'       => "Продажи сотрудников за период",
				'url'         => 'wl_orders_salary.php' . $salary_filter,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_orders_salary.php"),
			),
		)
	);
}

return !empty($aMenu) ? $aMenu : false;
?>