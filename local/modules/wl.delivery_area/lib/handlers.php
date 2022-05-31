<?php

namespace WLDeliveryArea;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Event;
use Bitrix\Main\EventResult;
use Bitrix\Sale\Delivery\Services\Manager;
use Bitrix\Sale\ResultError;

class Handlers
{
    function OnSaleComponentOrderResultPrepared()
    {
        global $APPLICATION;
        $APPLICATION->IncludeComponent('wl:delivery_area', '', [
            'SHOW_TEMPLATE' => false
        ], false);
    }

    function OnSaleOrderBeforeSaved(Event $event)
    {
        $order = $event->getParameter("ENTITY");
        $deliveryIds = $order->getDeliverySystemId();
        $propertyCollection = $order->getPropertyCollection()->getArray();
        $properties = [];
        foreach ($propertyCollection['properties'] as $prop) {
            $properties[$prop['CODE']] = $prop;
        }
        foreach ($deliveryIds as $deliveryId) {
            if ($deliveryId > 0) {
                $service = Manager::getById($deliveryId);
                if ($service['CLASS_NAME'] == '\Sale\Handlers\Delivery\AreaDeliveryHandler') {
                    if (empty($properties['DELIVERY_AREA']['VALUE'][0]) || empty($properties[Option::get('wl.delivery_area', 'property_address_delivery', 'WL_DELIVERY_ADDRESS')]['VALUE'][0])) {
                        return new EventResult(EventResult::ERROR, new ResultError('Необходимо указать адрес доставки'), 'sale');
                    }
                }
            }
        }
    }
}