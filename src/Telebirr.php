<?php

namespace Mattdi\Telebirr;

use Mattdi\Telebirr\Client\TelebirrClient;
use Mattdi\Telebirr\DTOs\BuyGoodsPayment;
use Mattdi\Telebirr\Responses\InitTransactionResponse;
use Mattdi\Telebirr\Responses\TransactionResult;
use Mattdi\Telebirr\Webhooks\ResultHandler;

class Telebirr
{
    public function __construct(
        private readonly TelebirrClient $client,
        private readonly ResultHandler $resultHandler,
    ) {}

    public function buyGoods(BuyGoodsPayment $payment): InitTransactionResponse
    {
        return $this->client->buyGoods($payment);
    }

    public function handleCallback(string $xml): TransactionResult
    {
        return $this->resultHandler->handle($xml);
    }
}
