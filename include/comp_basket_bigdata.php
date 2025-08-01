<div class="row">
    <div class="col-md-9">
        <h2>Также рекомендуем</h2>
        <?
        // Устанавливаем глобальный фильтр для компонента
        global $arrFilterRecommends;
        $arrFilterRecommends = [
            'SECTION_CODE' => "miniatyury" // Фильтруем по разделу "миниатюры"
        ];
        ?>
        <?$APPLICATION->IncludeComponent(
            "bitrix:catalog.section",
            "catalog_block", // Ваш шаблон отображения
            Array(
                "IBLOCK_TYPE" => "aspro_next_catalog", // Тип инфоблока
                "IBLOCK_ID" => "2", // ID вашего инфоблока каталога
                "FILTER_NAME" => "arrFilterRecommends", // Имя глобального фильтра

                // Основные параметры отображения
                "PAGE_ELEMENT_COUNT" => "6", // Всего 6 товаров
                "LINE_ELEMENT_COUNT" => "3", // По 3 в строке
                "ELEMENT_SORT_FIELD" => "rand", // Случайный порядок товаров
                "ELEMENT_SORT_ORDER" => "asc",

                // Параметры цен
                "PRICE_CODE" => $arParams["PRICE_CODE"],
                "CONVERT_CURRENCY" => "N",
                "PRICE_VAT_INCLUDE" => "N",
                "USE_PRODUCT_QUANTITY" => "N",

                // Внешний вид
                "SHOW_DISCOUNT_PERCENT" => "Y",
                "SHOW_OLD_PRICE" => "Y",
                "DISPLAY_COMPARE" => "Y",
                "BASKET_URL" => SITE_DIR."basket/",
                
                // Технические параметры
                "ACTION_VARIABLE" => "ACTION",
                "PRODUCT_ID_VARIABLE" => "ID",
                "HIDE_NOT_AVAILABLE" => "Y",
                "CACHE_TYPE" => "A",
                "CACHE_TIME" => "36000000",
                "CACHE_GROUPS" => "N",
                "SET_TITLE" => "N",
                "SET_BROWSER_TITLE" => "N",
                "SET_META_KEYWORDS" => "N",
                "SET_META_DESCRIPTION" => "N",
                "ADD_SECTIONS_CHAIN" => "N", // Не добавлять раздел в хлебные крошки
                "COMPATIBLE_MODE" => "Y"
            ),
            false,
            Array('HIDE_ICONS' => 'Y')
        );?>
    </div>
</div>