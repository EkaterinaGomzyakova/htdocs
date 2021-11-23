<?
namespace WL;

class SnailShop
{
    static function userIsStaff() {
        $arStaffGroups = [1, 9, 10];
        global $USER;
        return \array_intersect(\CUser::GetUserGroup($USER->GetId()), $arStaffGroups) ? true : false;
    }
}