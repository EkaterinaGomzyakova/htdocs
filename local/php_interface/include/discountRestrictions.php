<?php

use Bitrix\Main\Loader;
Loader::includeModule('catalog');

AddEventHandler("sale", "OnCondSaleControlBuildList", Array("CatalogCondCtrlOrderSum", "GetControlDescr"));
AddEventHandler("catalog", "OnCondCatControlBuildList", Array("CatalogCondCtrlOrderSum", "GetControlDescr"));

class CatalogCondCtrlOrderSum extends CGlobalCondCtrlComplex
{
    public static function GetClassName()
    {
        return __CLASS__;
    }


    public static function GetControlID()
    {
        return array('CondOrderSum');
    }

    public static function GetControlShow($arParams)
    {
        $arControls = static::GetControls();
        $arResult = array(
            'controlgroup' => true,
            'group' =>  false,
            'label' => 'Условие',
            'showIn' => static::GetShowIn($arParams['SHOW_IN_GROUPS']),
            'children' => array()
        );
        foreach ($arControls as &$arOneControl)
        {
            $arResult['children'][] = array(
                'controlId' => $arOneControl['ID'],
                'group' => false,
                'label' => $arOneControl['LABEL'],
                'showIn' => static::GetShowIn($arParams['SHOW_IN_GROUPS']),
                'control' => array(
                    array(
                        'id' => 'prefix',
                        'type' => 'prefix',
                        'text' => $arOneControl['PREFIX']
                    ),
                    static::GetLogicAtom($arOneControl['LOGIC']),
                    static::GetValueAtom($arOneControl['JS_VALUE'])
                )
            );
        }
        if (isset($arOneControl))
            unset($arOneControl);

        return $arResult;
    }

    public static function GetControls($strControlID = false)
    {
		$arPreviousOrderSum['123123'] = "= 0";
		
        $arControlList = array(
			'CondOrderSum' => array(
				'ID' => 'CondOrderSum',
				'FIELD' => 'TIME_ID',
				'FIELD_TYPE' => 'int',
				'LABEL' => 'Сумма оплаченных заказов',
				'PREFIX' => 'Сумма оплаченных заказов',
				'LOGIC' => static::GetLogic(array(BT_COND_LOGIC_EQ)),
				'JS_VALUE' => array(
					'type' => 'input',
				),
				'PHP_VALUE' => ''
			),
        );

        foreach ($arControlList as &$control)
        {
            if (!isset($control['PARENT']))
                $control['PARENT'] = true;

            $control['MULTIPLE'] = 'N';
        }
        unset($control);

        if ($strControlID === false)
        {
            return $arControlList;
        }
        elseif (isset($arControlList[$strControlID]))
        {
            return $arControlList[$strControlID];
        }
        else
        {
            return false;
        }
    }
    
    public static function Generate($arOneCondition, $arParams, $arControl, $arSubs = false)
    {
        $strResult = '';
		
		if($arOneCondition['logic']=='Equal')
		{
			$logic='true';
		}
		else
		{
			$logic='false';
		}
		
		$strResult  = '(CatalogCondCtrlOrderSum::checkOrderSum($arProduct, '.$arOneCondition["value"].'))=='.$logic;

        return  $strResult;		
		
    }	

	public static function checkOrderSum($arProduct, $arCondition=array())
	{
        global $USER;

        $userId = $USER->getId();
        $orderSumByUser = 0;

        if(intval($userId) > 0) {
            $filter = [
                'USER_ID' => $userId,
            ];
    
            $rsBuyerStatistic = \Bitrix\Sale\Internals\BuyerStatisticTable::getList([
                'select' => ['USER_ID', 'LAST_ORDER_DATE', 'SUM_PAID'],
                'count_total' => false,
                'filter' => $filter,
                'limit' => "1",
            ]);
            $arBuyerStatistic = $rsBuyerStatistic->fetchAll();
            $orderSumByUser = $arBuyerStatistic[0]['SUM_PAID'];
        } else {
            $orderSumByUser = 0;
        }

        if($orderSumByUser <= $arCondition) {
            return true;
        } else {
            return false;
        }
	}
}