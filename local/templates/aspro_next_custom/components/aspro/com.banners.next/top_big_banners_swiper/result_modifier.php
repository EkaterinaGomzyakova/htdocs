<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

Bitrix\Main\UI\Extension::load(['dist.swiper']);

/** @var array $arResult */
/** @var array $arParams */

if ($arResult['ITEMS']) {
    $arTmpItems = [];
    foreach ($arResult['ITEMS'] as $key => $arItem) {
        [$strText, $strButtons] = preg_split('~\s*<!--\s*BUTTONS\s*-->\s*~i', $arItem['PREVIEW_TEXT'] ?? '');
        $arTmpItems[$arItem['TYPE_BANNER']][] = [
            'ID' => $arItem['ID'],
            'IBLOCK_ID' => $arItem['IBLOCK_ID'],
            'EDIT_LINK' => $arItem['EDIT_LINK'],
            'DELETE_LINK' => $arItem['DELETE_LINK'],
            'NAV_COLOR' => $arItem['PROPERTIES']['NAV_COLOR']['VALUE_XML_ID'] ?? '',
            'TITLE' => $arItem['NAME'],
            'TITLE_NOTAGS' => strip_tags($arItem['~NAME'], '<br><br/>'),
            'HIDE_TITLE' => ($arItem['PROPERTIES']['HIDE_TITLE']['VALUE_XML_ID'] ?? '') === 'Y',
            'URL' => trim($arItem['PROPERTIES']['URL_STRING']['VALUE'] ?? ''),
            'TARGET' => $arItem['PROPERTIES']['TARGETS']['VALUE_XML_ID'] ?? '',
            'TEXT' => $strText ?: null,
            'TEXT_POSITION' => $arItem['PROPERTIES']['TEXT_POSITION']['VALUE_XML_ID'] ?? '',
            'TEXT_COLOR' => $arItem['PROPERTIES']['TEXTCOLOR']['VALUE_XML_ID'] ?? '',
            'BUTTONS' => $strButtons,
            'PICTURES' => [
                'MOBILE' => $arItem['PREVIEW_PICTURE']['SRC'],
                'DESKTOP' => $arItem['DETAIL_PICTURE']['SRC'],
            ]
        ];
    }
    $arResult['ITEMS'] = $arTmpItems;
}
