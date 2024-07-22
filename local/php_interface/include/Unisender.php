<?php

namespace WL;

use \Bitrix\Main\Config\Option;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Web\Json;
use ErrorException;
use \Exception;
use \RuntimeException;
use \Bitrix\Main\ArgumentException;
use \Unisender\ApiWrapper\UnisenderApi;

class Unisender
{
    private static ?UnisenderApi $unisenderApi = null;
    private static string $listId;
    private array $data;

    private const VALID_CONTACT_FIELD_MAP = [
        'email' => 'email',
        'available' => 'email_availability',
        'status' => 'email_status',
        'tags' => 'tags',
        'firstName' => 'Name',
        'lastName' => 'last_name',
    ];

    private const DEFAULT_TAGS = [];

    private const OVERWRITE_TAGS = false;

    public const ERROR_UNISENDER_MODULE_NOT_FOUND = 5001;
    public const ERROR_UNISENDER_API_NOT_FOUND = 5002;
    public const ERROR_INVALID_API_KEY = 4031;
    public const ERROR_INVALID_RESPONSE = 4001;
    public const ERROR_UNSPECIFIED = 4041;
    public const ERROR_UNAUTHORIZED = 4011;
    public const ERROR_ACCESS_DENIED = 4032;
    public const ERROR_NOT_ENOUGH_MONEY = 4042;
    public const ERROR_RETRY = 4002;
    public const ERROR_API_CALL_LIMIT = 4003;

    public function __construct()
    {
        if (!self::$unisenderApi) {
            if (!Loader::includeModule('acrit.unisender')) {
                throw new ErrorException ('Отсутствует модуль acrit.unisender', self::ERROR_UNISENDER_MODULE_NOT_FOUND);
            }
            if (!class_exists('\\Unisender\\ApiWrapper\\UnisenderApi')) {
                throw new ErrorException('Класс \\Unisender\\ApiWrapper\\UnisenderApi не зарегистрирован', self::ERROR_UNISENDER_API_NOT_FOUND);
            }
            $apiKey = Option::get('acrit.unisender', 'ACRIT_UNISENDER_API_KEY');
            $charset = Option::get('acrit.unisender', 'ACRIT_UNISENDER_CHARSET');
            self::$listId = Option::get('acrit.unisender', 'ACRIT_UNISENDER_LIST');
            self::$unisenderApi = new UnisenderApi($apiKey, $charset);
            $result = self::$unisenderApi->getLists();
            if (!$result) {
                throw new RuntimeException('Ключ API сервиса Unisender недействителен или аккаунт выключен', self::ERROR_INVALID_API_KEY);
            }
            try {
                $result = Json::decode($result);
            }
            catch (ArgumentException $e) {
                throw new RuntimeException('Ответ сервиса Unisender не распознан', self::ERROR_INVALID_RESPONSE);
            }

            if ($result['error']) {
                $message = match ($result['code']) {
                    'unspecified' => ['Тип ошибки не указан - ' . $result['error'], self::ERROR_UNSPECIFIED],
                    'invalid_api_key' => ['Указан неправильный ключ доступа к API', self::ERROR_UNAUTHORIZED],
                    'access_denied' => ['Доступ запрещён. Проверьте, включён ли доступ к API в личном кабинете', self::ERROR_ACCESS_DENIED],
                    'not_enough_money' => ['Не хватает денег на счету для выполнения метода', self::ERROR_NOT_ENOUGH_MONEY],
                    'retry_later' => ['Временный сбой. Попробуйте ещё раз позднее', self::ERROR_RETRY],
                    'api_call_limit_exceeded_for_api_key' => ['Сработало ограничение по вызову методов API в единицу времени. На данный момент это 1200 вызовов в минуту. Для метода sendEmail — 60', self::ERROR_API_CALL_LIMIT],
                    'api_call_limit_exceeded_for_ip' => ['Сработало ограничение по вызову методов API в единицу времени. На данный момент это 1200 вызовов в минуту. Для метода sendEmail — 60', self::ERROR_API_CALL_LIMIT],
                    default => ['Тип ошибки не указан - ' . $result['error'], self::ERROR_UNSPECIFIED],
                };
            }
        }
        $this->data = [];
    }

    public function getUnisenderApi(): UnisenderApi
    {
        return self::$unisenderApi;
    }

    public function getListId(): string
    {
        return self::$listId;
    }

    public function addContact(array $fields, array $arListIds = []): void
    {
        $fields['status'] = in_array($fields['status'], ['new', 'active', 'inactive', 'unsubscribed']) ? $fields['status'] : 'new';
        $fields['tags'] = implode(',', $fields['tags'] ?? self::DEFAULT_TAGS);
        if ($unsetFieldNames = array_diff(array_keys(self::VALID_CONTACT_FIELD_MAP), array_keys($fields))) {
            throw new RuntimeException('Ошибка добавления пользователя, не указаны обязательные поля: ' . implode(', ', $unsetFieldNames));
        }
        $fields['available'] = $fields['available'] ? 1 : 0;
        $userData = [
            $arListIds ?: [self::$listId],
        ];
        foreach (array_keys(self::VALID_CONTACT_FIELD_MAP) as $fieldName) {
            $userData[] = $fields[$fieldName];
        }
        $this->data[] = $userData;
    }

    public function pushContacts(): ?array
    {
        if (empty($this->data)) {
            return [];
        }
        $fieldNames = array_merge(
            ['email_list_ids'],
            array_values(self::VALID_CONTACT_FIELD_MAP)
        );
        $result = self::$unisenderApi->importContacts([
            'field_names' => $fieldNames,
            'data' => $this->data,
            'overwrite_tags' => self::OVERWRITE_TAGS ? 1 : 0,
        ]);
        $this->data = [];
        try {
            return $result ? Json::decode($result) : null;
        }
        catch (ArgumentException $e) {
            return null;
        }
    }


}