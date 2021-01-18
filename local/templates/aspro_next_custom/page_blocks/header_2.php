<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
global $USER;
global $arTheme, $arRegion;
$arRegions = CNextRegionality::getRegions();
if ($arRegion)
    $bPhone = ($arRegion['PHONES'] ? true : false);
else
    $bPhone = ((int)$arTheme['HEADER_PHONES'] ? true : false);
$logoClass = ($arTheme['COLORED_LOGO']['VALUE'] !== 'Y' ? '' : ' colored');
?>
<div class="top-block top-block-v1">
    <div class="maxwidth-theme">
        <div class="row">
            <div class="pull-left">
                <? $APPLICATION->IncludeComponent(
                    "aspro:social.info.next",
                    "top",
                    array(
                        "CACHE_TYPE" => "A",
                        "CACHE_TIME" => "3600000",
                        "CACHE_GROUPS" => "N",
                        "COMPONENT_TEMPLATE" => "top"
                    ),
                    false
                ); ?>
            </div>
            <div class="col-md-6">
                <? $APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                    array(
                        "COMPONENT_TEMPLATE" => ".default",
                        "PATH" => SITE_DIR . "include/menu/menu.topest.php",
                        "AREA_FILE_SHOW" => "file",
                        "AREA_FILE_SUFFIX" => "",
                        "AREA_FILE_RECURSIVE" => "Y",
                        "EDIT_TEMPLATE" => "include_area.php"
                    ),
                    false
                ); ?>
            </div>
            <div class="top-block-item pull-right show-fixed top-ctrl">
                <div class="personal_wrap">
                    <div class="personal top login twosmallfont <?if(!$USER->isAuthorized()){?>unauthorized<?}?>">
                        <?= CNext::ShowCabinetLink(true, true); ?>
                    </div>
                </div>
            </div>
            <? if ($arTheme['ORDER_BASKET_VIEW']['VALUE'] == 'NORMAL'): ?>
                <div class="top-block-item pull-right">
                    <div class="phone-block">
                        <? if ($bPhone): ?>
                            <div class="inline-block">
                                <? CNext::ShowHeaderPhones(); ?>
                            </div>
                        <? endif ?>
                        <? if ($arTheme['SHOW_CALLBACK']['VALUE'] == 'Y'): ?>
                            <div class="inline-block">
                                <span class="callback-block animate-load twosmallfont colored" data-event="jqm" data-param-form_id="CALLBACK"
                                      data-name="callback"><?= GetMessage("CALLBACK") ?></span>
                            </div>
                        <? endif; ?>
                    </div>
                </div>
            <? endif; ?>
            <div class="top-block-item pull-right show-fixed">
                <div class="personal_wrap">
                    <div class="personal top login twosmallfont">
                        <? if ($USER->IsAuthorized()): ?>
                            <? $APPLICATION->IncludeComponent("bitrix:sale.personal.account", "header", array(), false); ?>
                        <? endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="header-v3 header-wrapper">
    <div class="logo_and_menu-row">
        <div class="logo-row">
            <div class="maxwidth-theme">
                <div class="row">
                    <div class="logo-block col-md-1 col-sm-2">
                        <div class="logo<?= $logoClass ?>">
                            <?= CNext::ShowLogo(); ?>
                        </div>
                    </div>
                    <div class="col-md-2 hidden-sm hidden-xs">
                        <div class="top-description">
                            <? $APPLICATION->IncludeFile(SITE_DIR . "include/top_page/slogan.php", array(), array(
                                    "MODE" => "html",
                                    "NAME" => "Text in title",
                                    "TEMPLATE" => "include_area.php",
                                )
                            ); ?>
                        </div>
                    </div>
                    <? if ($arRegions): ?>
                        <div class="inline-block pull-left">
                            <div class="top-description">
                                <? $APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                                    array(
                                        "COMPONENT_TEMPLATE" => ".default",
                                        "PATH" => SITE_DIR . "include/top_page/regionality.list.php",
                                        "AREA_FILE_SHOW" => "file",
                                        "AREA_FILE_SUFFIX" => "",
                                        "AREA_FILE_RECURSIVE" => "Y",
                                        "EDIT_TEMPLATE" => "include_area.php"
                                    ),
                                    false
                                ); ?>
                            </div>
                        </div>
                    <? endif; ?>
                    <div class="pull-left search_wrap wide_search">
                        <div class="search-block inner-table-block">
                            <? $APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                array(
                                    "AREA_FILE_SHOW" => "file",
                                    "PATH" => SITE_DIR . "include/top_page/search.title.catalog.php",
                                    "EDIT_TEMPLATE" => "include_area.php"
                                )
                            ); ?>
                        </div>
                    </div>
                    <? if ($arTheme['ORDER_BASKET_VIEW']['VALUE'] !== 'NORMAL'): ?>
                        <div class="pull-right block-link">
                            <div class="phone-block with_btn">
                                <? if ($bPhone): ?>
                                    <div class="inner-table-block">
                                        <? CNext::ShowHeaderPhones(); ?>
                                        <div class="schedule">
                                            <? $APPLICATION->IncludeFile(SITE_DIR . "include/header-schedule.php", array(), array("MODE" => "html", "NAME" => GetMessage('HEADER_SCHEDULE'), "TEMPLATE" => "include_area.php")); ?>
                                        </div>
                                    </div>
                                <? endif ?>
                                <? if ($arTheme['SHOW_CALLBACK']['VALUE'] == 'Y'): ?>
                                    <div class="inner-table-block">
                                        <span class="callback-block animate-load twosmallfont colored  white btn-default btn" data-event="jqm" data-param-form_id="CALLBACK"
                                              data-name="callback"><?= GetMessage("CALLBACK") ?></span>
                                    </div>
                                <? endif; ?>
                            </div>
                        </div>
                    <? endif; ?>
                    <div class="pull-right block-link">
                        <div class="wrap_icon inner-table-block baskets big-padding">
                            <? if ($USER->IsAuthorized()): ?>
                                <? $APPLICATION->IncludeComponent('wl:wishlist', '', []) ?>
                            <? endif; ?>
                        </div>
                        <?= CNext::ShowBasketWithCompareLink('with_price', 'big', true, 'wrap_icon inner-table-block baskets big-padding'); ?>
                    </div>
                </div>
            </div>
        </div><? // class=logo-row?>
    </div>
    <div class="menu-row middle-block bg<?= strtolower($arTheme["MENU_COLOR"]["VALUE"]); ?>">
        <div class="maxwidth-theme">
            <div class="row">
                <div class="col-md-12">
                    <div class="menu-only">
                        <nav class="mega-menu sliced">
                            <? $APPLICATION->IncludeComponent("bitrix:main.include", ".default",
                                array(
                                    "COMPONENT_TEMPLATE" => ".default",
                                    "PATH" => SITE_DIR . "include/menu/menu.top_catalog_wide.php",
                                    "AREA_FILE_SHOW" => "file",
                                    "AREA_FILE_SUFFIX" => "",
                                    "AREA_FILE_RECURSIVE" => "Y",
                                    "EDIT_TEMPLATE" => "include_area.php"
                                ),
                                false, array("HIDE_ICONS" => "Y")
                            ); ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="line-row visible-xs"></div>
</div>