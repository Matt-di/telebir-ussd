<?php

namespace Mattdi\Telebirr\Client;

use Mattdi\Telebirr\DTOs\BuyGoodsPayment;
use Mattdi\Telebirr\Exceptions\TelebirrResponseException;
use Mattdi\Telebirr\Exceptions\TelebirrTransportException;
use Mattdi\Telebirr\Requests\BuyGoodsRequestBuilder;
use Mattdi\Telebirr\Responses\InitTransactionResponse;
use Mattdi\Telebirr\Responses\InitTransactionResponseParser;
use Psr\Log\LoggerInterface;

class TelebirrClient
{
    public function __construct(
        private readonly BuyGoodsRequestBuilder $builder,
        private readonly InitTransactionResponseParser $parser,
        private readonly LoggerInterface $logger,
    ) {}

    public function buyGoods(BuyGoodsPayment $payment): InitTransactionResponse
    {
        $endpoint = config('telebirr_ussd.endpoint');

        if (!$endpoint) {
            throw new TelebirrTransportException('TELEBIRR_USSD_ENDPOINT is not configured.');
        }

        $xml = $this->builder->build($payment);

        $this->logger->info('Telebirr Buy Goods request started', [
            'originator_conversation_id' => $payment->originatorId(),
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'merchant_shortcode' => $payment->merchantShortCode,
        ]);

        $responseXml = $this->sendSoap($endpoint, $xml);
        $response = $this->parser->parse($responseXml);

        $this->logger->info('Telebirr Buy Goods response received', [
            'originator_conversation_id' => $response->originatorConversationId,
            'conversation_id' => $response->conversationId,
            'response_code' => $response->responseCode,
        ]);

        if (!$response->accepted()) {
            throw new TelebirrResponseException(
                'Telebirr rejected the service request: ' . $response->responseDescription,
                $response->responseCode,
                $response->responseDescription,
            );
        }

        return $response;
    }

    protected function sendSoap(string $endpoint, string $xml): string
    {
        $config = config('telebirr_ussd.soap');

        $ch = curl_init($endpoint);
        if ($ch === false) {
            throw new TelebirrTransportException('Unable to initialize cURL.');
        }

        $action = (string) config('telebirr_ussd.soap_action', config('telebirr_ussd.command_id'));

        $headers = [
            'Content-Type: text/xml; charset=utf-8',
            'Accept: text/xml',
            'Content-Length: ' . strlen($xml),
            'SOAPAction: "' . addslashes($action) . '"',
        ];

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $xml,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => (int) $config['connect_timeout'],
            CURLOPT_TIMEOUT => (int) $config['timeout'],
            CURLOPT_SSL_VERIFYPEER => (bool) $config['verify'],
            CURLOPT_SSL_VERIFYHOST => $config['verify'] ? 2 : 0,
            CURLOPT_USERAGENT => $config['user_agent'],
        ]);

        if (!empty($config['certificate'])) {
            curl_setopt($ch, CURLOPT_SSLCERT, $config['certificate']);
            curl_setopt($ch, CURLOPT_SSLCERTTYPE, $config['certificate_type']);
        }

        if (!empty($config['private_key'])) {
            curl_setopt($ch, CURLOPT_SSLKEY, $config['private_key']);
            curl_setopt($ch, CURLOPT_SSLKEYTYPE, $config['private_key_type']);
        }

        if (!empty($config['private_key_passphrase'])) {
            curl_setopt($ch, CURLOPT_SSLKEYPASSWD, $config['private_key_passphrase']);
        }

        if (!empty($config['ca'])) {
            curl_setopt($ch, CURLOPT_CAINFO, $config['ca']);
        }

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        if ($response === false) {
            throw new TelebirrTransportException('Telebirr transport error: ' . $error);
        }

        if ($status >= 400) {
            throw new TelebirrTransportException("Telebirr HTTP error: {$status}");
        }

        return $response;
    }
}
