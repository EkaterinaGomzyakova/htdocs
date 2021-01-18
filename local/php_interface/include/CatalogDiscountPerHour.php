<?php

use Bitrix\Main\Loader;
Loader::includeModule('catalog');

AddEventHandler("sale", "OnCondSaleControlBuildList", Array("CatalogCondCtrlTimeRange", "GetControlDescr"));//корзина
AddEventHandler("catalog", "OnCondCatControlBuildList", Array("CatalogCondCtrlTimeRange", "GetControlDescr"));//каталог

class CatalogCondCtrlTimeRange extends CGlobalCondCtrlComplex
{
	private static $timeStart = 10;
	private static $timeEnd = 11;
    public static function GetClassName()
    {
        return __CLASS__;
    }
    /**
     * @return string|array
     */
    public static function GetControlID()
    {
        return array('CondTime');
    }

    public static function GetControlShow($arParams)
    {
        $arControls = static::GetControls();
        $arResult = array(
            'controlgroup' => true,
            'group' =>  false,
            'label' => 'Диапазоны',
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

    /**
     * @param bool|string $strControlID
     * @return bool|array
     */
    public static function GetControls($strControlID = false)
    {
		$arTimeRanges[self::$timeStart . self::$timeEnd] = self::$timeStart . ":00 - " . self::$timeEnd . ":00";
		
        $arControlList = array(
			'CondTime' => array(
				'ID' => 'CondTime',
				'FIELD' => 'TIME_ID',
				'FIELD_TYPE' => 'int',
				'LABEL' => 'Диапазон времени активности',
				'PREFIX' => 'Диапазон времени активности',
				'LOGIC' => static::GetLogic(array(BT_COND_LOGIC_EQ, BT_COND_LOGIC_NOT_EQ)),
				'JS_VALUE' => array(
					'type' => 'select',
					'multiple' => 'N',
					'values' => $arTimeRanges,
					'show_value' => 'Y'
				),
				'PHP_VALUE' => array(
					'VALIDATE' => 'list'
				)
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
        $resultValues = array();
        $arValues = false;
		
		if($arOneCondition['logic']=='Equal')
		{
			$logic='true';
		}
		else
		{
			$logic='false';
		}
		
		$timeArrStr = 'Array(';
		foreach($arOneCondition["value"] as $k => $v){
			$timeArrStr .= "$k=>$v,";
		}
		$timeArrStr .= ')';
		
		$strResult  = '(CatalogCondCtrlTimeRange::checkTime($arProduct,'.$timeArrStr.'))=='.$logic;

        return  $strResult;		
		
    }	
	/**
	* @param array|array
	* @return bool
	*/
	public static function checkTime($arProduct,$arrTime=array())
	{
        if(strtotime(date('H:i:00')) > strtotime(self::$timeStart . ":00:00") && strtotime(date('H:i:00')) < strtotime(self::$timeEnd . ":00:00")) {
            return true;
        }
        return false;
	}
}
?>