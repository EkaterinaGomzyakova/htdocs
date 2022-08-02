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
        $arResult['COUPON'] = \CCatalogDiscountCoupon::GetList([], ['=COUPON' => $text])->fetch();
        if(!empty($arResult['COUPON'])) {
            $arResult['COUPON']['SUM'] = ' ';
        }

        if (empty($arResult['COUPON'])) {
            Loader::includeModule('sale');
            $arResult['COUPON'] = \Bitrix\Sale\Internals\DiscountCouponTable::getList(['filter' => ['COUPON' => $text]])->fetch();
            $arResult['COUPON']['SUM'] = 0;

            if(!empty($arResult['COUPON'])) {
                $dateCreate = new \DateTime($arResult['COUPON']['DATE_CREATE']);
                $arResult['COUPON']['DATE_CREATE'] = $dateCreate->format('d.m.Y H:i:s');

                $parentDiscount = \Bitrix\Sale\Internals\DiscountTable::getList(['filter' => ['ID' => $arResult['COUPON']['DISCOUNT_ID']]])->fetch();
                $arResult['COUPON']['DISCOUNT_NAME'] = $parentDiscount['NAME'];

                $arResult['COUPON']['SUM'] = $parentDiscount['SHORT_DESCRIPTION_STRUCTURE']['VALUE'];
            }

            if (empty($arResult['COUPON'])) {
                throw new Exception('Купон не найден');
            }
        }
        return [
            'ID' => $arResult['COUPON']['ID'],
            'DISCOUNT_NAME' => $arResult['COUPON']['DISCOUNT_NAME'],
            'DATE_CREATE' => $arResult['COUPON']['DATE_CREATE'],
            'ACTIVE' => $arResult['COUPON']['ACTIVE'],
            'ACTIVE_DISPLAY' => ($arResult['COUPON']['ACTIVE'] == 'Y') ? 'Да' : 'Нет',
            'DESCRIPTION' => $arResult['COUPON']['DESCRIPTION'],
            'SUM' => $arResult['COUPON']['SUM'],
            'SUM_DISPLAY' => CurrencyFormat($arResult['COUPON']['SUM'], "RUB")
        ];
    }

    public static function generateAction($coupon, $sum)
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

        $pdf->SetFont('Arial', '', 66);
        $positionX = round($size['width'] / 2);
        $textWidth = $pdf->GetStringWidth($sum);
        $positionX = $positionX - round($textWidth / 2);
        $pdf->Text($positionX, 120, $sum);

        $pdf->Output('F', Application::getDocumentRoot() . $path);
        return [
            'link' => $path,
            'file_name' => strtolower($coupon).'.pdf'
        ];
    }
}