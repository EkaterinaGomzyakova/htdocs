<?

function addWaterMark($file, $arSize = ["width" => 1920, "height" => 1080], $resizeType = BX_RESIZE_IMAGE_PROPORTIONAL)
{
    if (empty($file) || empty($arSize) || empty($resizeType)) {
        return false;
    }

    $waterMarkSrc = '/upload/logo_watermark.png';

    $arFileTmp = \CFile::ResizeImageGet(
        $file,
        $arSize,
        $resizeType,
        true,
        [
            [
                "name" => "watermark",
                "position" => "bottomleft",
                "type" => "image",
                "size" => "real",
                "file" => $_SERVER["DOCUMENT_ROOT"] . $waterMarkSrc,
                "fill" => "exact",
            ]
        ]
    );

    return array_change_key_case($arFileTmp, CASE_LOWER);
}