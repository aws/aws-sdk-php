<?php
namespace Aws\Test\S3\UseArnRegion;

use Aws\S3\UseArnRegion\Configuration;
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
        $this->assertEquals($expected, $config->isUseArnRegion());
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
            'use_arn_region' => true,
        ];
        $this->assertEquals($expected, $config->toArray());
    }

    public function testThrowsOnInvalidEndpointsType(): void
    {
        $this->expectExceptionMessage("'use_arn_region' config option must be a boolean value.");
        $this->expectException(\Aws\S3\UseArnRegion\Exception\ConfigurationException::class);
        new Configuration('not a boolean');
    }
}
