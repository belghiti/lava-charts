<?php

namespace Khill\Lavacharts\Tests\DataTables\Columns;

use Khill\Lavacharts\Tests\ProvidersTestCase;
use Khill\Lavacharts\DataTables\Columns\ColumnFactory;

class ColumnFactoryTest extends ProvidersTestCase
{
    /**
     * @var \Khill\Lavacharts\DataTables\Columns\ColumnFactory
     */
    public $columnFactory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->columnFactory = new ColumnFactory;
    }

    /**
     * @dataProvider columnTypeProvider
     * @covers \Khill\Lavacharts\DataTables\Columns\ColumnFactory::create
     */
    public function testCreateColumnsWithType($columnType)
    {
        $column = $this->columnFactory->create($columnType);

        $this->assertInstanceOf('\Khill\Lavacharts\DataTables\Columns\Column', $column);
        $this->assertEquals($columnType, $this->inspect($column, 'type'));
    }

    /**
     * @expectedException \Khill\Lavacharts\Exceptions\InvalidColumnType

     */
    public function testCreateColumnsWithBadValue()
    {
        $this->expectException(\Khill\Lavacharts\Exceptions\InvalidColumnType::class);
        $this->columnFactory->create('milkshakes');
    }

    /**
     * @dataProvider nonStringProvider
     * @expectedException \Khill\Lavacharts\Exceptions\InvalidColumnType

     */
    public function testCreateColumnsWithBadTypes($badTypes)
    {
        $this->expectException(\Khill\Lavacharts\Exceptions\InvalidColumnType::class);
        $this->columnFactory->create($badTypes);
    }

    /**
     * @dataProvider columnTypeProvider
     * @depends testCreateColumnsWithType
     * @covers \Khill\Lavacharts\DataTables\Columns\ColumnFactory::create
     */
    public function testCreateColumnsWithTypeAndLabel($columnType)
    {
        $column = $this->columnFactory->create($columnType, 'Label');

        $this->assertInstanceOf('\Khill\Lavacharts\DataTables\Columns\Column', $column);
        $this->assertEquals($columnType, $this->inspect($column, 'type'));
        $this->assertEquals('Label', $this->inspect($column, 'label'));
    }

    /**
     * @dataProvider columnTypeProvider
     * @depends testCreateColumnsWithTypeAndLabel
     * @covers \Khill\Lavacharts\DataTables\Columns\ColumnFactory::create
     */
    public function testCreateColumnsWithTypeAndLabelAndFormat($columnType)
    {
        $mockFormat = \Mockery::mock('\Khill\Lavacharts\DataTables\Formats\NumberFormat')->makePartial();

        $column = $this->columnFactory->create($columnType, 'Label', $mockFormat);

        $this->assertInstanceOf('\Khill\Lavacharts\DataTables\Columns\Column', $column);
        $this->assertEquals($columnType, $this->inspect($column, 'type'));
        $this->assertEquals('Label', $this->inspect($column, 'label'));
        $this->assertInstanceOf('\Khill\Lavacharts\DataTables\Formats\NumberFormat', $this->inspect($column, 'format'));
    }

    /**
     * @dataProvider columnTypeProvider
     * @depends testCreateColumnsWithTypeAndLabelAndFormat
     * @covers \Khill\Lavacharts\DataTables\Columns\ColumnFactory::create
     */
    public function testCreateColumnsWithTypeAndLabelAndFormatAndRole($columnType)
    {
        $mockFormat = \Mockery::mock('\Khill\Lavacharts\DataTables\Formats\NumberFormat')->makePartial();

        $column = $this->columnFactory->create($columnType, 'Label', $mockFormat, 'interval');

        $this->assertInstanceOf('\Khill\Lavacharts\DataTables\Columns\Column', $column);
        $this->assertEquals($columnType, $this->inspect($column, 'type'));
        $this->assertEquals('Label', $this->inspect($column, 'label'));
        $this->assertInstanceOf('\Khill\Lavacharts\DataTables\Formats\NumberFormat', $this->inspect($column, 'format'));
        $this->assertInstanceOf('\Khill\Lavacharts\Values\Role', $this->inspect($column, 'role'));
        //@TODO remove me
        //$this->assertEquals('interval', $this->inspect($column, 'role'));
    }

    /**
     * @depends testCreateColumnsWithTypeAndLabelAndFormatAndRole
     * @covers \Khill\Lavacharts\DataTables\Columns\ColumnFactory::create

     */
    public function testCreateColumnsWithTypeAndLabelAndFormatAndRoleWithBadRole()
    {
        $this->expectException(\Khill\Lavacharts\Exceptions\InvalidColumnRole::class);
        $mockFormat = \Mockery::mock('\Khill\Lavacharts\DataTables\Formats\NumberFormat')->makePartial();

        $this->columnFactory->create('number', 'Label', $mockFormat, 'tacos');
    }
}
