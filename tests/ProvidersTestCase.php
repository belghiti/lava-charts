<?php

namespace Khill\Lavacharts\Tests;

use Khill\Lavacharts\Charts\ChartFactory;
use Khill\Lavacharts\DataTables\Columns\ColumnFactory;

use PHPUnit\Framework\TestCase;

define('DATATABLE_NS', "\\Khill\\Lavacharts\\DataTables\\");

abstract class ProvidersTestCase extends TestCase
{
    /**
     * Namespace for Mocks
     */
    const NS = '\Khill\Lavacharts';

    /**
     * Partial DataTable for use throughout various tests
     *
     * @var \Khill\Lavacharts\DataTables\DataTable
     */
    use \Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;

    protected $partialDataTable;

    protected function setUp(): void
    {
        parent::setUp();
        
        /**
         * Setting timezone to avoid warning from Carbon
         */
        date_default_timezone_set('America/Los_Angeles');

        $this->partialDataTable = \Mockery::mock(DATATABLE_NS.'DataTable')->makePartial();
    }

    /**
     * Checks if a string contains another string
     *
     * @param $haystack
     * @param $needle
     */
    public function assertStringHasString($haystack, $needle)
    {
        $this->assertTrue(strpos($haystack, $needle) !== false);
    }

    /**
     * Uses reflection to retrieve private member variables from objects.
     *
     * @param  object $obj
     * @param  string $prop
     * @return mixed
     */
    public function inspect($obj, $prop)
    {
        $refObj = new \ReflectionProperty($obj, $prop);
        $refObj->setAccessible(true);

        return $refObj->getValue($obj);
    }

    /**
     * DataProvider for the column types
     *
     * @return array
     */
    public static function columnTypeProvider()
    {
        return array_map(function ($columnType) {
            return [$columnType];
        }, ColumnFactory::$types);
    }

    /**
     * DataProvider for the chart types
     *
     * @return array
     */
    public static function chartTypeProvider()
    {
        return array_map(function ($chartType) {
            return [$chartType];
        }, ChartFactory::getChartTypes());
    }

    /**
     * Create a mock Label with the given string
     *
     * @param  string $label
     * @return \Mockery\Mock
     */
    public function getMockLabel($label)
    {
        return \Mockery::mock('\Khill\Lavacharts\Values\Label', [$label])->makePartial();
    }

    /**
     * Create a mock ElementId with the given string
     *
     * @param  string $label
     * @return \Mockery\Mock
     */
    public function getMockElementId($label)
    {
        return \Mockery::mock('\Khill\Lavacharts\Values\ElementId', [$label])->makePartial();
    }

    /**
     * Create a mock DataTable
     *
     * @return \Mockery\Mock
     */
    public function getMockDataTable()
    {
        return \Mockery::mock('Khill\Lavacharts\DataTables\DataTable')->makePartial();
    }

    public static function nonStringOrIntProvider()
    {
        return [
            [3.2],
            [true],
            [false],
            [[]],
            [new \stdClass]
        ];
    }

    public static function nonIntOrPercentProvider()
    {
        return [
            [3.2],
            [true],
            [false],
            [[]],
            ['notapercent'],
            [new \stdClass]
        ];
    }

    public static function nonCarbonOrDateStringProvider()
    {
        return [
            [9],
            [14.6342],
            [true],
            [false],
            [new \stdClass()]
        ];
    }

    public static function nonCarbonOrDateOrEmptyArrayProvider()
    {
        return [
            ['cheese'],
            [9],
            [14.6342],
            [true],
            [false],
            [new \stdClass()]
        ];
    }

    public static function nonStringOrNullProvider()
    {
        return [
            [9],
            [1.2],
            [true],
            [false],
            [[]],
            [new \stdClass()]
        ];
    }

    public static function nonStringProvider()
    {
        return [
            [9],
            [1.2],
            [true],
            [false],
            [null],
            [[]],
            [new \stdClass()]
        ];
    }

    public static function nonBoolProvider()
    {
        return [
            ['Imastring'],
            [9],
            [1.2],
            [[]],
            [new \stdClass()]
        ];
    }

    public static function nonIntProvider()
    {
        return [
            ['Imastring'],
            [1.2],
            [true],
            [false],
            [[]],
            [new \stdClass()]
        ];
    }

    public static function nonFloatProvider()
    {
        return [
            ['Imastring'],
            [9],
            [true],
            [false],
            [[]],
            [new \stdClass()]
        ];
    }

    public static function nonNumericProvider()
    {
        return [
            ['Imastring'],
            [true],
            [false],
            [[]],
            [new \stdClass()]
        ];
    }

    public static function nonArrayProvider()
    {
        return [
            ['Imastring'],
            [9],
            [1.2],
            [true],
            [false],
            [new \stdClass()]
        ];
    }
}
