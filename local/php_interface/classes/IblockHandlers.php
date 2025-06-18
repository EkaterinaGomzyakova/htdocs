<?php
namespace Clanbeauty;

class IblockHandlers
{
    public static function OnAfterIBlockElementUpdate(&$arFields)
    {
        switch ($arFields['IBLOCK_ID']){
            case GOODS_IBLOCK_ID:
                CatalogHelpers::onSave($arFields['ID']);
                break;
        }
    }

    public static function OnAfterIBlockElementAdd(&$arFields)
    {
        switch ($arFields['IBLOCK_ID']){
            case GOODS_IBLOCK_ID:
                CatalogHelpers::onSave($arFields['ID']);
                break;
        }
    }

    public static function PreventImageDeletion(&$arFields)
    {
        if (empty($arFields["ID"])) {
            return true;
        }

        // Получаем текущий элемент
        $res = \CIBlockElement::GetByID($arFields["ID"]);
        if ($currentElement = $res->GetNext()) {
            // Проверяем поле PREVIEW_PICTURE
            if (isset($arFields["PREVIEW_PICTURE"])) {
                $currentPreview = $currentElement["PREVIEW_PICTURE"];
                $newPreview = $arFields["PREVIEW_PICTURE"];
                
                // Проверка на удаление или пустое значение
                if (
                    (is_array($newPreview) && isset($newPreview["del"]) && $newPreview["del"] == "Y") 
                    || (empty($newPreview) && !is_array($newPreview))
                ) {
                    // Восстанавливаем исходное значение
                    $arFields["PREVIEW_PICTURE"] = $currentPreview;
                }
            }

            // Проверяем поле DETAIL_PICTURE
            if (isset($arFields["DETAIL_PICTURE"])) {
                $currentDetail = $currentElement["DETAIL_PICTURE"];
                $newDetail = $arFields["DETAIL_PICTURE"];
                
                // Проверка на удаление или пустое значение
                if (
                    (is_array($newDetail) && isset($newDetail["del"]) && $newDetail["del"] == "Y") 
                    || (empty($newDetail) && !is_array($newDetail))
                ) {
                    // Восстанавливаем исходное значение
                    $arFields["DETAIL_PICTURE"] = $currentDetail;
                }
            }
        }
        
        return true;
    }
}