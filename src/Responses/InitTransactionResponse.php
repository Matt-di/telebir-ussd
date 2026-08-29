<?php

namespace Mattdi\Telebirr\Responses;

final class InitTransactionResponse
{
    public function __construct(
        public readonly string $responseCode,
        public readonly string $responseDescription,
        public readonly string $serviceStatus,
        public readonly string $originatorConversationId,
        public readonly ?string $conversationId = null,
    ) {}

    public function accepted(): bool
    {
        return $this->responseCode === '0';
    }
}
