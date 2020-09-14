<?php
namespace WL;

class OrderHandlers
{
    public static function OnSaleOrderPaid(\Bitrix\Main\Event $event){
        $order = $event->getParameter("ENTITY");
        Order::earnPoints($order->getId());
    }
}