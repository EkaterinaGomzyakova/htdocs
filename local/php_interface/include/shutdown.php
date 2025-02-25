<?php
function exception_callback(Throwable $exception){

    AddMessage2Log(['message' => $exception->getMessage(), 'file' => $exception->getFile(), 'line' => $exception->getLine(), 'request' => $_REQUEST, 'exception' => $exception]);
    mail('director@weblipka.ru', 'Clanbeauty PHP error', 'Смотри лог: https://clanbeauty.ru/dev_log.txt');

    return null;
}