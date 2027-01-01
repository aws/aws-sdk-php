<?php
namespace Aws\Test;

use Aws\AwsClient;
use Aws\EndpointParameterMiddleware;
use Aws\HandlerList;
use Aws\Api\Service;
use GuzzleHttp\Psr7\Request;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(EndpointParameterMiddleware::class)]
class EndpointParameterMiddlewareTest extends TestCase
{
    public function testThrowsExceptionForMissingParameter()
    {
        $service = $this->generateTestService();
        $client = $this->generateTestClient($service);
        $command = $client->getCommand('MemberRefOp', []);

        $list = new HandlerList();
        $list->setHandler(function ($command, $request): void {
            return;
        });
        $list->appendBuild(EndpointParameterMiddleware::wrap($service));

        $handler = $list->resolve();

        try {
            $handler($command, new Request('POST', 'https://foo.com'));
            $this->fail('Test should have thrown an InvalidArgumentException for not having the host parameter set.');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame(
                "The parameter 'HostParameter' must be set and not empty.",
                $e->getMessage()
            );
        }
    }

    public function testThrowsExceptionForInvalidParameter()
    {
        $service = $this->generateTestService();
        $client = $this->generateTestClient($service);
        $command = $client->getCommand(
            'MemberRefOp',
            ['HostParameter' => '<bar)']
        );

        $list = new HandlerList();
        $list->setHandler(function ($command, $request): void {
            return;
        });
        $list->appendBuild(EndpointParameterMiddleware::wrap($service));

        $handler = $list->resolve();

        try {
            $handler($command, new Request('POST', 'https://foo.com'));
            $this->fail('Test should have thrown an InvalidArgumentException for having an invalid host parameter.');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame(
                "The supplied parameters result in an invalid hostname: '<bar).foo.com'.",
                $e->getMessage()
            );
        }
    }

    #[DataProvider('correctlyOutputsHostDataProvider')]
    public function testCorrectlyOutputsHost(
        $clientArgs,
        $cmdName,
        $params,
        $endpoint,
        $expectedHost
    ) {
        $service = $this->generateTestService();
        if ($cmdName === 'NoEndpointOp') {
            $this->addToAssertionCount(1); // To be replaced with $this->expectNotToPerformAssertions();
        }
        $client = $this->generateTestClient($service, $clientArgs);
        $command = $client->getCommand($cmdName, $params);

        $list = $client->getHandlerList();
        $list->setHandler(function ($command, $request) use ($expectedHost): void {
            $this->assertEquals(
                $expectedHost,
                $request->getUri()->getHost()
            );
        });

        $handler = $list->resolve();
        $handler($command, new Request('POST', $endpoint));
    }

    public static function correctlyOutputsHostDataProvider(): array
    {
        return [
            // Operation without any prefix injection
            [
                [],
                'NoEndpointOp',
                [
                    'StaticParameter' => 'bar-static',
                ],
                'https://foo.com',
                'foo.com',
            ],
            // Operation with static prefix injection
            [
                [],
                'StaticOp',
                [
                    'StaticParameter' => 'bar-static',
                ],
                'https://foo.com',
                'static.foo.com',
            ],
            // Operation with host parameter injection
            [
                [],
                'MemberRefOp',
                [
                    'HostParameter' => 'bar-host',
                ],
                'https://foo.com',
                'bar-host.foo.com',
            ],
            // Operation with multiple host parameter injections
            [
                [],
                'MultiRefOp',
                [
                    'HostParameter' => 'bar-host',
                    'HostParameter2' => 'baz-host',
                ],
                'https://foo.com',
                'bar-host.baz-host.foo.com',
            ],
            // Operation with host parameter injection, disabled via client argument
            [
                [
                    'disable_host_prefix_injection' => true
                ],
                'MemberRefOp',
                [
                    'HostParameter' => 'bar-host',
                ],
                'https://foo.com',
                'foo.com',
            ],
        ];
    }

    private function generateTestClient(Service $service, $args = []): AwsClient
    {
        return new AwsClient(
            array_merge(
                [
                    'service'      => 'foo',
                    'api_provider' => function () use ($service) {
                        return $service->toArray();
                    },
                    'region'       => 'us-east-1',
                    'version'      => 'latest',
                ],
                $args
            )
        );
    }

    private function generateTestService(): Service
    {
        return new Service(
            [
                'metadata' => [
                    "protocol" => "json",
                    "apiVersion" => "2014-01-01",
                    'jsonVersion' => "1.1"
                ],
                'shapes' => [
                    "StaticInputShape" => [
                        "type" => "structure",
                        "members" => [
                            "StaticParameter" => [
                                "shape" => "StringType"
                            ],
                        ],
                    ],
                    "MemberRefInputShape"=> [
                        "type"=> "structure",
                        "members"=> [
                            "HostParameter"=> [
                                "shape"=> "StringType",
                                "hostLabel"=> true
                            ],
                        ],
                    ],
                    "MultiRefInputShape"=> [
                        "type"=> "structure",
                        "members"=> [
                            "HostParameter"=> [
                                "shape"=> "StringType",
                                "hostLabel"=> true
                            ],
                            "HostParameter2"=> [
                                "shape"=> "StringType",
                                "hostLabel"=> true
                            ],
                        ],
                    ],
                    "StringType"=> [
                        "type"=> "string"
                    ],
                ],
                'operations' => [
                    "NoEndpointOp"=> [
                        "name"=> "NoEndpointOp",
                        "http"=> [
                            "method"=> "POST",
                            "requestUri"=> "/",
                            "responseCode"=> 200
                        ],
                        "input"=> ["shape"=> "StaticInputShape"],
                    ],
                    "StaticOp"=> [
                        "name"=> "StaticOp",
                        "http"=> [
                            "method"=> "POST",
                            "requestUri"=> "/",
                            "responseCode"=> 200
                        ],
                        "endpoint"=> [
                            "hostPrefix"=> "static."
                        ],
                        "input"=> ["shape"=> "StaticInputShape"],
                    ],
                    "MemberRefOp" => [
                        "name"=> "MemberRefOp",
                        "http"=> [
                            "method"=> "POST",
                            "requestUri"=> "/",
                            "responseCode"=> 200
                        ],
                        "endpoint"=> [
                            "hostPrefix"=> "{HostParameter}."
                        ],
                        "input"=> ["shape"=> "MemberRefInputShape"],
                    ],
                    "MultiRefOp" => [
                        "name"=> "MultiRefOp",
                        "http"=> [
                            "method"=> "POST",
                            "requestUri"=> "/",
                            "responseCode"=> 200
                        ],
                        "endpoint"=> [
                            "hostPrefix"=> "{HostParameter}.{HostParameter2}."
                        ],
                        "input"=> ["shape"=> "MemberRefInputShape"],
                    ],
                ],
            ],
            function (): array { return []; }
        );
    }
}
