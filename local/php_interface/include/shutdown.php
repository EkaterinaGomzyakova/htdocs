<?php
function exception_callback(Throwable $exception)
{
    $logPath = $_SERVER["DOCUMENT_ROOT"] . "/local/logs/exception-" . md5($exception->getFile()) . ".txt";
    define("LOG_FILENAME", $logPath);

    AddMessage2Log(['message' => $exception->getMessage(), 'file' => $exception->getFile(), 'line' => $exception->getLine(), 'request' => $_REQUEST, 'exception' => $exception]);
    if (!file_exists($logPath)) {
        mail('director@weblipka.ru', 'Clanbeauty PHP error', 'Смотри лог: https://clanbeauty.ru/dev_log.txt');
    }

    return null;
}