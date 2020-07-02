<?php
AddEventHandler("main", "OnAdminListDisplay", "MyOnAdminListDisplay");

function MyOnAdminListDisplay(&$oAdminList)
{
    global $USER;
    if (!$USER->isAdmin()) {
        return;
    }
    if (strpos($oAdminList->table_id, "tbl_iblock_list") === 0) {
        $arActions = $oAdminList->arActions;
        $arActions['printSticker'] = [
            "action" => "generateStickerUrl()",
            "name" =>"[Snail] Печать этикеток",
            "value" => "printSticker",
        ];
        $oAdminList->AddGroupActionTable($arActions);
    }
}