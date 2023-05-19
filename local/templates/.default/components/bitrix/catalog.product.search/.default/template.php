<?php

if ($arResult['CALLER'] == $arResult['PAGE']) {
    require('order_page.php');
} else {
    require('default.php');
}