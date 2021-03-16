<link rel="stylesheet" type="text/css" href="/local/admin/custom.css?rand=<?=rand()?>">

<script src="/bitrix/js/main/jquery/jquery-2.1.3.min.js"></script>
<script src="/local/templates/aspro_next_custom/js/jquery.inputmask.bundle.min.js"></script>
<script src="/local/admin/js/jquery.autocomplete.min.js"></script>

<script>
    <?
        $arVolumeVariants = [];
        $arVolumeUsedValues = [];
        $dbVolumeVariants = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID], false, false, ['PROPERTY_VOLUME']);
        while($arVolumeVariant = $dbVolumeVariants->Fetch()) {
            if(array_search($arVolumeVariant['PROPERTY_VOLUME_VALUE'], $arVolumeUsedValues) === false) {
                $arVolumeVariants[] = ['value' => $arVolumeVariant['PROPERTY_VOLUME_VALUE']];
                $arVolumeUsedValues[] = $arVolumeVariant['PROPERTY_VOLUME_VALUE'];
            }
        }
    ?>
    var volumes = <?= CUtil::PhpToJsObject($arVolumeVariants)?>;
    setTimeout(function() {
        jQuery("#order_properties_container input[name=PROPERTIES\\[3\\]]").inputmask('+79999999999');
        jQuery("#tr_PROPERTY_47 input[type=text]").autocomplete({lookup: volumes});
    }, 1500);

    function generateStickerUrl() {
        let formData = $('[name^=form_tbl_iblock_list]').serialize();
        location.href = '/local/admin/generateStickers.php?' + formData;
    }

</script>
<? if(!$USER->isAdmin() && SITE_ID == "ru") {?>
    <script>
        let allowedProductsDOM = <?=CUtil::PhpToJSObject([GIFT_CERTIFICATE_PRODUCT_ID, GIFT_PACKAGE_PRODUCT_ID])?>;
        
        setTimeout(
            function() {
                try {
                    BX.Sale.Admin.OrderBasketEdit.prototype.onPriceEditEnable  = function(containerNode, inputNode)
                    {
                        var isValidNode = false;
                        allowedProductsDOM.forEach(function(item) {
                            if($(containerNode).parents('tr').first().find('a[href*='+ item + ']').length > 0) {
                                isValidNode = true;
                            }
                        });

                        if(isValidNode) {
                            BX.addClass(containerNode, "edit_enable");
                            inputNode.focus();
                        } else {
                            return false;
                        }
                    };
                } catch (e) {
                }
            }, 1500
        );
    </script>
<?}?>
<?
if($APPLICATION->GetCurPage() == '/bitrix/admin/sale_order_view.php'){
    @require_once 'include/admin_header/sale_order.php';
    ?>

    <?
}
?>
