<?php

namespace Khill\Lavacharts\Tests\Values;

use Khill\Lavacharts\Tests\ProvidersTestCase;
use Khill\Lavacharts\Values\ElementId;

class ElementIdTest extends ProvidersTestCase
{
    public function testElementIdWithString()
    {
        $elementId = new ElementId('chart');

        $this->assertEquals('chart', (string) $elementId);
    }

    /**
     * @dataProvider nonStringProvider
     */
    public function testElementIdWithBadTypes($badTypes)
    {
        $this->expectException(\Khill\Lavacharts\Exceptions\InvalidElementId::class);
        $elementId = new ElementId($badTypes);
    }
}
