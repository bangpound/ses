<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\RenderingFailure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RenderingFailure::class)]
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
}
