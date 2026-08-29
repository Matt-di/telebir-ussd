<?php

namespace Mattdi\Telebirr\Tests\Unit;

use Mattdi\Telebirr\DTOs\BuyGoodsPayment;
use Mattdi\Telebirr\Requests\BuyGoodsRequestBuilder;
use Mattdi\Telebirr\Security\SecurityCredentialProvider;
use PHPUnit\Framework\TestCase;

class BuyGoodsRequestBuilderTest extends TestCase
{
    public function test_request_contains_expected_fields_and_namespaces(): void
    {
        $payment = new BuyGoodsPayment(
            customerMsisdn: '251911516427',
            merchantShortCode: '20088001',
            amount: '10.00',
            originatorConversationId: 'S_TEST_001',
        );

        $provider = new class implements SecurityCredentialProvider {
            public function get(string $initiatorIdentifier): ?string
            {
                return 'TEST-CREDENTIAL';
            }
        };

        $this->assertTrue(
            class_exists(\Illuminate\Support\Facades\Facade::class),
            'Laravel support is required for the package test suite.'
        );

        config()->set('telebirr', [
            'version' => '1.0',
            'command_id' => 'InitTrans_BuyGoodsForCustomer',
            'result_url' => 'https://example.test/telebirr/callback',
            'caller' => [
                'third_party_id' => 'TEST-ID',
                'password' => 'TEST-PASSWORD',
                'key_owner' => '1',
                'caller_type' => '2',
            ],
            'initiator' => [
                'identifier' => '20089001',
                'identifier_type' => '12',
                'security_credential' => null,
                'short_code' => '200878001',
            ],
        ]);

        $xml = (new BuyGoodsRequestBuilder($provider))->build($payment);

        $this->assertStringContainsString('api:Request', $xml);
        $this->assertStringContainsString('xmlns:api="http://cps.huawei.com/cpsinterface/api_requestmgr"', $xml);
        $this->assertStringContainsString('xmlns:req="http://cps.huawei.com/cpsinterface/request"', $xml);
        $this->assertStringContainsString('InitTrans_BuyGoodsForCustomer', $xml);
        $this->assertStringContainsString('S_TEST_001', $xml);
        $this->assertStringContainsString('251911516427', $xml);
        $this->assertStringContainsString('20088001', $xml);
        $this->assertStringContainsString('10.00', $xml);
        $this->assertStringContainsString('ETB', $xml);
        $this->assertStringContainsString('TEST-CREDENTIAL', $xml);
    }
}
