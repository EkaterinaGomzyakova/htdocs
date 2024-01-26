<?php

AddEventHandler("iblock", "OnBeforeIBlockElementUpdate", ["ArticlesReplace", "replaceArticleWrongCharacters"]);
AddEventHandler("iblock", "OnBeforeIBlockElementAdd", ["ArticlesReplace", "replaceArticleWrongCharacters"]);

class ArticlesReplace
{
    public static function replaceArticleWrongCharacters(&$arFields)
    {
        if ($arFields['IBLOCK_ID'] == ARTICLES_IBLOCK_ID) {
            if(!empty($arFields['PREVIEW_TEXT'])) {
                $arFields['PREVIEW_TEXT'] = self::replaceWrongChar($arFields['PREVIEW_TEXT']);
            }
            
            if(!empty($arFields['DETAIL_TEXT'])) {
                $arFields['DETAIL_TEXT'] = self::replaceWrongChar($arFields['DETAIL_TEXT']);
            }
        }
    }

    public static function replaceWrongChar($string) {
        static $replaceTable = [
            'и&#774;' => "й",
            'е&#776;' => "ё",
            '&#10240;' => ""
        ];
        return str_replace(array_keys($replaceTable), array_values($replaceTable), $string);
    }
}