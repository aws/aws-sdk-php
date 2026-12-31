<?php

namespace Aws\Test\S3\RegionalEndpoint;

use Aws\S3\RegionalEndpoint\Configuration;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Configuration::class)]
class ConfigurationTest extends TestCase
{
    public function testGetsCorrectValues(): void
    {
        $config = new Configuration('regional');
        $this->assertSame('regional', $config->getEndpointsType());
    }

    public function testAcceptsNonLowercase(): void
    {
        $config = new Configuration('rEgIoNaL');
        $this->assertSame('regional', $config->getEndpointsType());
    }

    public function testToArray(): void
    {
        $config = new Configuration('regional');
        $expected = [
            'endpoints_type' => 'regional',
        ];
        $this->assertEquals($expected, $config->toArray());
    }

    public function testThrowsOnInvalidEndpointsType(): void
    {
        $this->expectExceptionMessage("Configuration parameter must either be 'legacy' or 'regional'.");
        $this->expectException(\InvalidArgumentException::class);
        new Configuration('invalid_type');
    }
}
