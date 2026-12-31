<?php
namespace Aws\Test\Endpoint\UseFipsEndpoint;

use Aws\Endpoint\UseFipsEndpoint\Configuration;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Configuration::class)]
class ConfigurationTest extends TestCase
{
    #[DataProvider('correctValueCases')]
    public function testGetsCorrectValues($param, $expected): void
    {
        $config = new Configuration($param);
        $this->assertEquals($expected, $config->isuseFipsEndpoint());
    }

    public static function correctValueCases(): array
    {
        return [
            [true, true],
            [false, false],
            ['1', true],
            ['0', false],
            ['true', true],
            ['false', false],
            [1, true],
            [0, false],
        ];
    }

    public function testToArray(): void
    {
        $config = new Configuration(true);
        $expected = [
            'use_fips_endpoint' => true,
        ];
        $this->assertEquals($expected, $config->toArray());
    }

    public function testThrowsOnInvalidEndpointsType(): void
    {
        $this->expectException(\Aws\Endpoint\UseFipsEndpoint\Exception\ConfigurationException::class);
        $this->expectExceptionMessage("'use_fips_endpoint' config option must be a boolean value.");
        new Configuration('not a boolean');
    }
}
