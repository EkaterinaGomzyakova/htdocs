<?php
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Localization\Loc;

$templateFolder = $component->GetPath() . "/templates/.default";
dump($templateFolder);

// Получаем содержимое языкового файла
$ARJSMESS = Loc::LoadLanguageFile($_SERVER["DOCUMENT_ROOT"].$templateFolder."/script.js.php");
if (!empty($ARJSMESS)) {
    // Добавляем объект с переводами.
    Asset::getInstance()->AddString("<sc ript type=\"text/javascript\">BX.message(".CUtil::PhpToJSObject($ARJSMESS).")</sc ript>");
}