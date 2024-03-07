<?php

namespace SnailShop\Controller;

use Bitrix\Main\Application;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\Loader;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use CCatalogDiscountCoupon;
use Exception;
use setasign\Fpdi\Tfpdf;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\CrossReference\CrossReferenceException;
use setasign\Fpdi\PdfParser\Filter\FilterException;
use setasign\Fpdi\PdfParser\PdfParserException;
use setasign\Fpdi\PdfParser\Type\PdfTypeException;
use setasign\Fpdi\PdfReader\PdfReaderException;
use WL\HL;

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

    /**
     * Получение метаданных для шаблона сертификата
     *
     * @param int|null $defaultPictureId
     * @param string|null $designXmlId
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getCertificateTemplateData(int $defaultPictureId = null, string $designXmlId = null): array
    {
        $result = [
            'PDF_TEMPLATE' => Application::getDocumentRoot() . '/local/gadgets/wl/generate_certificate/template.pdf',
            'FONTS' => [
                [
                    'NAME' => 'DejaVuSans',
                    'STYLE' => '',
                    'FILE' => 'DejaVuSans.ttf'
                ],
                [
                    'NAME' => 'DejaVuSans',
                    'STYLE' => 'B',
                    'FILE' => 'DejaVuSans-Bold.ttf'
                ],
                [
                    'NAME' => 'DejaVuSerif',
                    'STYLE' => '',
                    'FILE' => 'DejaVuSerif.ttf'
                ],
                [
                    'NAME' => 'DejaVuSerifCondensed',
                    'STYLE' => '',
                    'FILE' => 'DejaVuSerifCondensed.ttf'
                ],
            ],
        ];
        $defaultMockData = [
            'TEXT' => [
                'SUM' => [
                    'VALUE' => '',
                    'FONT' => 'DejaVuSerifCondensed',
                    'STYLE' => '', // BIU - case insensitive, any (or none)
                    'SIZE' => 66,
                    'COLOR' => '#000000',
                    'X' => '50%',
                    'Y' => '52.5%',
                ],
                'RUB' => [
                    'VALUE' => 'руб.',
                    'FONT' => 'DejaVuSans',
                    'STYLE' => 'B', // BIU - case insensitive, any (or none)
                    'SIZE' => 14,
                    'COLOR' => '#000000',
                    'X' => '50%',
                    'Y' => '56.5%',
                ],
                'COUPON' => [
                    'VALUE' => '',
                    'FONT' => 'DejaVuSans',
                    'STYLE' => '', // BIU - case insensitive, any (or none)
                    'SIZE' => 16,
                    'COLOR' => '#000000',
                    'X' => '50%',
                    'Y' => '75.5%',
                ],
            ],
        ];
        $imageData = false;
        $mockData = $defaultMockData;
        if ($designXmlId) {
            $items = HL::table('Certificatedesigns')
                ->filter([
                    'UF_XML_ID' => $designXmlId
                ])->sort([
                    'ID' => 'DESC'
                ])->all();
            if (count($items)) {
                $imageData = \CFile::GetFileArray(current($items)['UF_FILE']);
                try {
                    $newMockData = \Bitrix\Main\Web\Json::decode(current($items)['UF_MOCK_DATA']);
                    foreach ($mockData as $groupKey => &$groupData) {
                        if (isset($newMockData[$groupKey]) && is_array($newMockData[$groupKey])) {
                            foreach ($groupData as $key => &$data) {
                                if (isset($newMockData[$groupKey][$key]) && is_array($newMockData[$groupKey][$key])) {
                                    $data = array_merge($data, $newMockData[$groupKey][$key]);
                                }
                            }
                            unset($data);
                        }
                    }
                    unset($groupData);
                }
                catch (exception $e) {}
            }
        } else {
            $imageData = \CFile::GetFileArray($defaultPictureId);
        }
        $result = array_merge($result, $mockData);
        $result['IMAGE'] = $imageData ? Application::getDocumentRoot() . $imageData['SRC'] : null;
        return $result;
    }

    /**
     * Генерация файла сертификата по шаблону
     *
     * @param array $pdfTemplate
     * @return string[]
     * @throws CrossReferenceException
     * @throws FilterException
     * @throws PdfParserException
     * @throws PdfTypeException
     * @throws PdfReaderException
     */
    public static function generateAction(array $pdfTemplate): array
    {
        $pdf = new Tfpdf\Fpdi();
        $hashCoupon = md5($pdfTemplate['TEXT']['COUPON']['VALUE']);
        $dir = new Directory(Application::getDocumentRoot() . "/upload/coupons/");
        if (!$dir->isExists()) {
            $dir->create();
        }
        $path = "/upload/coupons/{$hashCoupon}.pdf";

        $pdf->setSourceFile($pdfTemplate['PDF_TEMPLATE']);
        $templateId = $pdf->importPage(1);
        $size = $pdf->getTemplateSize($templateId);
        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
        $pdf->useImportedPage($templateId);

        foreach ($pdfTemplate['FONTS'] as $font) {
            $pdf->AddFont($font['NAME'], $font['STYLE'], $font['FILE'], true);
        }

        if ($pdfTemplate['IMAGE']) {
            $pdf->Image($pdfTemplate['IMAGE'], 0, 0, $pdf->GetPageWidth(), $pdf->GetPageHeight());
        }

        foreach ($pdfTemplate['TEXT'] as $arTextFields) {
            self::placePdfText($pdf, $arTextFields);
        }

        $pdf->Output('F', Application::getDocumentRoot() . $path);
        return [
            'link' => $path,
            'file_name' => strtolower($pdfTemplate['TEXT']['COUPON']['VALUE']).'.pdf'
        ];
    }

    /**
     * Размещение текста в документ PDF
     *
     * @param Fpdi $pdf
     * @param array $arFields
     * @return void
     * @throws CrossReferenceException
     * @throws FilterException
     * @throws PdfParserException
     * @throws PdfReaderException
     * @throws PdfTypeException
     */
    private static function placePdfText(Tfpdf\Fpdi &$pdf, array $arFields): void
    {
        $w = $pdf->GetPageWidth();
        $h = $pdf->GetPageHeight();

        if (preg_match("~^(?<value>\d*\.?\d*)(?<percent>%?)$~", (string) $arFields['X'], $matches)) {
            if ($matches['percent'] === '%') {
                $positionX = ((float) $matches['value']) * $w / 100;
            } else {
                $positionX =  $arFields['X'];
            }
        } else {
            $positionX = (float) $arFields['X'];
        }
        if (preg_match("~^(?<value>\d*\.?\d*)(?<percent>%?)$~", (string) $arFields['Y'], $matches)) {
            if ($matches['percent'] === '%') {
                $positionY = ((float) $matches['value']) * $h / 100;
            } else {
                $positionY =  $arFields['Y'];
            }
        } else {
            $positionY = (float) $arFields['Y'];
        }
        $pdf->SetFont($arFields['FONT'], $arFields['STYLE'], $arFields['SIZE']);
        if (preg_match("~^#(?<R>[0-9a-fA-F]{2})(?<G>[0-9a-fA-F]{2})(?<B>[0-9a-fA-F]{2})~", $arFields['COLOR'], $matches)) {
            $r = intval($matches['R'], 16);
            $g = intval($matches['G'], 16);
            $b = intval($matches['B'], 16);
            $pdf->SetTextColor($r, $g, $b);
        } else {
            $pdf->SetTextColor(0, 0, 0);
        }
        $text = $arFields['VALUE'];
        $textWidth = $pdf->GetStringWidth($text);
        $positionX = $positionX - round($textWidth / 2);
        $pdf->Text($positionX, $positionY, $text);
    }
}