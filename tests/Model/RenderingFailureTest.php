<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\RenderingFailure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RenderingFailure::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
final class RenderingFailureTest extends TestCase
{
    public function testExposesRenderingFailureFields(): void
    {
        $failure = new RenderingFailure(
            templateName: 'MyTemplate',
            errorMessage: "Attribute 'attributeName' is not present in the rendering data.",
        );

        self::assertSame('MyTemplate', $failure->templateName);
        self::assertSame("Attribute 'attributeName' is not present in the rendering data.", $failure->errorMessage);
    }

    public function testFromArrayBuildsFromFixture(): void
    {
        $failure = RenderingFailure::fromArray(Fixtures::json('events/rendering-failure')['failure']);

        self::assertSame('MyTemplate', $failure->templateName);
        self::assertSame("Attribute 'attributeName' is not present in the rendering data.", $failure->errorMessage);
    }

    public function testFromArrayRequiresTemplateName(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "templateName"');

        RenderingFailure::fromArray(['errorMessage' => 'x']);
    }
}
