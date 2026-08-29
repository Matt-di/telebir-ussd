<?php

namespace Mattdi\Telebirr\Responses;

final readonly class InitTransactionResponse
{
    public function __construct(
        public string $responseCode,
        public string $responseDescription,
        public string $serviceStatus,
        public string $originatorConversationId,
        public ?string $conversationId = null,
    ) {}

    public function accepted(): bool
    {
        return $this->responseCode === '0';
    }
}
