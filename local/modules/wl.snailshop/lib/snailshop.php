<?

namespace WL;

class SnailShop
{
    public static function userIsStaff()
    {
        $arStaffGroups = [1, 9, 10];
        global $USER;
        return \array_intersect(\CUser::GetUserGroup($USER->GetId()), $arStaffGroups) ? true : false;
    }

    public static function userIsShopAdmin()
    {
        $arGroups = [1, 9];
        global $USER;
        return \array_intersect(\CUser::GetUserGroup($USER->GetId()), $arGroups) ? true : false;
    }

    public static function getUserStoreId()
    {
        global $USER;
        if ($USER->isAdmin()) {
            return 1;
        } else {
            $arUser = Bitrix\Main\UserTable::getList([
                'filter' => ['ID' => $USER->getId()],
                'select' => ['UF_SHOP']
            ])->Fetch();

            return $arUser['UF_SHOP'] ? $arUser['UF_SHOP'] : false;
        }
    }
}
