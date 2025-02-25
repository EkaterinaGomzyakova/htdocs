<?php

function shutdown_callback(){
    $error = error_get_last();

    if($error !== NULL) {
        $errno   = $error["type"];
        $errfile = $error["file"];
        $errline = $error["line"];
        $errstr  = $error["message"];

        switch($errno){
            case E_WARNING:
            case E_NOTICE:
            case E_DEPRECATED:
                return;
        }

        AddMessage2Log(['type' => $errno, 'message' => $errstr, 'file' => $errfile, 'line' => $errline, 'request' => $_REQUEST]);
        mail('director@weblipka.ru', 'Clanbeauty PHP error', 'Смотри лог: https://clanbeauty.ru/dev_log.txt');

        return null;
    }
}
