<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Мои отзывы");
if (!$USER->IsAdmin()) {
    LocalRedirect(SITE_DIR . 'auth');
} else { ?>
    <?$APPLICATION->IncludeComponent('clanbeauty:reviews', '', [], false)?>
<? } ?>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>