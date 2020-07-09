<?php
AddEventHandler("main", "OnAdminListDisplay", "MyOnAdminListDisplay");

function MyOnAdminListDisplay(&$oAdminList)
{
    global $USER;
    CModule::IncludeModule("wl.snailshop");
    if (WL\SnailShop::userIsStaff()) {

        if (strpos($oAdminList->table_id, "tbl_iblock_list") === 0) {
            $arActions = $oAdminList->arActions;
            $arActions['printSticker'] = [
                "action" => "generateStickerUrl()",
                "name" => "[Snail] Печать этикеток",
                "value" => "printSticker",
            ];
            $oAdminList->AddGroupActionTable($arActions);
        }
    }
}
