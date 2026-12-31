<?php
namespace Aws\Test;

use Aws\Api\ApiProvider;
use Aws\Api\ErrorParser\JsonRpcErrorParser;
use Aws\Api\Service;
use Aws\AwsClient;
use Aws\CommandInterface;
use Aws\Credentials\Credentials;
use Aws\DynamoDb\DynamoDbClient;
use Aws\Ec2\Ec2Client;
use Aws\Endpoint\UseFipsEndpoint\Configuration as FipsConfiguration;
use Aws\Endpoint\UseDualStackEndpoint\Configuration as DualStackConfiguration;
use Aws\EndpointV2\EndpointProviderV2;
use Aws\Middleware;
use Aws\ResultPaginator;
use Aws\S3\Exception\S3Exception;
use Aws\Ses\SesClient;
use Aws\MockHandler;
use Aws\Result;
use Aws\S3\S3Client;
use Aws\Signature\SignatureV4;
use Aws\Sts\StsClient;
use Aws\Token\Token;
use Aws\Waiter;
use Aws\WrappedHttpHandler;
use Exception;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Promise;
use GuzzleHttp\Promise\RejectedPromise;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use Psr\Http\Message\RequestInterface;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(AwsClient::class)]
class AwsClientTest extends TestCase
{
    use UsesServiceTrait;
    use TestServiceTrait;
    use MetricsBuilderTestTrait;

    private function getApiProvider()
    {
        return function (): array {
            return [
                'metadata' => [
                    'protocol'       => 'query',
                    'endpointPrefix' => 'foo'
                ],
                'shapes' => [],
            ];
        };
    }

    public function testHasGetters(): void
    {
        $config = [
            'handler'      => function (): void {},
            'credentials'  => new Credentials('foo', 'bar'),
            'region'       => 'foo',
            'endpoint'     => 'http://us-east-1.foo.amazonaws.com',
            'serializer'   => function (): void {},
            'api_provider' => $this->getApiProvider(),
            'service'      => 'foo',
            'error_parser' => function (): void {},
            'version'      => 'latest'
        ];

        $client = new AwsClient($config);
        $this->assertSame($config['handler'], $this->getPropertyValue($client->getHandlerList(), 'handler'));
        $this->assertSame($config['credentials'], $client->getCredentials()->wait());
        $this->assertSame($config['region'], $client->getRegion());
        $this->assertSame('foo', $client->getApi()->getEndpointPrefix());
        $this->assertisArray($client->getClientBuiltIns());
        $this->assertIsArray($client->getClientContextParams());
        $this->assertisArray($client->getEndpointProviderArgs());
    }

    public function testEnsuresOperationIsFoundWhenCreatingCommands(): void
    {
        $this->expectExceptionMessage("Operation not found: Foo");
        $this->expectException(\InvalidArgumentException::class);
        $this->createClient()->getCommand('foo');
    }

    public function testReturnsCommandForOperation(): void
    {
        $client = $this->createClient([
            'operations' => [
                'foo' => [
                    'http' => ['method' => 'POST']
                ]
            ]
        ]);

        $this->assertInstanceOf(
            CommandInterface::class,
            $client->getCommand('foo')
        );
    }

    public function testWrapsExceptions(): void
    {
        $this->expectExceptionMessage("Error executing \"foo\" on \"http://us-east-1.foo.amazonaws.com/\"; AWS HTTP error:\nBaz Bar!");
        $this->expectException(S3Exception::class);
        $parser = function (): void {};
        $errorParser = new JsonRpcErrorParser();
        $h = new WrappedHttpHandler(
            function (): RejectedPromise {
                return new RejectedPromise([
                    'exception'        => new Exception('Baz Bar!'),
                    'connection_error' => true,
                    'response'         => null
                ]);
            },
            $parser,
            $errorParser,
            S3Exception::class
        );

        $client = $this->createClient(
            ['operations' => ['foo' => ['http' => ['method' => 'POST']]]],
            ['handler' => $h]
        );

        $command = $client->getCommand('foo');
        $client->execute($command);
    }

    public function testChecksBothLowercaseAndUppercaseOperationNames(): void
    {
        $client = $this->createClient(['operations' => ['Foo' => [
            'http' => ['method' => 'POST']
        ]]]);

        $this->assertInstanceOf(
            CommandInterface::class,
            $client->getCommand('foo')
        );
    }

    public function testReturnsAsyncResultsUsingMagicCall(): void
    {
        $client = $this->createClient(['operations' => ['Foo' => [
            'http' => ['method' => 'POST']
        ]]]);
        $client->getHandlerList()->setHandler(new MockHandler([new Result()]));
        $result = $client->fooAsync();
        $this->assertInstanceOf('GuzzleHttp\Promise\PromiseInterface', $result);
    }

    public function testCanGetIterator(): void
    {
        $provider = ApiProvider::filesystem(__DIR__ . '/fixtures/aws_client_test');
        $client = $this->getTestClient('ec2', ['api_provider' => $provider]);
        $this->assertInstanceOf(
            'Generator',
            $client->getIterator('DescribePaginatedExamples')
        );
    }

    public function testCanGetIteratorWithoutFullyDefinedPaginator(): void
    {
        $provider = ApiProvider::filesystem(__DIR__ . '/fixtures/aws_client_test');
        $client = $this->getTestClient('ec2', ['api_provider' => $provider]);
        $data = ['foo', 'bar', 'baz'];
        $this->addMockResults($client, [new Result([
            'Examples' => [$data, $data],
        ])]);
        $iterator = $client->getIterator('DescribeExamples');
        $this->assertInstanceOf('Traversable', $iterator);
        foreach ($iterator as $iterated) {
            $this->assertSame($iterated, $data);
        }
    }

    public function testGetIteratorFailsForMissingConfig(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $client = $this->createClient();
        $client->getIterator('ListObjects');
    }

    public function testCanGetPaginator(): void
    {
        $client = $this->createClient(['pagination' => [
            'ListObjects' => [
                'input_token' => 'foo',
                'output_token' => 'foo',
            ]
        ]]);

        $this->assertInstanceOf(
            ResultPaginator::class,
            $client->getPaginator('ListObjects', ['Bucket' => 'foobar'])
        );
    }

    public function testGetPaginatorFailsForMissingConfig(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $client = $this->createClient();
        $client->getPaginator('ListObjects');
    }

    public function testCanWaitSynchronously(): void
    {
        $this->expectExceptionMessage("Operation not found");
        $this->expectException(\InvalidArgumentException::class);
        $client = $this->createClient(['waiters' => ['PigsFly' => [
            'acceptors'   => [],
            'delay'       => 1,
            'maxAttempts' => 1,
            'operation'   => 'DescribePigs',
        ]]]);

        $client->waitUntil('PigsFly');
    }

    public function testGetWaiterFailsForMissingConfig(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $client = $this->createClient();
        $client->waitUntil('PigsFly');
    }

    public function testGetWaiterPromisor(): void
    {
        $s3 = new S3Client(['region' => 'us-east-1', 'version' => 'latest']);
        $s3->getHandlerList()->setHandler(new MockHandler([
            new Result(['@metadata' => ['statusCode' => '200']])
        ]));
        $waiter = $s3->getWaiter('BucketExists', ['Bucket' => 'foo']);
        $this->assertInstanceOf(Waiter::class, $waiter);
        $promise = $waiter->promise();
        $promise->wait();
    }

    public function testGetToken(): void
    {
        $client = $this->createClient();
        $tokenPromise = $client->getToken();
        $this->assertInstanceOf(PromiseInterface::class, $tokenPromise);
    }

    public function testCreatesClientsFromConstructor(): void
    {
        $client = new StsClient([
            'region'  => 'us-west-2',
            'version' => 'latest'
        ]);
        $this->assertInstanceOf(StsClient::class, $client);
        $this->assertSame('us-west-2', $client->getRegion());
    }

    public function testCanGetEndpoint(): void
    {
        $client = $this->createClient();
        $this->assertSame(
            'http://us-east-1.foo.amazonaws.com',
            (string)$client->getEndpoint()
        );
    }

    public function testSignsRequestsUsingSigner(): void
    {
        $mock = new MockHandler([new Result([])]);
        $conf = [
            'region'  => 'us-east-1',
            'version' => 'latest',
            'credentials' => [
                'key'    => 'foo',
                'secret' => 'bar'
            ],
            'handler' => $mock
        ];

        $client = new Ec2Client($conf);
        $client->describeInstances();
        $request = $mock->getLastRequest();
        $str = \GuzzleHttp\Psr7\Message::toString($request);
        $this->assertStringContainsString('AWS4-HMAC-SHA256', $str);
    }

    #[DoesNotPerformAssertions]
    public function testAllowsFactoryMethodForBc(): void
    {
        Ec2Client::factory([
            'region'  => 'us-west-2',
            'version' => 'latest'
        ]);
    }

    #[DoesNotPerformAssertions]
    public function testCanInstantiateAliasedClients(): void
    {
        new SesClient([
            'region'  => 'us-west-2',
            'version' => 'latest'
        ]);
    }

    public function testCanGetSignatureProvider(): void
    {
        $client = $this->createClient([]);
        $ref = new \ReflectionMethod($client, 'getSignatureProvider');
        $provider = $ref->invoke($client);
        $this->assertIsCallable($provider);
    }

    public function testDoesNotPermitSerialization(): void
    {
        $this->expectExceptionMessage("Instances of Aws\AwsClient cannot be serialized");
        $this->expectException(\RuntimeException::class);
        $client = $this->createClient();
        \serialize($client);
    }

    public function testDoesNotSignOperationsWithAnAuthTypeOfNone(): void
    {
        $client = $this->createClient(
            [
                'metadata' => [
                    'signatureVersion' => 'v4',
                ],
                'operations' => [
                    'Foo' => [
                        'http' => ['method' => 'POST'],
                    ],
                    'Bar' => [
                        'http' => ['method' => 'POST'],
                        'authtype' => 'none',
                    ],
                ],
            ],
            [
                'handler' => function (
                    CommandInterface $command,
                    RequestInterface $request
                ): Result {
                    foreach (['Authorization', 'X-Amz-Date'] as $signatureHeader) {
                        if ('Bar' === $command->getName()) {
                            $this->assertFalse($request->hasHeader($signatureHeader));
                        } else {
                            $this->assertTrue($request->hasHeader($signatureHeader));
                        }
                    }

                    return new Result;
                }
            ]
        );

        $client->foo();
        $client->bar();
    }

    #[DataProvider('signOperationsWithAnAuthTypeProvider')]
    public function testSignOperationsWithAnAuthType(
        array $serviceDefinition,
        array $clientArguments,
        array $expectedHeaders,
        array $expectedHeaderValues
    ): void
    {
        $clientArguments += [
            'handler' => function(CommandInterface $command,
                                  RequestInterface $request)
            use ($expectedHeaders, $expectedHeaderValues): Result {
                foreach ($expectedHeaders as $header) {
                    $this->assertTrue($request->hasHeader($header));
                }

                foreach ($expectedHeaderValues as $headerValue) {
                    $this->assertEquals(
                        $headerValue['value'],
                        $request->getHeaderLine($headerValue['header'])
                    );
                }

                return new Result();
            }
        ];
        $client = $this->createHttpsEndpointClient($serviceDefinition, $clientArguments);
        $client->bar();
    }

    public static function signOperationsWithAnAuthTypeProvider(): array
    {
        return [
            'unsigned_payload' => [
                'service_definition' => [
                    'metadata' => [
                        'signatureVersion' => 'v4',
                    ],
                    'operations' => [
                        'Bar' => [
                            'http' => ['method' => 'POST'],
                            'authtype' => 'v4-unsigned-body',
                        ],
                    ],
                ],
                'client_arguments' => [],
                'expected_headers' => ['Authorization','X-Amz-Content-Sha256', 'X-Amz-Date'],
                'expected_header_values' => [
                    ['header' => 'X-Amz-Content-Sha256', 'value' => 'UNSIGNED-PAYLOAD']
                ]
            ],
            'bearer_token' => [
                'service_definition' => [
                    'metadata' => [
                        'signatureVersion' => 'v4',
                    ],
                    'operations' => [
                        'Bar' => [
                            'http' => ['method' => 'POST'],
                            'authtype' => 'bearer',
                        ],
                    ],
                ],
                'client_arguments' => [
                    'token' => new Token('foo', time() + 1000)
                ],
                'expected_headers' => ['Authorization'],
                'expected_header_values' => [
                    ['header' => 'Authorization', 'value' => 'Bearer foo']
                ]
            ]
        ];
    }

    public function testUsesCommandContextSigningRegionAndService(): void
    {
        $client = $this->createHttpsEndpointClient(
            [
                'metadata' => [
                    'signatureVersion' => 'v4',
                ],
                'operations' => [
                    'Bar' => [
                        'http' => ['method' => 'POST'],
                        'authtype' => 'v4-unsigned-body',
                    ],
                ],
            ],
            [
                'handler' => function (
                    CommandInterface $command,
                    RequestInterface $request
                ): Result {
                    $this->assertStringContainsString(
                        'ap-southeast-1/custom-service',
                        $request->getHeader('Authorization')[0]
                    );
                    return new Result;
                }
            ]
        );
        $list = $client->getHandlerList();
        $list->appendBuild(function ($handler): \Closure {
            return function (CommandInterface $cmd, RequestInterface $req)
                use ($handler)
            {
                $cmd['@context']['signing_region'] = 'ap-southeast-1';
                $cmd['@context']['signing_service'] = 'custom-service';
                return $handler($cmd, $req);
            };
        });
        $client->bar();
    }

    public function testLoadsAliases(): void
    {
        $client = $this->createClient([
            'metadata' => [
                'serviceId' => 'TestService',
                'apiVersion' => '2019-05-23'
            ]
        ]);
        $ref = new \ReflectionClass(AwsClient::class);
        $method = $ref->getMethod('loadAliases');
        $property = $ref->getProperty('aliases');
        $method->invokeArgs(
            $client,
            [__DIR__ . '/fixtures/aws_client_test/aliases.json']
        );
        $this->assertEquals(
            ['GetConfigAlias' => 'GetConfig'],
            $property->getValue($client)
        );
    }

    public function testCallsAliasedFunction(): void
    {
        $this->expectExceptionMessage("Operation not found: GetConfig");
        $this->expectException(\InvalidArgumentException::class);
        $client = $this->createClient([
            'metadata' => [
                'serviceId' => 'TestService',
                'apiVersion' => '2019-05-23'
            ]
        ]);
        $ref = new \ReflectionClass(AwsClient::class);
        $method = $ref->getMethod('loadAliases');
        $method->invokeArgs(
            $client,
            [__DIR__ . '/fixtures/aws_client_test/aliases.json']
        );

        $client->getConfigAlias();
    }

    public function testVerifyGetConfig(): void
    {
        $client = $this->createClient([
            'metadata' => [
                'serviceId' => 'TestService',
                'apiVersion' => '2019-05-23'
            ]
        ]);
        $this->assertEquals(
            [
                'signature_version' => 'v4',
                'signing_name' => 'foo',
                'signing_region' => 'foo',
                'use_fips_endpoint' => new FipsConfiguration(false),
                'use_dual_stack_endpoint' => new DualStackConfiguration(false, "foo"),
                'disable_request_compression' => false,
                'request_min_compression_size_bytes' => 10240,
                'ignore_configured_endpoint_urls' => false,
                'auth_scheme_preference' => null
            ],
            $client->getConfig()
        );
    }

    public function testUsesV2EndpointProviderByDefault(): void
    {
        $client = new StsClient([
            'region'  => 'us-west-2',
            'version' => 'latest'
        ]);

        $this->assertInstanceOf(
            EndpointProviderV2::class,
            $client->getEndpointProvider()
        );
    }

    public function testGetClientBuiltins(): void
    {
        $client = new StsClient([
            'region'  => 'us-west-2',
            'version' => 'latest'
        ]);
        $expected = [
            'SDK::Endpoint' => null,
            'AWS::Region' => 'us-west-2',
            'AWS::UseFIPS' => false,
            'AWS::UseDualStack' => false,
            'AWS::STS::UseGlobalEndpoint' => false,
            'AWS::Auth::AccountIdEndpointMode' => 'preferred',
        ];
        $builtIns = $client->getClientBuiltIns();
        $this->assertEquals(
            $expected,
            $builtIns
        );
    }

    public function testGetEndpointProviderArgs(): void
    {
        $client = new StsClient([
            'region'  => 'us-west-2',
            'version' => 'latest'
        ]);
        $expected = [
            'Endpoint' => null,
            'Region' => 'us-west-2',
            'UseFIPS' => false,
            'UseDualStack' => false,
            'UseGlobalEndpoint' => false,
            'AccountIdEndpointMode' => 'preferred'
        ];
        $providerArgs = $client->getEndpointProviderArgs();
        $this->assertEquals(
            $expected,
            $providerArgs
        );
    }

    public function testIsUseGlobalEndpoint(): void {
        $client = new StsClient([
            'region'  => 'us-west-2',
            'version' => 'latest',
            'sts_regional_endpoints' => 'legacy'
        ]);
        $providerArgs = $client->getEndpointProviderArgs();
        $this->assertTrue(
            $providerArgs['UseGlobalEndpoint']
        );

        $client = new S3Client([
            'region'  => 'us-east-1',
            'version' => 'latest',
            's3_us_east_1_regional_endpoint' => 'regional'
        ]);
        $providerArgs = $client->getEndpointProviderArgs();
        $this->assertFalse(
            $providerArgs['UseGlobalEndpoint']
        );
    }

    #[DataProvider('configuredEndpointUrlProvider')]
    public function testAppliesConfiguredEndpointUrl($ini, $env, $expected): void
    {
        $dir = sys_get_temp_dir() . '/.aws';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($dir . '/config', $ini);
        $home = getenv('HOME');
        putenv('HOME=' . dirname($dir));

        if ($env) {
            putenv($env['key'] . '=' . $env['value']);
        }

       $client = new StsClient([
           'region' => 'us-west-2'
       ]);

        $this->assertTrue($client->getConfig()['configured_endpoint_url']);
        $this->assertEquals($expected, $client->getClientBuiltIns()['SDK::Endpoint']);
        $this->assertEquals($expected, $client->getEndpointProviderArgs()['Endpoint']);

        unlink($dir . '/config');
        putenv("HOME=$home");

        if ($env) {
            putenv($env['key'] . '=');
        }
    }

    #[DataProvider('configuredEndpointUrlProvider')]
    public function testDoesNotApplyConfiguredEndpointWhenConfiguredUrlsIgnored($ini, $env): void
    {
        putenv('AWS_IGNORE_CONFIGURED_ENDPOINT_URLS=true');

        $dir = sys_get_temp_dir() . '/.aws';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($dir . '/config', $ini);
        $home = getenv('HOME');
        putenv('HOME=' . dirname($dir));

        if ($env) {
            putenv($env['key'] . '=' . $env['value']);
        }

        $client = new StsClient([
            'region' => 'us-west-2'
        ]);

        $this->assertArrayNotHasKey('configured_endpoint_url', $client->getConfig());
        $this->assertNull( $client->getClientBuiltIns()['SDK::Endpoint']);
        $this->assertNull($client->getEndpointProviderArgs()['Endpoint']);

        unlink($dir . '/config');
        putenv("HOME=$home");

        if ($env) {
            putenv($env['key'] . '=');
        }

        putenv('AWS_IGNORE_CONFIGURED_ENDPOINT_URLS=');
    }

    public static function configuredEndpointUrlProvider(): array
    {
        return [
            [
                <<<EOT
[default]
endpoint_url = https://foo-bar.com
services = my-services
[services my-services]
sts =
  endpoint_url = https://test-foo.com
EOT
                ,
                ['key' => 'AWS_ENDPOINT_URL_STS', 'value' => 'https://test.com'],
                'https://test.com',
            ],
            [
                <<<EOT
[default]
endpoint_url = https://foo-bar.com
services = my-services
[services my-services]
sts =
  endpoint_url = https://test-foo.com
EOT
                ,
                null,
                'https://test-foo.com',
            ],
            [
                <<<EOT
[default]
endpoint_url = https://foo-bar.com
EOT
                ,
                ['key' => 'AWS_ENDPOINT_URL', 'value' => 'https://baz.com'],
                'https://baz.com',
            ],
            [
                <<<EOT
[default]
endpoint_url = https://foo-bar.com
EOT
                ,
                null,
                'https://foo-bar.com',
            ]
        ];
    }

    public function testAppliesConfiguredSignatureVersionViaFalseCredentials(): void
    {
        $client = new S3Client([
            'region' => 'us-west-2',
            'handler' => new MockHandler([new Result([])]),
            'credentials' => false
        ]);

        $this->assertTrue($client->getConfig('configured_signature_version'));

        $list = $client->getHandlerList();
        $list->appendSign(Middleware::tap(function($cmd, $req): void {
            foreach (['Authorization', 'X-Amz-Date'] as $signatureHeader) {
                $this->assertFalse($req->hasHeader($signatureHeader));
            }
        }));

        $client->putObject([
            'Bucket' => 'foo',
            'Key' => 'bar',
            'Body' => 'test'
        ]);
    }

    public function testAppliesConfiguredSignatureVersionViaClientConfig(): void {
        $client = $this->createClient(
            [
                'metadata' => [
                    'signatureVersion' => 'v4',
                ],
                'operations' => [
                    'Foo' => [
                        'http' => ['method' => 'POST'],
                        'authtype' => 'none',
                    ],
                ],
            ],
            [
                'handler' => function (
                    CommandInterface $command,
                    RequestInterface $request
                ): Result {
                    foreach (['Authorization', 'X-Amz-Date'] as $signatureHeader) {
                        $this->assertTrue($request->hasHeader($signatureHeader));
                    }

                    return new Result;
                },
                'signature_version' => 'v4'
            ]
        );

        $client->foo();
    }

    #[DataProvider('signingRegionSetProvider')]
    public function testSigningRegionSetResolution(
        $command,
        $env,
        $ini,
        $clientSetting,
        $expected
    ): void{
        if (!extension_loaded('awscrt')) {
            $this->markTestSkipped();
        }

        if ($env) {
            putenv('AWS_SIGV4A_SIGNING_REGION_SET=' . $env);
        }

        if ($ini) {
            $dir = sys_get_temp_dir() . '/.aws';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            file_put_contents($dir . '/config', $ini);
            $home = getenv('HOME');
            putenv('HOME=' . dirname($dir));
        }

        $client = $this->createClient(
            [
                'metadata' => [
                    'signatureVersion' => 'v4a',
                ],
                'operations' => [
                    'Foo' => [
                        'http' => ['method' => 'POST'],
                    ],
                ],
            ],
            [
                'handler' => function (
                    CommandInterface $command,
                    RequestInterface $request
                ) use ($expected): Result {
                    $this->assertEquals($expected, $request->getHeaderLine('x-amz-region-set'));
                    return new Result;
                },
                'signature_version' => 'v4a',
                'region' => 'us-west-2',
                'sigv4a_signing_region_set' => $clientSetting ?? null
            ]
        );

        $client->foo([
            '@context' => [
                'signing_region_set' => $command ?? null
            ]
        ]);

        if ($ini) {
            unlink($dir . '/config');
            putenv("HOME=$home");
        }

        putenv('AWS_SIGV4A_SIGNING_REGION_SET=');
    }

    public static function signingRegionSetProvider(): array
    {
        return [
            [null, null, null, null, 'us-west-2'],
            [['*'], null, null, null, '*'],
            [null, '*', null, null, '*'],
            [
                null,
                null,
                <<<EOT
[default]
sigv4a_signing_region_set = *
EOT
                ,
                null,
                '*'
            ],
            [
                null, null, null, '*', '*'
            ],
            [null, 'us-west-2', null, null, 'us-west-2'],
            [
                null,
                null,
                <<<EOT
[default]
sigv4a_signing_region_set = us-west-2
EOT
                ,
                null,
                'us-west-2'
            ],
            [null, null, null, 'us-west-2', 'us-west-2'],
            [null, '*', null, 'us-west-2', 'us-west-2'],
            [
                null,
                null,
                <<<EOT
[default]
sigv4a_signing_region_set = *
EOT
                ,
                'us-west-2',
                'us-west-2'
            ],
            [['us-west-2', 'us-east-1'], null, null, null, 'us-west-2, us-east-1'],
            [null, "us-west-2, us-east-1", null , null, 'us-west-2, us-east-1'],
            [
                null,
                null,
                <<<EOT
[default]
sigv4a_signing_region_set = us-west-2, us-east-1
EOT
                ,
                null,
                'us-west-2, us-east-1'
            ],
            [null, null, null, 'us-west-2, us-east-1', 'us-west-2, us-east-1']
        ];
    }

    private function createHttpsEndpointClient(array $service = [], array $config = [])
    {
        $apiProvider = function () use ($service): array {
            $service['metadata']['protocol'] = 'query';
            return $service;
        };

        return new AwsClient($config + [
            'handler'      => new MockHandler(),
            'credentials'  => new Credentials('foo', 'bar'),
            'signature'    => new SignatureV4('foo', 'bar'),
            'endpoint'     => 'https://us-east-1.foo.amazonaws.com',
            'region'       => 'foo',
            'service'      => 'foo',
            'api_provider' => $apiProvider,
            'error_parser' => function (): void {},
            'version'      => 'latest'
        ]);
    }

    private function createClient(array $service = [], array $config = [])
    {
        $apiProvider = function ($type) use ($service): array {
            if ($type == 'paginator') {
                return isset($service['pagination'])
                    ? ['pagination' => $service['pagination']]
                    : ['pagination' => []];
            } elseif ($type == 'waiter') {
                return isset($service['waiters'])
                    ? ['waiters' => $service['waiters'], 'version' => 2]
                    : ['waiters' => [], 'version' => 2];
            }

            $service['metadata'] ??= [];
            $service['metadata']['protocol'] = 'query';
            return $service;
        };

        return new AwsClient($config + [
            'handler'      => new MockHandler(),
            'credentials'  => new Credentials('foo', 'bar'),
            'signature'    => new SignatureV4('foo', 'bar'),
            'endpoint'     => 'http://us-east-1.foo.amazonaws.com',
            'region'       => 'foo',
            'service'      => 'foo',
            'api_provider' => $apiProvider,
            'error_parser' => function (): void {},
            'version'      => 'latest'
        ]);
    }

    public function testClientDefaultsAccountIdEndpointModeBuiltInsToPreferred(): void
    {
        $client = new S3Client([
            'region' => 'us-east-1'
        ]);
        $builtIns = $client->getClientBuiltIns();

        self::assertEquals('preferred', $builtIns['AWS::Auth::AccountIdEndpointMode']);
    }

    public function testClientParameterOverridesDefaultAccountIdEndpointModeBuiltIns(): void
    {
        $expectedAccountIdEndpointMode = 'required';
        $client = new S3Client([
            'region' => 'us-east-1',
            'account_id_endpoint_mode' => $expectedAccountIdEndpointMode
        ]);
        $builtIns = $client->getClientBuiltIns();

        self::assertEquals($expectedAccountIdEndpointMode, $builtIns['AWS::Auth::AccountIdEndpointMode']);
    }

    public function testQueryModeHeaderAdded(): void
    {
        $service = $this->generateTestService('json', ['awsQueryCompatible' => true]);
        $client = $this->generateTestClient($service);
        $list = $client->getHandlerList();
        $list->setHandler(new MockHandler([new Result()]));
        $list->appendSign(Middleware::tap(function ($cmd, $req): void {
            $this->assertTrue($req->hasHeader('x-amzn-query-mode'));
            $this->assertEquals("true", $req->getHeaderLine('x-amzn-query-mode'));
        }));
        $client->TestOperation();
    }

    public function testAppendsUserAgentMiddleware(): void
    {
        $client = new S3Client([
            'region' => 'us-east-2',
            'http_handler' => function (RequestInterface $request): Response {
                $userAgentValue = $request->getHeaderLine('User-Agent');

                $this->assertNotEmpty($userAgentValue);

                return new Response();
            }
        ]);
        $client->listBuckets();
    }

    /**
     * @throws Exception
     */
    #[DataProvider('appendEventStreamFlagMiddlewareProvider')]
    public function testAppendEventStreamHttpFlagMiddleware(
        array $definition,
        bool $isFlagPresent
    ): void
    {

        $service = new Service($definition, function (): void {});
        $client = new AwsClient([
            'service'      => 'TestService',
            'api_provider' => function () use ($service) {
                return $service->toArray();
            },
            'region'       => 'us-east-1',
            'version'      => 'latest',
        ]);
        $called = false;
        $client->getHandlerList()->setHandler(new MockHandler([new Result()]));
        $client->getHandlerList()->appendInit(function(callable $handler)
        use ($isFlagPresent, &$called) {
            return function (CommandInterface $command, ?RequestInterface $request = null)
            use ($handler, $isFlagPresent, &$called) {
                $called = true;
                $this->assertSame(
                    $isFlagPresent,
                    $command['@http']['stream'] ?? false
                );

                return $handler($command, $request);
            };
        });

        $command = $client->getCommand('OperationTest');
        $client->execute($command);
        $this->assertTrue($called);
    }

    /**
     * @return array[]
     */
    public static function appendEventStreamFlagMiddlewareProvider(): array
    {
        return [
            'service_with_flag_present' => [
                'definition' => [
                    'metadata' => [
                        'protocol' => 'rest-json',
                        'protocols' => [
                            'rest-json'
                        ]
                    ],
                    'operations' => [
                        'OperationTest' => [
                            'name' => 'OperationTest',
                            'http' => [
                                'method' => 'POST',
                                'requestUri' => '/operationTest',
                                'responseCode' => 200,
                            ],
                            'input' => ['shape' => 'OperationTestInput'],
                            'output' => ['shape' => 'OperationTestOutput'],
                        ]
                    ],
                    'shapes' => [
                        'OperationTestInput' => [
                            'type' => 'structure',
                            'members' => [
                            ]
                        ],
                        'OperationTestOutput' => [
                            'type' => 'structure',
                            'members' => [
                                'Stream' => [
                                    'shape' => 'StreamShape',
                                    'eventstream' => true
                                ]
                            ]
                        ],
                        'StreamShape' => ['type' => 'structure']
                    ]
                ],
                'present' => true
            ],
            'service_with_flag_no_present' => [
                'definition' => [
                    'metadata' => [
                        'protocol' => 'rest-json',
                        'protocols' => [
                            'rest-json'
                        ]
                    ],
                    'operations' => [
                        'OperationTest' => [
                            'name' => 'OperationTest',
                            'http' => [
                                'method' => 'POST',
                                'requestUri' => '/operationTest',
                                'responseCode' => 200,
                            ],
                            'input' => ['shape' => 'OperationTestInput'],
                            'output' => ['shape' => 'OperationTestOutput'],
                        ]
                    ],
                    'shapes' => [
                        'OperationTestInput' => [
                            'type' => 'structure',
                            'members' => [
                            ]
                        ],
                        'OperationTestOutput' => [
                            'type' => 'structure',
                            'members' => [
                                'NoStream' => [
                                    'shape' => 'NoStreamShape',
                                ]
                            ]
                        ],
                        'NoStreamShape' => ['type' => 'structure']
                    ]
                ],
                'present' => false
            ]
        ];
    }

    public function testSupportsNamedArgs(): void
    {
        $client = new S3Client([
            'region' => 'us-east-2',
            'handler' => function (CommandInterface $command, RequestInterface $request): Result {
                $this->assertEquals('foo', $command['Bucket']);

                return new Result();
            }
        ]);
        $client->listObjects(args: [
            'Bucket' => 'foo',
        ]);
    }

    // ---- Default socket timeout -----------------------------------------
    //
    // End-to-end middleware behaviour for the default socket timeout,
    // exercised through a real client's handler list (the all-or-nothing
    // guard and the attach/skip decisions live in Aws\AwsClient).

    private const SOCKET_TIMEOUT_GATE = 'AWS_ENABLE_DEFAULT_SOCKET_TIMEOUT_2026';

    /** @var string|false */
    private $savedSocketTimeoutGate;

    private function socketTimeoutSetUp(): void
    {
        $this->savedSocketTimeoutGate = getenv(self::SOCKET_TIMEOUT_GATE);
    }

    private function socketTimeoutTearDown(): void
    {
        if ($this->savedSocketTimeoutGate === false) {
            putenv(self::SOCKET_TIMEOUT_GATE);
        } else {
            putenv(self::SOCKET_TIMEOUT_GATE . '=' . $this->savedSocketTimeoutGate);
        }
    }

    private function enableSocketTimeout(): void
    {
        putenv(self::SOCKET_TIMEOUT_GATE . '=true');
    }

    /**
     * Runs one command through $client, capturing the final @http.curl array
     * that reaches the handler (after every init middleware has run).
     *
     * @return array the curl option array, or [] if none was set
     */
    private function captureSocketTimeoutCurl($client, callable $invoke): array
    {
        $captured = [];
        $list = $client->getHandlerList();
        $list->setHandler(function ($command, $request) use (&$captured): PromiseInterface {
            $captured = $command['@http']['curl'] ?? [];
            return Promise\Create::promiseFor(new Result([]));
        });
        $invoke($client);
        return $captured;
    }

    private function socketTimeoutDynamoDb(): DynamoDbClient
    {
        return new DynamoDbClient([
            'region' => 'us-east-1',
            'version' => 'latest',
            'credentials' => ['key' => 'a', 'secret' => 'b'],
        ]);
    }

    private function socketTimeoutS3(): S3Client
    {
        return new S3Client([
            'region' => 'us-east-1',
            'version' => 'latest',
            'credentials' => ['key' => 'a', 'secret' => 'b'],
        ]);
    }

    public function testSocketTimeoutGateOffAttachesNothing(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Default socket timeout is cURL-only');
        }
        $this->socketTimeoutSetUp();
        try {
            putenv(self::SOCKET_TIMEOUT_GATE); // off
            $curl = $this->captureSocketTimeoutCurl(
                $this->socketTimeoutDynamoDb(),
                fn($c) => $c->listTables()
            );
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_LIMIT, $curl);
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_TIME, $curl);
        } finally {
            $this->socketTimeoutTearDown();
        }
    }

    public function testSocketTimeoutDefaultTierServiceGetsLowSpeedPair(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Default socket timeout is cURL-only');
        }
        $this->socketTimeoutSetUp();
        try {
            $this->enableSocketTimeout();
            $curl = $this->captureSocketTimeoutCurl(
                $this->socketTimeoutDynamoDb(), // unlisted -> 300s
                fn($c) => $c->listTables()
            );
            $this->assertSame(1, $curl[CURLOPT_LOW_SPEED_LIMIT]);
            $this->assertSame(300, $curl[CURLOPT_LOW_SPEED_TIME]);
        } finally {
            $this->socketTimeoutTearDown();
        }
    }

    public function testSocketTimeoutFullyExemptServiceGetsNoPair(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Default socket timeout is cURL-only');
        }
        $this->socketTimeoutSetUp();
        try {
            $this->enableSocketTimeout();
            $curl = $this->captureSocketTimeoutCurl(
                $this->socketTimeoutS3(), // S3 is -1 -> exempt
                fn($c) => $c->listBuckets()
            );
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_LIMIT, $curl);
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_TIME, $curl);
        } finally {
            $this->socketTimeoutTearDown();
        }
    }

    public function testSocketTimeoutCallerSettingOnlyLowSpeedTimeDisablesDefaultEntirely(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Default socket timeout is cURL-only');
        }
        $this->socketTimeoutSetUp();
        try {
            $this->enableSocketTimeout();
            $curl = $this->captureSocketTimeoutCurl(
                $this->socketTimeoutDynamoDb(),
                fn($c) => $c->listTables([
                    '@http' => ['curl' => [CURLOPT_LOW_SPEED_TIME => 120]],
                ])
            );
            // Caller's time stands alone; the SDK must NOT weld LIMIT=1 onto it.
            $this->assertSame(120, $curl[CURLOPT_LOW_SPEED_TIME]);
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_LIMIT, $curl);
        } finally {
            $this->socketTimeoutTearDown();
        }
    }

    public function testSocketTimeoutCallerSettingOnlyLowSpeedLimitDisablesDefaultEntirely(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Default socket timeout is cURL-only');
        }
        $this->socketTimeoutSetUp();
        try {
            $this->enableSocketTimeout();
            $curl = $this->captureSocketTimeoutCurl(
                $this->socketTimeoutDynamoDb(),
                fn($c) => $c->listTables([
                    '@http' => ['curl' => [CURLOPT_LOW_SPEED_LIMIT => 500]],
                ])
            );
            // Caller's limit stands alone; the SDK must NOT add its own TIME.
            $this->assertSame(500, $curl[CURLOPT_LOW_SPEED_LIMIT]);
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_TIME, $curl);
        } finally {
            $this->socketTimeoutTearDown();
        }
    }

    public function testSocketTimeoutCallerSettingUnrelatedCurlOptionStillGetsDefaultPair(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Default socket timeout is cURL-only');
        }
        $this->socketTimeoutSetUp();
        try {
            $this->enableSocketTimeout();
            $curl = $this->captureSocketTimeoutCurl(
                $this->socketTimeoutDynamoDb(),
                fn($c) => $c->listTables([
                    '@http' => ['curl' => [CURLOPT_TCP_KEEPALIVE => 1]],
                ])
            );
            // An unrelated curl option does not count as owning low-speed.
            $this->assertSame(1, $curl[CURLOPT_TCP_KEEPALIVE]);
            $this->assertSame(1, $curl[CURLOPT_LOW_SPEED_LIMIT]);
            $this->assertSame(300, $curl[CURLOPT_LOW_SPEED_TIME]);
        } finally {
            $this->socketTimeoutTearDown();
        }
    }

    public function testSocketTimeoutServiceWithoutServiceIdAttachesNothing(): void
    {
        if (!extension_loaded('curl')) {
            $this->markTestSkipped('Default socket timeout is cURL-only');
        }
        $this->socketTimeoutSetUp();
        try {
            $this->enableSocketTimeout();
            // A model whose metadata has no serviceId must NOT emit an
            // undefined-index notice and must attach no timeout. This is the one
            // reason addDefaultSocketTimeoutMiddleware() uses
            // getMetadata('serviceId') (returns null) instead of getServiceId()
            // (unguarded array access).
            $client = $this->socketTimeoutBareClientWithoutServiceId();
            $curl = $this->captureSocketTimeoutCurl($client, fn($c) => $c->foo());
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_LIMIT, $curl);
            $this->assertArrayNotHasKey(CURLOPT_LOW_SPEED_TIME, $curl);
        } finally {
            $this->socketTimeoutTearDown();
        }
    }

    /**
     * A minimal real AwsClient over a synthetic model that deliberately omits
     * metadata.serviceId, mirroring the handful of older models that lack it.
     */
    private function socketTimeoutBareClientWithoutServiceId(): AwsClient
    {
        $apiProvider = function ($type): array {
            if ($type === 'paginator') {
                return ['pagination' => []];
            }
            if ($type === 'waiter') {
                return ['waiters' => [], 'version' => 2];
            }
            return [
                'metadata' => [
                    // no 'serviceId' on purpose
                    'protocol'       => 'query',
                    'endpointPrefix' => 'foo',
                ],
                'operations' => ['foo' => ['http' => ['method' => 'POST']]],
                'shapes'     => [],
            ];
        };

        return new AwsClient([
            'handler'      => new MockHandler(),
            'credentials'  => new Credentials('foo', 'bar'),
            'signature'    => new SignatureV4('foo', 'bar'),
            'endpoint'     => 'http://us-east-1.foo.amazonaws.com',
            'region'       => 'foo',
            'service'      => 'foo',
            'api_provider' => $apiProvider,
            'error_parser' => function (): void {},
            'version'      => 'latest',
        ]);
    }
}
