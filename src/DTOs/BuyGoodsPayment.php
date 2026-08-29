<?php

namespace Mattdi\Telebirr\DTOs;

final readonly class BuyGoodsPayment
{
    public function __construct(
        public string $customerMsisdn,
        public string $merchantShortCode,
        public string $amount,
        public string $currency = 'ETB',
        public ?string $originatorConversationId = null,
        public ?string $initiatorIdentifier = null,
        public ?string $initiatorIdentifierType = null,
        public ?string $initiatorSecurityCredential = null,
        public ?string $initiatorShortCode = null,
    ) {
        if ($amount === '' || !preg_match('/^\d+(?:\.\d{1,2})?$/', $amount)) {
            throw new \InvalidArgumentException('Amount must be a positive decimal string, e.g. 10 or 10.00.');
        }

        if ((float) $amount <= 0) {
            throw new \InvalidArgumentException('Amount must be greater than zero.');
        }

        if (strlen($currency) !== 3) {
            throw new \InvalidArgumentException('Currency must be a 3-character ISO 4217 code.');
        }
    }

    public function originatorId(): string
    {
        return $this->originatorConversationId
            ?? 'S_' . now()->format('YmdHis') . '_' . bin2hex(random_bytes(8));
    }
}
