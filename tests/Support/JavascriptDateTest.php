<?php

namespace Khill\Lavacharts\Tests\Support;

use Khill\Lavacharts\Support\JavascriptDate;
use PHPUnit\Framework\TestCase;

class JavascriptDateTest extends TestCase
{
    public function testConstructor()
    {
        // JS: new Date(1988, 2, 24) -> March 24, 1988 (Month is 0-indexed)
        $date = JavascriptDate::createFromJs(1988, 2, 24);

        $this->assertEquals(1988, $date->year);
        $this->assertEquals(3, $date->month); // March
        $this->assertEquals(24, $date->day);
    }

    public function testConstructorWithTime()
    {
        // JS: new Date(2023, 0, 15, 12, 30, 45) -> Jan 15, 2023 12:30:45
        $date = JavascriptDate::createFromJs(2023, 0, 15, 12, 30, 45);

        $this->assertEquals(2023, $date->year);
        $this->assertEquals(1, $date->month);
        $this->assertEquals(15, $date->day);
        $this->assertEquals(12, $date->hour);
        $this->assertEquals(30, $date->minute);
        $this->assertEquals(45, $date->second);
    }
}
