<?
use Bitrix\Main\Grid\Declension;

?>
<? $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/amcharts-core.js'); ?>
<? $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/amcharts-charts.js'); ?>

<div class="roulete-container">
    <div class="roulete-form">
        <a class="close" href="#" onclick="roulete.closeWindow();">X</a>
        <div class="roulete-heading">Вы участвуете в розыгрыше приза за ваш заказ!</div>
        <div class="roulete-heading">Участвует заказ №<?= $arResult['ORDER_ID']?></div>
        <?
            $countDeclension = new Declension('раз', 'раза', 'раз');
        ?>

        <div class="roulete-order-count">Вы можете крутить <?= $arResult['ORDERS_TOTAL_COUNT'] . " " . $countDeclension->get($arResult['ORDERS_TOTAL_COUNT']);?></div>
        <form>
            <div class="form-group">
                <input type="checkbox" id="roulete_agreement" name="roulete_agreement" required>
                <label for="roulete_agreement">Я принимаю <a href="#">условия акции</a></label>
            </div>
        </form>
        <a href="#" class="btn btn-roulete" onclick="roulete.roll()">КРУТИТЬ</a>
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