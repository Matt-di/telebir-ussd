<?php

namespace Mattdi\Telebirr\Responses;

final readonly class TransactionResult
{
    public function __construct(
        public string $resultType,
        public string $resultCode,
        public string $resultDescription,
        public string $originatorConversationId,
        public string $conversationId,
        public ?string $transactionId,
        public array $referenceData = [],
    ) {}

    public function successful(): bool
    {
        return $this->resultCode === '0';
    }
}
