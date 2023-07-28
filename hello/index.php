<? include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php"); ?>
<!doctype html>
<html>

<head>
    <meta charset="windows-1251">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Добро пожаловать в Бьюти-семью! Clanbeauty.ru</title>
    <meta name="description" content="Интернет-магазин косметики из Кореи, США и Европы. Корейская косметика.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#295C4F" />
    <meta name="format-detection" content="telephone=no">



    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/main.css?<?= rand(); ?>">

    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/main.js?<?= rand(); ?>"></script>
    <? $APPLICATION->ShowHead(); ?>
    <?
    CModule::IncludeModule("aspro.next");
    CNext::SetJSOptions();
    ?>
</head>

<body>
    <div class="main-container">
        <div class="container">
            <a href="/?utm_source=hello" class="logo"></a>
            <?//<i class="icon icon-star"></i>?>
            <h1 class="text-center">О нас</h1>
            <p class="text-center">Привет! Мы — интернет-магазин косметики из Кореи, США и Европы. Мы помогаем подобрать лучший уход для кожи на консультациях и стать еще прекраснее! Доставка по всей России.</p>
            <a href="#" class="btn btn-white" onclick="$('.socials').slideDown(); return false;" style="margin-bottom: 30px;">Записаться на консультацию</a>

            <div class="socials" style="display: none;">
                <p>Пишите нам прямо сейчас в удобный мессенджер</p>
                <a class="social-icon" href="https://t.me/CLAN_BEAUTY">
                    <i class="icon tg-icon"></i>
                    <span>Telegram</span>
                </a>
                <a class="social-icon" href="https://api.whatsapp.com/send?phone=79202488898">
                    <i class="icon wa-icon"></i>
                    <span>Whatsapp</span>
                </a>
                <a class="social-icon" href="https://vk.com/clanbeauty">
                    <i class="icon vk-icon"></i>
                    <span>Vkontakte</span>
                </a>
            </div>

            <a href="/?utm_source=hello" class="btn btn-green">Перейти на сайт</a>
            <a href="#" class="btn btn-white" onclick="$('.features').slideDown(); return false;">Как сэкономить в ClanBeauty?</a>

            <ul class="features" style="display: none;">
                <li>Используйте <strong>промокод FIRST</strong>, чтобы получить <strong>скидку -5% на первый заказ</strong></li>
                <li>У нас действует накопительная система скидок от 3% до 10%</li>
                <li>Кешбек beauty-баллами — можно оплатить до 5% от стоимости заказа</li>
                <li>Оплата Долями — сервис оплаты покупок частями</li>
            </ul>

            <div class="button-line">
                <a href="/offers/discount/?utm_source=hello" class="btn btn-green btn-with-icon btn-with-icon-percent">Распродажа</a>
                <a href="/offers/novelty/?utm_source=hello" class="btn btn-green btn-with-icon btn-with-icon-new">Новинки</a>
            </div>

            <div class="subscribe">
                <p>Подписывайтесь на нас в социальных сетях, чтобы быть в курсе последних акций и промокодов на скидку, а также получать полезную информацию об уходе за собой и смотреть обзоры на средства!</p>
                <div class="subscribe-buttons">
                    <div class="subscribe-buttons-item">
                        <a href="https://t.me/clanbeauty">Мы в Telegram <i class="icon tg-icon"></i></a>
                    </div>
                    <div class="subscribe-buttons-item">
                        <a href="https://vk.com/clanbeauty">Мы в Вконтакте <i class="icon vk-icon"></a></i>
                    </div>
                </div>
            </div>
        </div>

        <? /*
        <div class="marta8">
            <a class="btn btn-white" href="/catalog/gift-certificates/?utm_source=hello">Купить сертификат</a>
            <a class="btn btn-white" href="/catalog/8_marta/?utm_source=hello">Купить подарки</a>
            <div class="marta8-bottom">
                <p>Мы также принимаем заказы на <i>корпоративные подарки</i> и подарочные сертификаты. При покупке оптом порадуем красивой скидкой. Заказы принимаем онлайн и офлайн.</p>
            </div>
        </div>
        */?>

        <div class="davines-top">
            <a href="/info/brands/davines/?utm_source=hello">
                <i class="davines-logo"></i>
            </a>
            <img src="img/davines-banki.png" alt="davines">
            <h2 class="text-center">Салонный уход для волос теперь доступен в Clanbeauty</h2>

            <a class="btn btn-white" href="#" onclick="scrollToDavinesForm();">Записаться</a>
            <a class="btn btn-white" href="#" onclick="$('.davines-wrapper').slideDown(); return false;">Подробнее</a>
        </div>

        <div class="davines-wrapper" style="display: none;">
            <p class="davines-text">Наш мастер предварительно проанализирует состояние волос и вы сможете подобрать именно ту процедуру, которая будет максимально актуальна и даст нужный результат.
                <br><br>
                Сама процедура — это максимум расслабления, комфорта и релакса. Только представьте: приглушенный свет, тихая музыка, массаж головы и аромат средств Davines.
                <br><br>
                Настоящий SPA для ваших волос.
            </p>

            <h2>Уходы</h2>
            <ol class="davines-services">
                <li>
                    <p class="davines-services-heading"><strong>Абсолютная красота волос</strong></p>
                    <p>Уход, направленный на <strong>Максимальное питание и увлажнение волос</strong>. Основной компонент средств — масло аннато, богатое бета-кератином. Даёт потрясающий эффект — волосы напитанные, более густые и плотные, но максимально шелковистые и без потери объема. Мягкие на ощупь и с красивейшим блеском и зеркальной гладкостью.</p>
                </li>
                <li>
                    <p class="davines-services-heading"><strong>Кератиновое чудо</strong></p>
                    <p>Глубокое восстановление структуры волоса, реконструкция стержня волоса и предотвращение ломкости. <strong>Новая жизнь даже для очень поврежденных, сухих и тусклых волос</strong>. Рекомендуется сделать курс из 2-6 процедур.</p>
                </li>
                <li>
                    <p class="davines-services-heading"><strong>Уплотнение и объем</strong></p>
                    <p>Объем, плотность и густота без утяжеления для всех типов волос. Рассыпчатые, здоровые, эластичные волосы. Формула средств содержит фитоактивы сливы, которые тонизируют кожу головы и борются с клеточным старением.
                        <br><br>
                        Уход <strong>идеально подойдет</strong> всем типам волос, особенно <strong>тонким и сухим</strong>, нуждающимся в уплотнении и дополнительной густоте. Для тех кто любит эффект «густой шапки волос», плотности — это для вас!
                    </p>
                </li>
                <li>
                    <p class="davines-services-heading"><strong>Идеальный блонд</strong></p>
                    <p>
                        Мультифункциональный подход за уходом блонд — легко и быстро отвечает на все запросы осветленных и блонд волос, для теплых, холодных и естественных оттенков.
                        <br><br>
                        Мгновенный косметический эффект — <strong>питание, увлажнение, эластичность и блеск волос</strong>. Даёт защитное и восстанавливающее действие от сухости, ломкости и тусколости волос. И, конечно же, предотвращенает появление нежелательных оттенков и усиливает сияние.
                    </p>
                </li>
                <li>
                    <p class="davines-services-heading"><strong>Мультимаскинг</strong></p>
                    <p>
                        <strong>Инновационная процедура для ваших волос</strong>. Комбинация нескольких масок на разных участках: кожа головы, длина и кончики. Разноцелевое действие во время одной процедуры.
                    </p>
                </li>
            </ol>

            <div class="davines-price">
                <h2>Прайс</h2>
                <table>
                    <tr>
                        <td>Услуги</td>
                        <td>Короткие</td>
                        <td>Средние</td>
                        <td>Длинные</td>
                    </tr>
                    <tr>
                        <td>Абсолютная красота волос</td>
                        <td><nobr>2 190<small> руб.</small></nobr></td>
                        <td><nobr>2 550<small> руб.</small></nobr></td>
                        <td><nobr>3 190<small> руб.</small></nobr></td>
                    </tr>
                    <tr>
                        <td>Кератиновое чудо</td>
                        <td><nobr>1 990<small> руб.</small></nobr></td>
                        <td><nobr>2 750<small> руб.</small></nobr></td>
                        <td><nobr>3 490<small> руб.</small></nobr></td>
                    </tr>
                    <tr>
                        <td>Кератиновое чудо INTENSE</td>
                        <td><nobr>2 290<small> руб.</small></nobr></td>
                        <td><nobr>3 150<small> руб.</small></nobr></td>
                        <td><nobr>3 890<small> руб.</small></nobr></td>
                    </tr>
                    <tr>
                        <td>Кератиновое чудо MORE INTENSE</td>
                        <td><nobr>2 890<small> руб.</small></nobr></td>
                        <td><nobr>3 650<small> руб.</small></nobr></td>
                        <td><nobr>4 390<small> руб.</small></nobr></td>
                    </tr>
                    <tr>
                        <td>Уплотнение и объем REPLUMPING</td>
                        <td><nobr>1 690<small> руб.</small></nobr></td>
                        <td><nobr>2 190<small> руб.</small></nobr></td>
                        <td><nobr>2 690<small> руб.</small></nobr></td>
                    </tr>
                    <tr>
                        <td>Идеальный блонд HEART OF GLASS</td>
                        <td><nobr>1 990<small> руб.</small></nobr></td>
                        <td><nobr>2 390<small> руб.</small></nobr></td>
                        <td><nobr>2 790<small> руб.</small></nobr></td>
                    </tr>
                    <tr>
                        <td>Мультимаскинг</td>
                        <td><nobr>1 190<small> руб.</small></nobr></td>
                        <td><nobr>1 250<small> руб.</small></nobr></td>
                        <td><nobr>1 390<small> руб.</small></nobr></td>
                    </tr>
                </table>

                <p>В финале получаем классную лёгкую укладку и потрясающе красивые волосы!</p>
                <p><strong>Хотите записаться на уход для волос Davines?</strong></p>
                <p>Заполняйте форму и мы свяжемся с Вами, чтобы подобрать удобную дату и время.</p>
                <i class="icon icon-price-arrow"></i>
                <a href="#" class="btn btn-white" onclick="$('.davines_form_content').slideDown(); return false;">Записаться на уход для волос</a>
            </div>
        </div>

        <div class="davines_form_content" style="display:none;">
            <? $APPLICATION->IncludeComponent(
                "bitrix:form.result.new",
                "inline",
                array(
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
                    "HIDE_SUCCESS" => "Y",
                    "SHOW_LICENCE" => "Y",
                    "SUCCESS_URL" => "?send=ok",
                    "USE_EXTENDED_ERRORS" => "Y",
                    "VARIABLE_ALIASES" => array(
                        "RESULT_ID" => "RESULT_ID",
                        "WEB_FORM_ID" => "WEB_FORM_ID"
                    ),
                    "WEB_FORM_ID" => "5"
                )
            ); ?>
        </div>

        <div class="questions">
            <h2 class="text-center">Вопросы</h2>
            <div class="questions-question">
                <a class="questions-ask">Как сделать заказ?</a>
                <div class="question-answer">Вы можете сделать заказ самостоятельно на сайте или написать нам в любой из мессенджеров или соцсеть. Мы поможем оформить заказ.</div>
            </div>
            <div class="questions-question">
                <a class="questions-ask">Как оплатить заказ?</a>
                <div class="question-answer">Вы можете оплатить заказ банковской картой на сайте, банковской картой или наличными в магазине или воспользоваться сервисом оплаты Долями.</div>
            </div>
            <div class="questions-question">
                <a class="questions-ask">Когда я получу свой заказ?</a>
                <div class="question-answer">
                    Срок получения заказа зависят от способ доставки.
                    <ul>
                        <li>Курьером по Липецку — в день заказ или на следующий день <small>(в период продаж сроки доставки могут увеличиться)</small></li>
                        <li>Доставка до пункта самовывоза СДЭК или Почта России обычно занимает 2-3 дня по ЦФО и 4-6 по России</li>
                        <li>Также вы можете забрать свой заказ из нашего магазина по адресу г. Липецк, пр. Победы, 61 Б</li>
                    </ul>
                    </p>
                </div>
            </div>
            <div class="questions-question">
                <a class="questions-ask">У вас оригинальная продукция?</a>
                <div class="question-answer">Да, продукция полностью оригинальна и сертифицирована</div>
            </div>
        </div>


        <div class="socials">
            <h2 class="text-center">Остались вопросы? Напишите нам!</h2>
            <a class="social-icon" href="https://t.me/CLAN_BEAUTY">
                <i class="icon tg-icon"></i>
                <span>Telegram</span>
            </a>
            <a class="social-icon" href="https://api.whatsapp.com/send?phone=79202488898">
                <i class="icon wa-icon"></i>
                <span>Whatsapp</span>
            </a>
            <a class="social-icon" href="https://vk.com/clanbeauty">
                <i class="icon vk-icon"></i>
                <span>Vkontakte</span>
            </a>
        </div>

        <div class="working-hours">
            <p>Режим работы:</p>
            <p>Ежедневно с 10:00 до 20:00</p>

            <div class="button-line">
                <a href="https://t.me/clanbeauty">Мы в Telegram</a>
                <a href="https://vk.com/clanbeauty">Мы Вконтакте</a>
            </div>

            <div class="address">
                <p>г. Липецк, пр. Победы, 61 Б</p>
                <p><a href="tel:+79202488898">+7 920 248 88 98</a></p>
                <p><a href="mailto:sales@clanbeauty.ru">sales@clanbeauty.ru</a></p>
            </div>

            <div class="legals">
                ИП Ануфриева Ирина Сергеевна
                <br>
                ИНН: 482614116612, ОГРНИП: 320482700034770 от 09.09.2020
                <br>
                Адрес осуществления деятельности: г. Липецк, пр. Победы, 61 Б
            </div>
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
</body>

</html>