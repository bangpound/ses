<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Delivery;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Delivery::class)]
final class DeliveryTest extends TestCase
{
    public function testExposesDeliveryDetails(): void
    {
        $delivery = new Delivery(
            timestamp: new \DateTimeImmutable('2016-10-19T23:21:04.133Z'),
            processingTimeMillis: 11893,
            recipients: ['recipient@example.com'],
            smtpResponse: '250 2.6.0 Message received',
            reportingMTA: 'mta.example.com',
            remoteMtaIp: '123.456.789.012',
        );

        self::assertEquals(new \DateTimeImmutable('2016-10-19T23:21:04.133Z'), $delivery->timestamp);
        self::assertSame(11893, $delivery->processingTimeMillis);
        self::assertSame(['recipient@example.com'], $delivery->recipients);
        self::assertSame('250 2.6.0 Message received', $delivery->smtpResponse);
        self::assertSame('mta.example.com', $delivery->reportingMTA);
        self::assertSame('123.456.789.012', $delivery->remoteMtaIp);
    }
}
