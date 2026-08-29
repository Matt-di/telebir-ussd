<?php

namespace Mattdi\Telebirr\Webhooks;

use Mattdi\Telebirr\Responses\TransactionResult;

interface IdempotencyChecker
{
    public function alreadyProcessed(TransactionResult $result): bool;

    public function markProcessed(TransactionResult $result): void;
}
