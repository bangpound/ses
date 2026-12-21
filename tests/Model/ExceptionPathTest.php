<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Action;
use Bangpound\Ses\Model\Bounce;
use Bangpound\Ses\Model\BouncedRecipient;
use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\DkimVerdict;
use Bangpound\Ses\Model\DmarcVerdict;
use Bangpound\Ses\Model\Event;
use Bangpound\Ses\Model\Header;
use Bangpound\Ses\Model\Mail;
use Bangpound\Ses\Model\Receipt;
use Bangpound\Ses\Model\ReceivedEmail;
use Bangpound\Ses\Model\SpamVerdict;
use Bangpound\Ses\Model\SpfVerdict;
use Bangpound\Ses\Model\Verdict;
use Bangpound\Ses\Model\VirusVerdict;
use Bangpound\Ses\Payload;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Event::class)]
#[CoversClass(ReceivedEmail::class)]
#[CoversClass(Payload::class)]
#[CoversClass(InvalidPayloadException::class)]
#[UsesClass(Mail::class)]
#[UsesClass(Bounce::class)]
#[UsesClass(BouncedRecipient::class)]
#[UsesClass(Header::class)]
#[UsesClass(CommonHeaders::class)]
#[UsesClass(Receipt::class)]
#[UsesClass(Action::class)]
#[UsesClass(Verdict::class)]
#[UsesClass(SpamVerdict::class)]
#[UsesClass(VirusVerdict::class)]
#[UsesClass(SpfVerdict::class)]
#[UsesClass(DkimVerdict::class)]
#[UsesClass(DmarcVerdict::class)]
final class ExceptionPathTest extends TestCase
{
    public function testTopLevelMissingKeyPathIsTheKey(): void
    {
        $data = Fixtures::json('events/bounce');
        unset($data['mail']);

        $e = $this->failure(static fn () => Event::fromArray($data));

        self::assertSame('mail', $e->path);
        self::assertSame('Missing required key "mail".', $e->getMessage());
    }

    public function testNestedObjectKeyIsQualified(): void
    {
        $data = Fixtures::json('events/bounce');
        unset($data['mail']['timestamp']);

        $e = $this->failure(static fn () => Event::fromArray($data));

        self::assertSame('mail.timestamp', $e->path);
        self::assertSame('mail: Missing required key "timestamp".', $e->getMessage());
    }

    public function testListIndexIsQualified(): void
    {
        $data = Fixtures::json('events/bounce');
        $data['bounce']['bouncedRecipients'][] = ['action' => 'failed'];
        unset($data['bounce']['bouncedRecipients'][1]['emailAddress']);

        $e = $this->failure(static fn () => Event::fromArray($data));

        self::assertSame('bounce.bouncedRecipients[1].emailAddress', $e->path);
        self::assertSame('bounce.bouncedRecipients[1]: Missing required key "emailAddress".', $e->getMessage());
    }

    public function testDeepNestingThroughMail(): void
    {
        $data = Fixtures::json('events/bounce');
        $data['mail']['commonHeaders']['date'] = 5;

        $e = $this->failure(static fn () => Event::fromArray($data));

        self::assertSame('mail.commonHeaders.date', $e->path);
    }

    public function testReceivingPathsAreRelativeToThePayloadRoot(): void
    {
        $data = Fixtures::json('receiving/received');
        unset($data['receipt']['spamVerdict']['status']);

        $e = $this->failure(static fn () => ReceivedEmail::fromArray($data));

        self::assertSame('receipt.spamVerdict.status', $e->path);
        self::assertSame('receipt.spamVerdict: Missing required key "status".', $e->getMessage());
    }

    public function testPreviousChainEndsAtTheLeafException(): void
    {
        $data = Fixtures::json('receiving/received');
        unset($data['receipt']['spamVerdict']['status']);

        $e = $this->failure(static fn () => ReceivedEmail::fromArray($data));

        $previous = $e->getPrevious();
        self::assertInstanceOf(InvalidPayloadException::class, $previous);
        self::assertSame('spamVerdict.status', $previous->path);
        $leaf = $previous->getPrevious();
        self::assertInstanceOf(InvalidPayloadException::class, $leaf);
        self::assertSame('status', $leaf->path);
        self::assertSame('Missing required key "status".', $leaf->getMessage());
        self::assertNull($leaf->getPrevious());
    }

    private function failure(\Closure $build): InvalidPayloadException
    {
        try {
            $build();
        } catch (InvalidPayloadException $e) {
            return $e;
        }

        self::fail('Expected InvalidPayloadException');
    }
}
