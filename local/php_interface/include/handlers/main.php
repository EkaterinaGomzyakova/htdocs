<?php

namespace WL\Handlers;

use Bitrix\Main\Application;

class Main
{
    function OnBeforeProlog()
    {
        $request = Application::getInstance()->getContext()->getRequest();
        $session = Application::getInstance()->getSession();
        if (!empty($request->get('utm_source'))) {
            $session->set('utm_source', $request->get('utm_source'));
        }
    }
}