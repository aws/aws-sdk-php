<?php
namespace Aws\Test\Endpoint;

use Aws\Endpoint\Partition;
use Aws\Endpoint\PartitionInterface;
use Aws\Endpoint\UseDualstackEndpoint;
use Aws\Endpoint\UseFipsEndpoint;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Partition::class)]
class PartitionTest extends TestCase
{
    #[DataProvider('partitionDefinitionProvider')]
    public function testAcceptsValidDefinitions(array $definition)
    {
        $this->assertInstanceOf(
            PartitionInterface::class,
            new Partition($definition)
        );
    }

    #[DataProvider('invalidPartitionDefinitionProvider')]
    public function testRejectsInvalidDefinitions(array $invalidDefinition)
    {
        $this->expectExceptionMessageMatches("/missing required \w+ field/");
        $this->expectException(\InvalidArgumentException::class);
        new Partition($invalidDefinition);
    }

    #[DataProvider('partitionDefinitionProvider')]
    public function testReportsData(array $definition)
    {
        $this->assertSame(
            $definition['partition'],
            (new Partition($definition))->getName()
        );
        $this->assertSame(
            $definition['dnsSuffix'],
            (new Partition($definition))->getDnsSuffix()
        );
    }

    #[DataProvider('partitionDefinitionProvider')]
    public function testFipsEndpoint(array $definition)
    {
        $partition = new Partition($definition);
        $resolved = $partition(['region' => 'fips-aws-global', 'service' => 'service']);
        self::assertStringContainsString('service-fips.amazonaws.com', $resolved['endpoint']);
    }

    public static function partitionDefinitionProvider(): array
    {
        return [
            [[
                'partition' => 'aws_test',
                'dnsSuffix' => 'amazonaws.com',
                'regions' => [
                    'region' => [
                        'description' => 'A description',
                    ],
                ],
                'services' => [
                    'service' => [
                        'endpoints' => [
                            'us-east-1' => [],
                            'us-west-2' => [],
                            'fips-aws-global' => ['hostname' => 'service-fips.amazonaws.com'],
                        ],
                    ],
                ],
            ]],
        ];
    }

    public static function invalidPartitionDefinitionProvider(): array
    {
        $validDefinition = self::partitionDefinitionProvider()[0][0];
        $return = [];

        foreach ($validDefinition as $requiredKey => $v) {
            $def = $validDefinition;
            unset($def[$requiredKey]);

            $return []= [$def];
        }

        return $return;
    }

    #[DataProvider('partitionDefinitionProvider')]
    public function testReportsRegionMatches(array $definition)
    {
        $partition = new Partition($definition);

        $this->assertTrue($partition->isRegionMatch('region', 'service'));
        $this->assertFalse($partition->isRegionMatch('foo', 'bar'));
    }

    #[DataProvider('partitionDefinitionProvider')]
    public function testReportsRegionMatchesByPattern(array $definition)
    {
        $definition['regionRegex'] = '^fo[\w]{1}';
        $partition = new Partition($definition);

        $this->assertTrue($partition->isRegionMatch('foo', 's3'));
        $this->assertTrue($partition->isRegionMatch('fou', 's3'));
        $this->assertFalse($partition->isRegionMatch('bar', 's3'));
    }

    #[DataProvider('serviceRegionsProvider')]
    public function testEnumeratesRegionsForGivenService(
        Partition $partition,
        $service,
        array $regions,
        $allowNonRegionalEndpoints
    ) {
        $this->assertSame($regions, $partition->getAvailableEndpoints(
            $service,
            $allowNonRegionalEndpoints
        ));
    }

    public static function serviceRegionsProvider(): array
    {
        $partition = new Partition([
            'partition' => 'foo',
            'dnsSuffix' => 'bar',
            'regions' => [
                'foo-global' => [],
                'buzz' => [],
                'pop' => [],
            ],
            'services' => [
                'baz' => [
                    'isRegionalized' => false,
                    'partitionEndpoint' => 'foo-global',
                    'endpoints' => [
                        'foo-global' => [
                            'credentialScope' => ['region' => 'quux']
                        ],
                    ],
                ],
                'fizz' => [
                    'endpoints' => [
                        'buzz' => [],
                        'pop' => [],
                        'pop-external-1-fips' => [],
                    ],
                ],
            ],
        ]);

        return [
            [$partition, 'baz', ['foo-global'], false],
            [$partition, 'fizz', ['buzz', 'pop'], false],
            [$partition, 'fizz', ['buzz', 'pop', 'pop-external-1-fips'], true],
            [$partition, 'quux', [], true],
        ];
    }

    #[DataProvider('signingRegionProvider')]
    public function testDeterminesSigningRegion(
        Partition $partition,
        $region,
        $service,
        $signingRegion
    ) {
        $resolved = $partition([
            'scheme' => 'https',
            'service' => $service,
            'region' => $region,
        ]);

        $this->assertArrayHasKey('signingRegion', $resolved);
        $this->assertSame($signingRegion, $resolved['signingRegion']);
    }

    public static function signingRegionProvider(): array
    {
        $partition = new Partition([
            'partition' => 'foo',
            'dnsSuffix' => 'bar',
            'regions' => [],
            'services' => [
                'baz' => [
                    'isRegionalized' => false,
                    'partitionEndpoint' => 'foo-global',
                    'endpoints' => [
                        'foo-global' => [
                            'credentialScope' => ['region' => 'quux']
                        ],
                    ],
                ],
                'fizz' => [
                    'endpoints' => [
                        'buzz' => [],
                    ],
                ],
            ],
        ]);

        return [
            [$partition, 'eu-central-1', 'baz', 'quux'],
            [$partition, 'eu-central-1', 'fizz', 'eu-central-1'],
            [$partition, 'us-east-1', 'iot', 'us-east-1'],
        ];
    }

    #[DataProvider('endpointProvider')]
    public function testDeterminesEndpoint(
        Partition $partition,
        $region,
        $service,
        $endpoint
    ) {
        $resolved = $partition([
            'scheme' => 'https',
            'service' => $service,
            'region' => $region,
        ]);

        $this->assertArrayHasKey('endpoint', $resolved);
        $this->assertSame($endpoint, $resolved['endpoint']);
    }

    public static function endpointProvider(): array
    {
        $partition = new Partition([
            'partition' => 'foo',
            'dnsSuffix' => 'bar',
            'defaults' => ['hostname' => '{service}.{region}.{dnsSuffix}'],
            'regions' => [],
            'services' => [
                'baz' => [
                    'isRegionalized' => false,
                    'partitionEndpoint' => 'foo-global',
                    'endpoints' => [
                        'foo-global' => ['hostname' => 'quux'],
                    ],
                ],
                'fizz' => [
                    'endpoints' => [
                        'buzz' => [],
                        'pop' => [
                            'hostname' => '{region}.{service}.{dnsSuffix}',
                        ],
                    ],
                ],
            ],
        ]);

        return [
            [$partition, 'us-east-1', 'baz', 'https://quux'],
            [$partition, 'buzz', 'fizz', 'https://fizz.buzz.bar'],
            [$partition, 'pop', 'fizz', 'https://pop.fizz.bar'],
            [$partition, 'us-east-1', 'iot', 'https://iot.us-east-1.bar'],
        ];
    }

    public function testIgnoresIsRegionalizedFlagIfPartitionEndpointAbsent()
    {
        $partition = new Partition([
            'partition' => 'foo',
            'dnsSuffix' => 'bar',
            'defaults' => ['hostname' => '{service}.{region}.{dnsSuffix}'],
            'regions' => [],
            'services' => [
                'baz' => [
                    'isRegionalized' => false,
                    'endpoints' => [
                        'foo-global' => ['hostname' => 'quux'],
                    ],
                ],
            ],
        ]);

        $resolved = $partition([
            'service' => 'baz',
            'region' => 'us-east-1',
            'scheme' => 'https',
        ]);

        $this->assertArrayHasKey('endpoint', $resolved);
        $this->assertSame('https://baz.us-east-1.bar', $resolved['endpoint']);
    }

    #[DataProvider('signatureVersionProvider')]
    public function testDeterminesSignatureVersion(
        Partition $partition,
        $region,
        $service,
        $signatureVersion
    ) {
        $resolved = $partition([
            'scheme' => 'https',
            'service' => $service,
            'region' => $region,
        ]);

        $this->assertArrayHasKey('signatureVersion', $resolved);
        $this->assertSame($signatureVersion, $resolved['signatureVersion']);
    }

    public static function signatureVersionProvider(): array
    {
        $partition = new Partition([
            'partition' => 'foo',
            'dnsSuffix' => 'bar',
            'defaults' => ['signatureVersions' => ['v4']],
            'regions' => [],
            'services' => [
                'baz' => [
                    'isRegionalized' => false,
                    'partitionEndpoint' => 'foo-global',
                    'endpoints' => [
                        'foo-global' => ['signatureVersions' => ['s3v4']],
                    ],
                ],
                'fizz' => [
                    'defaults' => ['signatureVersions' => ['anonymous']],
                    'endpoints' => [
                        'buzz' => [],
                        'pop' => [
                            'signatureVersions' => ['s3v4'],
                        ],
                    ],
                ],
                'quux' => [
                    'endpoints' => [
                        'puff' => [],
                    ],
                ],
                'sdb' => [
                    'defaults' => ['signatureVersions' => ['v2']],
                    'endpoints' => [
                        'us-east-1' => [],
                    ]
                ]
            ],
        ]);

        return [
            // partition endpoint setting
            [$partition, 'us-east-1', 'baz', 's3v4'],
            // service setting
            [$partition, 'buzz', 'fizz', 'anonymous'],
            // service endpoint setting
            [$partition, 'pop', 'fizz', 's3v4'],
            // no overrides
            [$partition, 'puff', 'quux', 'v4'],
            // unknown region
            [$partition, 'us-east-1', 'quux', 'v4'],
            // unknown service
            [$partition, 'us-east-1', 'iot', 'v4'],
            // sdb
            [$partition, 'us-east-1', 'sdb', null]
        ];
    }

    #[DataProvider('signingNameProvider')]
    public function testDeterminesSigningName(
        Partition $partition,
        $region,
        $service,
        $signingName
    ) {
        $resolved = $partition([
            'scheme' => 'https',
            'service' => $service,
            'region' => $region,
        ]);

        $this->assertArrayHasKey('signingName', $resolved);
        $this->assertSame($signingName, $resolved['signingName']);
    }

    public static function signingNameProvider(): array
    {
        $partition = new Partition([
            'partition' => 'foo',
            'dnsSuffix' => 'bar',
            'regions' => [],
            'services' => [
                'baz' => [
                    'isRegionalized' => false,
                    'partitionEndpoint' => 'foo-global',
                    'endpoints' => [
                        'foo-global' => [
                            'credentialScope' => ['service' => 'quux']
                        ],
                    ],
                ],
                'fizz' => [
                    'defaults' => [
                        'credentialScope' => ['service' => 'execute-api'],
                    ],
                    'endpoints' => [
                        'buzz' => [
                            'credentialScope' => ['service' => 'pop'],
                        ],
                    ],
                ],
                'quux' => [
                    'endpoints' => [
                        'puff' => [],
                    ],
                ],
            ],
        ]);

        return [
            // partition endpoint setting
            [$partition, 'eu-central-1', 'baz', 'quux'],
            // service setting
            [$partition, 'eu-central-1', 'fizz', 'execute-api'],
            // service endpoint setting
            [$partition, 'buzz', 'fizz', 'pop'],
            // no overrides
            [$partition, 'puff', 'quux', 'quux'],
            // unknown service
            [$partition, 'us-east-2', 's3', 's3'],
        ];
    }

    #[DataProvider('stsEndpointTestCases')]
    public function testResolvesStsRegionalEndpoints(
        $region,
        $configOption,
        $expectedEndpoint
    ) {
        $data = json_decode(
            file_get_contents(__DIR__ . '/fixtures/sts_regional_endpoints.json'),
            true
        );
        $partition = new Partition($data['partitions'][0]);

        $params = [
            'service' => 'sts',
            'region' => $region
        ];
        if (!empty($configOption)) {
            $params['options'] = [
                'sts_regional_endpoints' => $configOption
            ];
        }

        $data = $partition($params);
        $this->assertEquals($expectedEndpoint, $data['endpoint']);

    }

    public static function stsEndpointTestCases(): array
    {
        return [
            [
                'us-west-2',
                'legacy',
                'https://sts.amazonaws.com'
            ],
            [
                'us-west-2',
                'regional',
                'https://sts.us-west-2.amazonaws.com'
            ],
            [
                'us-west-2',
                null,
                'https://sts.amazonaws.com'
            ],
            [
                'us-west-2-fips',
                'legacy',
                'https://sts-fips.us-west-2.amazonaws.com'
            ],
            [
                'us-west-2-fips',
                'regional',
                'https://sts-fips.us-west-2.amazonaws.com'
            ],
            [
                'us-west-2-fips',
                null,
                'https://sts-fips.us-west-2.amazonaws.com'
            ],
            [
                'ap-east-1',
                'legacy',
                'https://sts.ap-east-1.amazonaws.com'
            ],
            [
                'ap-east-1',
                'regional',
                'https://sts.ap-east-1.amazonaws.com'
            ],
            [
                'ap-east-1',
                null,
                'https://sts.ap-east-1.amazonaws.com'
            ],
            [
                'aws-global',
                'legacy',
                'https://sts.amazonaws.com'
            ],
            [
                'aws-global',
                'regional',
                'https://sts.amazonaws.com'
            ],
            [
                'aws-global',
                null,
                'https://sts.amazonaws.com'
            ],
        ];
    }

    #[DataProvider('s3EndpointTestCases')]
    public function testResolvesS3RegionalEndpoint(
        $region,
        $configOption,
        $expectedEndpoint
    ) {
        $data = json_decode(
            file_get_contents(__DIR__ . '/fixtures/s3_us_east_1_regional_endpoint.json'),
            true
        );
        $partition = new Partition($data['partitions'][0]);

        $params = [
            'service' => 's3',
            'region' => $region
        ];
        if (!empty($configOption)) {
            $params['options'] = [
                's3_us_east_1_regional_endpoint' => $configOption
            ];
        }

        $data = $partition($params);
        $this->assertEquals($expectedEndpoint, $data['endpoint']);

    }

    public static function s3EndpointTestCases(): array
    {
        return [
            [
                'us-west-2',
                'legacy',
                'https://s3.us-west-2.amazonaws.com'
            ],
            [
                'us-west-2',
                'regional',
                'https://s3.us-west-2.amazonaws.com'
            ],
            [
                'us-west-2',
                null,
                'https://s3.us-west-2.amazonaws.com'
            ],
            [
                'us-east-1',
                'legacy',
                'https://s3.amazonaws.com'
            ],
            [
                'us-east-1',
                'regional',
                'https://s3.us-east-1.amazonaws.com'
            ],
            [
                'us-east-1',
                null,
                'https://s3.amazonaws.com'
            ],
            [
                'aws-global',
                'legacy',
                'https://s3.amazonaws.com'
            ],
            [
                'aws-global',
                'regional',
                'https://s3.amazonaws.com'
            ],
            [
                'aws-global',
                null,
                'https://s3.amazonaws.com'
            ],
        ];
    }

    #[DataProvider('variantTagProvider')]
    public function testGetVariantIgnoresVariantTagOrder(
        array $definition,
        bool $useFipsConfig,
        bool $useDualstackConfig
    )
    {
        $fipsConfig = null;
        if ($useFipsConfig) {
            $fipsConfig = $this->getMockBuilder(UseFipsEndpoint\Configuration::class)
                ->disableOriginalConstructor()
                ->getMock();
            $fipsConfig->expects($this->any())
                ->method('isUseFipsEndpoint')
                ->willReturn(true);
        }

        $dualstackConfig = null;
        if ($useDualstackConfig) {
            $dualstackConfig = $this->getMockBuilder(UseDualstackEndpoint\Configuration::class)
                ->disableOriginalConstructor()
                ->getMock();
            $dualstackConfig->expects($this->any())
                ->method('isUseDualstackEndpoint')
                ->willReturn(true);
        }

        $partition = new Partition($definition);
        $resolved = $partition([
            'region' => 'us-east-1',
            'service' => 'service',
            'options' => [
                'use_fips_endpoint' => $fipsConfig,
                'use_dual_stack_endpoint' => $dualstackConfig
            ]
        ]);

        $this->assertStringContainsString('testsuffix.com', $resolved['endpoint']);
    }

    public static function variantTagProvider(): array
    {
        return [
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => ['fips', 'dualstack']
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                true,
                true
            ],
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => ['dualstack', 'fips']
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                true,
                true
            ],
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => ['fips']
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                true,
                false
            ],
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => ['dualstack']
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                false,
                true
            ]
        ];
    }

    #[DataProvider('variantTagEmptyProvider')]
    public function testGetVariantNoVariantSelectedIfTagsAreEmpty(
        array $definition,
        bool $useFipsConfig,
        bool $useDualstackConfig
    )
    {
        $fipsConfig = null;
        if ($useFipsConfig) {
            $fipsConfig = $this->getMockBuilder(UseFipsEndpoint\Configuration::class)
                ->disableOriginalConstructor()
                ->getMock();
            $fipsConfig->expects($this->any())
                ->method('isUseFipsEndpoint')
                ->willReturn(true);
        }

        $dualstackConfig = null;
        if ($useDualstackConfig) {
            $dualstackConfig = $this->getMockBuilder(UseDualstackEndpoint\Configuration::class)
                ->disableOriginalConstructor()
                ->getMock();
            $dualstackConfig->expects($this->any())
                ->method('isUseDualstackEndpoint')
                ->willReturn(true);
        }

        $partition = new Partition($definition);
        $resolved = $partition([
            'region' => 'us-east-1',
            'service' => 'service',
            'options' => [
                'use_fips_endpoint' => $fipsConfig,
                'use_dual_stack_endpoint' => $dualstackConfig
            ]
        ]);

        $this->assertStringNotContainsString('testsuffix.com', $resolved['endpoint']);
    }

    public static function variantTagEmptyProvider(): array
    {
        return [
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => []
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                true,
                true
            ],
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => []
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                true,
                false
            ],
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => []
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                false,
                true
            ],
            [
                [
                    'partition' => 'aws_test',
                    'dnsSuffix' => 'amazonaws.com',
                    'regions' => [
                        'region' => [
                            'description' => 'A description',
                        ],
                    ],
                    'services' => [
                        'service' => [
                            'endpoints' => [
                                'us-east-1' => [
                                    'variants' => [[
                                        'hostname' => 'service-fips.dualstack.testsuffix.com',
                                        'tags' => []
                                    ]]
                                ],
                                'us-west-2' => [],
                            ],
                        ],
                    ],
                ],
                false,
                false
            ]
        ];
    }

    #[DataProvider('booleanConfigProvider')]
    public function testGetVariantWithBooleanConfigValues(
        array $tags,
              $fipsConfig,
              $dualstackConfig
    )
    {
        $definition = [
            'partition' => 'aws_test',
            'dnsSuffix' => 'amazonaws.com',
            'regions' => [
                'region' => [
                    'description' => 'A description',
                ],
            ],
            'services' => [
                'service' => [
                    'endpoints' => [
                        'us-east-1' => [
                            'variants' => [[
                                'hostname' => 'service-fips.dualstack.testsuffix.com',
                                'tags' => $tags
                            ]]
                        ],
                        'us-west-2' => [],
                    ],
                ],
            ],
        ];
        $partition = new Partition($definition);
        $resolved = $partition([
            'region' => 'us-east-1',
            'service' => 'service',
            'options' => [
                'use_fips_endpoint' => $fipsConfig,
                'use_dual_stack_endpoint' => $dualstackConfig
            ]
        ]);

        $this->assertStringContainsString('testsuffix.com', $resolved['endpoint']);
    }

    public static function booleanConfigProvider(): array
    {
        return [
            [
                ['fips'],
                true,
                false
            ],
            [
                ['dualstack'],
                false,
                true
            ],
            [
                ['fips', 'dualstack'],
                true,
                true
            ]
        ];
    }

    #[DataProvider('variantInheritanceProvider')]
    public function testInheritsVariantsFromLessSpecificLevels(
        array $definition,
        array $options,
        string $expectedEndpoint
    ) {
        $partition = new Partition($definition);
        $resolved = $partition([
            'region' => 'us-east-1',
            'service' => 'service',
            'options' => $options,
        ]);

        $this->assertSame($expectedEndpoint, $resolved['endpoint']);
    }

    public static function variantInheritanceProvider(): array
    {
        $fips = [
            'use_fips_endpoint' => true,
            'use_dual_stack_endpoint' => false,
        ];
        $dualstack = [
            'use_fips_endpoint' => false,
            'use_dual_stack_endpoint' => true,
        ];
        $fipsDualstack = [
            'use_fips_endpoint' => true,
            'use_dual_stack_endpoint' => true,
        ];

        $serviceFips = [[
            'hostname' => 'service-fips.{region}.{dnsSuffix}',
            'tags' => ['fips'],
        ]];
        $endpointDualstack = [[
            'hostname' => 'endpoint-dualstack.{region}.{dnsSuffix}',
            'tags' => ['dualstack'],
        ]];

        return [
            'tag-only endpoint variant inherits hostname and dnsSuffix' => [
                self::variantInheritanceDefinition(
                    [['tags' => ['fips']]],
                    $serviceFips
                ),
                $fips,
                'https://service-fips.us-east-1.partition-fips.testsuffix.com',
            ],
            'tag-only endpoint variant inherits from partition defaults' => [
                self::variantInheritanceDefinition([['tags' => ['fips']]]),
                $fips,
                'https://partition-fips.us-east-1.partition-fips.testsuffix.com',
            ],
            'endpoint variant without hostname inherits the service default hostname' => [
                self::variantInheritanceDefinition(
                    [['dnsSuffix' => 'endpoint-fips.testsuffix.com', 'tags' => ['fips']]],
                    $serviceFips
                ),
                $fips,
                'https://service-fips.us-east-1.endpoint-fips.testsuffix.com',
            ],
            'endpoint variant without dnsSuffix inherits the partition dnsSuffix' => [
                self::variantInheritanceDefinition(
                    [['hostname' => 'endpoint-fips.{region}.{dnsSuffix}', 'tags' => ['fips']]],
                    $serviceFips
                ),
                $fips,
                'https://endpoint-fips.us-east-1.partition-fips.testsuffix.com',
            ],
            'service defaults take precedence over partition defaults' => [
                self::variantInheritanceDefinition(
                    [['tags' => ['fips']]],
                    [[
                        'hostname' => 'service-fips.{region}.{dnsSuffix}',
                        'dnsSuffix' => 'service-fips.testsuffix.com',
                        'tags' => ['fips'],
                    ]]
                ),
                $fips,
                'https://service-fips.us-east-1.service-fips.testsuffix.com',
            ],
            'endpoint variants do not hide service default variants' => [
                self::variantInheritanceDefinition(
                    $endpointDualstack,
                    $serviceFips
                ),
                $fips,
                'https://service-fips.us-east-1.partition-fips.testsuffix.com',
            ],
            'endpoint variants do not hide partition default variants' => [
                self::variantInheritanceDefinition($endpointDualstack),
                $fips,
                'https://partition-fips.us-east-1.partition-fips.testsuffix.com',
            ],
            'empty endpoint variants do not hide inherited variants' => [
                self::variantInheritanceDefinition([], $serviceFips),
                $fips,
                'https://service-fips.us-east-1.partition-fips.testsuffix.com',
            ],
            'endpoint variant inherits dualstack fields' => [
                self::variantInheritanceDefinition([['tags' => ['dualstack']]]),
                $dualstack,
                'https://partition-dualstack.us-east-1.partition-dualstack.testsuffix.com',
            ],
            'endpoint dualstack hostname overrides the partition hostname' => [
                self::variantInheritanceDefinition($endpointDualstack),
                $dualstack,
                'https://endpoint-dualstack.us-east-1.partition-dualstack.testsuffix.com',
            ],
            'tags match across levels regardless of order' => [
                self::variantInheritanceDefinition(
                    [['tags' => ['fips', 'dualstack']]],
                    [[
                        'hostname' => 'service-fips.dualstack.{region}.{dnsSuffix}',
                        'tags' => ['dualstack', 'fips'],
                    ]]
                ),
                $fipsDualstack,
                'https://service-fips.dualstack.us-east-1.partition-fips-dualstack.testsuffix.com',
            ],
            'inherited dnsSuffix applies to the endpoint hostname' => [
                self::variantInheritanceDefinition(
                    [['tags' => ['fips']]],
                    null,
                    [['dnsSuffix' => 'partition-fips.testsuffix.com', 'tags' => ['fips']]]
                ),
                $fips,
                'https://service.us-east-1.partition-fips.testsuffix.com',
            ],
            'partially matching tags do not resolve a variant' => [
                self::variantInheritanceDefinition(
                    [['hostname' => 'endpoint-fips.{region}.{dnsSuffix}', 'tags' => ['fips']]],
                    null,
                    [['hostname' => 'partition-fips.{region}.{dnsSuffix}', 'tags' => ['fips']]]
                ),
                $fipsDualstack,
                'https://service.us-east-1.amazonaws.com',
            ],
            'no variant is resolved without tags' => [
                self::variantInheritanceDefinition(
                    [['tags' => ['fips']]],
                    $serviceFips
                ),
                [],
                'https://service.us-east-1.amazonaws.com',
            ],
        ];
    }

    private static function variantInheritanceDefinition(
        ?array $endpointVariants,
        ?array $serviceVariants = null,
        ?array $partitionVariants = null
    ): array {
        if ($partitionVariants === null) {
            $partitionVariants = [
                [
                    'hostname' => 'partition-fips.{region}.{dnsSuffix}',
                    'dnsSuffix' => 'partition-fips.testsuffix.com',
                    'tags' => ['fips'],
                ],
                [
                    'hostname' => 'partition-dualstack.{region}.{dnsSuffix}',
                    'dnsSuffix' => 'partition-dualstack.testsuffix.com',
                    'tags' => ['dualstack'],
                ],
                [
                    'hostname' => 'partition-fips.dualstack.{region}.{dnsSuffix}',
                    'dnsSuffix' => 'partition-fips-dualstack.testsuffix.com',
                    'tags' => ['dualstack', 'fips'],
                ],
            ];
        }

        $service = [
            'endpoints' => [
                'us-east-1' => $endpointVariants === null
                    ? []
                    : ['variants' => $endpointVariants],
            ],
        ];
        if ($serviceVariants !== null) {
            $service['defaults'] = ['variants' => $serviceVariants];
        }

        return [
            'partition' => 'aws_test',
            'dnsSuffix' => 'amazonaws.com',
            'regions' => ['us-east-1' => []],
            'defaults' => [
                'hostname' => '{service}.{region}.{dnsSuffix}',
                'variants' => $partitionVariants,
            ],
            'services' => ['service' => $service],
        ];
    }

    #[DataProvider('bundledVariantInheritanceProvider')]
    public function testInheritsVariantsInBundledDefinitions(
        string $service,
        string $region,
        array $options,
        string $expectedEndpoint
    ) {
        $data = \Aws\load_compiled_json(
            __DIR__ . '/../../src/data/endpoints.json'
        );
        $partitions = array_column($data['partitions'], null, 'partition');

        $partition = new Partition($partitions['aws']);
        $resolved = $partition([
            'region' => $region,
            'service' => $service,
            'options' => $options,
        ]);

        $this->assertSame($expectedEndpoint, $resolved['endpoint']);
    }

    public static function bundledVariantInheritanceProvider(): array
    {
        $fips = [
            'use_fips_endpoint' => true,
            'use_dual_stack_endpoint' => false,
        ];
        $dualstack = [
            'use_fips_endpoint' => false,
            'use_dual_stack_endpoint' => true,
        ];
        $fipsDualstack = [
            'use_fips_endpoint' => true,
            'use_dual_stack_endpoint' => true,
        ];

        return [
            // Tag-only variants inherit from the partition defaults.
            [
                'secretsmanager',
                'us-east-1',
                $fips,
                'https://secretsmanager-fips.us-east-1.amazonaws.com',
            ],
            [
                'secretsmanager',
                'us-east-1',
                $dualstack,
                'https://secretsmanager.us-east-1.api.aws',
            ],
            [
                'secretsmanager',
                'us-east-1',
                $fipsDualstack,
                'https://secretsmanager-fips.us-east-1.api.aws',
            ],
            // The endpoint dualstack variant does not replace the service
            // default FIPS variant.
            [
                'api.ecr',
                'af-south-1',
                $fips,
                'https://ecr-fips.af-south-1.amazonaws.com',
            ],
            [
                'api.ecr',
                'af-south-1',
                $dualstack,
                'https://ecr.af-south-1.api.aws',
            ],
            // Neither level defines this combination, so the partition
            // default applies.
            [
                'api.ecr',
                'af-south-1',
                $fipsDualstack,
                'https://api.ecr-fips.af-south-1.api.aws',
            ],
        ];
    }
}
