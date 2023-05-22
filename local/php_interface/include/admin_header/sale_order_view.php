<script>
    // let basketItemsID = [];
    // $(document).ready(function () {
    //     var mutationObserver = new MutationObserver(function (mutations) {
    //         let isChangeBasketItems = false;
    //         mutations.forEach(function (mutation) {
    //             if (mutation.target.id === 'sale_order_basketsale-order-basket-products-count') {
    //                 $('#sale_order_basketsale_order_view_product_table tbody').each(function (index, el) {
    //                     if ($(el).data('basket-code') > 0) {
    //                         let oldID = basketItemsID.find(val => val == $(el).data('basket-code'));
    //                         if (typeof oldID == 'undefined') {
    //                             basketItemsID.push($(el).data('basket-code'));
    //                             isChangeBasketItems = true;
    //                         }
    //                     }
    //                 })
    //             }
    //
    //             console.log(mutation);
    //
    //         });
    //         if(isChangeBasketItems){
    //             $.get('/local/ajax/sale-order.php', {action: 'get_reccomend_items', items_id: basketItemsID}, function (response) {
    //
    //             });
    //         }
    //     });
    //     mutationObserver.observe(sale_order_basketsale_order_view_product_table, {
    //         childList: true,
    //         subtree: true,
    //         characterDataOldValue: true
    //     });
    // })
</script>
