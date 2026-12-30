<?php

declare(strict_types=1);

namespace Deviantintegral\Har\Tests\Unit\SharedFields;

use Deviantintegral\Har\SharedFields\TextTrait;
use Deviantintegral\Har\Tests\Fixtures\TextTraitTestClass;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\TestCase;

#[CoversTrait(TextTrait::class)]
class TextTraitTest extends TestCase
{
    public function testGetText(): void
    {
        $instance = new TextTraitTestClass();

        // After setting
        $instance->setText('some text');
        $this->assertEquals('some text', $instance->getText());
    }
}
