<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Click;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Click::class)]
final class ClickTest extends TestCase
{
    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/60.0.3112.90 Safari/537.36';
    private const LINK = 'http://docs.aws.amazon.com/ses/latest/DeveloperGuide/send-email-smtp.html';

    public function testExposesClickEventFields(): void
    {
        $click = new Click(
            ipAddress: '192.0.2.1',
            timestamp: new \DateTimeImmutable('2017-08-09T23:51:25.570Z'),
            userAgent: self::USER_AGENT,
            link: self::LINK,
            linkTags: [
                'samplekey0' => ['samplevalue0'],
                'samplekey1' => ['samplevalue1'],
            ],
            isBotEvent: 'Likely',
        );

        self::assertSame('192.0.2.1', $click->ipAddress);
        self::assertEquals(new \DateTimeImmutable('2017-08-09T23:51:25.570Z'), $click->timestamp);
        self::assertSame(self::USER_AGENT, $click->userAgent);
        self::assertSame(self::LINK, $click->link);
        self::assertSame(['samplekey0' => ['samplevalue0'], 'samplekey1' => ['samplevalue1']], $click->linkTags);
        self::assertSame('Likely', $click->isBotEvent);
    }

    public function testLinkTagsAndIsBotEventAreOptional(): void
    {
        $click = new Click(
            ipAddress: '192.0.2.1',
            timestamp: new \DateTimeImmutable('2017-08-09T23:51:25.570Z'),
            userAgent: self::USER_AGENT,
            link: self::LINK,
        );

        self::assertNull($click->linkTags);
        self::assertNull($click->isBotEvent);
    }
}
