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


class Roulete extends CBitrixComponent implements \Bitrix\Main\Engine\Contract\Controllerable
{
    private $cookieName = 'roulete_disabled';

    public function executeComponent()
    {
        if ($this->isRouleteActive()) {

            $this->prepareData();

            if (!empty($this->arResult['ORDER_ID']) && count($this->arResult['PRIZES']['ITEMS'])) {
                $this->includeComponentTemplate();
            }
        }
    }

    protected function listKeysSignedParameters()
    {			
        return [
            'IBLOCK_ID',
        ];
    }

    private function prepareData()
    {
        global $USER;

        $userId = $USER->getId();
        $dateFrom = \COption::GetOptionString("wl.snailshop", "roulete_order_date_status", "01.01.3000");
        $sumFrom = \COption::GetOptionString("wl.snailshop", "roulete_order_sum", 2_000);

        $arOrdersByUser = $this->getUserOrders($userId, $dateFrom, $sumFrom);
        $arPrizes = $this->getPrizes();

        $arTotalWinnersOrdersList = [];
        foreach ($arPrizes as $arPrize) {
            if (empty($arPrize['PROPERTIES']['WINNERS']['VALUE'])) {
                continue;
            }

            if (!is_array($arPrize['PROPERTIES']['WINNERS']['VALUE'])) {
                $arPrize['PROPERTIES']['WINNERS']['VALUE'] = [$arPrize['PROPERTIES']['WINNERS']['VALUE']];
            }
            $arTotalWinnersOrdersList = array_merge($arTotalWinnersOrdersList, $arPrize['PROPERTIES']['WINNERS']['VALUE']);
        }
        if (!empty($arTotalWinnersOrdersList) && !empty($arOrdersByUser)) {
            $availableOrder = $this->getAvailableOrder($arOrdersByUser, $arTotalWinnersOrdersList);
        } else {
            return false;
        }

        if (intval($availableOrder) > 0) {
            $this->arResult['ORDER_ID'] = $availableOrder;

            $jsChartData = [];
            foreach ($arPrizes as $arPrize) {
                $color = $arPrize['PROPERTIES']['COLOR']['VALUE'] ? "#" . $arPrize['PROPERTIES']['COLOR']['VALUE'] : "#F1D302";
                $jsChartData[] = ['name' => $arPrize['NAME'], 'probability' => $arPrize['PROPERTIES']['PROBABILITY']['VALUE'], 'id' => $arPrize['ID'], 'code' => $arPrize['CODE'], 'color' => $color];
            }

            $this->arResult['PRIZES']['ITEMS'] = $arPrizes;
            $this->arResult['PRIZES']['JS_DATA'] = $jsChartData;
        }
    }

    private function isRouleteActive()
    {
        global $USER;
        $isRouleteActiveByOption = \COption::GetOptionString("wl.snailshop", "roulete_is_active", "N");
        $isRouleteActiveByCookie = false;
        $isPrizesEnough = false;

        
        if($isRouleteActiveByOption === "Y") {
            $request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
            $isRouleteActiveByCookie = ($request->getCookieRaw($this->cookieName) == false);

            CModule::IncludeModule("iblock");
            $dbPrizes = \CIBlockElement::GetList([], ['IBLOCK_ID' => $this->arParams['IBLOCK_ID'], 'ACTIVE' => 'Y', '!CODE' => "no-prize"]);
            while($obPrize = $dbPrizes->GetNextElement()) {
                $arPrize = [];
                $arPrize['PROPERTIES'] = $obPrize->GetProperties();
                if(count($arPrize['PROPERTIES']['WINNERS']['VALUE']) < $arPrize['PROPERTIES']['COUNT_PRODUCTS']['VALUE']) {
                    $isPrizesEnough = true;
                }
            }
        }

        return ($isRouleteActiveByCookie && $isRouleteActiveByOption === "Y" && $USER->isAuthorized() && $isPrizesEnough);
    }

    private function getPrizes()
    {
        CModule::IncludeModule("iblock");

        $arPrizes = [];
        $dbPrizes = \CIBlockElement::GetList(['SORT' => 'ASC'], ['IBLOCK_ID' => $this->arParams['IBLOCK_ID'], 'ACTIVE' => 'Y']);
        while ($obPrize = $dbPrizes->GetNextElement()) {
            $arPrize = $obPrize->GetFields();
            $arPrize['PROPERTIES'] = $obPrize->GetProperties();

            if ($arPrize['PROPERTIES']['COUNT_PRODUCTS']['VALUE'] == count($arPrize['PROPERTIES']['WINNERS']['VALUE'])) {
                continue;
            }

            $arPrizes[$arPrize['ID']] = $arPrize;
        }

        return $arPrizes;
    }

    private function getUserOrders($userId, $dateFrom, $sumFrom)
    {
        CModule::IncludeModule("sale");

        $arUserOrders = [];
        $dbOrders = \CSaleOrder::GetList([], ['USER_ID' => $userId, '>=DATE_INSERT' => $dateFrom, 'STATUS' => 'F', 'PAYED' => 'Y', '>=SUM_PAID' => $sumFrom], false, false, ['ID']);
        while ($arOrder = $dbOrders->Fetch()) {
            $arUserOrders[] = $arOrder['ID'];
        }

        return $arUserOrders;
    }

    private function getAvailableOrder($arOrdersByUsers, $arTotalWinnersOrdersList)
    {
        $arAvaliableUserOrder = [];
        foreach ($arOrdersByUsers as $userOrderId) {
            if (!in_array($userOrderId, $arTotalWinnersOrdersList)) {
                $arAvaliableUserOrder[] = $userOrderId;
            }
        }

        $availableOrder = false;
        if (!empty($arAvaliableUserOrder)) {
            $availableOrder = current($arAvaliableUserOrder);
        }

        return $availableOrder;
    }

    private function chooseAndSavePrize()
    {
        $chosenPrize = [];
        $probabilitySum = 0;
        foreach ($this->arResult['PRIZES']['JS_DATA'] as $key => $arPrize) {
            $this->arResult['PRIZES']['JS_DATA'][$key]['PROBABILITY_FROM'] = $probabilitySum;
            $probabilitySum += $arPrize['probability'];
            $this->arResult['PRIZES']['JS_DATA'][$key]['PROBABILITY_TO'] = $probabilitySum;
        }

        $rand = mt_rand(1, $probabilitySum);
        foreach ($this->arResult['PRIZES']['JS_DATA'] as $arPrize) {
            if ($rand > $arPrize['PROBABILITY_FROM'] && $rand <= $arPrize['PROBABILITY_TO']) {
                $chosenPrize = $arPrize;
            }
        }

        if (intval($chosenPrize['id']) > 0) {
            CModule::IncludeModule("iblock");
            $obChosenPrize = \CIBlockElement::GetList(
                [],
                [
                    'ID' => $chosenPrize['id'],
                    'IBLOCK_ID' => $this->arParams['IBLOCK_ID'],
                ],
                false,
                false,
                ['ID', 'IBLOCK_ID']
            )->GetNextElement();


            $arChosenPrize = $obChosenPrize->GetFields();

            $arChosenPrize['PROPERTIES'] = $obChosenPrize->GetProperties();
            $arChosenPrize['PROPERTIES']['WINNERS']['VALUE'][] = $this->arResult['ORDER_ID'];
            \CIBlockElement::SetPropertyValuesEx($arChosenPrize['ID'], $this->arParams['IBLOCK_ID'], ['WINNERS' => $arChosenPrize['PROPERTIES']['WINNERS']['VALUE']]);
        }

        return $chosenPrize;
    }

    /**
     * Actions
     */

    public function configureActions()
    {
        return [];
    }

    public function getRouleteResultAction()
    {
        $arMessage = [];
        if ($this->isRouleteActive()) {

            $this->prepareData();

            if (!empty($this->arResult['ORDER_ID'])) {
                if (count($this->arResult['PRIZES']['ITEMS'])) {
                    $arPrize = $this->chooseAndSavePrize();

                    $arMessage['id'] = $arPrize['id'];

                    if ($arPrize['code'] == "no-prize") {
                        $arMessage['status'] = "lose";
                        $arMessage['message'] = "К сожалению, вы ничего не выиграли";
                    } else {
                        $arMessage['status'] = "win";
                        $arMessage['message'] = "Вы выиграли '" . $arPrize['name'] . "'<br><small>Мы свяжемся с вами в ближайшее время.</small>";
                    }
                } else {
                    $arMessage['status'] = "no-prizes";
                    $arMessage['message'] = "К сожалению, призы закончились";
                }
            } else {
                $arMessage['status'] = "no-orders";
                $arMessage['message'] = "У вас не осталось заказов для игры";
            }
        } else {
            $arMessage['status'] = "roulete-is-over";
            $arMessage['message'] = "К сожалению, розыгрыш закончился";
        }

        \Bitrix\Main\Diag\Debug::dumpToFile([$this->arResult, $arMessage], '', 'roulete_log.txt');

        return $arMessage;
    }
}
