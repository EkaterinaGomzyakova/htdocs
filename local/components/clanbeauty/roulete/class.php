<?php

namespace Clanbeauty;

use CIBlockElement;
use CModule;
use CCatalogProduct;
use CSite;
use CSaleOrder;
use CIBlockSection;
use CBitrixComponent;
use CIBlock;


class Roulete extends CBitrixComponent
{
    public function executeComponent()
    {
        CModule::IncludeModule("iblock");
        
        $this->arResult['PRIZES'] = $this->getPrizes();

        $arPlayingUsers = $this->getPlayingUsers();


    }

    private function getPrizes() {
        $arPrizes = [];
        $dbPrizes = \CIBlockElement::GetList(['SORT' => 'ASC'], ['IBLOCK_ID' => $this->arParams['IBLOCK_ID'], 'ACTIVE' => 'Y', '>PROPERTY_COUNT_PRODUCTS' => 0], false, false, ['ID', 'NAME', 'COLOR']);
        while($arPrize = $dbPrize->Fetch()) {
            $arPrizes[$arPrize['ID']] = $arPrize;
        }

        return $arPrizes;
    }

    private function getPlayingUsers() {
        CModule::IncludeModule("sale");

        $dateFrom = '01.10.2022'; //get from settings
        $sumFrom = 5_000; //get from settings

        $arUserOrders = [];
        $dbOrders = \CSaleOrder::GetList([], ['>=DATE_STATUS' => $dateFrom, 'STATUS' => 'F', 'PAYED' => 'Y', '>=SUM_PAID' => $sumFrom], false, false, ['ID', 'USER_ID']);
        while($arOrder = $dbOrders->Fetch()) {
            $arUserOrders[$arOrder['USER_ID']][] = $arOrder['ID']
            
        }

    }

    $this->includeComponentTemplate();
}