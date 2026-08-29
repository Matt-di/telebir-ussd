<?php

namespace Mattdi\Telebirr\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Mattdi\Telebirr\Telebirr;

class TelebirrWebhookController extends Controller
{
    public function __construct(private readonly Telebirr $telebirr) {}

    public function __invoke(): Response
    {
        $this->telebirr->handleCallback(request()->getContent());

        return response(
            '<?xml version="1.0" encoding="UTF-8"?><soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"><soapenv:Body/></soapenv:Envelope>',
            200,
            ['Content-Type' => 'text/xml; charset=UTF-8']
        );
    }
}
