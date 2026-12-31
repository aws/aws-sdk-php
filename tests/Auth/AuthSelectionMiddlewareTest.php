<?php

namespace Aws\Test\Auth;

use Aws\Api\Service;
use Aws\Auth\AuthSelectionMiddleware;
use Aws\Auth\AuthSchemeResolver;
use Aws\Auth\Exception\UnresolvedAuthSchemeException;
use Aws\AwsClient;
use Aws\CommandInterface;
use Aws\Credentials\Credentials;
use Aws\Identity\AwsCredentialIdentity;
use Aws\Identity\BearerTokenIdentity;
use Aws\Middleware;
use Aws\MockHandler;
use Aws\Result;
use GuzzleHttp\Promise;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use GuzzleHttp\Promise\PromiseInterface;

#[CoversClass(AuthSelectionMiddleware::class)]
class AuthSelectionMiddlewareTest extends TestCase
{
    #[DataProvider('resolvesAuthSchemeWithoutCRTProvider')]
    public function testResolvesAuthSchemeWithoutCRT(
        array $serviceAuth,
        array $operationAuth,
        string $expected,
        $unsignedPayload = null
    ): void
    {
        if (extension_loaded('awscrt')) {
            $this->markTestSkipped();
        }

        $nextHandler = function (CommandInterface $command) use ($expected): void {
            $this->assertEquals($expected, $command['@context']['signature_version']);
        };
        $credentialProvider = function (): PromiseInterface {
            return Promise\Create::promiseFor(
                $this->createMock(AwsCredentialIdentity::class)
            );
        };
        $authResolver = new AuthSchemeResolver($credentialProvider);
        $service = $this->generateTestService($serviceAuth, $operationAuth, $unsignedPayload);
        $client = $this->generateTestClient($service);
        $command = $client->getCommand('fooOperation', ['FooParam' => 'bar']);

        $middleware = new AuthSelectionMiddleware($nextHandler, $authResolver, $service);

        if ($expected === 'error') {
            $this->expectException(UnresolvedAuthSchemeException::class);
            $this->expectExceptionMessage(
               'The aws-crt-php extension and AWS credentials are required to use Signature V4A'
            );
        }
        $middleware($command);
    }

    public static function resolvesAuthSchemeWithoutCRTProvider(): array
    {
        return [
            [
                ['aws.auth#sigv4', 'aws.auth#sigv4a'],
                [],
                'v4',
            ],
            [
                ['aws.auth#sigv4a', 'aws.auth#sigv4'],
                [],
                'v4'
            ],
            [
                ['aws.auth#sigv4', 'aws.auth#sigv4a'],
                ['aws.auth#sigv4a', 'aws.auth#sigv4'],
                'v4'
            ],
            [
                ['aws.auth#sigv4', 'aws.auth#sigv4a'],
                ['aws.auth#sigv4a', 'aws.auth#sigv4'],
                'v4-unsigned-body',
                true
            ],
            [
                ['aws.auth#sigv4', 'aws.auth#sigv4a'],
                ['smithy.api#noAuth'],
                'anonymous'
            ],
        ];
    }

    #[DataProvider('resolvesAuthSchemeWithCRTProvider')]
    public function testResolvesAuthSchemeWithCRT(
        array $serviceAuth,
        array $operationAuth,
        string $expected,
        $unsignedPayload = null
    ): void
    {
        if (!extension_loaded('awscrt')) {
            $this->markTestSkipped();
        }

        $nextHandler = function (CommandInterface $command) use ($expected): void {
            $this->assertEquals($expected, $command['@context']['signature_version']);
        };
        $service = $this->generateTestService($serviceAuth, $operationAuth, $unsignedPayload);
        $credentialProvider = function (): PromiseInterface {
            return Promise\Create::promiseFor(
                $this->createMock(AwsCredentialIdentity::class)
            );
        };
        $authResolver = new AuthSchemeResolver($credentialProvider);
        $client = $this->generateTestClient($service);
        $command = $client->getCommand('fooOperation', ['FooParam' => 'bar']);

        $middleware = new AuthSelectionMiddleware($nextHandler, $authResolver, $service);

        $middleware($command);
    }

    public static function resolvesAuthSchemeWithCRTProvider(): array
    {
        return [
            [
                ['aws.auth#sigv4', 'aws.auth#sigv4a'],
                [],
                'v4'
            ],
            [
                ['aws.auth#sigv4a', 'aws.auth#sigv4'],
                [],
                'v4a'
            ],
            [
                ['aws.auth#sigv4'],
                ['aws.auth#sigv4a'],
                'v4a'
            ],
            [
                ['aws.auth#sigv4', 'aws.auth#sigv4a'],
                ['smithy.api#noAuth'],
                'anonymous'
            ],
            [
                ['aws.auth#sigv4a'],
                ['aws.auth#sigv4'],
                'v4-unsigned-body',
                true
            ]
        ];
    }

    #[DataProvider('resolvesBearerAuthSchemeProvider')]
    public function testResolvesBearerAuthScheme(
        array $serviceAuth,
        array $operationAuth,
        $identity,
        string $expected
    ): void{
        // Normalize token provider
        $tokenProvider = $identity === null
            ? null
            : function () use ($identity): PromiseInterface {
                return Promise\Create::promiseFor(
                    $this->createMock($identity)
                );
        };
        $nextHandler = function (CommandInterface $command) use ($expected): void {
            $this->assertEquals($expected, $command['@context']['signature_version']);
        };
        $credentialProvider = function (): PromiseInterface {
            return Promise\Create::promiseFor(
                $this->createMock(AwsCredentialIdentity::class)
            );
        };
        $authResolver = new AuthSchemeResolver($credentialProvider, $tokenProvider);
        $service = $this->generateTestService($serviceAuth, $operationAuth);
        $client = $this->generateTestClient($service);
        $command = $client->getCommand('fooOperation', ['FooParam' => 'bar']);

        $middleware = new AuthSelectionMiddleware($nextHandler, $authResolver, $service);

        if ($expected === 'error') {
            $this->expectException(UnresolvedAuthSchemeException::class);
            $this->expectExceptionMessage(
                'Could not resolve an authentication scheme: Bearer token credentials must be provided to use Bearer authentication'
            );
        }

        $middleware($command);
    }

    public static function resolvesBearerAuthSchemeProvider(): array
    {
        return [
            [
                ['smithy.api#httpBearerAuth', 'aws.auth#sigv4'],
                [],
                BearerTokenIdentity::class,
                'bearer'
            ],
            [
                ['smithy.api#httpBearerAuth', 'aws.auth#sigv4'],
                [],
                null,
                'v4'
            ],
            [
                ['aws.auth#sigv4', 'aws.auth#sigv4a'],
                ['smithy.api#httpBearerAuth'],
                BearerTokenIdentity::class,
                'bearer'
            ]
        ];
    }

    public function testCommandOverrideResolver(): void
    {
        $nextHandler = function (CommandInterface $command): void {
            $this->assertEquals('v4', $command['@context']['signature_version']);
        };
        $service = $this->generateTestService(['v4'], []);
        $credentialProvider = function (): PromiseInterface {
            return Promise\Create::promiseFor(
                $this->createMock(AwsCredentialIdentity::class)
            );
        };
        $authResolver = new AuthSchemeResolver($credentialProvider, null, ['notanauthscheme' => 'foo']);
        $client = $this->generateTestClient($service);
        $command = $client->getCommand('fooOperation', ['FooParam' => 'bar']);
        $command['@context']['auth_scheme_resolver'] = new AuthSchemeResolver($credentialProvider);

        $middleware = new AuthSelectionMiddleware($nextHandler, $authResolver, $service);

        $middleware($command);
    }

    public function testMiddlewareAppliedAtInitialization(): void
    {
        $service = $this->generateTestService([], []);
        $client = $this->generateTestClient($service);
        $list = $client->getHandlerList();
        $this->assertStringContainsString('auth-selection', $list->__toString());
    }

    private function generateTestClient(Service $service, $args = [])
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
                    'handler' => new MockHandler([new Result([])])
                ],
                $args
            )
        );
    }

    private function generateTestService($serviceAuth, $operationAuth, $unsignedPayload = false)
    {
        return new Service(
            [
                'metadata' => [
                    "protocol" => "json",
                    "apiVersion" => "1989-08-05",
                    "jsonVersion" => "1.1",
                    "auth" => $serviceAuth
                ],
                'operations' => [
                    'FooOperation' => [
                        'http' => [
                            'requestUri' => '/',
                            'httpMethod' => 'POST'
                        ],
                        'input' => [
                            'type' => 'structure',
                            'members' => [
                                'FooParam' => [
                                    'type' => 'string',
                                ],
                            ]
                        ],
                        'auth' => $operationAuth,
                        'unsignedpayload' => $unsignedPayload
                    ],
                ]
            ],
            function (): array { return []; }
        );
    }

    /**
     * Test auth select is done based on user's provided auth schemes.
     */
    #[DataProvider('authSelectionBasedOnUserPreferenceProvider')]
    public function testAuthSelectionBasedOnUserPreference(
        array $supportedAuthSchemes,
        ?array $serviceAuthSchemes,
        ?array $operationAuthSchemes,
        ?array $userPreferredAuthSchemes,
        string $expected,
    ): void
    {
        if (!extension_loaded('awscrt') && $expected === 'v4a') {
            $this->markTestSkipped(
                "The awscrt extension is required to run this test."
            );
        }

        $nextHandler = function (CommandInterface $command) use ($expected): void {
            $this->assertEquals(
                $expected,
                $command['@context']['signature_version']
            );
        };
        $credentialProvider = function (): PromiseInterface {
            return Promise\Create::promiseFor(
                $this->createMock(AwsCredentialIdentity::class)
            );
        };
        $authResolver = new AuthSchemeResolver(
            $credentialProvider,
            null,
            $supportedAuthSchemes,
        );
        $service = $this->generateTestService(
            $serviceAuthSchemes,
            $operationAuthSchemes,
        );
        $client = $this->generateTestClient($service);
        $command = $client->getCommand(
            'fooOperation',
            ['FooParam' => 'bar']
        );

        $middleware = new AuthSelectionMiddleware(
            $nextHandler,
            $authResolver,
            $service,
            $userPreferredAuthSchemes,
        );

        $middleware($command);
    }

    public static function authSelectionBasedOnUserPreferenceProvider(): \Generator
    {
        $cases = [
            'user_auth_scheme_preferred_none' => [
                'supported_auth_schemes' => [
                    'aws.auth#sigv4' => 'v4',
                    'aws.auth#sigv4a' => 'v4a',
                ],
                'service_auth_schemes' => [
                    'aws.auth#sigv4', 'aws.auth#sigv4a'
                ],
                'operation_auth_schemes' => null,
                'user_preferred_auth_schemes' => null,
                'expected' => 'v4',
            ],
            'user_auth_scheme_preferred_sigv4a_1' => [
                'supported_auth_schemes' => [
                    'aws.auth#sigv4' => 'v4',
                    'aws.auth#sigv4a' => 'v4a',
                ],
                'service_auth_schemes' => [
                    'aws.auth#sigv4', 'aws.auth#sigv4a'
                ],
                'operation_auth_schemes' => null,
                'user_preferred_auth_schemes' => [
                    'aws.auth#sigv4a'
                ],
                'expected' => 'v4a',
            ],
            'user_auth_scheme_preferred_sigv4a_2' => [
                'supported_auth_schemes' => [
                    'aws.auth#sigv4' => 'v4',
                    'aws.auth#sigv4a' => 'v4a',
                ],
                'service_auth_schemes' => [
                    'aws.auth#sigv4', 'aws.auth#sigv4a'
                ],
                'operation_auth_schemes' => null,
                'user_preferred_auth_schemes' => [
                    'aws.auth#sigv4a', 'aws.auth#sigv4'
                ],
                'expected' => 'v4a',
            ],
            'user_auth_scheme_preferred_sigv4_1' => [
                'supported_auth_schemes' => [
                    'aws.auth#sigv4' => 'v4',
                    'aws.auth#sigv4a' => 'v4a',
                ],
                'service_auth_schemes' => [
                    'aws.auth#sigv4'
                ],
                'operation_auth_schemes' => null,
                'user_preferred_auth_schemes' => [
                    'aws.auth#sigv4a'
                ],
                'expected' => 'v4',
            ],
            'user_auth_scheme_preferred_sigv4_2' => [
                'supported_auth_schemes' => [
                    'aws.auth#sigv4' => 'v4',
                    'aws.auth#sigv4a' => 'v4a',
                ],
                'service_auth_schemes' => [
                    'aws.auth#sigv4', 'aws.auth#sigv4a'
                ],
                'operation_auth_schemes' => [
                    'aws.auth#sigv4'
                ],
                'user_preferred_auth_schemes' => [
                    'aws.auth#sigv4a'
                ],
                'expected' => 'v4',
            ],
            'user_auth_scheme_preferred_sigv4_3' => [
                'supported_auth_schemes' => [
                    'aws.auth#sigv4' => 'v4',
                ],
                'service_auth_schemes' => [
                    'aws.auth#sigv4', 'aws.auth#sigv4a'
                ],
                'operation_auth_schemes' => null,
                'user_preferred_auth_schemes' => [
                    'aws.auth#sigv4a'
                ],
                'expected' => 'v4',
            ],
            'user_auth_scheme_preferred_sigv4_4' => [
                'supported_auth_schemes' => [
                    'aws.auth#sigv4' => 'v4',
                    'aws.auth#sigv4a' => 'v4a',
                ],
                'service_auth_schemes' => [
                    'aws.auth#sigv4', 'aws.auth#sigv4a'
                ],
                'operation_auth_schemes' => null,
                'user_preferred_auth_schemes' => [
                    'aws.auth#sigv3'
                ],
                'expected' => 'v4',
            ],
        ];

        foreach ($cases as $key => $case) {
            yield $key => $case;
        }
    }

    public function testAuthSchemePreferenceClientConfig(): void
    {
        $credentialProvider = function (): PromiseInterface {
            return Promise\Create::promiseFor(
                new Credentials('foo', 'bar', 'baz')
            );
        };
        $service = $this->generateTestService(
            ['aws.auth#sigv4a', 'aws.auth#sigv4'],
            null,
        );
        $client = $this->generateTestClient($service, [
            'credentials' => $credentialProvider,
            'auth_scheme_preference' => 'aws.auth#sigv4, aws.auth#sigv4a'
        ]);
        $middleware = Middleware::tap(function ($cmd, $req): void {
            $this->assertSame('v4', $cmd['@context']['signature_version']);
        });
        $client->getHandlerList()->prependSign($middleware, 'assert-order');

        $command = $client->getCommand(
            'fooOperation',
            ['FooParam' => 'bar']
        );

        $client->execute($command);
    }

    public static function credentialFailureClientProvider(): array
    {
        return [
            'sigv4 operation' => [\Aws\Sqs\SqsClient::class, 'listQueues', []],
            'noAuth operation' => [\Aws\Sts\StsClient::class, 'assumeRoleWithWebIdentity', [
                'RoleArn' => 'arn:aws:iam::123456789012:role/role',
                'RoleSessionName' => 'session',
                'WebIdentityToken' => 'tokentoken',
            ]],
        ];
    }

    #[DataProvider('credentialFailureClientProvider')]
    public function testFetchesCredentialsOnceDuringSelectionWhenTheyFail(
        string $clientClass,
        string $operation,
        array $args
    ): void
    {
        $calls = 0;
        $error = new \Aws\Exception\CredentialsException('no creds');
        $client = new $clientClass([
            'region' => 'us-east-1',
            'credentials' => function () use (&$calls, $error): PromiseInterface {
                $calls++;
                return Promise\Create::rejectionFor($error);
            },
            'http_handler' => function (): void {
                $this->fail('No request should be sent.');
            },
        ]);

        try {
            $client->{$operation}($args);
            $this->fail('Expected a CredentialsException.');
        } catch (\Aws\Exception\CredentialsException $e) {
            $this->assertSame($error, $e);
        }
        // Once during auth selection, once more when signing.
        $this->assertSame(2, $calls);
    }

    public function testSignerRetriesCredentialsThatFailedDuringSelection(): void
    {
        // Metadata providers such as IMDS can fail the first fetch and
        // succeed on the next one, so signing must ask again.
        $calls = 0;
        $client = new \Aws\Sqs\SqsClient([
            'region' => 'us-east-1',
            'credentials' => function () use (&$calls) {
                return ++$calls === 1
                    ? Promise\Create::rejectionFor(
                        new \Aws\Exception\CredentialsException('not yet')
                    )
                    : Promise\Create::promiseFor(new Credentials('foo', 'bar'));
            },
            'http_handler' => function ($request): PromiseInterface {
                $this->assertStringContainsString(
                    'Credential=foo/',
                    $request->getHeaderLine('Authorization')
                );
                return Promise\Create::promiseFor(
                    new \GuzzleHttp\Psr7\Response(200, [], '{}')
                );
            },
        ]);

        $client->listQueues();
        $this->assertSame(2, $calls);
    }
}
