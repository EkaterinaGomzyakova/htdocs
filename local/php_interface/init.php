<?

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/const.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/const.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/CatalogActionDiscount.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/CatalogActionDiscount.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/fillBarcodeProperty.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/fillBarcodeProperty.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/addWatermark.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/addWatermark.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/orderAdminTweaks.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/orderAdminTweaks.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/paymentRestrictions.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/paymentRestrictions.php';
}

if (file_exists($_SERVER["DOCUMENT_ROOT"].'/local/php_interface/include/courierAdminMessage.php')) {
	require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/courierAdminMessage.php';
}

