<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$APPLICATION->IncludeComponent(
	"bitrix:map.yandex.view",
	"",
	Array(
		"API_KEY" => "4839edff-c2df-45e6-9e9a-ef52c8822aa0",
		"CONTROLS" => array("SMALLZOOM","SCALELINE"),
		"INIT_MAP_TYPE" => "MAP",
		"MAP_DATA" => "a:4:{s:10:\"yandex_lat\";d:52.60127477451803;s:10:\"yandex_lon\";d:39.58233800186356;s:12:\"yandex_scale\";i:14;s:10:\"PLACEMARKS\";a:2:{i:0;a:3:{s:3:\"LON\";d:39.562567449074;s:3:\"LAT\";d:52.593364867715;s:4:\"TEXT\";s:27:\"Clanbeauty, пр. Победы, 61Б\";}i:1;a:3:{s:3:\"LON\";d:39.600344572075;s:3:\"LAT\";d:52.611039875552;s:4:\"TEXT\";s:25:\"Clanbeauty, ул. Зегеля, 2\";}}}",
		"MAP_HEIGHT" => "500",
		"MAP_ID" => "",
		"MAP_WIDTH" => "100%",
		"OPTIONS" => array("ENABLE_DBLCLICK_ZOOM","ENABLE_DRAGGING")
	)
);?>