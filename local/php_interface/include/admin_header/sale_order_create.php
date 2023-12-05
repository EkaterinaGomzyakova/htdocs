<?

use WL\SnailShop;
?>
<script>
    $('document').ready(function() {
        $('.delivery-status').parents('.adm-bus-table-container').first().hide();
        $('.payment-status').parents('.adm-bus-table-container').first().hide();

        var result = new BX.MaskedInput({
            mask: '99.99.9999',
            input: document.querySelector('input[name="PROPERTIES[25]"]'),
            stopChangeEvent: true
        });

        let params = JSON.parse($('body').attr('data-props'));

        if (params.userShopId) {
            $('[id^=SHIPMENT_COMPANY_ID_]').val(params.userShopId).attr('required', true);
            $('[id^=SHIPMENT_COMPANY_ID_] option').each(function() {
                if (this.value != params.userShopId) {
                    this.remove();
                }
            });

            $('[id^=PAYMENT_COMPANY_ID_]').val(params.userShopId).attr('required', true);
            $('[id^=PAYMENT_COMPANY_ID_] option').each(function() {
                if (this.value != params.userShopId) {
                    this.remove();
                }
            });

            $('#ORDER_COMPANY_ID').val(params.userShopId).attr('required', true);
            $('#ORDER_COMPANY_ID option').each(function() {
                if (this.value != params.userShopId) {
                    this.remove();
                }
            });
        } else {
            if(!confirm('Ваш пользователь - не консультант. Вы точно хотите продолжить?')) {
                location.href = '/bitrix/admin/sale_order.php';
            }
        }
    });
</script>

<? if (!SnailShop::userIsShopAdmin()) { ?>
    <style>
        .edit_price_product {
            display: none !important;
        }

        .pencil {
            display: none !important;
        }

        .default_price_product {
            display: block !important;
        }
    </style>
<? } ?>