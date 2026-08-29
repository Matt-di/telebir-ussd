<?php

namespace Mattdi\Telebirr\Responses;

final class TransactionResult
{
    public function __construct(
        public readonly string $resultType,
        public readonly string $resultCode,
        public readonly string $resultDescription,
        public readonly string $originatorConversationId,
        public readonly string $conversationId,
        public readonly ?string $transactionId,
        public readonly array $referenceData = [],
    ) {}

    public function successful(): bool
    {
        return $this->resultCode === '0';
    }
}
