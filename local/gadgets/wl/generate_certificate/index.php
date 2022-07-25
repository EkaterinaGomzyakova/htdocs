<?php use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
\Bitrix\Main\Page\Asset::getInstance()->addJs('/local/gadgets/wl/generate_certificate/script.js');
$APPLICATION->SetAdditionalCSS('/local/gadgets/wl/generate_certificate/style.css');

include 'GenerateCertificateWidget.php';
$arResult = GenerateCertificateWidget::execute();
?>

<form data-form-generate-ceartificate class="wl-gadget-generate-certificate">
    <div class="wl-gadget-generate-certificate__info" style="margin-bottom: 15px">
        <p class="bx-gadgets-warning-cont" style="display: none" data-error></p>
        <div style="display: none" data-info></div>
    </div>
    <div class="wl-gadget-generate-certificate__generate-block">
        <label class="wl-gadget-generate-certificate__field-label">
            <?= Loc::getMessage('G_WL_GENERATE_CERTIFIACTE_COUPON') ?>
            <input type="text" name="coupon" value="" data-field-coupon>
        </label>
        <input type="submit" data-btn-generate class="adm-btn-save" disabled value="—генерировать"/>
    </div>
</form>
