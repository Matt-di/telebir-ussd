<?php

namespace Mattdi\Telebirr\Responses;

use DOMDocument;
use DOMXPath;
use Mattdi\Telebirr\Exceptions\TelebirrException;

class ResultParser
{
    public function parse(string $xml): TransactionResult
    {
        $doc = new DOMDocument();
        if (!@$doc->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS)) {
            throw new TelebirrException('Invalid Telebirr Result XML.');
        }

        $xpath = new DOMXPath($doc);
        $resultCode = $this->value($xpath, '//*[local-name()="ResultCode"]');

        if ($resultCode === null) {
            throw new TelebirrException('Telebirr result does not contain ResultCode.');
        }

        return new TransactionResult(
            $this->value($xpath, '//*[local-name()="ResultType"]') ?? '',
            $resultCode,
            $this->value($xpath, '//*[local-name()="ResultDesc"]') ?? '',
            $this->value($xpath, '//*[local-name()="OriginatorConversationID"]') ?? '',
            $this->value($xpath, '//*[local-name()="ConversationID"]') ?? '',
            $this->value($xpath, '//*[local-name()="TransactionID"]'),
        );
    }

    private function value(DOMXPath $xpath, string $expression): ?string
    {
        $nodes = $xpath->query($expression);
        return ($nodes && $nodes->length) ? trim($nodes->item(0)->textContent) : null;
    }
}
