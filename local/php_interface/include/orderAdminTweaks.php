<?

Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleOrderSaved',
    'setPayedAndShipped'
);

function setPayedAndShipped(Bitrix\Main\Event $event) {
    $isNew = $event->getParameter("IS_NEW");
    $order = $event->getParameter("ENTITY");

    if ($isNew) {
        
        if($order->getField('STATUS_ID') == "F") {
            $shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();
            foreach($shipmentCollection as $shipment) {
                $shipment->setField('DEDUCTED', 'Y');
            }

            $paymentCollection = $order->getPaymentCollection();
            foreach($paymentCollection as $payment) {
                $payment->setPaid("Y");
            }
        }
        
        if(!$order->getField('RESPONSIBLE_ID')) {
            global $USER;
            $order->setField('RESPONSIBLE_ID', $USER->getId());
        }
        $order->save();
    }

}