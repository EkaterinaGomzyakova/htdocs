<?php

IncludeModuleLangFile(__FILE__);
global $USER;
if($USER->isAdmin())
{
	$aMenu = array();
	$salary_filter = '?set_filter=Y&filter_status_date_from_FILTER_PERIOD=month&filter_status_date_from_FILTER_DIRECTION=current&filter_status_date_from='.date('01.m.Y');
	$order_coupons_filter = '?set_filter=Y&filter_status_date_from_FILTER_PERIOD=month&filter_status_date_from_FILTER_DIRECTION=current&filter_status_date_from='.date('01.m.Y').'&by=DATE_INSERT&order=desc';
	$shipments_filter = $salary_filter;
	$payment_filter = $salary_filter;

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
				'url'         => 'wl_order_coupons.php?lang='.$order_coupons_filter,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_order_coupons.php"),
			),
			1 => Array(
				'sort'        => 100,
				'text'        => "История складских остатков",
				'title'       => "История складских остатков",
				'url'         => 'wl_products_quantity.php',
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_products_quantity.php"),
			),
			2 => Array(
				'sort'        => 100,
				'text'        => "Сравнение отгрузок и заказов",
				'title'       => "Сравнение отгрузок и заказов",
				'url'         => 'wl_shipments.php'.$shipments_filter,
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
			4 => Array(
				'sort'        => 100,
				'text'        => "Способы оплаты за период",
				'title'       => "Способы оплаты за период",
				'url'         => 'wl_payments.php' . $payment_filter,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_payments.php"),
			),
            5 => Array(
                'sort'        => 100,
                'text'        => "Инвентаризация",
                'title'       => "Инвентаризация",
                'url'         => 'wl_inventorisation.php',
                'module_id'	  => 'custom.reports',
                'more_url'    => Array("wl_inventorisation.php"),
            ),
            6 => Array(
                'sort'        => 100,
                'text'        => "Отчет по предельному количеству товара",
                'title'       => "Отчет по предельному количеству товара",
                'url'         => 'wl_maximum_quantity_goods.php',
                'module_id'	  => 'custom.reports',
                'more_url'    => Array("wl_maximum_quantity_goods.php"),
            ),
		)
	);

    $aMenu[] = [
        'parent_menu' => 'global_menu_marketing',
        'sort'        => 600,
        'text'        => "Маркетинговые инструменты",
        'title'       => "Маркетинговые инструменты",
        'icon'        => 'cb_marketing_tools',
        'page_icon'   => 'cb_marketing_tools',
        'items_id'    => 'cb_marketing_tools',
        'module_id'	  => 'wl.snailshop',
        'items'       => array(
            0 => Array(
                'sort'        => 100,
                'text'        => "Пользовательская аудитория Facebook",
                'title'       => "Пользовательская аудитория Facebook",
                'url'         => 'cb_audience_facebook.php',
                'module_id'	  => 'wl.snailshop',
                'icon'        => 'cb_audience_facebook',
            ),
        )
    ];

}

return !empty($aMenu) ? $aMenu : false;