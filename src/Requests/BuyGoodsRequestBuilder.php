<?php

namespace Mattdi\Telebirr\Requests;

use DOMDocument;
use DOMElement;
use Mattdi\Telebirr\DTOs\BuyGoodsPayment;
use Mattdi\Telebirr\Security\SecurityCredentialProvider;

class BuyGoodsRequestBuilder
{
    private const SOAP_NS = 'http://schemas.xmlsoap.org/soap/envelope/';
    private const API_NS = 'http://cps.huawei.com/cpsinterface/api_requestmgr';
    private const REQ_NS = 'http://cps.huawei.com/cpsinterface/request';
    private const COMMON_NS = 'http://cps.huawei.com/cpsinterface/common';
    private const XMLNS_NS = 'http://www.w3.org/2000/xmlns/';

    public function __construct(
        private readonly ?SecurityCredentialProvider $credentialProvider = null,
    ) {}

    public function build(BuyGoodsPayment $payment): string
    {
        $config = config('telebirr_ussd');
        $provider = $this->credentialProvider ?? app(SecurityCredentialProvider::class);

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        $envelope = $doc->createElementNS(self::SOAP_NS, 'soapenv:Envelope');
        $envelope->setAttributeNS(self::XMLNS_NS, 'xmlns:api', self::API_NS);
        $envelope->setAttributeNS(self::XMLNS_NS, 'xmlns:req', self::REQ_NS);
        $envelope->setAttributeNS(self::XMLNS_NS, 'xmlns:com', self::COMMON_NS);
        $doc->appendChild($envelope);

        $body = $doc->createElementNS(self::SOAP_NS, 'soapenv:Body');
        $envelope->appendChild($body);

        $request = $doc->createElementNS(self::API_NS, 'api:Request');
        $body->appendChild($request);

        $header = $this->node($doc, $request, 'req:Header');
        $this->text($doc, $header, 'req:Version', $config['version']);
        $this->text($doc, $header, 'req:CommandID', $config['command_id']);
        $this->text($doc, $header, 'req:OriginatorConversationID', $payment->originatorId());

        $caller = $this->node($doc, $header, 'req:Caller');
        $this->text($doc, $caller, 'req:CallerType', $config['caller']['caller_type']);
        $this->text($doc, $caller, 'req:ThirdPartyID', $config['caller']['third_party_id']);
        $this->text($doc, $caller, 'req:Password', $config['caller']['password']);
        $this->text($doc, $caller, 'req:ResultURL', $config['result_url']);
        $this->text($doc, $header, 'req:KeyOwner', $config['caller']['key_owner']);
        $this->text($doc, $header, 'req:Timestamp', now()->format('YmdHis'));

        $bodyNode = $this->node($doc, $request, 'req:Body');
        $identity = $this->node($doc, $bodyNode, 'req:Identity');

        $initiator = $this->node($doc, $identity, 'req:Initiator');
        $initiatorIdentifier = $payment->initiatorIdentifier ?? $config['initiator']['identifier'];
        $credential = $payment->initiatorSecurityCredential
            ?? $provider->get((string) $initiatorIdentifier);

        $this->text($doc, $initiator, 'req:IdentifierType',
            $payment->initiatorIdentifierType ?? $config['initiator']['identifier_type']);
        $this->text($doc, $initiator, 'req:Identifier', $initiatorIdentifier);
        $this->text($doc, $initiator, 'req:SecurityCredential', $credential);
        $this->text($doc, $initiator, 'req:ShortCode',
            $payment->initiatorShortCode ?? $config['initiator']['short_code']);

        $primary = $this->node($doc, $identity, 'req:PrimaryParty');
        $this->text($doc, $primary, 'req:IdentifierType', '1');
        $this->text($doc, $primary, 'req:Identifier', $payment->customerMsisdn);

        $receiver = $this->node($doc, $identity, 'req:ReceiverParty');
        $this->text($doc, $receiver, 'req:IdentifierType', '4');
        $this->text($doc, $receiver, 'req:Identifier', $payment->merchantShortCode);

        $transaction = $this->node($doc, $bodyNode, 'req:TransactionRequest');
        $parameters = $this->node($doc, $transaction, 'req:Parameters');
        $this->text($doc, $parameters, 'req:Amount', $payment->amount);
        $this->text($doc, $parameters, 'req:Currency', strtoupper($payment->currency));

        return $doc->saveXML();
    }

    private function node(DOMDocument $doc, DOMElement $parent, string $qualifiedName): DOMElement
    {
        return $parent->appendChild($doc->createElementNS(self::REQ_NS, $qualifiedName));
    }

    private function text(DOMDocument $doc, DOMElement $parent, string $qualifiedName, ?string $value): void
    {
        $element = $doc->createElementNS(self::REQ_NS, $qualifiedName);
        $element->appendChild($doc->createTextNode((string) $value));
        $parent->appendChild($element);
    }
}
