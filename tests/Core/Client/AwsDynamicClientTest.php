<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Client;

use Aws\Core\Client\{
    AwsDynamicClient,
    AwsDynamicClientConfig
};
use Aws\Core\Services\S3\Interceptor\S3ErrorInterceptor;
use Aws\Services\Ec2\{Ec2Client, Ec2ClientConfig};
use Aws\Services\Iam\{IamClient, IamClientConfig};
use Aws\Services\Lambda\{LambdaClient, LambdaClientConfig};
use Aws\Services\S3\{S3Client, S3ClientConfig};
use Aws\Services\Sesv2\{Sesv2Client, Sesv2ClientConfig};
use Aws\Services\Sns\{SnsClient, SnsClientConfig};
use Aws\Services\Sqs\{SqsClient, SqsClientConfig};
use Aws\Services\Sso\{SsoClient, SsoClientConfig};
use Aws\Services\SsoOidc\{SsoOidcClient, SsoOidcClientConfig};
use Aws\Services\Sts\{StsClient, StsClientConfig};
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\{
    CoversClass,
    DataProvider
};
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\{RequestInterface, StreamInterface};
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\StaticTokenProvider;
use Smithy\Client\Endpoint\{
    EndpointResolverInterface,
    StaticEndpointResolver
};
use Smithy\Client\Retry\StandardRetryStrategy;
use Smithy\Core\Exception\{
    ApiException,
    ErrorFault
};
use Smithy\Core\Model\SmithyModel;
use Smithy\Core\Retry\RetrySafety;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\Document\StructDocument;
use Smithy\Protocol\Aws\{
    AwsJson1_0ClientProtocol,
    AwsJson1_1ClientProtocol,
    AwsErrorInterface,
    AwsExtendedRequestIdInterface,
    AwsProtocolException,
    AwsQueryClientProtocol,
    Ec2QueryClientProtocol,
    RestJsonClientProtocol,
    RestXmlClientProtocol
};

#[CoversClass(AwsDynamicClient::class)]
#[CoversClass(AwsDynamicClientConfig::class)]
final class AwsDynamicClientTest extends TestCase
{
    /** Request headers that differ between two otherwise equal requests. */
    private const VOLATILE_HEADERS = [
        'x-amz-date',
        'date',
        'amz-sdk-invocation-id'
    ];

    /** Request ID headers S3 sends on every response. */
    private const S3_ERROR_HEADERS = [
        'x-amz-request-id' => 'req-1',
        'x-amz-id-2' => 'host-1'
    ];

    /**
     * @param class-string $protocolClass
     */
    #[DataProvider('awsProtocols')]
    public function testCallsAwsProtocolsWithResolvedConfiguration(
        string $protocolId,
        string $protocolClass
    ): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model($protocolId),
            endpoint: 'https://example.amazonaws.com',
            httpClient: $http,
            context: ['testContext' => 'value'],
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->call('Echo');

        $config = $client->getConfig();
        $request = $http->getLastRequest();
        self::assertInstanceOf(AwsDynamicClientConfig::class, $config);
        self::assertInstanceOf($protocolClass, $config->protocol);
        self::assertSame($protocolId, $config->protocol->getId());
        self::assertInstanceOf(
            StandardRetryStrategy::class,
            $config->retryStrategy
        );
        self::assertSame('us-west-2', $config->region);
        self::assertSame('testservice', $config->signingName);
        self::assertSame('value', $config->context['testContext'] ?? null);
        self::assertNotNull($request);
        self::assertStringStartsWith(
            'AWS4-HMAC-SHA256 ',
            $request->getHeaderLine('Authorization')
        );

        if ($protocolId === 'aws.protocols#awsJson1_0'
            || $protocolId === 'aws.protocols#awsJson1_1'
        ) {
            self::assertSame(
                'TestService.Echo',
                $request->getHeaderLine('X-Amz-Target')
            );
            self::assertNull(
                $client->getOperation('Echo')?->getRequestTarget()
            );
        } elseif ($protocolId === 'aws.protocols#awsQuery'
            || $protocolId === 'aws.protocols#ec2Query'
        ) {
            self::assertSame(
                'Action=Echo&Version=2020-01-01',
                (string) $request->getBody()
            );
            self::assertNull(
                $client->getOperation('Echo')?->getRequestTarget()
            );
        } else {
            self::assertSame('/echo', $request->getUri()->getPath());
            self::assertNull(
                $client->getOperation('Echo')?->getRequestTarget()
            );
        }
    }

    /**
     * @return iterable<string, array{string, class-string}>
     */
    public static function awsProtocols(): iterable
    {
        yield 'awsJson1_0' => [
            AwsJson1_0ClientProtocol::ID,
            AwsJson1_0ClientProtocol::class
        ];
        yield 'awsJson1_1' => [
            AwsJson1_1ClientProtocol::ID,
            AwsJson1_1ClientProtocol::class
        ];
        yield 'restJson1' => [
            RestJsonClientProtocol::ID,
            RestJsonClientProtocol::class
        ];
        yield 'restXml' => [
            RestXmlClientProtocol::ID,
            RestXmlClientProtocol::class
        ];
        yield 'awsQuery' => [
            AwsQueryClientProtocol::ID,
            AwsQueryClientProtocol::class
        ];
        yield 'ec2Query' => [
            Ec2QueryClientProtocol::ID,
            Ec2QueryClientProtocol::class
        ];
    }

    public function testSendsTheAwsUserAgent(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model(RestJsonClientProtocol::ID),
            endpoint: 'https://example.amazonaws.com',
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->call('Echo');

        self::assertMatchesRegularExpression(
            '~^aws-sdk-php/\S+ ua/2\.1 api/test_service#\S+ ~',
            $http->getLastRequest()?->getHeaderLine('User-Agent') ?? ''
        );
    }

    public function testRequestsInLambdaCarryTheTraceIdHeader(): void
    {
        $saved = [
            'AWS_LAMBDA_FUNCTION_NAME' => \getenv('AWS_LAMBDA_FUNCTION_NAME'),
            '_X_AMZN_TRACE_ID' => \getenv('_X_AMZN_TRACE_ID')
        ];
        \putenv('AWS_LAMBDA_FUNCTION_NAME=my-function');
        \putenv('_X_AMZN_TRACE_ID=Root=1-5759e988-bd862e3fe1be46a994272793');
        try {
            $http = (new MockHttpClient())->willReturn('');
            $client = AwsDynamicClient::create(
                model: $this->model(RestJsonClientProtocol::ID),
                endpoint: 'https://example.amazonaws.com',
                httpClient: $http,
                region: 'us-west-2',
                credentials: new AwsCredentials('AKID', 'SECRET')
            );

            $client->call('Echo');
        } finally {
            foreach ($saved as $name => $value) {
                $value === false ? \putenv($name) : \putenv("{$name}={$value}");
            }
        }

        self::assertSame(
            'Root=1-5759e988-bd862e3fe1be46a994272793',
            $http->getLastRequest()?->getHeaderLine('X-Amzn-Trace-Id')
        );
    }

    public function testWaiterPollsCarryTheWaiterMetric(): void
    {
        $http = (new MockHttpClient())->fallbackResponse('', 200);
        $client = AwsDynamicClient::create(
            model: $this->model(RestJsonClientProtocol::ID, waiter: true),
            endpoint: 'https://example.amazonaws.com',
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->waitUntil('Echoed', [], 5.0);
        $waiterHeader = $http->getLastRequest()?->getHeaderLine('User-Agent');
        $client->call('Echo');
        $directHeader = $http->getLastRequest()?->getHeaderLine('User-Agent');

        self::assertMatchesRegularExpression(
            '~ m/\S*,B( |$)~',
            $waiterHeader ?? ''
        );
        self::assertStringNotContainsString(',B', $directHeader ?? '');
    }

    public function testInfersSigV4WhenAuthDefinitionShapesAreMissing(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model(
                'aws.protocols#restJson1',
                includeAuthMetadata: false
            ),
            endpoint: 'https://example.amazonaws.com',
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->call('Echo');

        self::assertStringStartsWith(
            'AWS4-HMAC-SHA256 ',
            $http->getLastRequest()?->getHeaderLine('Authorization') ?? ''
        );
        self::assertSame(
            ['aws.auth#sigv4'],
            $client->getService()
                ->getOperation('Echo')
                ?->getEffectiveAuthSchemes()
        );
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function unsignedPayloadEndpoints(): array
    {
        return [
            'https leaves the payload unsigned' => [
                'https://example.amazonaws.com',
                'UNSIGNED-PAYLOAD'
            ],
            'http signs the payload' => [
                'http://example.amazonaws.com',
                \hash('sha256', '')
            ]
        ];
    }

    #[DataProvider('unsignedPayloadEndpoints')]
    public function testUnsignedPayloadTraitAppliesOnlyOverHttps(
        string $endpoint,
        string $expectedHash
    ): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model(
                'aws.protocols#restJson1',
                unsignedPayload: true
            ),
            endpoint: $endpoint,
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->call('Echo');

        self::assertSame(
            $expectedHash,
            $http->getLastRequest()?->getHeaderLine('X-Amz-Content-Sha256')
        );
    }

    public function testUsesAwsEndpointFunctionsFromDefaultRuntime(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model(
                'aws.protocols#restJson1',
                [
                    'version' => '1.1',
                    'parameters' => [
                        'Region' => [
                            'type' => 'String',
                            'required' => true
                        ]
                    ],
                    'conditions' => [
                        [
                            'fn' => 'aws.partition',
                            'argv' => [
                                ['ref' => 'Region']
                            ],
                            'assign' => 'partition'
                        ]
                    ],
                    'results' => [
                        [
                            'type' => 'endpoint',
                            'endpoint' => [
                                'url' => 'https://example.amazonaws.com',
                                'properties' => []
                            ]
                        ]
                    ],
                    'nodes' => '',
                    'nodeCount' => 0,
                    'root' => 100_000_001
                ]
            ),
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->call('Echo');

        self::assertSame(
            'example.amazonaws.com',
            $http->getLastRequest()?->getUri()->getHost()
        );
    }

    public function testSendsToTheEndpointWithoutModeledRules(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model(RestJsonClientProtocol::ID),
            endpoint: 'https://custom.example.test',
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->call('Echo');

        self::assertInstanceOf(
            StaticEndpointResolver::class,
            $client->getConfig()->endpointResolver
        );
        self::assertSame(
            'custom.example.test',
            $http->getLastRequest()?->getUri()->getHost()
        );
    }

    public function testPassesTheEndpointToModeledRules(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model(
                'aws.protocols#restJson1',
                [
                    'version' => '1.1',
                    'parameters' => [
                        'Region' => [
                            'type' => 'String',
                            'required' => true
                        ],
                        'Endpoint' => [
                            'type' => 'String',
                            'builtIn' => 'SDK::Endpoint'
                        ]
                    ],
                    'conditions' => [],
                    'results' => [
                        [
                            'type' => 'endpoint',
                            'endpoint' => [
                                'url' => 'https://rules.amazonaws.com',
                                'properties' => []
                            ]
                        ]
                    ],
                    'nodes' => '',
                    'nodeCount' => 0,
                    'root' => 100_000_001
                ]
            ),
            endpoint: 'https://custom.example.test',
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        $client->call('Echo');

        self::assertSame(
            'https://custom.example.test',
            $client->getConfig()->context[
                EndpointResolverInterface::CONTEXT_PARAMETERS
            ]['Endpoint']
        );
        self::assertSame(
            'rules.amazonaws.com',
            $http->getLastRequest()?->getUri()->getHost()
        );
    }

    public function testUsesConfiguredBearerAuthPreference(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = AwsDynamicClient::create(
            model: $this->model(
                'aws.protocols#restJson1',
                usesBearerAuth: true
            ),
            endpoint: 'https://example.amazonaws.com',
            httpClient: $http,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET'),
            tokenProvider: new StaticTokenProvider('preview-token'),
            authSchemePreference: ['httpBearerAuth']
        );

        $client->call('Echo');

        self::assertSame(
            'Bearer preview-token',
            $http->getLastRequest()?->getHeaderLine('Authorization')
        );
    }

    public function testS3ClientInfersNotFoundForEmptyBody404(): void
    {
        $http = (new MockHttpClient())->willReturn(
            '',
            404,
            ['x-amz-request-id' => 'req-1', 'x-amz-id-2' => 'host-1']
        );
        $client = $this->s3Client($http);

        $error = null;
        try {
            $client->call('HeadObject');
        } catch (\Throwable $error) {
        }

        self::assertInstanceOf(AwsProtocolException::class, $error);
        self::assertTrue(
            $client->getConfig()->interceptorChain->contains(
                S3ErrorInterceptor::class
            )
        );
        self::assertSame('NotFound', $error->getAwsErrorCode());
        self::assertSame('req-1', $error->getAwsRequestId());
        self::assertSame(404, $error->getHttpStatusCode());
        self::assertSame('HTTP 404: NotFound', $error->getMessage());
        self::assertSame('host-1', $error->getExtendedRequestId());
    }

    public function testS3ClientReadsHostIdFromErrorBody(): void
    {
        $http = (new MockHttpClient())->willReturn(
            '<Error><Code>AccessDenied</Code>'
                . '<Message>Access Denied</Message>'
                . '<RequestId>req-2</RequestId>'
                . '<HostId>host-2</HostId></Error>',
            403
        );

        try {
            $this->s3Client($http)->call('HeadObject');
            self::fail('Expected an AccessDenied error.');
        } catch (AwsProtocolException $error) {
        }

        self::assertSame('AccessDenied', $error->getAwsErrorCode());
        self::assertSame('req-2', $error->getAwsRequestId());
        self::assertSame('host-2', $error->getExtendedRequestId());
    }

    public function testS3ClientRecordsExtendedRequestIdOnNonRetryableError(): void
    {
        $http = self::s3ErrorResponses(
            '<Error><Code>AccessDenied</Code>'
                . '<Message>Access Denied</Message></Error>',
            403
        );

        try {
            $this->s3Client($http, self::noDelayRetries())->call('HeadObject');
            self::fail('Expected an AccessDenied error.');
        } catch (AwsProtocolException $error) {
        }

        self::assertSame(1, $http->sendCallCount);
        self::assertSame('AccessDenied', $error->getAwsErrorCode());
        self::assertSame('req-1', $error->getAwsRequestId());
        self::assertSame('host-1', $error->getExtendedRequestId());
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function s3RetryableErrors(): array
    {
        return [
            'SlowDown 503' => ['SlowDown', 503],
            'InternalError 500' => ['InternalError', 500]
        ];
    }

    #[DataProvider('s3RetryableErrors')]
    public function testS3ClientRecordsExtendedRequestIdAfterRetriesRunOut(
        string $code,
        int $status
    ): void
    {
        $http = self::s3ErrorResponses(
            "<Error><Code>{$code}</Code><Message>m</Message></Error>",
            $status
        );

        try {
            $this->s3Client($http, self::noDelayRetries())->call('HeadObject');
            self::fail("Expected a {$code} error.");
        } catch (AwsProtocolException $error) {
        }

        self::assertSame(3, $http->sendCallCount);
        self::assertSame($code, $error->getAwsErrorCode());
        self::assertSame('req-1', $error->getAwsRequestId());
        self::assertSame('host-1', $error->getExtendedRequestId());
    }

    /**
     * @return array<string, array{string, int, bool}>
     */
    public static function s3Http200Errors(): array
    {
        return [
            'SlowDown retries' => ['SlowDown', 3, true],
            'InternalError retries' => ['InternalError', 3, true],
            'AccessDenied does not retry' => ['AccessDenied', 1, false]
        ];
    }

    #[DataProvider('s3Http200Errors')]
    public function testS3ClientSurfacesAwsErrorFromHttp200ErrorBody(
        string $code,
        int $attempts,
        bool $retryable
    ): void
    {
        $http = self::s3ErrorResponses(
            "<Error><Code>{$code}</Code><Message>m</Message>"
                . '<RequestId>req-9</RequestId><HostId>host-9</HostId></Error>',
            200
        );

        try {
            $this->s3Client($http, self::noDelayRetries())->call('HeadObject');
            self::fail("Expected a {$code} error.");
        } catch (AwsProtocolException $error) {
        }

        self::assertSame($attempts, $http->sendCallCount);
        self::assertSame($code, $error->getAwsErrorCode());
        self::assertSame('m', $error->getMessage());
        self::assertSame('req-9', $error->getAwsRequestId());
        self::assertSame(200, $error->getHttpStatusCode());
        self::assertSame('host-1', $error->getExtendedRequestId());
        self::assertSame(ErrorFault::Client, $error->fault);
        self::assertSame(
            $retryable ? RetrySafety::Yes : RetrySafety::No,
            $error->getRetrySafety()
        );
    }

    public function testS3ClientSucceedsAfterRetryableError(): void
    {
        $http = (new MockHttpClient())
            ->queueResponse(
                '<Error><Code>SlowDown</Code><Message>m</Message></Error>',
                503,
                self::S3_ERROR_HEADERS
            )
            ->fallbackResponse('', 200, self::S3_ERROR_HEADERS);

        $this->s3Client($http, self::noDelayRetries())->call('HeadObject');

        self::assertSame(2, $http->sendCallCount);
    }

    public function testS3ClientLeavesTheBucketToTheEndpoint(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = $this->s3AddressingClient($http);

        $client->call('GetObject', ['Bucket' => 'bucket-name', 'Key' => 'a/b']);

        self::assertSame(
            'https://s3.us-west-2.amazonaws.com/a/b?x-id=GetObject',
            (string) $http->getLastRequest()?->getUri()
        );
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function s3KeysWithEmptyOrDotSegments(): array
    {
        return [
            'double slash' => ['a//b', '/a//b'],
            'leading slash' => ['/lead', '//lead'],
            'trailing slash' => ['trail/', '/trail/'],
            'dot dot segment' => ['x/../y', '/x/../y'],
            'dot segment' => ['x/./y', '/x/./y'],
        ];
    }

    #[DataProvider('s3KeysWithEmptyOrDotSegments')]
    public function testS3ClientSendsKeysWithEmptyAndDotSegmentsAsGiven(
        string $key,
        string $expectedPath
    ): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = $this->s3AddressingClient($http);

        $client->call('GetObject', ['Bucket' => 'bucket-name', 'Key' => $key]);

        self::assertSame(
            'https://s3.us-west-2.amazonaws.com'
                . $expectedPath . '?x-id=GetObject',
            (string) $http->getLastRequest()?->getUri()
        );
    }

    public function testS3ClientKeepsSlashesInObjectKeys(): void
    {
        $http = (new MockHttpClient())->willReturn('');
        $client = $this->s3AddressingClient($http);

        $client->call(
            'GetObject',
            ['Bucket' => 'bucket-name', 'Key' => 'photos//2026/./a/']
        );

        self::assertSame(
            '/photos//2026/./a/',
            $http->getLastRequest()?->getUri()->getPath()
        );
    }

    public function testS3ClientRejectsPathStyleWithAccelerateAtCreation(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Path-style addressing cannot be used with S3 Accelerate.'
        );

        $this->s3AddressingClient(
            new MockHttpClient(),
            ['ForcePathStyle' => true, 'Accelerate' => true]
        );
    }

    public function testNonS3ClientOmitsS3ErrorInterceptor(): void
    {
        $client = AwsDynamicClient::create(
            model: $this->model(RestXmlClientProtocol::ID),
            endpoint: 'https://example.amazonaws.com',
            httpClient: new MockHttpClient(),
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );

        self::assertFalse(
            $client->getConfig()->interceptorChain->contains(
                S3ErrorInterceptor::class
            )
        );
    }

    /**
     * Build a dynamic S3 client on the regional S3 endpoint.
     *
     * @param array<string, mixed> $endpointParameters
     */
    private function s3AddressingClient(
        MockHttpClient $http,
        array $endpointParameters = []
    ): AwsDynamicClient
    {
        $bucket = [
            'target' => 'smithy.api#String',
            'traits' => [
                'smithy.api#httpLabel' => [],
                'smithy.api#required' => [],
                'smithy.rules#contextParam' => ['name' => 'Bucket']
            ]
        ];
        $operation = static fn(string $input, string $uri): array => [
            'type' => 'operation',
            'input' => ['target' => $input],
            'output' => ['target' => 'smithy.api#Unit'],
            'traits' => [
                'smithy.api#http' => [
                    'method' => 'GET',
                    'uri' => $uri,
                    'code' => 200
                ]
            ]
        ];

        return AwsDynamicClient::create(
            model: SmithyModel::fromArray([
                'smithy' => '2.0',
                'shapes' => [
                    'example#S3' => [
                        'type' => 'service',
                        'version' => '2006-03-01',
                        'operations' => [
                            ['target' => 'example#ListObjects'],
                            ['target' => 'example#GetObject']
                        ],
                        'traits' => [
                            'aws.api#service' => [
                                'sdkId' => 'S3',
                                'endpointPrefix' => 's3'
                            ],
                            'aws.auth#sigv4' => ['name' => 's3'],
                            'aws.protocols#restXml' => [
                                'noErrorWrapping' => true
                            ]
                        ]
                    ],
                    'example#ListObjects' => $operation(
                        'example#ListObjectsInput',
                        '/{Bucket}'
                    ),
                    'example#ListObjectsInput' => [
                        'type' => 'structure',
                        'members' => ['Bucket' => $bucket],
                        'traits' => ['smithy.api#input' => []]
                    ],
                    'example#GetObject' => $operation(
                        'example#GetObjectInput',
                        '/{Bucket}/{Key+}?x-id=GetObject'
                    ),
                    'example#GetObjectInput' => [
                        'type' => 'structure',
                        'members' => [
                            'Bucket' => $bucket,
                            'Key' => [
                                'target' => 'smithy.api#String',
                                'traits' => [
                                    'smithy.api#httpLabel' => [],
                                    'smithy.api#required' => []
                                ]
                            ]
                        ],
                        'traits' => ['smithy.api#input' => []]
                    ]
                ]
            ]),
            httpClient: $http,
            endpoint: 'https://s3.us-west-2.amazonaws.com',
            endpointParameters: $endpointParameters,
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );
    }

    /**
     * Create an HTTP client that answers three attempts with the same S3
     * error, each with a fresh body stream and the S3 request ID headers.
     */
    private static function s3ErrorResponses(
        string $body,
        int $status
    ): MockHttpClient
    {
        $http = new MockHttpClient();
        for ($attempt = 0; $attempt < 3; ++$attempt) {
            $http->queueResponse($body, $status, self::S3_ERROR_HEADERS);
        }

        return $http;
    }

    /**
     * Create a three-attempt standard retry strategy that never waits.
     */
    private static function noDelayRetries(): StandardRetryStrategy
    {
        return new StandardRetryStrategy(
            maxAttempts: 3,
            baseDelay: 0.0,
            throttlingBaseDelay: 0.0,
            maxBackoff: 0.0
        );
    }

    private function s3Client(
        MockHttpClient $http,
        ?StandardRetryStrategy $retryStrategy = null
    ): AwsDynamicClient
    {
        return AwsDynamicClient::create(
            retryStrategy: $retryStrategy,
            model: SmithyModel::fromArray([
                'smithy' => '2.0',
                'shapes' => [
                    'example#S3' => [
                        'type' => 'service',
                        'version' => '2006-03-01',
                        'operations' => [
                            ['target' => 'example#HeadObject']
                        ],
                        'traits' => [
                            'aws.api#service' => [
                                'sdkId' => 'S3',
                                'endpointPrefix' => 's3'
                            ],
                            'aws.auth#sigv4' => ['name' => 's3'],
                            'aws.protocols#restXml' => [
                                'noErrorWrapping' => true
                            ]
                        ]
                    ],
                    'example#HeadObject' => [
                        'type' => 'operation',
                        'input' => ['target' => 'example#HeadObjectInput'],
                        'output' => ['target' => 'example#HeadObjectOutput'],
                        'errors' => [['target' => 'example#NotFound']],
                        'traits' => [
                            'smithy.api#http' => [
                                'method' => 'GET',
                                'uri' => '/object',
                                'code' => 200
                            ]
                        ]
                    ],
                    'example#HeadObjectInput' => [
                        'type' => 'structure',
                        'members' => [],
                        'traits' => ['smithy.api#input' => []]
                    ],
                    'example#HeadObjectOutput' => [
                        'type' => 'structure',
                        'members' => [],
                        'traits' => ['smithy.api#output' => []]
                    ],
                    'example#NotFound' => [
                        'type' => 'structure',
                        'members' => [],
                        'traits' => ['smithy.api#error' => 'client']
                    ]
                ]
            ]),
            endpoint: 'https://example.amazonaws.com',
            httpClient: $http,
            region: 'us-east-1',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );
    }

    /**
     * @param array<string, mixed>|null $endpointBdd
     */
    private function model(
        string $protocolId,
        ?array $endpointBdd = null,
        bool $usesBearerAuth = false,
        bool $includeAuthMetadata = true,
        bool $unsignedPayload = false,
        bool $waiter = false
    ): SmithyModel
    {
        $operationTraits = [];
        if ($unsignedPayload) {
            $operationTraits['aws.auth#unsignedPayload'] = [];
        }
        if ($waiter) {
            $operationTraits['smithy.waiters#waitable'] = [
                'Echoed' => [
                    'acceptors' => [
                        [
                            'state' => 'success',
                            'matcher' => ['success' => true]
                        ]
                    ]
                ]
            ];
        }
        if ($protocolId === 'aws.protocols#restJson1'
            || $protocolId === 'aws.protocols#restXml'
        ) {
            $operationTraits['smithy.api#http'] = [
                'method' => 'POST',
                'uri' => '/echo',
                'code' => 200
            ];
        }
        $serviceTraits = [
            'aws.api#service' => [
                'sdkId' => 'Test Service',
                'endpointPrefix' => 'testservice'
            ],
            'aws.auth#sigv4' => [
                'name' => 'testservice'
            ],
            $protocolId => [],
            'smithy.api#xmlNamespace' => [
                'uri' => 'https://example.com/'
            ]
        ];
        if ($endpointBdd !== null) {
            $serviceTraits['smithy.rules#endpointBdd'] = $endpointBdd;
        }
        $serviceAuth = ['aws.auth#sigv4'];
        $shapes = [];
        if ($includeAuthMetadata) {
            $shapes['aws.auth#sigv4'] = [
                'type' => 'structure',
                'members' => [],
                'traits' => [
                    'smithy.api#authDefinition' => []
                ]
            ];
        }
        if ($usesBearerAuth) {
            $serviceAuth[] = 'smithy.api#httpBearerAuth';
            $serviceTraits['smithy.api#httpBearerAuth'] = [];
            $shapes['smithy.api#httpBearerAuth'] = [
                'type' => 'structure',
                'members' => [],
                'traits' => [
                    'smithy.api#authDefinition' => []
                ]
            ];
        }
        if ($includeAuthMetadata) {
            $serviceTraits['smithy.api#auth'] = $serviceAuth;
        }

        $shapes += [
            'example#TestService' => [
                'type' => 'service',
                'version' => '2020-01-01',
                'operations' => [
                    ['target' => 'example#Echo']
                ],
                'traits' => $serviceTraits
            ],
            'example#Echo' => [
                'type' => 'operation',
                'input' => ['target' => 'example#EchoInput'],
                'output' => ['target' => 'example#EchoOutput'],
                'traits' => $operationTraits
            ],
            'example#EchoInput' => [
                'type' => 'structure',
                'members' => [],
                'traits' => ['smithy.api#input' => []]
            ],
            'example#EchoOutput' => [
                'type' => 'structure',
                'members' => [],
                'traits' => ['smithy.api#output' => []]
            ]
        ];

        return SmithyModel::fromArray([
            'smithy' => '2.0',
            'shapes' => $shapes
        ]);
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed> $generatedOptions
     * @param array<string, mixed> $endpointParameters
     * @param array<string, string> $headers
     */
    #[DataProvider('parityCases')]
    public function testDynamicAndGeneratedClientsSendTheSameRequest(
        string $service,
        string $operation,
        array $input,
        array $generatedOptions,
        array $endpointParameters,
        int $status,
        array $headers,
        string $body
    ): void
    {
        $generatedHttp = (new MockHttpClient())->willReturn($body, $status, $headers);
        $dynamicHttp = (new MockHttpClient())->willReturn($body, $status, $headers);

        $this->callGenerated($service, $operation, $input, $generatedOptions, $generatedHttp);
        $this->callDynamic($service, $operation, $input, $endpointParameters, $dynamicHttp);

        self::assertSame(1, $generatedHttp->sendCallCount);
        self::assertSame(1, $dynamicHttp->sendCallCount);
        self::assertSame(
            self::wire($generatedHttp->getLastRequest()),
            self::wire($dynamicHttp->getLastRequest())
        );
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed> $generatedOptions
     * @param array<string, mixed> $endpointParameters
     * @param array<string, string> $headers
     */
    #[DataProvider('parityCases')]
    public function testDynamicAndGeneratedClientsParseTheSameResponse(
        string $service,
        string $operation,
        array $input,
        array $generatedOptions,
        array $endpointParameters,
        int $status,
        array $headers,
        string $body
    ): void
    {
        $generated = $this->callGenerated(
            $service,
            $operation,
            $input,
            $generatedOptions,
            (new MockHttpClient())->willReturn($body, $status, $headers)
        );
        $dynamic = $this->callDynamic(
            $service,
            $operation,
            $input,
            $endpointParameters,
            (new MockHttpClient())->willReturn($body, $status, $headers)
        );

        self::assertInstanceOf(SerializableStructInterface::class, $generated);
        $toArray = [$generated, 'toArray'];
        self::assertIsCallable($toArray);
        self::assertSame(
            $toArray(),
            self::structToArray($dynamic->asShape($generated::class))
        );
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, mixed> $generatedOptions
     * @param array<string, mixed> $endpointParameters
     * @param array<string, string> $headers
     */
    #[DataProvider('parityErrorCases')]
    public function testDynamicAndGeneratedClientsRaiseTheSameError(
        string $service,
        string $operation,
        array $input,
        array $generatedOptions,
        array $endpointParameters,
        int $status,
        array $headers,
        string $body,
        string $code
    ): void
    {
        $generated = $this->errorFrom(fn(): mixed => $this->callGenerated(
            $service,
            $operation,
            $input,
            $generatedOptions,
            (new MockHttpClient())->willReturn($body, $status, $headers)
        ));
        $dynamic = $this->errorFrom(fn(): mixed => $this->callDynamic(
            $service,
            $operation,
            $input,
            $endpointParameters,
            (new MockHttpClient())->willReturn($body, $status, $headers)
        ));

        self::assertSame($code, $generated->getAwsErrorCode());
        self::assertSame(
            self::errorSummary($generated),
            self::errorSummary($dynamic)
        );
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string, string> $headers
     */
    #[DataProvider('streamingOperations')]
    public function testDynamicAndGeneratedClientsStreamTheSameBody(
        string $operation,
        array $input,
        array $headers
    ): void
    {
        $generatedHttp = (new MockHttpClient())->willReturn('hello', 200, $headers);
        $dynamicHttp = (new MockHttpClient())->willReturn('hello', 200, $headers);

        $generated = $this->callGenerated('s3', $operation, $input, [], $generatedHttp);
        $dynamic = $this->callDynamic('s3', $operation, $input, [], $dynamicHttp);

        self::assertSame(1, $generatedHttp->sendCallCount);
        self::assertSame(1, $dynamicHttp->sendCallCount);
        self::assertSame(
            self::wire($generatedHttp->getLastRequest()),
            self::wire($dynamicHttp->getLastRequest())
        );
        self::assertInstanceOf(SerializableStructInterface::class, $generated);
        self::assertSame(
            self::streamsAsText(self::structToArray($generated)),
            self::streamsAsText(self::structToArray($dynamic->asShape($generated::class)))
        );
    }

    /**
     * @return iterable<string, array{string, array<string, mixed>, array<string, string>}>
     */
    public static function streamingOperations(): iterable
    {
        yield 'GetObject streams the response body' => [
            'GetObject',
            ['Bucket' => 'my-bucket', 'Key' => 'a.txt'],
            ['content-length' => '5']
        ];
        yield 'PutObject streams the request body' => [
            'PutObject',
            ['Bucket' => 'my-bucket', 'Key' => 'a.txt', 'Body' => 'hello'],
            ['etag' => '"abc"']
        ];
    }

    /**
     * Each row: service, operation, input, generated client options, dynamic
     * endpoint parameters, response status, headers and body.
     *
     * @return iterable<string, array{string, string, array<string, mixed>, array<string, mixed>, array<string, mixed>, int, array<string, string>, string}>
     */
    public static function parityCases(): iterable
    {
        $s3 = 'arn:aws:s3:us-west-2:123456789012:accesspoint:my-ap';
        $s3Headers = ['x-amz-request-id' => 'req-1', 'x-amz-id-2' => 'host-1'];
        $listing = '<ListBucketResult xmlns="http://s3.amazonaws.com/doc/2006-03-01/">'
            . '<Name>my-bucket</Name><Prefix>a/</Prefix><KeyCount>1</KeyCount>'
            . '<MaxKeys>10</MaxKeys><IsTruncated>false</IsTruncated>'
            . '<Contents><Key>a/b.txt</Key><Size>5</Size>'
            . '<StorageClass>STANDARD</StorageClass></Contents></ListBucketResult>';
        $headObject = ['etag' => '"abc"', 'content-length' => '5', 'content-type' => 'text/plain', ...$s3Headers];

        yield 's3 HeadObject virtual-host' => [
            's3', 'HeadObject', ['Bucket' => 'my-bucket', 'Key' => 'a/b.txt'],
            [], [], 200, $headObject, ''
        ];
        yield 's3 HeadObject access point ARN' => [
            's3', 'HeadObject', ['Bucket' => $s3, 'Key' => 'a/b.txt'],
            [], [], 200, $headObject, ''
        ];
        yield 's3 ListObjectsV2 virtual-host' => [
            's3', 'ListObjectsV2', ['Bucket' => 'my-bucket', 'Prefix' => 'a/', 'MaxKeys' => 10],
            [], [], 200, $s3Headers, $listing
        ];
        yield 's3 ListObjectsV2 path-style' => [
            's3', 'ListObjectsV2', ['Bucket' => 'my-bucket', 'Prefix' => 'a/', 'MaxKeys' => 10],
            ['forcePathStyle' => true], ['ForcePathStyle' => true], 200, $s3Headers, $listing
        ];
        yield 's3 ListObjectsV2 access point ARN' => [
            's3', 'ListObjectsV2', ['Bucket' => $s3],
            [], [], 200, $s3Headers, $listing
        ];
        yield 's3 DeleteObjects checksum' => [
            's3', 'DeleteObjects',
            ['Bucket' => 'my-bucket', 'Delete' => ['Objects' => [['Key' => 'a'], ['Key' => 'b']]]],
            [], [], 200, $s3Headers,
            '<DeleteResult xmlns="http://s3.amazonaws.com/doc/2006-03-01/">'
                . '<Deleted><Key>a</Key></Deleted><Deleted><Key>b</Key></Deleted></DeleteResult>'
        ];
        yield 's3 PutBucketTagging checksum' => [
            's3', 'PutBucketTagging',
            ['Bucket' => 'my-bucket', 'Tagging' => ['TagSet' => [['Key' => 'k', 'Value' => 'v']]]],
            [], [], 200, $s3Headers, ''
        ];
        yield 's3 CopyObject' => [
            's3', 'CopyObject',
            ['Bucket' => 'my-bucket', 'Key' => 'dst.txt', 'CopySource' => 'src-bucket/src.txt'],
            [], [], 200, $s3Headers,
            '<CopyObjectResult><ETag>"abc"</ETag>'
                . '<LastModified>2026-01-01T00:00:00.000Z</LastModified></CopyObjectResult>'
        ];

        $stsNs = 'https://sts.amazonaws.com/doc/2011-06-15/';
        $credentials = '<Credentials><AccessKeyId>ASIA</AccessKeyId><SecretAccessKey>s</SecretAccessKey>'
            . '<SessionToken>t</SessionToken><Expiration>2026-01-01T00:00:00Z</Expiration></Credentials>';
        yield 'sts GetCallerIdentity' => [
            'sts', 'GetCallerIdentity', [], [], [], 200, [],
            self::queryResponse($stsNs, 'GetCallerIdentity', '<Arn>arn:aws:iam::1:user/u</Arn><UserId>u</UserId><Account>1</Account>')
        ];
        yield 'sts AssumeRole' => [
            'sts', 'AssumeRole',
            [
                'RoleArn' => 'arn:aws:iam::123456789012:role/test',
                'RoleSessionName' => 'session',
                'DurationSeconds' => 900,
                'PolicyArns' => [['arn' => 'arn:aws:iam::aws:policy/ReadOnlyAccess']]
            ],
            [], [], 200, [],
            self::queryResponse($stsNs, 'AssumeRole', $credentials
                . '<AssumedRoleUser><AssumedRoleId>id</AssumedRoleId><Arn>arn:aws:sts::1:assumed-role/test/session</Arn></AssumedRoleUser>')
        ];
        yield 'sts GetSessionToken' => [
            'sts', 'GetSessionToken', ['DurationSeconds' => 900], [], [], 200, [],
            self::queryResponse($stsNs, 'GetSessionToken', $credentials)
        ];

        yield 'lambda GetFunction' => [
            'lambda', 'GetFunction', ['FunctionName' => 'my-function', 'Qualifier' => '1'], [], [], 200, [],
            '{"Configuration":{"FunctionName":"my-function","Runtime":"python3.12"},"Code":{"RepositoryType":"S3"}}'
        ];
        yield 'lambda ListFunctions' => [
            'lambda', 'ListFunctions', ['MaxItems' => 5, 'FunctionVersion' => 'ALL'], [], [], 200, [],
            '{"Functions":[{"FunctionName":"one"}],"NextMarker":"page-2"}'
        ];
        yield 'lambda DeleteFunction' => [
            'lambda', 'DeleteFunction', ['FunctionName' => 'my-function'], [], [], 204, [], ''
        ];

        $ec2Ns = 'http://ec2.amazonaws.com/doc/2016-11-15';
        yield 'ec2 DescribeRegions' => [
            'ec2', 'DescribeRegions', ['RegionNames' => ['us-west-2']], [], [], 200, [],
            '<DescribeRegionsResponse xmlns="' . $ec2Ns . '"><requestId>req-1</requestId><regionInfo>'
                . '<item><regionName>us-west-2</regionName><regionEndpoint>ec2.us-west-2.amazonaws.com</regionEndpoint>'
                . '<optInStatus>opt-in-not-required</optInStatus></item></regionInfo></DescribeRegionsResponse>'
        ];
        yield 'ec2 DescribeSecurityGroups' => [
            'ec2', 'DescribeSecurityGroups',
            ['GroupIds' => ['sg-1'], 'Filters' => [['Name' => 'vpc-id', 'Values' => ['vpc-1']]]],
            [], [], 200, [],
            '<DescribeSecurityGroupsResponse xmlns="' . $ec2Ns . '"><requestId>req-1</requestId><securityGroupInfo>'
                . '<item><groupId>sg-1</groupId><groupName>default</groupName><vpcId>vpc-1</vpcId></item>'
                . '</securityGroupInfo></DescribeSecurityGroupsResponse>'
        ];
        yield 'ec2 CreateTags' => [
            'ec2', 'CreateTags',
            ['Resources' => ['i-1'], 'Tags' => [['Key' => 'k', 'Value' => 'v']]],
            [], [], 200, [],
            '<CreateTagsResponse xmlns="' . $ec2Ns . '"><requestId>req-1</requestId><return>true</return></CreateTagsResponse>'
        ];

        $sso = '{"roleCredentials":{"accessKeyId":"AKID","secretAccessKey":"s","sessionToken":"t","expiration":1767225600000}}';
        yield 'sso GetRoleCredentials' => [
            'sso', 'GetRoleCredentials', ['roleName' => 'role', 'accountId' => '123456789012', 'accessToken' => 'token'],
            [], [], 200, [], $sso
        ];
        yield 'sso ListAccounts' => [
            'sso', 'ListAccounts', ['accessToken' => 'token', 'maxResults' => 1], [], [], 200, [],
            '{"accountList":[{"accountId":"123456789012","accountName":"one"}],"nextToken":"page-2"}'
        ];
        yield 'sso Logout' => [
            'sso', 'Logout', ['accessToken' => 'token'], [], [], 200, [], ''
        ];

        yield 'sso-oidc RegisterClient' => [
            'sso-oidc', 'RegisterClient', ['clientName' => 'client', 'clientType' => 'public', 'scopes' => ['sso:account:access']],
            [], [], 200, [],
            '{"clientId":"id","clientSecret":"secret","clientIdIssuedAt":1,"clientSecretExpiresAt":2}'
        ];
        yield 'sso-oidc CreateToken' => [
            'sso-oidc', 'CreateToken',
            ['clientId' => 'id', 'clientSecret' => 'secret', 'grantType' => 'refresh_token', 'refreshToken' => 'rt'],
            [], [], 200, [],
            '{"accessToken":"a","tokenType":"Bearer","expiresIn":3600,"refreshToken":"rt2"}'
        ];
        yield 'sso-oidc StartDeviceAuthorization' => [
            'sso-oidc', 'StartDeviceAuthorization',
            ['clientId' => 'id', 'clientSecret' => 'secret', 'startUrl' => 'https://example.awsapps.com/start'],
            [], [], 200, [],
            '{"deviceCode":"d","userCode":"u","verificationUri":"https://x","expiresIn":600,"interval":5}'
        ];

        yield 'sesv2 GetAccount' => [
            'sesv2', 'GetAccount', [], [], [], 200, [],
            '{"ProductionAccessEnabled":true,"SendingEnabled":true,"SendQuota":{"Max24HourSend":200.0}}'
        ];
        yield 'sesv2 GetEmailIdentity' => [
            'sesv2', 'GetEmailIdentity', ['EmailIdentity' => 'a@example.com'], [], [], 200, [],
            '{"IdentityType":"EMAIL_ADDRESS","VerifiedForSendingStatus":true}'
        ];
        yield 'sesv2 SendEmail' => [
            'sesv2', 'SendEmail',
            [
                'FromEmailAddress' => 'a@example.com',
                'Destination' => ['ToAddresses' => ['b@example.com']],
                'Content' => ['Simple' => [
                    'Subject' => ['Data' => 'hi'],
                    'Body' => ['Text' => ['Data' => 'body']]
                ]]
            ],
            [], [], 200, [], '{"MessageId":"msg-1"}'
        ];

        $json10 = ['content-type' => 'application/x-amz-json-1.0'];
        $queue = 'https://sqs.us-west-2.amazonaws.com/123456789012/my-queue';
        yield 'sqs SendMessage' => [
            'sqs', 'SendMessage', ['QueueUrl' => $queue, 'MessageBody' => 'hello', 'DelaySeconds' => 1],
            [], [], 200, $json10, '{"MessageId":"msg-1","MD5OfMessageBody":"abc"}'
        ];
        yield 'sqs ReceiveMessage' => [
            'sqs', 'ReceiveMessage', ['QueueUrl' => $queue, 'MaxNumberOfMessages' => 1],
            [], [], 200, $json10,
            '{"Messages":[{"MessageId":"msg-1","ReceiptHandle":"rh-1","Body":"hello"}]}'
        ];
        yield 'sqs GetQueueUrl' => [
            'sqs', 'GetQueueUrl', ['QueueName' => 'my-queue'], [], [], 200, $json10,
            '{"QueueUrl":"' . $queue . '"}'
        ];

        $iamNs = 'https://iam.amazonaws.com/doc/2010-05-08/';
        $user = '<User><Path>/</Path><UserName>alice</UserName><UserId>AIDA</UserId>'
            . '<Arn>arn:aws:iam::123456789012:user/alice</Arn><CreateDate>2026-01-01T00:00:00Z</CreateDate></User>';
        yield 'iam GetUser' => [
            'iam', 'GetUser', ['UserName' => 'alice'], [], [], 200, [],
            self::queryResponse($iamNs, 'GetUser', $user)
        ];
        yield 'iam CreateUser' => [
            'iam', 'CreateUser',
            ['UserName' => 'alice', 'Path' => '/dev/', 'Tags' => [['Key' => 'k', 'Value' => 'v']]],
            [], [], 200, [],
            self::queryResponse($iamNs, 'CreateUser', $user)
        ];
        yield 'iam ListUsers' => [
            'iam', 'ListUsers', ['MaxItems' => 1], [], [], 200, [],
            self::queryResponse(
                $iamNs,
                'ListUsers',
                '<Users><member><Path>/</Path><UserName>alice</UserName><UserId>AIDA</UserId>'
                    . '<Arn>arn:aws:iam::123456789012:user/alice</Arn>'
                    . '<CreateDate>2026-01-01T00:00:00Z</CreateDate></member></Users>'
                    . '<IsTruncated>true</IsTruncated><Marker>page-2</Marker>'
            )
        ];

        $snsNs = 'http://sns.amazonaws.com/doc/2010-03-31/';
        yield 'sns Publish' => [
            'sns', 'Publish',
            [
                'TopicArn' => 'arn:aws:sns:us-west-2:123456789012:topic',
                'Message' => 'hi',
                'MessageAttributes' => ['k' => ['DataType' => 'String', 'StringValue' => 'v']]
            ],
            [], [], 200, [],
            self::queryResponse($snsNs, 'Publish', '<MessageId>msg-1</MessageId>')
        ];
        yield 'sns CreateTopic' => [
            'sns', 'CreateTopic', ['Name' => 'topic', 'Tags' => [['Key' => 'k', 'Value' => 'v']]],
            [], [], 200, [],
            self::queryResponse($snsNs, 'CreateTopic', '<TopicArn>arn:aws:sns:us-west-2:123456789012:topic</TopicArn>')
        ];
        yield 'sns ListTopics' => [
            'sns', 'ListTopics', [], [], [], 200, [],
            self::queryResponse(
                $snsNs,
                'ListTopics',
                '<Topics><member><TopicArn>arn:aws:sns:us-west-2:123456789012:topic</TopicArn></member></Topics>'
            )
        ];
    }

    /**
     * Each row: the parity row fields, then the expected error code.
     *
     * @return iterable<string, array{string, string, array<string, mixed>, array<string, mixed>, array<string, mixed>, int, array<string, string>, string, string}>
     */
    public static function parityErrorCases(): iterable
    {
        $s3Headers = ['x-amz-request-id' => 'req-1', 'x-amz-id-2' => 'host-1'];
        $s3Error = static fn(string $code): string => "<Error><Code>{$code}</Code>"
            . '<Message>m</Message><RequestId>req-9</RequestId><HostId>host-9</HostId></Error>';

        yield 's3 ListObjectsV2 NoSuchBucket (modeled)' => [
            's3', 'ListObjectsV2', ['Bucket' => 'my-bucket'], [], [], 404, $s3Headers,
            $s3Error('NoSuchBucket'), 'NoSuchBucket'
        ];
        yield 's3 ListObjectsV2 NoSuchBucket path-style' => [
            's3', 'ListObjectsV2', ['Bucket' => 'my-bucket'],
            ['forcePathStyle' => true], ['ForcePathStyle' => true], 404, $s3Headers,
            $s3Error('NoSuchBucket'), 'NoSuchBucket'
        ];
        yield 's3 CopyObject AccessDenied in a 200 response' => [
            's3', 'CopyObject',
            ['Bucket' => 'my-bucket', 'Key' => 'dst.txt', 'CopySource' => 'src-bucket/src.txt'],
            [], [], 200, $s3Headers, $s3Error('AccessDenied'), 'AccessDenied'
        ];
        yield 's3 HeadObject access point ARN with an empty 404' => [
            's3', 'HeadObject',
            ['Bucket' => 'arn:aws:s3:us-west-2:123456789012:accesspoint:my-ap', 'Key' => 'k'],
            [], [], 404, $s3Headers, '', 'NotFound'
        ];

        $stsNs = 'https://sts.amazonaws.com/doc/2011-06-15/';
        yield 'sts AssumeRole ExpiredTokenException' => [
            'sts', 'AssumeRole', ['RoleArn' => 'arn:aws:iam::1:role/r', 'RoleSessionName' => 's'],
            [], [], 400, [], self::queryError($stsNs, 'ExpiredTokenException', 'gone'),
            'ExpiredTokenException'
        ];
        yield 'lambda GetFunction ResourceNotFoundException' => [
            'lambda', 'GetFunction', ['FunctionName' => 'missing'], [], [], 404,
            ['x-amzn-errortype' => 'ResourceNotFoundException', 'x-amzn-requestid' => 'req-1'],
            '{"Type":"User","Message":"Function not found"}', 'ResourceNotFoundException'
        ];
        yield 'ec2 DescribeSecurityGroups InvalidGroup.NotFound' => [
            'ec2', 'DescribeSecurityGroups', ['GroupIds' => ['sg-1']], [], [], 400, [],
            '<Response><Errors><Error><Code>InvalidGroup.NotFound</Code><Message>missing</Message>'
                . '</Error></Errors><RequestID>req-1</RequestID></Response>',
            'InvalidGroup.NotFound'
        ];
        yield 'sso GetRoleCredentials ResourceNotFoundException' => [
            'sso', 'GetRoleCredentials', ['roleName' => 'r', 'accountId' => '1', 'accessToken' => 't'],
            [], [], 404, ['x-amzn-errortype' => 'ResourceNotFoundException'],
            '{"message":"no such role"}', 'ResourceNotFoundException'
        ];
        yield 'sso-oidc CreateToken InvalidClientException' => [
            'sso-oidc', 'CreateToken',
            ['clientId' => 'id', 'clientSecret' => 's', 'grantType' => 'refresh_token', 'refreshToken' => 'rt'],
            [], [], 401, ['x-amzn-errortype' => 'InvalidClientException'],
            '{"error":"invalid_client","error_description":"bad client"}', 'InvalidClientException'
        ];
        yield 'sesv2 GetEmailIdentity NotFoundException' => [
            'sesv2', 'GetEmailIdentity', ['EmailIdentity' => 'missing@example.com'], [], [], 404,
            ['x-amzn-errortype' => 'NotFoundException'], '{"message":"not found"}', 'NotFoundException'
        ];
        yield 'sqs ReceiveMessage QueueDoesNotExist' => [
            'sqs', 'ReceiveMessage', ['QueueUrl' => 'https://sqs.us-west-2.amazonaws.com/123456789012/q'],
            [], [], 400,
            [
                'content-type' => 'application/x-amz-json-1.0',
                'x-amzn-query-error' => 'AWS.SimpleQueueService.NonExistentQueue;Sender',
                'x-amzn-requestid' => 'req-1'
            ],
            '{"__type":"com.amazonaws.sqs#QueueDoesNotExist","message":"no queue"}',
            'AWS.SimpleQueueService.NonExistentQueue'
        ];
        yield 'iam GetUser NoSuchEntity' => [
            'iam', 'GetUser', ['UserName' => 'missing'], [], [], 404, [],
            self::queryError('https://iam.amazonaws.com/doc/2010-05-08/', 'NoSuchEntity', 'missing'),
            'NoSuchEntity'
        ];
        yield 'sns GetTopicAttributes NotFound' => [
            'sns', 'GetTopicAttributes', ['TopicArn' => 'arn:aws:sns:us-west-2:123456789012:t'],
            [], [], 404, [],
            self::queryError('http://sns.amazonaws.com/doc/2010-03-31/', 'NotFound', 'missing'),
            'NotFound'
        ];
    }

    /** @var array<string, SmithyModel> */
    private static array $parityModels = [];

    /**
     * Call an operation on the generated client and return its output.
     *
     * @param array<string, mixed> $input
     * @param array<string, mixed> $options Generated client config options.
     */
    private function callGenerated(
        string $service,
        string $operation,
        array $input,
        array $options,
        MockHttpClient $http
    ): object
    {
        $arguments = [
            'region' => 'us-west-2',
            'credentials' => new AwsCredentials('AKID', 'SECRET'),
            'httpClient' => $http,
            ...$options
        ];
        $client = TemporaryAwsEnvironment::run(
            static fn(): object => match ($service) {
                's3' => new S3Client(new S3ClientConfig(...$arguments)),
                'sts' => new StsClient(new StsClientConfig(...$arguments)),
                'lambda' => new LambdaClient(new LambdaClientConfig(...$arguments)),
                'ec2' => new Ec2Client(new Ec2ClientConfig(...$arguments)),
                'sso' => new SsoClient(new SsoClientConfig(...$arguments)),
                'sso-oidc' => new SsoOidcClient(new SsoOidcClientConfig(...$arguments)),
                'sesv2' => new Sesv2Client(new Sesv2ClientConfig(...$arguments)),
                'sqs' => new SqsClient(new SqsClientConfig(...$arguments)),
                'iam' => new IamClient(new IamClientConfig(...$arguments)),
                'sns' => new SnsClient(new SnsClientConfig(...$arguments)),
                default => throw new \InvalidArgumentException(
                    "Unknown service {$service}."
                )
            }
        );

        $method = new \ReflectionMethod($client, \lcfirst($operation));
        $type = $method->getParameters()[0]->getType();
        self::assertInstanceOf(\ReflectionNamedType::class, $type);
        $fromArray = [$type->getName(), 'fromArray'];
        self::assertIsCallable($fromArray);
        $output = $method->invoke($client, $fromArray($input));
        self::assertIsObject($output);

        return $output;
    }

    /**
     * Call an operation on a dynamic client built from the service model.
     *
     * @param array<string, mixed> $input
     * @param array<string, mixed> $endpointParameters
     */
    private function callDynamic(
        string $service,
        string $operation,
        array $input,
        array $endpointParameters,
        MockHttpClient $http
    ): StructDocument
    {
        $model = self::parityModel($service);
        $client = TemporaryAwsEnvironment::run(
            static fn(): AwsDynamicClient => AwsDynamicClient::create(
                model: $model,
                httpClient: $http,
                endpointParameters: $endpointParameters,
                region: 'us-west-2',
                credentials: new AwsCredentials('AKID', 'SECRET')
            )
        );

        return $client->call($operation, $input);
    }

    /**
     * Load a service model from the aws-models checkout, or skip the test
     * when the checkout is missing.
     *
     * Set AWS_MODELS_DIR to the checkout. It defaults to ../aws-models, the
     * directory `make generate-services` reads.
     */
    private static function parityModel(string $service): SmithyModel
    {
        if (isset(self::$parityModels[$service])) {
            return self::$parityModels[$service];
        }

        $directory = \getenv('AWS_MODELS_DIR') ?: \dirname(__DIR__, 3) . '/../aws-models';
        $path = "{$directory}/{$service}/smithy/model.json";
        if (!\is_file($path)) {
            self::markTestSkipped("Service model {$path} is missing; set AWS_MODELS_DIR.");
        }

        return self::$parityModels[$service] = SmithyModel::fromFile($path);
    }

    /**
     * Describe a request without its volatile parts.
     *
     * The signature is left out because it depends on the clock. Members
     * serialize in the order of the caller's array on the dynamic client and
     * in model order on generated clients, so the body is compared with its
     * members sorted, and a payload hash that matches the body is compared
     * as "hash of body".
     *
     * @return array{method: string, url: string, headers: array<string, string>, body: string}
     */
    private static function wire(?RequestInterface $request): array
    {
        self::assertNotNull($request);
        $rawBody = (string) $request->getBody();
        $headers = [];
        foreach ($request->getHeaders() as $name => $values) {
            $name = \strtolower((string) $name);
            if (\in_array($name, self::VOLATILE_HEADERS, true)) {
                continue;
            }
            $value = \implode(',', $values);
            if ($name === 'authorization') {
                $value = (string) \preg_replace(
                    ['/Signature=[0-9a-f]+/', '/Credential=([^\/]+)\/\d{8}\//'],
                    ['Signature=*', 'Credential=$1/*/'],
                    $value
                );
            } elseif ($name === 'x-amz-content-sha256'
                && $value === \hash('sha256', $rawBody)
            ) {
                $value = 'sha256(body)';
            }
            $headers[$name] = $value;
        }
        \ksort($headers);

        return [
            'method' => $request->getMethod(),
            'url' => (string) $request->getUri(),
            'headers' => $headers,
            'body' => self::sortedBody(
                $request->getHeaderLine('content-type'),
                $rawBody
            )
        ];
    }

    /**
     * Return a JSON or form body with its members in sorted order.
     */
    private static function sortedBody(string $contentType, string $body): string
    {
        if (\str_contains($contentType, 'json')) {
            $decoded = \json_decode($body, true);

            return \is_array($decoded)
                ? (string) \json_encode(self::sortedMembers($decoded))
                : $body;
        }
        if (\str_contains($contentType, 'x-www-form-urlencoded')) {
            $pairs = \explode('&', $body);
            \sort($pairs);

            return \implode('&', $pairs);
        }

        return $body;
    }

    /**
     * @param array<mixed> $value
     *
     * @return array<mixed>
     */
    private static function sortedMembers(array $value): array
    {
        foreach ($value as $key => $member) {
            if (\is_array($member)) {
                $value[$key] = self::sortedMembers($member);
            }
        }
        if (!\array_is_list($value)) {
            \ksort($value);
        }

        return $value;
    }

    /**
     * @return array<string, mixed>
     */
    private static function structToArray(object $struct): array
    {
        $toArray = [$struct, 'toArray'];
        self::assertIsCallable($toArray);
        $array = $toArray();
        self::assertIsArray($array);

        return $array;
    }

    /**
     * Replace each stream member with its text, so that a streamed body
     * compares by its content.
     *
     * @param array<string, mixed> $members
     *
     * @return array<string, mixed>
     */
    private static function streamsAsText(array $members): array
    {
        foreach ($members as $name => $member) {
            if ($member instanceof StreamInterface) {
                $members[$name] = (string) $member;
            }
        }

        return $members;
    }

    /**
     * @param callable(): mixed $call
     */
    private function errorFrom(callable $call): ApiException&AwsErrorInterface
    {
        try {
            $call();
        } catch (ApiException $error) {
            self::assertInstanceOf(AwsErrorInterface::class, $error);

            return $error;
        }
        self::fail('Expected the call to fail with an AWS error.');
    }

    /**
     * @return array<string, mixed>
     */
    private static function errorSummary(ApiException&AwsErrorInterface $error): array
    {
        return [
            'code' => $error->getAwsErrorCode(),
            'message' => $error->getMessage(),
            'requestId' => $error->getAwsRequestId(),
            'status' => $error->getHttpStatusCode(),
            'extendedRequestId' => $error instanceof AwsExtendedRequestIdInterface
                ? $error->getExtendedRequestId()
                : null,
            'fault' => $error->fault,
            'retrySafety' => $error->getRetrySafety()
        ];
    }

    private static function queryResponse(
        string $namespace,
        string $operation,
        string $result
    ): string
    {
        return "<{$operation}Response xmlns=\"{$namespace}\">"
            . "<{$operation}Result>{$result}</{$operation}Result>"
            . '<ResponseMetadata><RequestId>req-1</RequestId></ResponseMetadata>'
            . "</{$operation}Response>";
    }

    private static function queryError(
        string $namespace,
        string $code,
        string $message
    ): string
    {
        return "<ErrorResponse xmlns=\"{$namespace}\"><Error><Type>Sender</Type>"
            . "<Code>{$code}</Code><Message>{$message}</Message></Error>"
            . '<RequestId>req-1</RequestId></ErrorResponse>';
    }
}
