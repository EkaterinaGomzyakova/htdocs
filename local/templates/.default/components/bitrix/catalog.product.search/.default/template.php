<?php

if ((strpos($_SERVER['HTTP_REFERER'],'sale_order_create') > 0)
    || (strpos($_SERVER['HTTP_REFERER'],'sale_order_edit') > 0)) {
    require('order_page.php');
} else {
    require('default.php');
}