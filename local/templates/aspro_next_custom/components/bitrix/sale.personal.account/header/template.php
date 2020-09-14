<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<? if (!empty($arResult['ACCOUNT_LIST'])): ?>
    <div class="personal-account" data-toggle="tooltip" data-placement="bottom" title="Получайте <?=COUNT_BONUS_POINTS?>% с каждой покупки бьюти-баллами. Используйте баллы при оформлении заказа.">
        <div class="ico"></div>
        <div class="value"><?= $arResult['ACCOUNT_LIST'][0]['SUM'] ?></div>
    </div>
<?endif ?>