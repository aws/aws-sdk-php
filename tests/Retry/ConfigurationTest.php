<?php

namespace Aws\Test\Retry;

use Aws\Retry\Configuration;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Configuration::class)]
class ConfigurationTest extends TestCase
{
    public function testGetsCorrectValues(): void
    {
        $config = new Configuration('adaptive', 8);
        $this->assertSame('adaptive', $config->getMode());
        $this->assertSame(8, $config->getMaxAttempts());
    }

    public function testDefaultsToStandardMode(): void
    {
        $config = new Configuration();
        $this->assertSame('standard', $config->getMode());
        $this->assertSame(3, $config->getMaxAttempts());
    }

    public function testToArray(): void
    {
        $config = new Configuration('standard', 25);
        $expected = [
            'mode' => 'standard',
            'max_attempts' => 25,
        ];
        $this->assertEquals($expected, $config->toArray());
    }

    public function testHandlesInvalidMaxAttempts(): void
    {
        $this->expectExceptionMessage("The 'maxAttempts' parameter has to be an integer >= 1");
        $this->expectException(\Aws\Retry\Exception\ConfigurationException::class);
        new Configuration('standard', 0);
    }

    public function testHandlesInvalidMode(): void
    {
        $this->expectExceptionMessage("'foo' is not a valid mode");
        $this->expectException(\Aws\Retry\Exception\ConfigurationException::class);
        new Configuration('foo', 5);
    }
}
