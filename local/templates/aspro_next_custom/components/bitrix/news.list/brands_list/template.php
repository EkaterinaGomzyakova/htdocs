<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<? $this->setFrameMode( true ); ?>
    <ul class="brands-first-char-list">
        <? foreach ($arResult['SYMBOLS_NAV_EN'] as $symb => $count): ?>
            <li class="js-brand-nav-en">
                <? if ($count > 0): ?>
                    <a href="#" class="js-brands-first-char" data-symb="<?= $symb ?>"><?= $symb ?></a>
                <? else: ?>
                    <span><?= $symb ?></span>
                <? endif; ?>
            </li>
        <? endforeach; ?>
        <? foreach ($arResult['SYMBOLS_NAV_RU'] as $symb => $count): ?>
            <li class="js-brand-nav-ru" style="display: none">
                <? if ($count > 0): ?>
                    <a href="#" class="js-brands-first-char" data-symb="<?= $symb ?>"><?= $symb ?></a>
                <? else: ?>
                    <span><?= $symb ?></span>
                <? endif; ?>
            </li>
        <? endforeach; ?>
        <li><a href="#" class="js-brands-nav-ru">А - Я</a></li>
        <li><a href="#" class="js-brands-nav-en" style="display: none">A - Z</a></li>
        <li><a href="#" class="js-brands-first-char" data-symb="all">Все бренды</a></li>
    </ul>
<?if($arResult["ITEMS"]):?>
	<div class="brand_wrapper">
		<?if($arParams["TITLE_BLOCK"] || $arParams["TITLE_BLOCK_ALL"]):?>
			<div class="top_block">
				<h3 class="title_block"><?=$arParams["TITLE_BLOCK"];?></h3>
				<a href="<?=SITE_DIR.$arParams["ALL_URL"];?>"><?=$arParams["TITLE_BLOCK_ALL"] ;?></a>
			</div>
		<?endif;?>
		<div class="row margin0">
			<div class="brands_list">
				<?foreach( $arResult["ITEMS"] as $arItem ){
					$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
					$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
					?>
					<div class="col-lg-2 col-md-3 col-sm-3 col-xs-4 item js-partner-item" data-fname="<?= $arItem['FIRST_SYMBOL_NAME'] ?>">
						<div id="<?=$this->GetEditAreaId($arItem['ID']);?>">
							<a href="<?=$arItem["DETAIL_PAGE_URL"]?>">
								<span><?=$arItem["NAME"]?></span>
							</a>
						</div>
					</div>
				<?}?>
			</div>
		</div>
	</div>
<?endif;?>