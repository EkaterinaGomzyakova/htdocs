<?
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Application;
use Bitrix\Main\Loader;

Loc::loadMessages(__FILE__);

// получаем идентификатор модуля
$request = Application::getInstance()->getContext()->getRequest();
$module_id = htmlspecialchars($request['mid'] != '' ? $request['mid'] : $request['id']);
$lang = LANGUAGE_ID;
$url = "{$APPLICATION->getCurPage()}?mid={$module_id}&lang={$lang}";
// подключаем наш модуль
Loader::includeModule($module_id);

$aTabs = array(
    array(
        "DIV" => "edit1",
        "TAB" => "Настройки",
        "OPTIONS" => array(
            Loc::getMessage("FALBAR_TOTOP_OPTIONS_TAB_COMMON"),
            array(
                "server_url",
                "Адрес Сервера лояльности",
                "http://onec.clanbeauty.ru:6080/UNF_main/hs/loyaltyservice",
                array("text", 100)
            ),
            array(
                "user_name",
                "Имя пользователя",
                "",
                array("text", 20)
            ),
            array(
                "user_password",
                "Пароль",
                "",
                array("text", 20)
            ),
        )
    ),
);

if ($request->isPost() && check_bitrix_sessid()) {
    foreach ($aTabs as $aTab) {
        __AdmSettingsSaveOptions($module_id, $aTab['OPTIONS']);
    }
    LocalRedirect($url);
}

$tabControl = new CAdminTabControl("tabControl", $aTabs);
$tabControl->Begin(); ?>
<form action="<? echo ($APPLICATION->GetCurPage()); ?>?mid=<? echo ($module_id); ?>&lang=<?= LANGUAGE_ID; ?>"
    method="post">
    <?= bitrix_sessid_post(); ?>
    <?
    foreach ($aTabs as $aTab) {
        if ($aTab["OPTIONS"]) {
            $tabControl->BeginNextTab();
            __AdmSettingsDrawList($module_id, $aTab["OPTIONS"]);
        }
    }

    $tabControl->Buttons();
    ?>

    <input type="submit" name="apply" value="Сохранить" class="adm-btn-save" />



</form>
<? $tabControl->EndTab(); ?>