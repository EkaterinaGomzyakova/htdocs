<?php

namespace SnailShop\Controller;

use Bitrix\Main\Application;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\Loader;
use CCatalogDiscountCoupon;
use Exception;
use setasign\Fpdi\Fpdi;

class GenerateCertificate extends Controller
{
//    const PATH_TO_TEMPLATE = ;

    public function configureActions()
    {
        return [
            'certificateInfo' => [],
            'generate' => [],
        ];
    }

    /**
     * Получить сертификат
     * @param string $text
     * @return array
     * @throws Exception
     */
    public function certificateInfoAction(string $text): array
    {
        Loader::includeModule('catalog');
        $arResult['COUPON'] = CCatalogDiscountCoupon::GetList([], ['COUPON' => $text])->fetch();
        if (empty($arResult['COUPON'])) {
            throw new Exception('Купон не найден');
        }
        return [
            'ID' => $arResult['COUPON']['ID'],
            'DISCOUNT_NAME' => $arResult['COUPON']['DISCOUNT_NAME'],
            'DATE_CREATE' => $arResult['COUPON']['DATE_CREATE'],
            'ACTIVE' => $arResult['COUPON']['ACTIVE'],
            'ACTIVE_DISPLAY' => ($arResult['COUPON']['ACTIVE'] == 'Y') ? 'Да' : 'Нет',
        ];
    }

    public static function generateAction($coupon)
    {
        $pdf = new FPDI();
        $hashCoupon = md5($coupon);
        $dir = new Directory(Application::getDocumentRoot() . "/upload/coupons/");
        if (!$dir->isExists()) {
            $dir->create();
        }
        $path = "/upload/coupons/{$hashCoupon}.pdf";
        $pdf->setSourceFile(Application::getDocumentRoot() . '/local/gadgets/wl/generate_certificate/template.pdf');
        $templateId = $pdf->importPage(1);
        $size = $pdf->getTemplateSize($templateId);
        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
        $pdf->useImportedPage($templateId);
        $pdf->SetFont('Arial', '', 16);
        $positionX = round($size['width'] / 2);
        $textWidth = $pdf->GetStringWidth($coupon);
        $positionX = $positionX - round($textWidth / 2);
        $pdf->Text($positionX, 162.5, $coupon);
        $pdf->Output('F', Application::getDocumentRoot() . $path);
        return [
            'link' => $path,
            'file_name' => strtolower($coupon).'.pdf'
        ];
    }
}