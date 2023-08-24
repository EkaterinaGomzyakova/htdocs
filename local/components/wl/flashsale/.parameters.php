

<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();


$arComponentParameters = array(
    "GROUPS" => array(
    ),

    "PARAMETERS" => array(
        "SITE_ID" => array(
            "PARENT" => "BASE",
            "NAME" => "Сайт",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "ADDITIONAL_VALUES" => "N",
            "DEFAULT" => 's1',
        ),
        "XML_ID" => array(
            "PARENT" => "BASE",
            "NAME" => "Селектор XML_ID диконта для акции Flashsale",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "ADDITIONAL_VALUES" => "N",
            "DEFAULT" => 'BANNER',
        ),
        "TIMEZONE" => array(
            "PARENT" => "BASE",
            "NAME" => "Временная зона",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "ADDITIONAL_VALUES" => "N",
            "DEFAULT" => 'Europe/Moscow',
        ),
    ),
);