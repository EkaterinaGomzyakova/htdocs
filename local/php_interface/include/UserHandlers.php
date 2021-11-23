<?php


namespace WL;

class UserHandlers
{
    public static function OnBeforeUserRegister(&$arFields)
    {
        global $APPLICATION;
        $phone = '+' . preg_replace("/[^0-9]/", '', $arFields['PERSONAL_PHONE']);
        $arFields['LOGIN'] = $phone;
        //проверям корректность номера телефона
        $phoneNumber = \Bitrix\Main\PhoneNumber\Parser::getInstance()->parse($phone);
        if(!$phoneNumber->isValid())
        {
            $APPLICATION->ThrowException('Указан некорректный номер телефона.');
            return false;
        }

        //Проверяем есть ли запись в таблице авторизации по номеру телефона и если запись есть, то запрещаем регистрацию
        $userPhoneAuth = \Bitrix\Main\UserPhoneAuthTable::getList([
            'filter' => ['PHONE_NUMBER' => '+' . preg_replace("/[^0-9]/", '', $arFields['PERSONAL_PHONE'])]
        ])->fetch();
        if (!empty($userPhoneAuth)) {
            $APPLICATION->ThrowException('Вы уже зарегистрированы на сайте. Войдите в личный кабинет.');
            return false;
        }
    }

    public static function OnAfterUserRegister(&$arFields)
    {
        if(intval($arFields['USER_ID']) > 0) {
            //Проверяем есть ли запись в таблице авторизации по номеру телефона и если записи нет, то добавляем ее
            $phone = '+' . preg_replace("/[^0-9]/", '', $arFields['PERSONAL_PHONE']);
            $userPhoneAuth = \Bitrix\Main\UserPhoneAuthTable::getList([
                'filter' => ['PHONE_NUMBER' => $phone]
            ])->fetch();
            if (empty($userPhoneAuth)) {
                //Проверяем создан ли пользователь из публичке, если да, то сразу подтверждаем телефон
                $confirmed = 'N';
                if($arFields['LOGIN'] == $phone){
                    $confirmed = 'Y';
                }
                \Bitrix\Main\UserPhoneAuthTable::add(array(
                    "USER_ID" => $arFields['USER_ID'],
                    "PHONE_NUMBER" => $phone,
                    "CONFIRMED" => $confirmed,
                    "OTP_SECRET" => uniqid()
                ));
            }
        }
    }
}