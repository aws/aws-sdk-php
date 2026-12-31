<?php
namespace Aws\Test;

use Aws\JsonCompiler;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(JsonCompiler::class)]
class JsonCompilerTest extends TestCase
{
    private $models;

    public function set_up()
    {
        $this->models = realpath(__DIR__ . '/../src/data');
    }

    public function testDecodesJsonToArray(): void
    {
        $c = new JsonCompiler();
        $data = $c->load($this->models . '/endpoints.json');
        $this->assertIsArray($data);
    }

    public function testEnsuresFileExists(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $c = new JsonCompiler();
        $c->load($this->models . '/not_there.json');
    }
}
