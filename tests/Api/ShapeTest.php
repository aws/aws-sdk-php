<?php
namespace Aws\Test\Api;

use Aws\Api\AbstractModel;
use Aws\Api\Shape;
use Aws\Api\ShapeMap;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Shape::class)]
#[CoversClass(AbstractModel::class)]
class ShapeTest extends TestCase
{
    public function testImplementsArray(): void
    {
        $s = new Shape(['metadata' => ['foo' => 'bar']], new ShapeMap([]));
        $this->assertSame(['foo' => 'bar'], $s['metadata']);
        $this->assertNull($s['missing']);
        $s['abc'] = '123';
        $this->assertSame('123', $s['abc']);
        $this->assertArrayHasKey('abc', $s);
        $this->assertEquals(
            ['metadata' => ['foo' => 'bar'], 'abc' => '123'],
            $s->toArray()
        );
        unset($s['abc']);
        $this->assertArrayNotHasKey('abc', $s);
    }

    public function testValidatesShapeAt(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $s = new Shape([], new ShapeMap([]));
        $m = new \ReflectionMethod($s, 'shapeAt');
        $m->invoke($s, 'not_there');
    }

    public function testReturnsShapesFor(): void
    {
        $s = new Shape(['foo' => ['type' => 'string']], new ShapeMap([]));
        $m = new \ReflectionMethod($s, 'shapeAt');
        $this->assertInstanceOf(Shape::class, $m->invoke($s, 'foo'));
    }

    public function testReturnsNestedShapeReferences(): void
    {
        $s = new Shape(
            ['foo' => ['shape' => 'bar']],
            new ShapeMap(['bar' => ['type' => 'string']])
        );
        $m = new \ReflectionMethod($s, 'shapeAt');
        $result = $m->invoke($s, 'foo');
        $this->assertInstanceOf(Shape::class, $result);
        $this->assertSame('string', $result->getType());
    }

    public function testCreatesNestedShapeReferences(): void
    {
        $s = Shape::create(
            ['shape' => 'bar'],
            new ShapeMap(['bar' => ['type' => 'float']])
        );
        $this->assertInstanceOf(Shape::class, $s);
        $this->assertSame('float', $s->getType());
    }

    public function testValidatesShapeTypes(): void
    {
        $this->expectExceptionMessage("Invalid type");
        $this->expectException(\RuntimeException::class);
        $s = new Shape(
            ['foo' => ['type' => 'what?']],
            new ShapeMap([])
        );
        $m = new \ReflectionMethod($s, 'shapeAt');
        $m->invoke($s, 'foo');
    }

    public function testGetContextParam(): void
    {
        $s = new Shape(
            [
                'foo' => [
                    'shape' => 'bar',
                ],
                'contextParam' => [
                    'name' => 'Baz'
                ]
            ],
            new ShapeMap(['bar' => ['type' => 'string']])
        );
        $this->assertEquals(
            ['name' => 'Baz'],
            $s->getContextParam()
        );
    }
}
