<?php

namespace WL\OnecLoyalty;
use Bitrix\Main\Config\Option;
use Exception;
use Bitrix\Main\Diag\Debug;
use Bitrix\Main\Web\HttpClient;


class Loyalty
{
    protected static $severUrl;
    protected static $userName;
    protected static $userPassword;
    private static function init()
    {
        if (empty(self::$severUrl)) {
            self::$severUrl = Option::get('wl.onec_loyalty', 'server_url');
        }

        if (empty(self::$userName)) {
            self::$userName = Option::get('wl.onec_loyalty', 'user_name');
        }

        if (empty(self::$userPassword)) {
            self::$userPassword = Option::get('wl.onec_loyalty', 'user_password');
        }
    }

    private static function sendRequest($postGet, $methodName, $params): mixed
    {
        self::init();

        try {
            $url = self::$severUrl . '/' . $methodName . '?' . http_build_query($params);

            $httpClient = new HttpClient();
            $httpClient->setTimeout(1);
            $cookie = $httpClient->getCookies()->toArray();
            $httpClient->setAuthorization(self::$userName, self::$userPassword);
            $httpClient->setCookies($cookie);
            $httpClient->query($postGet, $url, $params);
            $response = $httpClient->getResult();
            if (!empty($response)) {
                return json_decode($response, true);
            } else {
                return null;
            }
        } catch (Exception $e) {
            Debug::writeToFile(
                [
                    'method' => __METHOD__,
                    'methodName' => $methodName,
                    'params' => $params,
                    'message' => $e->getMessage()
                ],
                '',
                $_SERVER['DOCUMENT_ROOT'] . '/loyalty_log.txt'
            );
        }
        return null;
    }

    public static function ping(): bool
    {
        $response = self::sendRequest('GET', 'ping', []);
        if (!empty($response['ErrorMessage'])) {
            Debug::writeToFile(
                [
                    'method' => __METHOD__,
                    'message' => $response['ErrorMessage']
                ],
                '',
                $_SERVER['DOCUMENT_ROOT'] . '/loyalty_log.txt'
            );
            return false;
        } else {
            return $response['Connection'];
        }
    }

    //Получить бонусы по номеру телефона
    public static function getClientBonuses($phone): float
    {
        $response = self::sendRequest('GET', 'getclientbonuses', ['Phone' => $phone]);
        self::sendRequest('POST', 'unlockclientbonuses3_0', ['Phone' => $phone]);


        if (!empty($response['ErrorMessage'])) {
            Debug::writeToFile(
                [
                    'method' => __METHOD__,
                    'phone' => $phone,
                    'message' => $response['ErrorMessage']
                ],
                '',
                $_SERVER['DOCUMENT_ROOT'] . '/loyalty_log.txt'
            );
            return 0;
        } else {
            return $response['BonusCount'];
        }
    }

    //Начислить бонусы по номеру телефона
    public static function accrueClientBonuses($phone, $sum)
    {
        $response = self::sendRequest('POST', 'accrueclientbonuses', ['Phone' => $phone, 'BonusesCount' => $sum]);

        if (!empty($response['ErrorMessage'])) {
            Debug::writeToFile(
                [
                    'method' => __METHOD__,
                    'phone' => $phone,
                    'BonusesCount' => $sum,
                    'message' => $response['ErrorMessage']
                ],
                '',
                $_SERVER['DOCUMENT_ROOT'] . '/loyalty_log.txt'
            );
        }
    }

    //Списать бонусы по номеру телефона
    public static function writeOffClientBonuses($phone, $sum)
    {
        $response = self::sendRequest('POST', 'writeoffclientbonuses3_0', ['Phone' => $phone, 'BonusesCount' => $sum]);
        if (!empty($response['ErrorMessage'])) {
            Debug::writeToFile(
                [
                    'method' => __METHOD__,
                    'phone' => $phone,
                    'BonusesCount' => $sum,
                    'message' => $response['ErrorMessage']
                ],
                '',
                $_SERVER['DOCUMENT_ROOT'] . '/loyalty_log.txt'
            );
        }
    }
}