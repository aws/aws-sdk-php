<?php

namespace Aws\Test\EndpointDiscovery;

use Aws\EndpointDiscovery\Configuration;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Configuration::class)]
class ConfigurationTest extends TestCase
{
    public function testGetsCorrectValues(): void
    {
        $config = new Configuration(true, 2000);
        $this->assertTrue($config->isEnabled());
        $this->assertSame(2000, $config->getCacheLimit());
    }

    public function testToArray(): void
    {
        $config = new Configuration(true, 3000);
        $expected = [
            'enabled' => true,
            'cache_limit' => 3000,
        ];
        $this->assertEquals($expected, $config->toArray());
    }

    public function testHandlesInvalidCacheLimit(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Configuration(true, 'not_a_cache_limit');
    }

    public function testHandlesInvalidEnabled(): void
    {
        $config = new Configuration('not_a_bool', 4000);
        $this->assertFalse($config->isEnabled());
    }
}
