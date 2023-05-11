<?php

\Bitrix\Main\EventManager::EventManager::getInstance()->addEventHandler(
	'ipol.sdek',
	'requestSended',
	'onSdekSend'
);

/*
$orderId - ID çàêàçà
$status - ñòàòóñ çàÿâêè â ìîäóëå (ERROR - îøèáêà, OK - îòïğàâëåí)
$sdekId - èäåíòèôèêàòîğ îòïğàâëåíèÿ â áàçå ÑÄİÊ
*/
function onSdekSend(string $orderId, string $status, string $sdekId)
{
	if ($status == "OK" && $order = \Bitrix\Sale\Order::load($orderId)) {
		$shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();
		foreach ($shipmentCollection as $ship) {
			$ship->setFields(array(
				'TRACKING_NUMBER' => $sdekId
			));
		}
		$order->save();
	}
}