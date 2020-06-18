<?
$link ="";

$iPod    = stripos($_SERVER['HTTP_USER_AGENT'],"iPod");
$iPhone  = stripos($_SERVER['HTTP_USER_AGENT'],"iPhone");
$Android = stripos($_SERVER['HTTP_USER_AGENT'],"Android");

if($iPod || $iPhone)
    $link = "instagram://user?username=sna_il_shop";
else if($Android)
	$link = 'intent://instagram.com/_u/sna_il_shop/#Intent;package=com.instagram.android;scheme=https;end';
else
	$link = "https://instagram.com/sna_il_shop/";

header("Location: ".$link);