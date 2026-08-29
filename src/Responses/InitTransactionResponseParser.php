<?php

namespace Mattdi\Telebirr\Responses;

use DOMDocument;
use DOMXPath;
use Mattdi\Telebirr\Exceptions\TelebirrException;

class InitTransactionResponseParser
{
    public function parse(string $xml): InitTransactionResponse
    {
        $doc = new DOMDocument();
        if (!@$doc->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS)) {
            throw new TelebirrException('Invalid Telebirr SOAP response XML.');
        }

        $xpath = new DOMXPath($doc);
        $code = $this->value($xpath, '//*[local-name()="ResponseCode"]');

        if ($code === null) {
            throw new TelebirrException('Telebirr response does not contain ResponseCode.');
        }

        return new InitTransactionResponse(
            $code,
            $this->value($xpath, '//*[local-name()="ResponseDesc"]') ?? '',
            $this->value($xpath, '//*[local-name()="ServiceStatus"]') ?? '',
            $this->value($xpath, '//*[local-name()="OriginatorConversationID"]') ?? '',
            $this->value($xpath, '//*[local-name()="ConversationID"]'),
        );
    }

    private function value(DOMXPath $xpath, string $expression): ?string
    {
        $nodes = $xpath->query($expression);
        return ($nodes && $nodes->length) ? trim($nodes->item(0)->textContent) : null;
    }
}
