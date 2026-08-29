<?php

namespace Mattdi\Telebirr\Tests\Unit;

use Illuminate\Events\Dispatcher;
use Mattdi\Telebirr\Events\TelebirrTransactionCompleted;
use Mattdi\Telebirr\Responses\ResultParser;
use Mattdi\Telebirr\Responses\TransactionResult;
use Mattdi\Telebirr\Webhooks\IdempotencyChecker;
use Mattdi\Telebirr\Webhooks\ResultHandler;
use PHPUnit\Framework\TestCase;

class ResultHandlerTest extends TestCase
{
    public function test_duplicate_callback_is_not_dispatched_twice(): void
    {
        $checker = new class implements IdempotencyChecker {
            private bool $processed = false;

            public function alreadyProcessed(TransactionResult $result): bool
            {
                return $this->processed;
            }

            public function markProcessed(TransactionResult $result): void
            {
                $this->processed = true;
            }
        };

        $events = new Dispatcher();
        $count = 0;
        $events->listen(TelebirrTransactionCompleted::class, function () use (&$count) {
            $count++;
        });

        $handler = new ResultHandler(new ResultParser(), $events, $checker);
        $xml = file_get_contents(__DIR__ . '/../Fixtures/result.xml');

        $handler->handle($xml);
        $handler->handle($xml);

        $this->assertSame(1, $count);
    }
}
