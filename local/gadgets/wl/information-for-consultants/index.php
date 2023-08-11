<?php
use Bitrix\Main\Localization\Loc;
use Bitrix\Sale;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>

<?
global $USER;
global $DB;

$arUserGroups = CUser::GetUserGroup($USER->GetID());

$resultGroups = CGroup::GetList ($by = "id", $order = "asc", []);
$arFullUserGroups = [];
while($bdGroups = $resultGroups->Fetch()) {
    foreach ($arUserGroups as $key => $group) {
        if ($group == $bdGroups["ID"]){
            $arFullUserGroups[$key]["ID"] = $bdGroups["ID"];
            $arFullUserGroups[$key]["STRING_ID"] = $bdGroups["STRING_ID"];
        }
    }
}

foreach ($arFullUserGroups as $group) {
    if (($group["ID"] == 1) || ($group["STRING_ID"] == "sellers") || ($group["STRING_ID"] == "sale_administrator")) {
        echo("я увижу гаджетную инфу");

        $firstOfThisMonth = date('Y-m') . '-01';
        $necessaryMonthDate = date('Y-m'. '-01', strtotime($firstOfThisMonth . ' -1 month')) ;
        dump($necessaryMonthDate);
        dump($DB->DateFormatToPHP(CSite::GetDateFormat("SHORT")));
        dump(mktime(0, 0, 0, 7, 1, 2000));
        $d = DateTime::createFromFormat('Y-m-d', $necessaryMonthDate);
        dump($d->getTimestamp());
        dump(date($DB->DateFormatToPHP(CSite::GetDateFormat("SHORT")), $d->getTimestamp()));


        $dbRes = \Bitrix\Sale\Order::getList(
            [
                'filter' => [
                    ">=DATE_INSERT" =>  date($DB->DateFormatToPHP(CSite::GetDateFormat("SHORT")), $d->getTimestamp()),
                    "RESPONSIBLE_ID" => $USER->GetID(),
                ],
                'order' => ['ID' => 'ASC']
            ]
        );

        while ($order = $dbRes->fetch()) {
            dump($order["RESPONSIBLE_ID"]);
        }


        ////////////
    }
}

?>
