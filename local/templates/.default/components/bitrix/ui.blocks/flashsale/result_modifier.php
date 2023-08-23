<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var array $arParams
 * $arParams = [
 *     'XML_ID'    => (string) 'BANNER'           // XML_ID discount selector
 *     'TIMEZONE'  => (string) 'Europe/Moscow'
 * ]
 */

$nowDate = date("Y-m-d H:i:s");

$dbProductDiscountBanner = CCatalogDiscount::GetList(
    ['ID' => 'DESC'],
    [
        'SITE_ID' => 's1',
        'ACTIVE' => 'Y',
        '+<ACTIVE_FROM' => $nowDate,
        '>ACTIVE_TO' => $nowDate,
        'USE_COUPONS' => 'N',
        'XML_ID' => $arParams['XML_ID'] ?? 'BANNER',
    ],
    false,
    false,
    ['NAME', 'ACTIVE_TO', 'NOTES'],
);
if ($arProductDiscountBanner = $dbProductDiscountBanner->Fetch()) {
    $arResult['ACTIVE'] = 'Y';
    $flashsale_date = DateTime::createFromFormat(
        'd.m.Y H:i:s',
        $arProductDiscountBanner['ACTIVE_TO'],
        new DateTimeZone($arParams['TIMEZONE'] ?? 'Europe/Moscow')
    );
    $arResult['TITLE'] = $arProductDiscountBanner['NAME'];
    $arResult['FOOTER'] = nl2br($arProductDiscountBanner['NOTES']);
    $arResult['DT_END_STR'] = $flashsale_date->format('Y-m-d\TH:i:s\.\0\0\0+\0\3:\0\0');
    $flashsaleDiff = date_diff($flashsale_date, new DateTime);
    $daily = $flashsaleDiff->d > 0;
    if (!$daily) {
        $arResult['VAL1'] = $flashsaleDiff->h + $flashsaleDiff->d * 24;
        $arResult['VAL2'] = $flashsaleDiff->i;
        $arResult['VAL3'] = $flashsaleDiff->s;
    } else {
        $arResult['VAL1'] = $flashsaleDiff->d;
        $arResult['VAL2'] = $flashsaleDiff->h;
        $arResult['VAL3'] = $flashsaleDiff->i;
    }
    $arResult['VAL1'] = str_pad($arResult['VAL1'], 2, '0', STR_PAD_LEFT);
    $arResult['VAL2'] = str_pad($arResult['VAL2'], 2, '0', STR_PAD_LEFT);
    $arResult['VAL3'] = str_pad($arResult['VAL3'], 2, '0', STR_PAD_LEFT);
    $arResult['DAILY'] = $daily ? 'Y' : 'N';
} else {
    $arResult['ACTIVE'] = 'N';
}
