<? include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php"); ?>
<!doctype html>
<html>

<head>
    <meta charset="windows-1251">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Snail shop messengers</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/normalize.css?<?=rand();?>">
    <link rel="stylesheet" href="css/main.css?<?=rand();?>">
    <script src="js/jquery-3.4.1.min.js?<?=rand();?>"></script>
    <script src="js/main.js?<?=rand();?>"></script>

    <? $APPLICATION->IncludeFile(SITE_DIR . "include/facebook_pixel.php"); ?>
</head>

<body>
    <div class="main-container">
        <div class="logo"></div>
        <div class="circle"></div>
        <p class="heading">Instagram<br><a href="/deep-link-to-profile.php">@<?=\COption::GetOptionString("askaron.settings", "UF_INSTAGRAM_NAME");?></a></p>
        <p class="second-line">Выберите удобный для вас способ связи!</p>
        <div class="icons-list">
            <a href="https://api.whatsapp.com/send?phone=79202488898"><i class="whatsapp-icon social-icon">Whatsapp</i></a>
            <!--a href="https://t.me/sna_il_shop"><i class="telegram-icon social-icon">Telegram</i></a-->
            <a href="https://vk.com/sna_il_shop"><i class="vk-icon social-icon">Vkontakte</i></a>
            <a href="https://www.youtube.com/channel/UCwndUKFcc1AvHld6IgCILQA"><i class="youtube-icon social-icon">YouTube</i></a>
        </div>
        <!--p class="bottom-line">или <a href="/">перейти на сайт</a></p-->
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
        <a class="main-button" href="https://www.youtube.com/channel/UCwndUKFcc1AvHld6IgCILQA" target="_blank">Наш канал на YouTube</a>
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
    </script> <noscript>
        <div><img src="https://mc.yandex.ru/watch/48394271" style="position:absolute; left:-9999px;" alt="" /></div>
    </noscript>
    <!-- /Yandex.Metrika counter -->
    <!-- VK Retargeting -->
    <script type="text/javascript">!function(){var t=document.createElement("script");t.type="text/javascript",t.async=!0,t.src="https://vk.com/js/api/openapi.js?162",t.onload=function(){VK.Retargeting.Init("VK-RTRG-438992-dSBIT"),VK.Retargeting.Hit()},document.head.appendChild(t)}();</script><noscript><img src="https://vk.com/rtrg?p=VK-RTRG-438992-dSBIT" style="position:fixed; left:-999px;" alt=""/></noscript>
    <!-- /VK Retargeting -->
</body>

</html>