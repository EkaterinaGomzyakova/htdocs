<link rel="stylesheet" type="text/css" href="/local/admin/custom.css">
<link rel="stylesheet" type="text/css" href="/bitrix/templates/aspro_next/css/custom_admin.css">

<script src="/bitrix/js/main/jquery/jquery-2.1.3.min.js"></script>
<script src="/local/templates/aspro_next_custom/js/jquery.inputmask.bundle.min.js"></script>

<script>
    setTimeout(function() {
        jQuery("#order_properties_container input[name=PROPERTIES\\[3\\]]").inputmask('+79999999999');
    }, 1500);
</script>
<? if(!$USER->isAdmin() && SITE_ID == "ru") {?>
    <script>
        setTimeout(
            function() {
                try {
                    BX.Sale.Admin.OrderBasketEdit.prototype.onPriceEditEnable = function() {};
                } catch (e) {
                }
            }, 1500
        );
    </script>
<?}?>