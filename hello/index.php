<? include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php"); ?>
<!doctype html>
<html>

<head>
    <meta charset="windows-1251">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Добро пожаловать в Бьюти-семью! Clanbeauty.ru</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/fancybox.min.css">
    <link rel="stylesheet" href="css/main.css?<?=rand();?>">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fancybox.min.js"></script>
    <script src="js/main.js?<?=rand();?>"></script>
    <?$APPLICATION->ShowHead();?>
    <?// $APPLICATION->IncludeFile(SITE_DIR . "include/facebook_pixel.php"); ?>
    <?
    CModule::IncludeModule("aspro.next");
    CNext::SetJSOptions();
    ?>
</head>

<body>
    <div class="main-container">
        <a href="/?utm_source=hello" class="logo"></a>
        <div class="circle"></div>
        <div class="text-center">
            <h1>Интернет-магазин косметики</h1>
            <p class="text"><a href="/?utm_source=hello">clanbeauty.ru</a></p>
        </div>
        <p>Привет! Мы интернет магазин уходовой косметики из Кореи, Европы, США и Тайланда. Выбираем только лучшее в свой ассортимент, делимся опытом и знаниями, бесплатно консультируем и дарим подарок в каждый заказ. Вся продукция имеет сертификаты качества.</p>
        <a href="/?utm_source=hello" class="btn btn-primary">Перейти на сайт</a>
        
        <hr>
        
        <h2>Это интересно</h2>

        <a href="/offers/discount/?utm_source=hello" class="btn btn-secondary">Распродажа</a>
        <a href="/promo/?utm_source=hello" class="btn btn-secondary">Узнать об акциях</a>
        <a href="/offers/novelty/?utm_source=hello" class="btn btn-secondary">Новинки</a>
        <a href="/delivery-and-payment/?utm_source=hello" class="btn btn-secondary">О доставке</a>
        
        <hr>

        <?/*
        <?
        CModule::IncludeModule("iblock");
        $rsElement = CIBlockElement::GetList([], ["ACTIVE" => "Y", "IBLOCK_ID" => 27], false, false, ["CODE", "NAME"]);
        $arSkinTypes = [];
        while($arSkinType = $rsElement->fetch()) {
            $arSkinTypes[] = $arSkinType;
        }
        ?>

        <p style="margin-top: 40px;font-size: 17px;">Косметика для лица по типу кожи</p>

        <? foreach($arSkinTypes as $arSkinType) {?>
            <a href="/catalog/dlya_litsa/filter/tip_koji-is-<?=$arSkinType['CODE']?>/apply/?utm_source=hello" class="btn btn-secondary"><?=$arSkinType['NAME']?></a>
        <?} ?>
        */?>
        <h2>Уход Davines</h2>

        <img src="img/davines.jpg" alt="Davines" />
        <p>Для наших покупателей из города Липецка есть возможность воспользоваться салонной процедурой.</p>
        <a data-fancybox="gallery" href="img/davines-price.png" class="btn btn-secondary">Прайс-лист</a>
        <a href="#" class="btn btn-primary" onclick="$('.davines_form_content').slideDown(); return false;">Записаться на уход</a>
        <div class="davines_form_content" style="display:none;">
            <? $APPLICATION->IncludeComponent(
                "bitrix:form.result.new",
                "inline",
                Array(
                    "AJAX_MODE" => "Y",
                    "AJAX_OPTION_HISTORY" => "N",
                    "AJAX_OPTION_JUMP" => "N",
                    "AJAX_OPTION_STYLE" => "Y",
                    "CACHE_TIME" => "3600000",
                    "CACHE_TYPE" => "A",
                    "CHAIN_ITEM_LINK" => "",
                    "CHAIN_ITEM_TEXT" => "",
                    "EDIT_URL" => "",
                    "IGNORE_CUSTOM_TEMPLATE" => "N",
                    "LIST_URL" => "",
                    "SEF_MODE" => "N",
                    "SHOW_LICENCE" => "Y",
                    "SUCCESS_URL" => "?send=ok",
                    "USE_EXTENDED_ERRORS" => "Y",
                    "VARIABLE_ALIASES" => Array(
                        "RESULT_ID" => "RESULT_ID",
                        "WEB_FORM_ID" => "WEB_FORM_ID"
                    ),
                    "WEB_FORM_ID" => "5"
                )
            ); ?>
        </div>
        <hr>

        <p class="heading">Instagram<br><a href="/deep-link-to-profile.php">@<?=\COption::GetOptionString("askaron.settings", "UF_INSTAGRAM_NAME");?></a></p>
        <p class="second-line">Выберите удобный для вас способ связи!</p>
        <div class="icons-list">
            <a href="https://api.whatsapp.com/send?phone=79202488898"><i class="whatsapp-icon social-icon">Whatsapp</i></a>
            <a href="https://t.me/clanbeauty"><i class="telegram-icon social-icon">Telegram</i></a>
            <a href="https://vk.com/clanbeauty"><i class="vk-icon social-icon">Vkontakte</i></a>
            <? //<a href="https://www.youtube.com/channel/UCwndUKFcc1AvHld6IgCILQA"><i class="youtube-icon social-icon">YouTube</i></a> ?>
        </div>
        <div class="address">
            г. Липецк, пр. Победы, 61Б
        </div>
    </div>
    <div class="container">
        <div class="accordion">
            <div class="accordion-title">Книги</div>
            <div class="accordion-body">
                <div class="accordion-body-wrap">
                    <ol>
                        <li>Уитни Боу «Моя неидеальная кожа»</li>
                        <li>Анжали Махто «Библия ухода за кожей»</li>
                        <li>Яна Дубцова, Тийна Орасмяэ-Медер «Бьюти мифы»</li>
                        <li>Джозеф Меркола «Клетка на диете»</li>
                        <li>Джулия Эндерм «Мой очаровательный кишечник»</li>
                        <li>Джастин Сонненбург «здоровый кишечник»</li>
                        <li>Лоретта Грациано «Гормоны счастья»</li>
                        <li>Шарлота Чо «Корейские секреты красоты»</li>
                    </ol>
                </div>
            </div>
        </div>
        <a class="main-button" href="https://cosmetology-info.ru/test/Opredelenie-tipa-kozhi/" target="_blank">Тест «Тип вашей кожи»</a>
    </div>
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(d, w, c) {
            (w[c] = w[c] || []).push(function() {
                try {
                    w.yaCounter48394271 = new Ya.Metrika({
                        id: 48394271,
                        clickmap: true,
                        trackLinks: true,
                        accurateTrackBounce: true
                    });
                } catch (e) {}
            });
            var n = d.getElementsByTagName("script")[0],
                s = d.createElement("script"),
                f = function() {
                    n.parentNode.insertBefore(s, n);
                };
            s.type = "text/javascript";
            s.async = true;
            s.src = "https://mc.yandex.ru/metrika/watch.js";
            if (w.opera == "[object Opera]") {
                d.addEventListener("DOMContentLoaded", f, false);
            } else {
                f();
            }
        })(document, window, "yandex_metrika_callbacks");
    </script>
    <!-- /Yandex.Metrika counter -->
    <!-- VK Retargeting -->
    <script type="text/javascript">!function(){var t=document.createElement("script");t.async=!0,t.src="https://vk.com/js/api/openapi.js?162",t.onload=function(){VK.Retargeting.Init("VK-RTRG-438992-dSBIT"),VK.Retargeting.Hit()},document.head.appendChild(t)}();</script><noscript><img src="https://vk.com/rtrg?p=VK-RTRG-438992-dSBIT" style="position:fixed; left:-999px;" alt=""/></noscript>
    <!-- /VK Retargeting -->
</body>

</html>