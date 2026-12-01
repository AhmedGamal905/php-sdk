<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Tests;

use Paytabs\Sdk\Enums\InstallmentProvider;
use Paytabs\Sdk\Response\Payload\Parts\Aman\AmanInstallment;
use Paytabs\Sdk\Response\Payload\Parts\Forsa\Forsa;
use Paytabs\Sdk\Response\Payload\Parts\HalanV1\HalanV1Data;
use Paytabs\Sdk\Response\Payload\Parts\InstallmentDetails;
use Paytabs\Sdk\Response\Payload\Parts\Souhoola\Souhoola;
use Paytabs\Sdk\Response\Payload\Parts\ValU\ValU;
use Paytabs\Sdk\Response\Payload\Payloads\Payment;
use Paytabs\Sdk\Response\Payload\Payloads\Payment\Completed;
use Paytabs\Sdk\Response\Responses\Webhook\TransactionResult\Callback;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/**
 * @internal
 */
final class ProviderPayloadMappingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Payment::setLogger(new NullLogger());
    }

    protected function tearDown(): void
    {
        Payment::setLogger(null);
        parent::tearDown();
    }

    public function testNoProviderIsOmittedFromSerializedPayload(): void
    {
        $mapped = $this->mapIpn();

        self::assertFalse($mapped->hasInstallment());
        self::assertNull($mapped->getInstallment());
        self::assertArrayNotHasKey('installment', get_object_vars($mapped));
        self::assertArrayNotHasKey('installment', (array) $mapped);

        $encoded = json_encode($mapped);
        self::assertIsString($encoded);
        self::assertArrayNotHasKey('installment', json_decode($encoded, true));
    }

    public function testValUProviderIsExposedThroughGetDetailsAs(): void
    {
        $mapped = $this->mapIpn([
            'valU' => [
                'admin_fees' => '0.00',
                'due_amount' => '200.00',
                'product_price' => '200.00',
                'tenure' => 1,
            ],
        ]);

        $installment = $mapped->getInstallment();

        self::assertTrue($mapped->hasInstallment());
        self::assertNotNull($installment);
        self::assertSame(InstallmentProvider::ValU, $installment->provider);
        self::assertSame('200.00', $installment->getDetailsAs(ValU::class)?->product_price);
        self::assertSame(1, $installment->getDetailsAs(ValU::class)?->tenure);
    }

    public function testGetDetailsAsReturnsNullForADifferentClass(): void
    {
        $mapped = $this->mapIpn([
            'valU' => ['product_price' => '200.00'],
        ]);

        $installment = $mapped->getInstallment();

        self::assertNotNull($installment);
        self::assertNull($installment->getDetailsAs(AmanInstallment::class));
        self::assertNull($installment->getDetailsAs(Souhoola::class));
        self::assertNull($installment->getDetailsAs(Forsa::class));
        self::assertNull($installment->getDetailsAs(HalanV1Data::class));
    }

    public function testOnlyOneProviderDetailsObjectIsSet(): void
    {
        $mapped = $this->mapIpn([
            'valU' => ['product_price' => '200.00'],
        ]);

        $installment = $mapped->getInstallment();
        self::assertNotNull($installment);

        $details = array_filter([
            $installment->getDetailsAs(ValU::class),
            $installment->getDetailsAs(AmanInstallment::class),
            $installment->getDetailsAs(Souhoola::class),
            $installment->getDetailsAs(Forsa::class),
            $installment->getDetailsAs(HalanV1Data::class),
        ], static fn($value): bool => null !== $value);

        self::assertCount(1, $details);
    }

    public function testMapsAmanInstallmentProvider(): void
    {
        $mapped = $this->mapIpn([
            'aman_installment' => [
                'adminFees' => '0.00',
                'mobileNumber' => '+201003565591',
                'resultID' => 0,
                'resultMessage' => 'Success',
            ],
        ]);

        $installment = $mapped->getInstallment();

        self::assertSame(InstallmentProvider::Aman, $installment?->provider);
        self::assertSame('+201003565591', $installment?->getDetailsAs(AmanInstallment::class)?->mobileNumber);
        self::assertSame(0, $installment?->getDetailsAs(AmanInstallment::class)?->resultID);
    }

    public function testMapsSouhoolaProvider(): void
    {
        $mapped = $this->mapIpn([
            'souhoola' => [
                'data' => [
                    'adminFees' => '0',
                    'clientId' => 1633392,
                    'clientName' => 'يسر',
                    'loanNumber' => 2942964,
                    'noOfMonths' => 6,
                    'transactionId' => 5254444,
                ],
                'isSuccess' => true,
            ],
        ]);

        $souhoola = $mapped->getInstallment()?->getDetailsAs(Souhoola::class);

        self::assertSame(InstallmentProvider::Souhoola, $mapped->getInstallment()?->provider);
        self::assertTrue($souhoola?->hasData());
        self::assertSame('يسر', $souhoola?->getData()?->clientName);
        self::assertSame(2942964, $souhoola?->getData()?->loanNumber);
        self::assertTrue($souhoola?->isSuccess);
        self::assertFalse(property_exists($souhoola, 'errors'));
    }

    public function testMapsForsaProvider(): void
    {
        $mapped = $this->mapIpn([
            'forsa' => [
                'id' => 3079630,
                'is_online' => true,
                'kick_back' => null,
                'loan_number' => 860037,
                'user' => 285673,
                'vendor_liability_due_date' => 'null',
            ],
        ]);

        $forsa = $mapped->getInstallment()?->getDetailsAs(Forsa::class);

        self::assertSame(InstallmentProvider::Forsa, $mapped->getInstallment()?->provider);
        self::assertSame(3079630, $forsa?->id);
        self::assertTrue($forsa?->is_online);
        self::assertNull($forsa?->kick_back);
        self::assertSame('null', $forsa?->vendor_liability_due_date);
    }

    public function testMapsHalanV1DataProvider(): void
    {
        $mapped = $this->mapIpn([
            'halanV1_data' => [
                'status' => 200,
                'message' => 'success',
                'data' => [
                    'issuedLoans' => [
                        ['applicationId' => '6ae8838ff37a4e7fac2fa977'],
                    ],
                    'transactionReceipt' => [
                        'installmentPeriod' => [
                            'key' => 'Installment Duration',
                            'value' => 6,
                        ],
                    ],
                    'transactionStatus' => [
                        'code' => 1000,
                        'message' => 'success',
                    ],
                ],
            ],
        ]);

        $halan = $mapped->getInstallment()?->getDetailsAs(HalanV1Data::class);
        $data = $halan?->getData();

        self::assertSame(InstallmentProvider::HalanV1, $mapped->getInstallment()?->provider);
        self::assertSame(200, $halan?->status);
        self::assertSame('success', $halan?->message);
        self::assertCount(1, $data?->issuedLoans ?? []);
        self::assertSame('6ae8838ff37a4e7fac2fa977', $data?->issuedLoans[0]?->applicationId);
        self::assertSame(6, $data?->getTransactionReceipt()?->installmentPeriod?->value);
        self::assertSame(1000, $data?->getTransactionStatus()?->code);
    }

    public function testExplicitNullProviderObjectsAreOmitted(): void
    {
        $mapped = $this->mapIpn([
            'valU' => null,
            'aman_installment' => null,
            'souhoola' => null,
            'forsa' => null,
            'halanV1_data' => null,
        ]);

        $mappedVars = get_object_vars($mapped);

        self::assertArrayNotHasKey('installment', $mappedVars);
        self::assertFalse($mapped->hasInstallment());
        self::assertNull($mapped->getInstallment());
    }

    public function testFromRawPayloadReturnsNullWhenNoProviderKeyExists(): void
    {
        $raw = (object) [
            'tran_ref' => 'TST2104500076067',
            'payment_result' => (object) ['response_status' => 'A'],
        ];

        self::assertNull(InstallmentDetails::fromRawPayload($raw, new \JsonMapper()));
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function mapIpn(array $overrides = []): Completed
    {
        $callback = new Callback((string) json_encode(array_merge([
            'tran_ref' => 'TST2104500076067',
            'tran_type' => 'Sale',
            'tran_class' => 'ECom',
            'cart_id' => 'cart-1001',
            'cart_description' => 'Test order',
            'cart_currency' => 'AED',
            'cart_amount' => '10.00',
            'tran_total' => '10.00',
            'tran_currency' => 'AED',
            'payment_result' => [
                'response_status' => 'A',
                'response_code' => '831000',
                'response_message' => 'Authorised',
                'transaction_time' => '2026-01-01T10:00:00Z',
            ],
        ], $overrides)), [], []);

        $mapped = $callback->getPayload()->getMapped();

        self::assertInstanceOf(Completed::class, $mapped);

        return $mapped;
    }
}
