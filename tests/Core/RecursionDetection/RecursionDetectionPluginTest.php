<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\RecursionDetection;

use Aws\Core\RecursionDetection\{
    RecursionDetectionInterceptor,
    RecursionDetectionPlugin
};
use Aws\Tests\Core\UserAgent\Utils\UserAgentTestClient;
use Aws\Tests\Utils\Http\MockHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Client\Dynamic\DynamicClient;
use Smithy\Client\Interceptor\RequestContext;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\Retry\StandardRetryStrategy;
use Smithy\Http\Message\{HttpTransportRequest, Request};
use Smithy\Protocol\Aws\RestJsonClientProtocol;

final class RecursionDetectionPluginTest extends TestCase
{
    private const VARS = [
        RecursionDetectionInterceptor::FUNCTION_NAME_ENV,
        RecursionDetectionInterceptor::TRACE_ID_ENV,
    ];

    /** @var array<string, string|false> */
    private array $saved = [];

    protected function setUp(): void
    {
        foreach (self::VARS as $name) {
            $this->saved[$name] = \getenv($name);
            \putenv($name);
            unset($_ENV[$name]);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->saved as $name => $value) {
            if ($value === false) {
                \putenv($name);
                unset($_ENV[$name]);
            } else {
                \putenv("{$name}={$value}");
                $_ENV[$name] = $value;
            }
        }
    }

    /**
     * The expected values are the values that version 3 of the SDK
     * (Middleware::recursionDetection) sends for the same environment.
     * The values are ASCII only, so that they read back the same from the
     * environment on every platform; {@see encodedValues()} covers the
     * other bytes.
     *
     * @return array<string, array{?string, ?string, ?string}>
     */
    public static function environments(): array
    {
        return [
            'both set' => [
                'my-function',
                'Root=1-5759e988-bd862e3fe1be46a994272793',
                'Root=1-5759e988-bd862e3fe1be46a994272793'
            ],
            'full trace value' => [
                'my-function',
                'Root=1-5759e988-bd862e3fe1be46a994272793;'
                    . 'Parent=53995c3f42cd8ad8;Sampled=1',
                'Root=1-5759e988-bd862e3fe1be46a994272793;'
                    . 'Parent=53995c3f42cd8ad8;Sampled=1'
            ],
            'kept characters' => [
                'my-function',
                'bar=;:+&[]{}"\',baz',
                'bar=;:+&[]{}"\',baz'
            ],
            'encoded characters' => [
                'my-function',
                "a b/c?d#e%f\tgh~i_j.k-l",
                'a%20b%2Fc%3Fd%23e%25f%09gh~i_j.k-l'
            ],
            'escape sequence \e' => [
                'my-function',
                'bar\ebaz',
                'bar%1Bbaz'
            ],
            'escape sequence \n' => [
                'my-function',
                'first\nsecond',
                'first%0Asecond'
            ],
            'escaped backslash' => [
                'my-function',
                'a\\\\b\c',
                'a%5Cbc'
            ],
            'only the function name' => ['my-function', null, null],
            'only the trace ID' => [null, 'Root=1-abc', null],
            'empty function name' => ['', 'Root=1-abc', null],
            'empty trace ID' => ['my-function', '', null],
            'function name "0"' => ['0', 'Root=1-abc', null],
            'trace ID "0"' => ['my-function', '0', null],
            'neither set' => [null, null, null],
        ];
    }

    #[DataProvider('environments')]
    public function testHeaderFollowsTheLambdaEnvironment(
        ?string $functionName,
        ?string $traceId,
        ?string $expected
    ): void
    {
        $this->setEnv($functionName, $traceId);

        $request = $this->send();

        if ($expected === null) {
            $this->assertFalse($request->hasHeader('X-Amzn-Trace-Id'));
        } else {
            $this->assertSame(
                [$expected],
                $request->getHeader('X-Amzn-Trace-Id')
            );
        }
    }

    /**
     * The expected values are the values that version 3 of the SDK
     * (Middleware::recursionDetection) sends for the same trace ID.
     *
     * @return array<string, array{string, string}>
     */
    public static function encodedValues(): array
    {
        return [
            'trace header' => [
                'Root=1-5759e988-bd862e3fe1be46a994272793',
                'Root=1-5759e988-bd862e3fe1be46a994272793'
            ],
            'kept characters' => [
                'bar=;:+&[]{}"\',baz',
                'bar=;:+&[]{}"\',baz'
            ],
            'ASCII characters that are encoded' => [
                "a b/c?d#e%f\tgh~i_j.k-l",
                'a%20b%2Fc%3Fd%23e%25f%09gh~i_j.k-l'
            ],
            'non-ASCII characters' => [
                "g\u{e9}\u{20ac}h",
                'g%C3%A9%E2%82%ACh'
            ],
            'control characters' => [
                "x\x01y\x7fz",
                'x%01y%7Fz'
            ],
            'escape sequence \e' => ['bar\ebaz', 'bar%1Bbaz'],
            'escape sequence \n' => ['first\nsecond', 'first%0Asecond'],
            'escaped backslash' => ['a\\\\b\c', 'a%5Cbc'],
        ];
    }

    #[DataProvider('encodedValues')]
    public function testEncodeMatchesVersion3(
        string $traceId,
        string $expected
    ): void
    {
        $this->assertSame(
            $expected,
            RecursionDetectionInterceptor::encode($traceId)
        );
    }

    public function testExistingHeaderIsKept(): void
    {
        $this->setEnv('my-function', 'Root=1-from-env');
        $client = $this->client(new MockHttpClient());
        $operation = $client->operation('Ping');

        $updated = RecursionDetectionInterceptor::instance()
            ->modifyBeforeRetryLoop(new RequestContext(
                $operation,
                $operation->createInputFromValue(),
                $client->getConfig(),
                new HttpTransportRequest(new Request(
                    'POST',
                    '/ping',
                    ['x-amzn-trace-id' => 'Root=1-from-caller']
                ))
            ));

        $this->assertSame(
            ['Root=1-from-caller'],
            HttpTransportRequest::expect($updated)->request
                ->getHeader('X-Amzn-Trace-Id')
        );
    }

    public function testHeaderIsNotSigned(): void
    {
        $this->setEnv('my-function', 'Root=1-abc');

        $request = $this->send();

        $this->assertSame('Root=1-abc', $request->getHeaderLine('X-Amzn-Trace-Id'));
        $this->assertStringContainsString(
            'SignedHeaders=',
            $request->getHeaderLine('Authorization')
        );
        $this->assertStringNotContainsString(
            'x-amzn-trace-id',
            $request->getHeaderLine('Authorization')
        );
    }

    public function testEnvironmentIsReadForEachCall(): void
    {
        $http = (new MockHttpClient())->fallbackResponse('{}', 200);
        $client = $this->client($http);

        $this->setEnv('my-function', 'Root=1-first');
        $client->call('Ping');
        $first = $http->getLastRequest()?->getHeaderLine('X-Amzn-Trace-Id');

        $this->setEnv('my-function', 'Root=1-second');
        $client->call('Ping');
        $second = $http->getLastRequest()?->getHeaderLine('X-Amzn-Trace-Id');

        $this->setEnv(null, null);
        $client->call('Ping');
        $third = $http->getLastRequest();

        $this->assertSame('Root=1-first', $first);
        $this->assertSame('Root=1-second', $second);
        $this->assertNotNull($third);
        $this->assertFalse($third->hasHeader('X-Amzn-Trace-Id'));
    }

    public function testEnvSuperglobalIsRead(): void
    {
        $_ENV[RecursionDetectionInterceptor::FUNCTION_NAME_ENV] = 'my-function';
        $_ENV[RecursionDetectionInterceptor::TRACE_ID_ENV] = 'Root=1-superglobal';

        $this->assertSame(
            ['Root=1-superglobal'],
            $this->send()->getHeader('X-Amzn-Trace-Id')
        );
    }

    public function testEnvSuperglobalWinsOverGetenv(): void
    {
        $this->setEnv('my-function', 'Root=1-getenv');
        $_ENV[RecursionDetectionInterceptor::TRACE_ID_ENV] = 'Root=1-superglobal';

        $this->assertSame(
            ['Root=1-superglobal'],
            $this->send()->getHeader('X-Amzn-Trace-Id')
        );
    }

    /**
     * @return array<string, array{string}>
     */
    public static function emptySuperglobalValues(): array
    {
        return [
            'empty string' => [''],
            'the string "0"' => ['0'],
        ];
    }

    #[DataProvider('emptySuperglobalValues')]
    public function testEmptyEnvSuperglobalValueWinsOverGetenv(
        string $value
    ): void
    {
        $this->setEnv('my-function', 'Root=1-getenv');
        $_ENV[RecursionDetectionInterceptor::TRACE_ID_ENV] = $value;

        $this->assertFalse($this->send()->hasHeader('X-Amzn-Trace-Id'));
    }

    public function testEveryAttemptSendsTheSameHeader(): void
    {
        $this->setEnv('my-function', 'Root=1-abc');
        $http = (new MockHttpClient())
            ->queueResponse('{}', 500)
            ->queueResponse('{}', 500)
            ->queueResponse('{}', 200);
        $this->client(
            $http,
            new StandardRetryStrategy(baseDelay: 0.0, throttlingBaseDelay: 0.0)
        )->call('Ping');

        $headers = \array_map(
            static fn($request): array => $request->getHeader('X-Amzn-Trace-Id'),
            $http->getSentRequests()
        );
        $this->assertSame(
            [['Root=1-abc'], ['Root=1-abc'], ['Root=1-abc']],
            $headers
        );
    }

    public function testInstallsOneInterceptor(): void
    {
        $config = $this->client(new MockHttpClient())->getConfig();

        $this->assertTrue($config->interceptorChain->contains(
            RecursionDetectionInterceptor::class
        ));
        $this->assertSame(
            $config,
            RecursionDetectionPlugin::instance()->configure($config)
        );
        $this->assertSame(
            RecursionDetectionPlugin::instance(),
            RecursionDetectionPlugin::instance()
        );
    }

    public function testLeavesNonAwsConfigUnchanged(): void
    {
        $config = DynamicClient::create(
            model: UserAgentTestClient::MODEL,
            protocol: RestJsonClientProtocol::class,
            httpClient: new MockHttpClient(),
            endpoint: 'https://example.test'
        )->getConfig();

        $this->assertSame(
            $config,
            RecursionDetectionPlugin::instance()->configure($config)
        );
    }

    private function setEnv(?string $functionName, ?string $traceId): void
    {
        foreach ([
            RecursionDetectionInterceptor::FUNCTION_NAME_ENV => $functionName,
            RecursionDetectionInterceptor::TRACE_ID_ENV => $traceId,
        ] as $name => $value) {
            $value === null ? \putenv($name) : \putenv("{$name}={$value}");
        }
    }

    /**
     * Send one request and return it.
     */
    private function send(): RequestInterface
    {
        $http = (new MockHttpClient())->fallbackResponse('{}', 200);
        $this->client($http)->call('Ping');
        $request = $http->getLastRequest();
        $this->assertNotNull($request);

        return $request;
    }

    private function client(
        MockHttpClient $http,
        ?StandardRetryStrategy $retryStrategy = null
    ): UserAgentTestClient
    {
        return UserAgentTestClient::forModel(
            $http,
            retryStrategy: $retryStrategy,
            plugins: new PluginCollection(RecursionDetectionPlugin::instance())
        );
    }
}
