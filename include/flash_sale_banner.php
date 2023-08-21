<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

CJSCore::Init("date");
$flashsale_date = DateTime::createFromFormat('d.m.Y H:i:s', '21.08.2023 18:00:00');
?>

<style>
    .flashsale_outer {
        background-color: #FB8E68;
        padding: 20px 4px;
    }

    .flashsale_title {
        font-size: 40px;
        text-align: center;
        text-transform: uppercase;
        color: #fff;
        height: 70px;
        line-height: 70px;
        margin-bottom: 12px;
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

    .flashsale_footer {
        font-size: 20px;
        color: #fff;
        text-align: center;
        height: 70px;
        line-height: 70px;

    }

    .flashsale_afterline {
        line-height: 1;
        margin-bottom: 20px;
    }

    .flashsale_afterline h3, .flashsale_afterline p {
        line-height: 1.1;
        margin: 6px 0;
    }
</style>

<div class="flashsale_outer" data-flashsale-end="<?= $flashsale_date->format('d.m.Y H:i:s') ?>">
    <div class="flashsale_title">
        Flash <i>sale</i>
    </div>
    <div class="flashsale_timer_outer">
        <div class="flashsale_timer_hours_container">
            <div class="flashsale_timer_hours_digits">
                20
            </div>
            <div class="flashsale_timer_hours_description">
                часов
            </div>
        </div>
        <div class="flashsale_timer_minutes_container">
            <div class="flashsale_timer_minutes_digits">
                14
            </div>
            <div class="flashsale_timer_minutes_description">
                минут
            </div>
        </div>
        <div class="flashsale_timer_seconds_container">
            <div class="flashsale_timer_seconds_digits">
                03
            </div>
            <div class="flashsale_timer_seconds_description">
                секунд
            </div>
        </div>
    </div>
    <div class="flashsale_footer">
        До 60% + 25% по промо-коду
    </div>
</div>
<div class="maxwidth-theme flashsale_afterline">
    <h3>Только один день!</h3>
    <p>Успейте купить</p>
</div>

<script>
    let flashsale_datetime = $('.flashsale_outer').attr('data-flashsale-end');
    console.log(flashsale_datetime);
</script>
