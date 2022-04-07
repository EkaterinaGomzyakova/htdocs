document.addEventListener('DOMContentLoaded', function () {
    $('#report_ajax').on('change', '.js-price', function () {
        BX.ajax.runAction(
            'wl:snailshop.api.Price.updatePrice',
            {
                data: {
                    value: $(this).val(),
                    price_id: $(this).data('price-id'),
                    product_id: $(this).data('product-id')
                }
            }
        ).then(function () {
            alert('Y')
        }, function(response) {
            alert(response.errors[0].message);
        });
    });
})