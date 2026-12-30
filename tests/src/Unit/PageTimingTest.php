<?php

declare(strict_types=1);

namespace Deviantintegral\Har\Tests\Unit;

use Deviantintegral\Har\PageTimings;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(PageTimings::class)]
class PageTimingTest extends HarTestBase
{
    public function testSerialize(): void
    {
        $serializer = $this->getSerializer();

        $creator = (new PageTimings())
          ->setOnLoad(1234.56)
          ->setOnContentLoad(789.12)
          ->setComment('Test case');

        $serialized = $serializer->serialize($creator, 'json');
        $this->assertEquals(
            [
                'onLoad' => $creator->getOnLoad(),
                'onContentLoad' => $creator->getOnContentLoad(),
                'comment' => $creator->getComment(),
            ],
            json_decode($serialized, true)
        );
    }
}
