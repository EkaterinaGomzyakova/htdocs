<?php

if ((strpos($_SERVER['HTTP_REFERER'], $arResult['CREATE_PAGE']) > 0)
    || (strpos($_SERVER['HTTP_REFERER'], $arResult['EDIT_PAGE']) > 0)) {
    require('order_page.php');
} else {
    require('default.php');
}