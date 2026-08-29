<?php

namespace Mattdi\Telebirr\Events;

use Mattdi\Telebirr\Responses\TransactionResult;

final class TelebirrTransactionCompleted
{
    public function __construct(public readonly TransactionResult $result) {}
}
