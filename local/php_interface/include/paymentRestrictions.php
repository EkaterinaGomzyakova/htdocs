<?
use Bitrix\Sale\Services\Base;
use Bitrix\Sale\Internals\Entity;
use Bitrix\Sale\Payment;

Bitrix\Main\EventManager::getInstance()->addEventHandler(
    'sale',
    'onSalePaySystemRestrictionsClassNamesBuildList',
    'myPayFunction'
);

function myPayFunction() {
    return new \Bitrix\Main\EventResult(
        \Bitrix\Main\EventResult::SUCCESS,
        array(
            '\MyPayRestriction' => '/local/php_interface/include/paymentRestrictions.php',
        )
    );
}

class MyPayRestriction extends Base\Restriction
{
    public static function getClassTitle()
    {
        return 'Скрывать в публичной части';
    }

    public static function getClassDescription()
    {
        return 'Скрывать в публичной части';
    }

    /**
     * @param       $params
     * @param array $restrictionParams
     * @param int   $serviceId
     *
     * @return bool
     */
    public static function check($params, array $restrictionParams, $serviceId = 0)
    {
        if(!empty(SITE_ID)) {
            return true;
        }

        return false;
    }

    /**
     * @param Entity $entity
     *
     * @return array
     */
    protected static function extractParams(Entity $entity)
    {
        return array(
            'IS_ADMIN_PANEL' => "Y",
        );
    }

    /**
     * @param $entityId
     *
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     */
    public static function getParamsStructure($entityId = 0)
    {
        return array(
            "AVAIL_SCORE" => array(
                "TYPE"     => "ENUM",
                'MULTIPLE' => 'N',
                "LABEL"    => "Скрывать в публичной части",
                "OPTIONS"  => ["Y" => "Да"],
            ),
        );
    }
}
