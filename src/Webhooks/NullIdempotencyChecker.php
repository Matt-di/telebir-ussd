<?php

namespace Mattdi\Telebirr\Webhooks;

use Mattdi\Telebirr\Responses\TransactionResult;

final class NullIdempotencyChecker implements IdempotencyChecker
{
    public function alreadyProcessed(TransactionResult $result): bool
    {
        return false;
    }

    public function markProcessed(TransactionResult $result): void
    {
        // Application-owned persistence can be supplied by binding IdempotencyChecker.
    }
}
