<? $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/amcharts-core.js'); ?>
<? $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/amcharts-charts.js'); ?>

<div class="roulete-container">
    <div class="roulete-form">
        <a class="close" href="#" onclick="roulete.closeWindow();">X</a>
        <div class="roulete-heading">Вы участвуете в розыгрыше приза за ваш заказ!</div>
        <div class="roulete-order-id">Участвует заказ №<?= $arResult['ORDER_ID']?></div>
        <a href="#" class="btn btn-roulete" onclick="roulete.roll()">Мне повезёт!</a>
        <div id="roulete-message" style="display: none;"><small>Запускаем рулетку</small></div>

        <div class="roulete-circle-container">
            <div id="roulete-circle"></div>
        </div>

    </div>
</div>
<script defer>
    let roulete = new Roulete('<?= $this->getComponent()->getSignedParameters()?>');
    const prizes = <?= CUtil::PhpToJSObject($arResult['PRIZES']['JS_DATA']); ?>;
    roulete.initChart(prizes);
</script>