<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Client;

use Aws\Core\Client\AbstractAwsClientConfig;
use Aws\Core\Credentials\AwsCredentialChain;
use Aws\Core\Credentials\DefaultCredentialChain;
use Aws\Tests\Core\Client\Utils\NoopAwsClient;
use Aws\Tests\Core\Client\Utils\TestAbstractAwsClientConfigForClient;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Core\Integ\Retry\Utils\{
    TestInput,
    TestOperation
};
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\SigV4AuthScheme;
use Smithy\Auth\NoAuthScheme;
use Smithy\Client\Auth\StaticAuthSchemeResolver;
use Smithy\Client\Endpoint\EndpointResolverInterface;
use Smithy\Client\Endpoint\StaticEndpointResolver;
use Smithy\Core\Endpoint\Endpoint;

#[CoversClass(AbstractAwsClientConfig::class)]
final class AbstractAwsClientConfigTest extends TestCase
{
    public function testEndpointBecomesEndpointRuleInput(): void
    {
        $config = $this->createConfig('https://endpoint.test');

        $this->assertSame(
            'https://endpoint.test',
            $config->context[
                EndpointResolverInterface::CONTEXT_PARAMETERS
            ]['Endpoint']
        );
        $this->assertSame(
            'https://a.test',
            $config->endpointResolver->resolveEndpoint(
                TestOperation::instance(),
                TestInput::create(),
                $config
            )->url
        );
    }

    public function testCopyKeepsEndpointRuleInput(): void
    {
        $copy = $this->createConfig('https://endpoint.test')
            ->withRegion('eu-west-1');

        $this->assertEquals(
            [
                'Endpoint' => 'https://endpoint.test',
                'Region' => 'eu-west-1',
                'UseFIPS' => false,
                'UseDualStack' => false,
            ],
            $copy->context[EndpointResolverInterface::CONTEXT_PARAMETERS]
        );
    }

    public function testEmptyEndpointAddsNoRuleInput(): void
    {
        $config = $this->createConfig('');

        $this->assertArrayNotHasKey(
            'Endpoint',
            $config->context[EndpointResolverInterface::CONTEXT_PARAMETERS]
        );
    }

    public function testWithEndpointResolverReplacesBuiltInResolver(): void
    {
        $custom = new StaticEndpointResolver(new Endpoint('https://custom.test'));

        $config = $this->createConfig('')->withEndpointResolver($custom);

        $this->assertSame($custom, $config->endpointResolver);
    }

    public function testConstructorEndpointResolverReplacesBuiltInResolver(): void
    {
        $custom = new StaticEndpointResolver(new Endpoint('https://custom.test'));

        $config = new TestAbstractAwsClientConfigForClient(
            region: 'us-east-1',
            credentials: new AwsCredentials('AKID', 'SECRET'),
            endpointResolver: $custom
        );

        $this->assertSame($custom, $config->endpointResolver);
    }

    public function testCustomEndpointResolverSurvivesLaterCopies(): void
    {
        $custom = new StaticEndpointResolver(new Endpoint('https://custom.test'));

        $copy = $this->createConfig('')
            ->withEndpointResolver($custom)
            ->withRegion('eu-west-1');

        $this->assertSame($custom, $copy->endpointResolver);
    }

    public function testCopyWithoutCustomResolverRebuildsBuiltInResolver(): void
    {
        $config = $this->createConfig('');

        $copy = $config->withRegion('eu-west-1');

        $this->assertNotSame($config->endpointResolver, $copy->endpointResolver);
        $this->assertSame(
            'https://a.test',
            $copy->endpointResolver->resolveEndpoint(
                TestOperation::instance(),
                TestInput::create(),
                $copy
            )->url
        );
    }

    public function testNoAuthClientNeverBuildsTheDefaultCredentialChain(): void
    {
        $http = (new MockHttpClient())->fallbackResponse('{}', 200);
        $config = new TestAbstractAwsClientConfigForClient(
            region: 'us-east-1',
            credentials: null,
            supportedAuthSchemes: [NoAuthScheme::instance()],
            authSchemeResolver: StaticAuthSchemeResolver::noAuth(),
            httpClient: $http
        );

        (new NoopAwsClient($config))->waitUntilPingReady();

        $this->assertNotNull($http->getLastRequest());
        $this->assertNotInstanceOf(AwsCredentialChain::class, $config->credentials);
        $this->assertInstanceOf(DefaultCredentialChain::class, $config->credentials);
        $this->assertNull(
            (new \ReflectionProperty($config->credentials, 'chain'))
                ->getValue($config->credentials)
        );
    }

    public function testSignedCallBuildsTheDefaultCredentialChainOnceAndReusesIt(): void
    {
        $this->withEnv(
            [
                'AWS_ACCESS_KEY_ID' => 'AKIALAZYTEST',
                'AWS_SECRET_ACCESS_KEY' => 'secret',
            ],
            function (): void {
                $http = (new MockHttpClient())->fallbackResponse('{}', 200);
                $config = new TestAbstractAwsClientConfigForClient(
                    region: 'us-east-1',
                    credentials: null,
                    supportedAuthSchemes: [new SigV4AuthScheme('test', 'us-east-1')],
                    authSchemeResolver: new StaticAuthSchemeResolver([SigV4AuthScheme::SCHEME_ID]),
                    httpClient: $http
                );
                $client = new NoopAwsClient($config);
                $property = new \ReflectionProperty($config->credentials, 'chain');
                $before = $property->getValue($config->credentials);
                $this->assertNull($before);

                $client->waitUntilPingReady();
                $chain = $property->getValue($config->credentials);
                $client->waitUntilPingReady();

                $this->assertInstanceOf(AwsCredentialChain::class, $chain);
                $this->assertSame($chain, $property->getValue($config->credentials));
                $this->assertStringContainsString(
                    'Credential=AKIALAZYTEST/',
                    $http->getLastRequest()?->getHeaderLine('Authorization') ?? ''
                );
            }
        );
    }

    public function testSignedCallWithoutCredentialsReportsNoCredentialsFound(): void
    {
        $this->withEnv(
            [
                'AWS_ACCESS_KEY_ID' => null,
                'AWS_SECRET_ACCESS_KEY' => null,
                'AWS_SESSION_TOKEN' => null,
                'AWS_SHARED_CREDENTIALS_FILE' => '/nonexistent/credentials',
                'AWS_CONFIG_FILE' => '/nonexistent/config',
                'AWS_EC2_METADATA_DISABLED' => 'true',
            ],
            function (): void {
                $config = new TestAbstractAwsClientConfigForClient(
                    region: 'us-east-1',
                    credentials: null,
                    httpClient: new MockHttpClient()
                );

                $result = $config->credentials->resolveIdentity();

                $this->assertNull($result->identity);
                $this->assertStringContainsString(
                    'No AWS credentials were found',
                    (string) $result->error
                );
            }
        );
    }

    /**
     * @param array<string, string|null> $vars
     */
    private function withEnv(array $vars, callable $callback): void
    {
        $original = [];
        foreach ($vars as $name => $value) {
            $original[$name] = \getenv($name);
            $value === null ? \putenv($name) : \putenv("$name=$value");
        }

        try {
            $callback();
        } finally {
            foreach ($original as $name => $value) {
                $value === false ? \putenv($name) : \putenv("$name=$value");
            }
        }
    }

    private function createConfig(
        string $endpoint
    ): TestAbstractAwsClientConfigForClient
    {
        return new TestAbstractAwsClientConfigForClient(
            region: 'us-east-1',
            credentials: new AwsCredentials('AKID', 'SECRET'),
            endpoint: $endpoint
        );
    }
}
