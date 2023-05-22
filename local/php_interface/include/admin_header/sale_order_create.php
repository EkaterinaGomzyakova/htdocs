<script>
    $('document').ready(function() {
        $('.delivery-status').parents('.adm-bus-table-container').first().hide();
        $('.payment-status').parents('.adm-bus-table-container').first().hide();

        let params = JSON.parse($('body').attr('data-props'));
        $('[id^=SHIPMENT_COMPANY_ID_').val(params.userShopId).attr('required', true);
        $('[id^=PAYMENT_COMPANY_ID_').val(params.userShopId).attr('required', true);
        $('#ORDER_COMPANY_ID').val(params.userShopId).attr('required', true);
    });
</script>