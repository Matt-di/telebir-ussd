<?php

namespace Mattdi\Telebirr\Tests\Unit;

use Mattdi\Telebirr\Responses\ResultParser;
use PHPUnit\Framework\TestCase;

class ResultParserTest extends TestCase
{
    public function test_success_result_is_parsed(): void
    {
        $xml = file_get_contents(__DIR__ . '/../Fixtures/result.xml');
        $result = (new ResultParser())->parse($xml);

        $this->assertTrue($result->successful());
        $this->assertSame('0', $result->resultCode);
        $this->assertSame('5HL20005L6', $result->transactionId);
    }
}
