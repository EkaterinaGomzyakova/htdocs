<?

use Bitrix\Main\Web\Json;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
global $DB;
$result = [];
$phone = $_REQUEST['phone'];
$select = ['FIELDS' => ['ID', 'LOGIN'], 'SELECT' => ['UF_NEED_CHANGE_PAS']];
//Проверяем по таблице OTP авторизации
$phoneAuth = $DB->Query("SELECT * from b_user_phone_auth where PHONE_NUMBER='$phone'")->fetch();
if(empty($phoneAuth)){
    $filter = ['LOGIN' => $phone];
}else{
    $filter = ['ID' => $phoneAuth['USER_ID']];
}
//Проверяем по логину
$arUser = CUser::GetList(($by = "id"), ($order = "desc"), $filter, $select)->fetch();
if (empty($arUser)) {
    //Проверяем по телефону
    $filter = ['PERSONAL_PHONE' => $phone];
    $arUser = CUser::GetList(($by = "id"), ($order = "desc"), $filter)->fetch();
}

if (empty($arUser)) {
    $result['user_valid'] = false;
}else{
    $result['user'] = $arUser;
    $result['user_valid'] = true;

    $result['new_user'] = false;
    if($arUser['UF_NEED_CHANGE_PAS'] == 1){
        $result['new_user'] = true;
    }
}


print_r(Json::encode($result));