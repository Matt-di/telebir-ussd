<?php

namespace Mattdi\Telebirr\Webhooks;

use Illuminate\Contracts\Events\Dispatcher;
use Mattdi\Telebirr\Events\TelebirrTransactionCompleted;
use Mattdi\Telebirr\Exceptions\TelebirrException;
use Mattdi\Telebirr\Responses\ResultParser;
use Mattdi\Telebirr\Responses\TransactionResult;
use Psr\Log\LoggerInterface;

class ResultHandler
{
    public function __construct(
        private readonly ResultParser $parser,
        private readonly ?Dispatcher $events = null,
        private readonly ?IdempotencyChecker $idempotency = null,
        private readonly ?LoggerInterface $logger = null,
    ) {}

    public function handle(string $xml): TransactionResult
    {
        if (trim($xml) === '') {
            throw new TelebirrException('Empty Telebirr callback body.');
        }

        $result = $this->parser->parse($xml);
        $idempotency = $this->idempotency ?? app(IdempotencyChecker::class);

        if ($idempotency->alreadyProcessed($result)) {
            $this->logger?->info('Ignoring duplicate Telebirr callback', [
                'transaction_id' => $result->transactionId,
                'conversation_id' => $result->conversationId,
                'originator_conversation_id' => $result->originatorConversationId,
            ]);

            return $result;
        }

        $this->events?->dispatch(new TelebirrTransactionCompleted($result));
        $idempotency->markProcessed($result);

        $this->logger?->info('Telebirr callback processed', [
            'transaction_id' => $result->transactionId,
            'conversation_id' => $result->conversationId,
            'originator_conversation_id' => $result->originatorConversationId,
            'result_code' => $result->resultCode,
        ]);

        return $result;
    }
}
