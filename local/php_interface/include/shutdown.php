<?php
function exception_callback(Throwable $exception)
{
    $logPath = "local/logs/exception-" . md5($exception->getFile()) . ".txt";

    Bitrix\Main\Diag\Debug::writeToFile(['message' => $exception->getMessage(), 'file' => $exception->getFile(), 'line' => $exception->getLine(), 'request' => $_REQUEST, 'exception' => $exception], '', $logPath);
    if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $logPath)) {
        mail('director@weblipka.ru', 'Clanbeauty PHP error', 'Смотри лог: https://clanbeauty.ru/' . $logPath);
    }

    return null;
}