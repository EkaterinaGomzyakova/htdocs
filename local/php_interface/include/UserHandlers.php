<?php


namespace WL;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Diag;
use CSaleDiscount;

class UserHandlers
{
    public static function OnBeforeUserRegister(&$arFields)
    {
        global $APPLICATION;
        $phone = '+' . preg_replace("/[^0-9]/", '', $arFields['PERSONAL_PHONE']);
        $arFields['LOGIN'] = $phone;
        //провер€м корректность номера телефона
        $phoneNumber = \Bitrix\Main\PhoneNumber\Parser::getInstance()->parse($phone);
        if(!$phoneNumber->isValid())
        {
            $APPLICATION->ThrowException('”казан некорректный номер телефона.');
            return false;
        }

        //ѕровер€ем есть ли запись в таблице авторизации по номеру телефона и если запись есть, то запрещаем регистрацию
        $userPhoneAuth = \Bitrix\Main\UserPhoneAuthTable::getList([
            'filter' => ['PHONE_NUMBER' => '+' . preg_replace("/[^0-9]/", '', $arFields['PERSONAL_PHONE'])]
        ])->fetch();
        if (!empty($userPhoneAuth)) {
            $APPLICATION->ThrowException('¬ы уже зарегистрированы на сайте. ¬ойдите в личный кабинет.');
            return false;
        }
    }

    public static function OnAfterUserRegister(&$arFields)
    {
        if(intval($arFields['USER_ID']) > 0) {
            //ѕровер€ем есть ли запись в таблице авторизации по номеру телефона и если записи нет, то добавл€ем ее
            $phone = '+' . preg_replace("/[^0-9]/", '', $arFields['PERSONAL_PHONE']);
            $userPhoneAuth = \Bitrix\Main\UserPhoneAuthTable::getList([
                'filter' => ['PHONE_NUMBER' => $phone]
            ])->fetch();
            if (empty($userPhoneAuth)) {
                //ѕровер€ем создан ли пользователь из публичке, если да, то сразу подтверждаем телефон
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

    public static function OnAfterUserAdd(&$arFields)
    {
        $referalActive = Option::get('wl.snailshop', 'referal_is_active');
        $referalXmlIDBasketRule = Option::get('wl.snailshop', 'referal_xml_id_basket_rule');
        $referalMinimumOrderAmount = Option::get('wl.snailshop', 'referal_minimum_order_amount');
        $referalNumberPoints = Option::get('wl.snailshop', 'referal_number_points');

        Diag\Debug::dumpToFile($referalActive, $varName = "referalActive", $fileName = "dump.log");
        Diag\Debug::dumpToFile($referalXmlIDBasketRule, $varName = "referalXmlIDBasketRule", $fileName = "dump.log");
        Diag\Debug::dumpToFile($referalMinimumOrderAmount, $varName = "referalMinimumOrderAmount", $fileName = "dump.log");
        Diag\Debug::dumpToFile($referalNumberPoints, $varName = "referalNumberPoints", $fileName = "dump.log");

        Diag\Debug::dumpToFile($arFields["ID"], $varName = "", $fileName = "dump.log");


        if (!empty($arFields["ID"]) && $referalActive == "Y" && !empty($referalXmlIDBasketRule)) {

            //получение id правила корзины по его xml_id

            $dbResultBasketRules = CSaleDiscount::GetList(
                ["SORT" => "ASC"],
                [
                    "XML_ID" => $referalXmlIDBasketRule
                ],
                false,
                false,
                ["ID"]
            );

            if ($arResultBasketRule = $dbResultBasketRules->Fetch()) {
                $idReferalBasketRule = $arResultBasketRule["ID"];
            }

            //создаем купон дл€ нового зарегистрированного пользовател€
            if ($idReferalBasketRule) {
                try {
                    $fields['COUNT'] = 1;
                    $coupon = 'REF-' . $arFields["ID"];

                    $fields['COUPON'] = array(
                        'DISCOUNT_ID' => $idReferalBasketRule,
                        'ACTIVE_FROM' => null,
                        'ACTIVE_TO' => null,
                        'TYPE' => \Bitrix\Sale\Internals\DiscountCouponTable::TYPE_MULTI_ORDER,
                        'MAX_USE' => 0,
                        "COUPON" => $coupon,
                    );
                    $couponsResult = \Bitrix\Sale\Internals\DiscountCouponTable::add(
                        $fields['COUPON'],
                        $fields['COUNT']
                    );

                    //отладка
                    if (!$couponsResult->isSuccess()) {
                        $errors = $couponsResult->getErrorMessages();
                    } else {
                    }
                }catch (\Exception $exception){

                }
            }
        }
    }
}