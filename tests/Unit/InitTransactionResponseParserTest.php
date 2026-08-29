<?php

namespace Mattdi\Telebirr\Tests\Unit;

use Mattdi\Telebirr\Responses\InitTransactionResponseParser;
use PHPUnit\Framework\TestCase;

class InitTransactionResponseParserTest extends TestCase
{
    public function test_acceptance_response_is_parsed(): void
    {
        $xml = file_get_contents(__DIR__ . '/../Fixtures/init-response.xml');
        $result = (new InitTransactionResponseParser())->parse($xml);

        $this->assertTrue($result->accepted());
        $this->assertSame('0', $result->responseCode);
        $this->assertSame('AG_20130129_00006a0ed354a438dd05', $result->conversationId);
    }
}
