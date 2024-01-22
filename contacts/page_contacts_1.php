<?
$bUseMap = CNext::GetFrontParametrValue('CONTACTS_USE_MAP', SITE_ID) != 'N';
$bUseFeedback = CNext::GetFrontParametrValue('CONTACTS_USE_FEEDBACK', SITE_ID) != 'N';
?>
<?if($bUseMap):?>
	<div class="maxwidth-theme" style="padding: 0;">
		<?$APPLICATION->IncludeFile(SITE_DIR."include/contacts-site-map.php", Array(), Array("MODE" => "html", "TEMPLATE" => "include_area.php", "NAME" => "Карта"));?>
	</div>
<?endif;?>

<div class="contacts contacts-page-map-overlay maxwidth-theme" itemscope itemtype="http://schema.org/Organization">
	<div class="contacts-wrapper">
		<div class="row">
			<div class="col-md-3 col-sm-3 print-6">
				<table cellpadding="0" cellspasing="0">
					<tr>
						<td align="left" valign="top"><i class="fa big-icon s45 fa-map-marker"></i></td><td align="left" valign="top"><span class="dark_table">Адрес</span>
							<br />
							<span itemprop="address"><?$APPLICATION->IncludeFile(SITE_DIR."include/contacts-site-address.php", Array(), Array("MODE" => "html", "NAME" => "Address"));?></span>
						</td>
					</tr>
				</table>
			</div>
			<div class="col-md-3 col-sm-3 print-6">
				<table cellpadding="0" cellspasing="0">
					<tr>
						<td align="left" valign="top"><i class="fa big-icon s45 fa-phone"></i></td><td align="left" valign="top"> <span class="dark_table">Телефон</span>
							<br>
							<span itemprop="telephone"><?$APPLICATION->IncludeFile(SITE_DIR."include/contacts-site-phone.php", Array(), Array("MODE" => "html", "NAME" => "Phone"));?></span>
							<br>
							<span itemprop="telephone">+7 920 248 88-98</span>
						</td>
					</tr>
				</table>
			</div>
			<div class="col-md-3 col-sm-3 print-6">
				<table cellpadding="0" cellspasing="0">
					<tr>
						<td align="left" valign="top"><i class="fa big-icon s45 fa-envelope"></i></td><td align="left" valign="top"> <span class="dark_table">E-mail</span>
							<br />
							<span itemprop="email"><?$APPLICATION->IncludeFile(SITE_DIR."include/contacts-site-email.php", Array(), Array("MODE" => "html", "NAME" => "Email"));?></span>
						</td>
					</tr>
				</table>
			</div>
			<div class="col-md-3 col-sm-3 print-6">
				<table cellpadding="0" cellspasing="0">
					<tr>
						<td align="left" valign="top"><i class="fa big-icon s45 fa-clock-o"></i></td><td align="left" valign="top"> <span class="dark_table">Режим работы</span>
							<br />
							<?$APPLICATION->IncludeFile(SITE_DIR."include/contacts-site-schedule.php", Array(), Array("MODE" => "html", "NAME" => "Schedule"));?>
						</td>
					</tr>
				</table>
			</div>

			<div class="col-xs-12 move-to-catalog">
				<a class="btn social-btn social-btn-vk" target="_blank" href="https://vk.com/clanbeauty">VK</a>
				<a class="btn social-btn social-btn-tg" target="_blank" href="https://t.me/clanbeauty">Telegram</a>
				<a class="btn social-btn social-btn-ig" target="_blank" href="https://instagram.com/clanbeauty">Instagram</a>
				<a class="btn social-btn social-btn-wa" target="_blank" href="https://api.whatsapp.com/send?phone=79202488898">WhatsApp</a>
			</div>
		</div>
	</div>
</div>

<div class="maxwidth-theme <?=($bUseMap ? 'top-cart' : '');?>">
	<div class="col-xs-12" itemprop="description">
		<h1 class="h4 mb-0 pb-0">Магазин косметики ClanBeauty</h1>
		<p><?$APPLICATION->IncludeFile(SITE_DIR."include/contacts-about.php", Array(), Array("MODE" => "html", "NAME" => "Contacts about"));?></p>
	</div>

	<div class="col-xs-12 mt-5">
		<h3>ИП Ануфриева Ирина Сергеевна</h3>
		<div>
			ИНН: 482614116612<br>
			ОГРНИП: 320482700034770 от 09.09.2020<br>
			Адрес осуществления деятельности: г. Липецк, пр. Победы, 61Б
		</div>
	</div>
</div>

<?if($bUseFeedback):?>
	<?Bitrix\Main\Page\Frame::getInstance()->startDynamicWithID("contacts-form-block");?>
	<?global $arTheme;?>
	<?$APPLICATION->IncludeComponent("bitrix:form.result.new", "inline",
		Array(
			"WEB_FORM_ID" => "3",
			"IGNORE_CUSTOM_TEMPLATE" => "N",
			"USE_EXTENDED_ERRORS" => "Y",
			"SEF_MODE" => "N",
			"CACHE_TYPE" => "A",
			"CACHE_TIME" => "3600000",
			"LIST_URL" => "",
			"EDIT_URL" => "",
			"SUCCESS_URL" => "?send=ok",
			"SHOW_LICENCE" => $arTheme["SHOW_LICENCE"]["VALUE"],
			"HIDDEN_CAPTCHA" => CNext::GetFrontParametrValue('HIDDEN_CAPTCHA'),
			"CHAIN_ITEM_TEXT" => "",
			"CHAIN_ITEM_LINK" => "",
			"VARIABLE_ALIASES" => Array(
				"WEB_FORM_ID" => "WEB_FORM_ID",
				"RESULT_ID" => "RESULT_ID"
			)
		)
	);?>
	<?Bitrix\Main\Page\Frame::getInstance()->finishDynamicWithID("contacts-form-block", "");?>
<?endif;?>