<?php

IncludeModuleLangFile(__FILE__);
global $USER;
if(WL\SnailShop::userIsStaff())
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
				'text'        => "Продажи сотрудников за период (2023)",
				'title'       => "Продажи сотрудников за период (2023)",
				'url'         => 'wl_orders_salary_2023.php' . $salary_filter,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_orders_salary.php"),
			),
			5 => Array(
				'sort'        => 100,
				'text'        => "Способы оплаты за период",
				'title'       => "Способы оплаты за период",
				'url'         => 'wl_payments.php' . $payment_filter,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_payments.php"),
			),
            6 => Array(
				'sort'        => 100,
				'text'        => "Способы доставки за период",
				'title'       => "Способы доставки за период",
				'url'         => 'wl_deliveries.php' . $payment_filter,
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_deliveries.php"),
			),
            7 => Array(
                'sort'        => 100,
                'text'        => "Инвентаризация",
                'title'       => "Инвентаризация",
                'url'         => 'wl_inventorisation.php',
                'module_id'	  => 'custom.reports',
                'more_url'    => Array("wl_inventorisation.php"),
            ),
            8 => Array(
                'sort'        => 100,
                'text'        => "Отчет по предельному количеству товара",
                'title'       => "Отчет по предельному количеству товара",
                'url'         => 'wl_maximum_quantity_goods.php',
                'module_id'	  => 'custom.reports',
                'more_url'    => Array("wl_maximum_quantity_goods.php"),
            ),
			9 => Array(
                'sort'        => 100,
                'text'        => "Накопительные скидки покупателей",
                'title'       => "Накопительные скидки покупателей",
                'url'         => 'wl_user_cumulative_discounts.php',
                'module_id'	  => 'custom.reports',
                'more_url'    => Array("wl_user_cumulative_discounts.php"),
            ),
			10 => Array(
                'sort'        => 100,
                'text'        => "Самые комментируемые товары",
                'title'       => "Самые комментируемые товары",
                'url'         => 'wl_most_commented_products.php',
                'module_id'	  => 'custom.reports',
                'more_url'    => Array("wl_most_commented_products.php"),
            ),
            11 => Array(
                'sort'        => 110,
                'text'        => "История цен",
                'title'       => "История цен",
                'url'         => 'wl_history_price.php',
                'module_id'	  => 'wl.snailshop',
                'more_url'    => Array("wl_history_price.php"),
            ),
            12 => Array(
                'sort'        => 120,
                'text'        => "Установка розничных цен",
                'title'       => "Установка розничных цен",
                'url'         => 'wl_purchase_price.php',
                'module_id'	  => 'wl.snailshop',
                'more_url'    => Array("wl_purchase_price.php"),
            ),
            13 => Array(
                'sort'        => 120,
                'text'        => "Продажи за период",
                'title'       => "Продажи за период",
                'url'         => 'wl_sales_for_the_period.php',
                'module_id'	  => 'wl.snailshop',
                'more_url'    => Array("wl_sales_for_the_period.php"),
            ),
            14 => Array(
                'sort'        => 120,
                'text'        => "[Рулетка] Список победителей",
                'title'       => "[Рулетка] Список победителей",
                'url'         => 'wl_roulete_winners.php',
                'module_id'	  => 'wl.snailshop',
                'more_url'    => Array("wl_roulete_winners.php"),
            ),
            15 => Array(
                'sort'        => 120,
                'text'        => "Средний чек и кол-во товара за период",
                'title'       => "Продажи за период",
                'url'         => 'wl_median_check_for_the_period.php',
                'module_id'	  => 'wl.snailshop',
                'more_url'    => Array("wl_median_check_for_the_period.php"),
            ),
			16 => Array(
				'sort'        => 130,
				'text'        => "Дисбаланс товаров на складах",
				'title'       => "Дисбаланс товаров на складах",
				'url'         => 'wl_store_products_disbalance.php',
				'module_id'	  => 'custom.reports',
				'more_url'    => Array("wl_store_products_disbalance.php"),
			),
		)
	);

    $aMenu[] = [
        'parent_menu' => 'global_menu_marketing',
        'sort'        => 600,
        'text'        => "Маркетинговые инструменты Facebook",
        'title'       => "Маркетинговые инструменты Facebook",
        'icon'        => 'cb_audience_facebook',
        'page_icon'   => 'cb_audience_facebook',
        'items_id'    => 'cb_marketing_tools',
        'module_id'	  => 'wl.snailshop',
        'items'       => array(
            0 => Array(
                'sort'        => 100,
                'text'        => "Пользователи не совершавшие заказы N дней",
                'title'       => "Пользователи не совершавшие заказы N дней",
                'url'         => 'cb_audience_facebook.php',
                'module_id'	  => 'wl.snailshop',
                'icon'        => '',
            ),
			1 => Array(
                'sort'        => 200,
                'text'        => "Пользователи с брошенными корзинами",
                'title'       => "Пользователи с брошенными корзинами",
                'url'         => 'cb_abandonedcart_facebook.php',
                'module_id'	  => 'wl.snailshop',
                'icon'        => '',
            ),
        )
    ];

}

return !empty($aMenu) ? $aMenu : false;