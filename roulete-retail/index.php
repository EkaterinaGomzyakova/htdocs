<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>

<? global $USER; ?>
<? if ($USER->isAdmin() && $_REQUEST['USER_ID'] > 0) { ?>
<? $APPLICATION->IncludeComponent(
        "clanbeauty:roulete",
        "",
        [
            "IBLOCK_ID" => WL\Iblock::getIblockIDByCode("roulete"),
            "USER_ID" => $_REQUEST['USER_ID'],
        ],
        false
    ); ?>
<? } else { ?>
    Вы не администратор или не указан пользователь
<? } ?>

<style>
    #header, .page-top-wrapper {
        display: none;
    }
</style>