<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

global $DB;
$nowDate = $DB->FormatDate(date("Y-m-d H:i:s"), "YYYY-MM-DD HH:MI:SS", CSite::GetDateFormat("FULL"));

$dbProductDiscountBanner = CCatalogDiscount::GetList(
    ['ID' => 'DESC'],
    [
        'SITE_ID' => 's1',
        'ACTIVE' => 'Y',
        '+<ACTIVE_FROM' => $nowDate,
        '>ACTIVE_TO' => $nowDate,
        'USE_COUPONS' => 'N',
        'XML_ID' => 'BANNER',
    ],
    false,
    false,
    ['NAME', 'ACTIVE_TO', 'NOTES'],
);
if ($arProductDiscountBanner = $dbProductDiscountBanner->Fetch()) {
    $flashsale_date = DateTime::createFromFormat(
        'd.m.Y H:i:s',
        $arProductDiscountBanner['ACTIVE_TO'],
        new DateTimeZone('Europe/Moscow')
    );
    $flashsaleDiff = date_diff($flashsale_date, new DateTime);
    ?>
    <style>
        .flashsale_outer {
            background-color: #FB8E68;
            padding: 20px 4px;
            cursor: pointer;
        }

        .flashsale_title h2 {
            margin: 20px 0 20px 0;
            font-weight: normal;
            font-size: 40px;
            line-height: 1.2;
            text-align: center;
            text-transform: uppercase;
            color: #fff;
        }

        .flashsale_timer_outer {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: flex-start;
            gap: 25px;
        }

        .flashsale_timer_hours_container, .flashsale_timer_minutes_container, .flashsale_timer_seconds_container {
            width: 120px;
            height: 100%;
        }

        .flashsale_timer_hours_digits, .flashsale_timer_minutes_digits, .flashsale_timer_seconds_digits {
            border: solid 1px #fff;
            border-radius: 30px;
            font-size: 60px;
            font-weight: 600;
            height: 100px;
            line-height: 100px;
            color: #fff;
            text-align: center;
            padding: 0;
            margin: 0;
        }

        .flashsale_timer_hours_description, .flashsale_timer_minutes_description, .flashsale_timer_seconds_description {
            font-size: 20px;
            font-weight: 600;
            color: #fff;
            text-align: center;
        }

        .flashsale_footer p {
            font-size: 20px;
            color: #fff;
            text-align: center;
            line-height: 1.1;
            margin: 20px 0 20px 0;
        }
    </style>

    <div class="maxwidth-theme flashsale_container flashsale_outer"
         data-flashsale-end="<?= $flashsale_date->format('Y m d H i s') ?>">
        <div class="flashsale_title">
            <h2>
                <?= $arProductDiscountBanner['NAME'] ?>
            </h2>
        </div>
        <div class="flashsale_timer_outer">
            <div class="flashsale_timer_hours_container">
                <div class="flashsale_timer_hours_digits">
                    <?= str_pad($flashsaleDiff->h + $flashsaleDiff->d * 24, 2, '0', STR_PAD_LEFT) ?>
                </div>
                <div class="flashsale_timer_hours_description">
                    часов
                </div>
            </div>
            <div class="flashsale_timer_minutes_container">
                <div class="flashsale_timer_minutes_digits">
                    <?= str_pad($flashsaleDiff->i, 2, '0', STR_PAD_LEFT) ?>
                </div>
                <div class="flashsale_timer_minutes_description">
                    минут
                </div>
            </div>
            <div class="flashsale_timer_seconds_container">
                <div class="flashsale_timer_seconds_digits">
                    <?= str_pad($flashsaleDiff->s, 2, '0', STR_PAD_LEFT) ?>
                </div>
                <div class="flashsale_timer_seconds_description">
                    секунд
                </div>
            </div>
        </div>
        <div class="flashsale_footer">
            <p>
                <?= nl2br($arProductDiscountBanner['NOTES']) ?>
            </p>
        </div>
    </div>

    <script>
        let arFlashsale = $('.flashsale_outer').attr('data-flashsale-end').split(' ');
        var dtFlashsaleEnd = new Date(
            parseInt(arFlashsale[0], 10),
            parseInt(arFlashsale[1], 10) - 1,
            parseInt(arFlashsale[2], 10),
            parseInt(arFlashsale[3], 10),
            parseInt(arFlashsale[4], 10),
            parseInt(arFlashsale[5], 10),
        );
        $('.flashsale_outer').click(e => {
            window.location.href = '/offers/discount/';
        });
        var intervalFlashsale = setInterval(() => {
            let totalSeconds = parseInt((dtFlashsaleEnd - new Date()) / 1000);
            if (totalSeconds < 0) {
                clearInterval(intervalFlashsale);
                $('.flashsale_container').hide();
                return;
            }
            let totalMinutes = Math.floor(totalSeconds / 60);
            let seconds = totalSeconds % 60;
            let hours = Math.floor(totalMinutes / 60);
            let minutes = totalMinutes % 60;
            seconds = String(seconds).padStart(2, '0');
            hours = String(hours).padStart(2, '0');
            minutes = String(minutes).padStart(2, '0');
            $('.flashsale_timer_hours_digits').text(hours);
            $('.flashsale_timer_minutes_digits').text(minutes);
            $('.flashsale_timer_seconds_digits').text(seconds);
        }, 1000);
    </script>
<?php
}
?>
