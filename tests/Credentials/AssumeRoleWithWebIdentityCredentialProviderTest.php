<?php
namespace Aws\Test\Credentials;

use Aws\Arn\ArnParser;
use Aws\Command;
use Aws\Credentials\AssumeRoleWithWebIdentityCredentialProvider;
use Aws\Exception\AwsException;
use Aws\Middleware;
use Aws\Result;
use Aws\Sts\StsClient;
use Aws\Sts\Exception\StsException;
use Aws\Api\DateTimeResult;
use GuzzleHttp\Promise;
use GuzzleHttp\Promise\RejectedPromise;
use Aws\Test\UsesServiceTrait;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use GuzzleHttp\Promise\PromiseInterface;

#[CoversClass(AssumeRoleWithWebIdentityCredentialProvider::class)]
class AssumeRoleWithWebIdentityCredentialProviderTest extends TestCase
{
    const SAMPLE_ROLE_ARN = 'arn:aws:iam::123456789012:role/role_name';

    use UsesServiceTrait;

    private function clearEnv()
    {
        putenv('AWS_ROLE_SESSION_NAME');
        $dir = sys_get_temp_dir() . '/.aws';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }

    public function testEnsureRoleArnProvidedForAssumeRole()
    {
        $this->expectExceptionMessage("Missing required 'AssumeRoleWithWebIdentityCredentialProvider' configuration option:");
        $this->expectException(\InvalidArgumentException::class);
        $config = [
            'WebIdentityTokenFile' => '/path/to/token/file',
        ];
        new AssumeRoleWithWebIdentityCredentialProvider($config);
    }

    public function testEnsureWebIdentityTokenFileProvidedForAssumeRole()
    {
        $this->expectExceptionMessage("Missing required 'AssumeRoleWithWebIdentityCredentialProvider' configuration option:");
        $this->expectException(\InvalidArgumentException::class);
        $config = [
            'RoleArn' => self::SAMPLE_ROLE_ARN,
        ];
        new AssumeRoleWithWebIdentityCredentialProvider($config);
    }

    public function testEnsureWebIdentityTokenFileIsAbsolutePath()
    {
        $this->expectExceptionMessage("'WebIdentityTokenFile' must be an absolute path.");
        $this->expectException(\InvalidArgumentException::class);
        $config = [
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'WebIdentityTokenFile' => '..\foo\path'
        ];
        new AssumeRoleWithWebIdentityCredentialProvider($config);
    }

    public function testCanLoadAssumeRoleWithWebIdentityCredentials()
    {
        $dir = $this->clearEnv();
        $result = [
            'Credentials' => [
                'AccessKeyId'     => 'foo',
                'SecretAccessKey' => 'bar',
                'SessionToken'    => 'baz',
                'Expiration'      => DateTimeResult::fromEpoch(time() + 10)
            ],
            'AssumedRoleUser' => [
                'AssumedRoleId' => 'test_user_621903f1f21f5.01530789',
                'Arn' => self::SAMPLE_ROLE_ARN
            ]
        ];

        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');

        $sts = $this->getTestClient('Sts', ['credentials' => false]);
        $sts->getHandlerList()->setHandler(
            function ($c, $r) use ($result): PromiseInterface {
                $this->assertSame('fooSession', $c->toArray()['RoleSessionName']);
                return Promise\Create::promiseFor(new Result($result));
            }
        );

        $args['client'] = $sts;
        $args['RoleArn'] = self::SAMPLE_ROLE_ARN;
        $args['WebIdentityTokenFile'] = $tokenPath;
        $args['SessionName'] = 'fooSession';
        $provider = new AssumeRoleWithWebIdentityCredentialProvider($args);
        $creds = $provider()->wait();

        try {
            $this->assertSame('foo', $creds->getAccessKeyId());
            $this->assertSame('bar', $creds->getSecretKey());
            $this->assertSame('baz', $creds->getSecurityToken());
            $this->assertIsInt($creds->getExpiration());
            $this->assertFalse($creds->isExpired());
            $expectedAccountId = ArnParser::parse(self::SAMPLE_ROLE_ARN)->getAccountId();
            $this->assertSame($expectedAccountId, $creds->getAccountId());
        } catch (\Error $e) {
            throw $e;
        } finally {
            unlink($tokenPath);
        }
    }

    public function testSetsSessionNameWhenNotProvided()
    {
        $dir = $this->clearEnv();
        $result = [
            'Credentials' => [
                'AccessKeyId'     => 'foo',
                'SecretAccessKey' => 'bar',
                'SessionToken'    => 'baz',
                'Expiration'      => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];

        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');

        $sts = $this->getTestClient('Sts', ['credentials' => false]);
        $sts->getHandlerList()->setHandler(
            function ($c, $r) use ($result): PromiseInterface {
                $this->assertStringContainsString('aws-sdk-php-', $c->toArray()['RoleSessionName']);
                return Promise\Create::promiseFor(new Result($result));
            }
        );

        $args['client'] = $sts;
        $args['RoleArn'] = self::SAMPLE_ROLE_ARN;
        $args['WebIdentityTokenFile'] = $tokenPath;
        $provider = new AssumeRoleWithWebIdentityCredentialProvider($args);
        $creds = $provider()->wait();
        unlink($tokenPath);
    }

    public function testThrowsExceptionWhenReadingTokenFileFails()
    {
        $this->expectExceptionMessage("Error reading WebIdentityTokenFile");
        $this->expectException(\Aws\Exception\CredentialsException::class);
        $args['RoleArn'] = self::SAMPLE_ROLE_ARN;
        $args['WebIdentityTokenFile'] = '/foo';
        $args['region'] = 'us-east-1';
        $provider = new AssumeRoleWithWebIdentityCredentialProvider($args);
        $provider()->wait();
    }

    public function testThrowsExceptionWhenEmptyTokenFile()
    {
        $dir = $this->clearEnv();
        $tokenPath = $dir . '/emptyTokenFile';
        $args['WebIdentityTokenFile'] = $tokenPath;
        $args['RoleArn'] = self::SAMPLE_ROLE_ARN;
        $args['region'] = 'us-east-1';
        file_put_contents($tokenPath, '');

        try {
            $provider = new AssumeRoleWithWebIdentityCredentialProvider($args);
            $provider()->wait();
            $this->fail("Should have thrown an exception");
        } catch (\Exception $e) {
            self::assertInstanceOf('\Aws\Exception\CredentialsException', $e);
            self::assertStringContainsString('Error reading WebIdentityTokenFile', $e->getMessage());
        } finally {
            unlink($tokenPath);
        }
    }

    public function testThrowsExceptionWhenRetrievingAssumeRoleCredentialFails()
    {
        $this->expectExceptionMessage("Error assuming role from web identity credentials");
        $this->expectException(\Aws\Exception\CredentialsException::class);
        $dir = $this->clearEnv();
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'http_handler' => function (): RejectedPromise {
                return new RejectedPromise([
                    'connection_error' => false,
                    'exception' => $this->getMockBuilder(AwsException::class)
                        ->disableOriginalConstructor()
                        ->getMock(),
                    'result' => null,
                ]);
            }
        ]);

        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');

        $args['client'] = $sts;
        $args['RoleArn'] = self::SAMPLE_ROLE_ARN;
        $args['WebIdentityTokenFile'] = $tokenPath;
        $provider = new AssumeRoleWithWebIdentityCredentialProvider($args);
        try {
            $provider()->wait();
        } catch (\Exception $e) {
            throw $e;
        } finally {
            unlink($tokenPath);
        }
    }

    public function testThrowsNonAwsExceptionWhenRetrievingAssumeRoleCredentialFails()
    {
        $this->expectExceptionMessage("Error retrieving web identity credentials: Found 1 error while validating the input provided for the AssumeRoleWithWebIdentity operation:");
        $this->expectException(\Aws\Exception\CredentialsException::class);
        $dir = $this->clearEnv();
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'http_handler' => function (): RejectedPromise {
                return new RejectedPromise([
                    'connection_error' => false,
                    'exception' => new \Exception("", 0),
                    'result' => null,
                ]);
            }
        ]);

        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');

        $args['client'] = $sts;
        $args['RoleArn'] = "invalidrole";
        $args['WebIdentityTokenFile'] = $tokenPath;
        $provider = new AssumeRoleWithWebIdentityCredentialProvider($args);
        try {
            $provider()->wait();
        } catch (\Exception $e) {
            throw $e;
        } finally {
            unlink($tokenPath);
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('stsErrorCodeProvider')]
    public function testClassifiesStsErrorCodes(string $code, bool $nonRecoverable)
    {
        $dir = $this->clearEnv();
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => function () use ($code): StsException {
                return new StsException(
                    'sts failure',
                    new Command('AssumeRoleWithWebIdentity'),
                    ['code' => $code]
                );
            }
        ]);
        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');

        $provider = new AssumeRoleWithWebIdentityCredentialProvider([
            'client' => $sts,
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'WebIdentityTokenFile' => $tokenPath,
        ]);

        try {
            $provider()->wait();
            $this->fail('Expected an exception.');
        } catch (\Aws\Exception\NonRecoverableCredentialsException $e) {
            $this->assertTrue($nonRecoverable, "$code must be recoverable");
        } catch (\Exception $e) {
            $this->assertFalse($nonRecoverable, "$code must be non-recoverable");
        } finally {
            unlink($tokenPath);
        }
    }

    public static function stsErrorCodeProvider(): array
    {
        return [
            'AccessDenied' => ['AccessDenied', true],
            'IDPRejectedClaim' => ['IDPRejectedClaim', true],
            'InvalidIdentityToken' => ['InvalidIdentityToken', true],
            'MalformedPolicyDocument' => ['MalformedPolicyDocument', true],
            'PackedPolicyTooLarge' => ['PackedPolicyTooLarge', true],
            'RegionDisabledException' => ['RegionDisabledException', true],
            'ServiceUnavailable' => ['ServiceUnavailable', false],
            'ExpiredToken' => ['ExpiredToken', false],
        ];
    }

    public function testInvalidIdentityTokenIsNonRecoverableAndNotRetried()
    {
        $dir = $this->clearEnv();
        $calls = 0;

        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'handler' => function () use (&$calls): StsException {
                $calls++;

                return new StsException(
                    "foo",
                    new Command("foo"),
                    ['code' => 'InvalidIdentityToken']
                );
            }
        ]);

        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');

        $args['client'] = $sts;
        $args['RoleArn'] = self::SAMPLE_ROLE_ARN;
        $args['WebIdentityTokenFile'] = $tokenPath;
        $provider = new AssumeRoleWithWebIdentityCredentialProvider($args);
        try {
            $provider()->wait();
            $this->fail('Expected a NonRecoverableCredentialsException.');
        } catch (\Aws\Exception\NonRecoverableCredentialsException $e) {
            // Per the Assume Role Web Identity specification, InvalidIdentityToken is
            // non-retryable, it surfaces immediately and is not retried.
            $this->assertSame(
                'Error assuming role from web identity credentials: foo',
                $e->getMessage()
            );
            $this->assertSame(1, $calls, 'InvalidIdentityToken must not be retried');
        } finally {
            unlink($tokenPath);
        }
    }

    public static function retryableStsErrorProvider(): array
    {
        return [
            'expired web identity token (wire code)' => ['ExpiredTokenException'],
            'expired web identity token (SEP code)' => ['ExpiredToken'],
        ];
    }

    #[DataProvider('retryableStsErrorProvider')]
    public function testRetriesRetryableStsErrorsAndRereadsToken(string $code)
    {
        $dir = $this->clearEnv();
        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token-1');
        $calls = 0;
        $tokensSent = [];

        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'handler' => function ($command) use (&$calls, &$tokensSent, $code, $tokenPath): StsException|PromiseInterface {
                $calls++;
                $tokensSent[] = $command['WebIdentityToken'];
                if ($calls === 1) {
                    // Rotate the token file before the retry.
                    file_put_contents($tokenPath, 'token-2');
                    return new StsException('foo', new Command('foo'), ['code' => $code]);
                }
                return Promise\Create::promiseFor(new Result([
                    'Credentials' => [
                        'AccessKeyId' => 'foo',
                        'SecretAccessKey' => 'bar',
                        'SessionToken' => 'baz',
                        'Expiration' => DateTimeResult::fromEpoch(time() + 900),
                    ],
                    'AssumedRoleUser' => [
                        'AssumedRoleId' => 'test_user_621903f1f21f5.01530789',
                        'Arn' => self::SAMPLE_ROLE_ARN,
                    ],
                ]));
            }
        ]);

        $provider = new AssumeRoleWithWebIdentityCredentialProvider([
            'client' => $sts,
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'WebIdentityTokenFile' => $tokenPath,
            'retries' => 1,
        ]);
        try {
            $creds = $provider()->wait();
            $this->assertSame('foo', $creds->getAccessKeyId());
            $this->assertSame(2, $calls);
            $this->assertSame(['token-1', 'token-2'], $tokensSent);
        } finally {
            unlink($tokenPath);
        }
    }

    public function testIdpCommunicationErrorIsRetriedOnlyByTheStsClient()
    {
        $dir = $this->clearEnv();
        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');
        $calls = 0;

        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 2,
            'handler' => function () use (&$calls): StsException {
                $calls++;
                return new StsException(
                    'foo',
                    new Command('foo'),
                    ['code' => 'IDPCommunicationError']
                );
            }
        ]);

        $provider = new AssumeRoleWithWebIdentityCredentialProvider([
            'client' => $sts,
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'WebIdentityTokenFile' => $tokenPath,
            'retries' => 3,
        ]);
        try {
            $provider()->wait();
            $this->fail('Expected a CredentialsException.');
        } catch (\Aws\Exception\CredentialsException $e) {
            $this->assertNotInstanceOf(
                \Aws\Exception\NonRecoverableCredentialsExceptionInterface::class,
                $e
            );
            // 1 attempt plus 2 STS client retries. The provider adds none.
            $this->assertSame(3, $calls);
        } finally {
            unlink($tokenPath);
        }
    }

    public function testExpiredWebIdentityTokenIsRecoverableOnceRetriesAreExhausted()
    {
        $dir = $this->clearEnv();
        $tokenPath = $dir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');
        $calls = 0;

        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'handler' => function () use (&$calls): StsException {
                $calls++;
                return new StsException(
                    'foo',
                    new Command('foo'),
                    ['code' => 'ExpiredTokenException']
                );
            }
        ]);

        $provider = new AssumeRoleWithWebIdentityCredentialProvider([
            'client' => $sts,
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'WebIdentityTokenFile' => $tokenPath,
            'retries' => 1,
        ]);
        try {
            $provider()->wait();
            $this->fail('Expected a CredentialsException.');
        } catch (\Aws\Exception\CredentialsException $e) {
            // Recoverable, so memoize() backs off and returns the cached credentials.
            $this->assertNotInstanceOf(
                \Aws\Exception\NonRecoverableCredentialsExceptionInterface::class,
                $e
            );
            $this->assertSame(2, $calls);
        } finally {
            unlink($tokenPath);
        }
    }

    #[DataProvider('regionPrecedenceProvider')]
    public function testRegionPrecedence(
        ?string $configRegion,
        ?string $envRegion,
        string $expectedRegion,
        bool $expectNotice
    ): void
    {
        $originalRegion = getenv('AWS_REGION');

        if ($envRegion !== null) {
            putenv("AWS_REGION={$envRegion}");
        } else {
            putenv("AWS_REGION");
        }

        $tokenFile = tempnam(sys_get_temp_dir(), 'token');
        file_put_contents($tokenFile, 'test-token-content');

        try {
            $config = [
                'RoleArn' => self::SAMPLE_ROLE_ARN,
                'WebIdentityTokenFile' => $tokenFile,
            ];

            if ($configRegion !== null) {
                $config['region'] = $configRegion;
            }

            if ($expectNotice) {
                set_error_handler(function ($errno, $errstr) use ($config): void {
                    throw new \RuntimeException($errstr, $errno);
                });
                $this->expectException(\RuntimeException::class);
                $this->expectExceptionMessage(
                    'NOTICE: STS client created without explicit `region` configuration.'
                );
            }

            $provider = new AssumeRoleWithWebIdentityCredentialProvider($config);

            // Check region
            $reflection = new \ReflectionClass($provider);
            $clientProperty = $reflection->getProperty('client');
            $stsClient = $clientProperty->getValue($provider);

            $this->assertEquals($expectedRegion, $stsClient->getRegion());
        } finally {
            // Cleanup
            unlink($tokenFile);

            // Restore original AWS_REGION value
            if ($originalRegion !== false) {
                putenv("AWS_REGION={$originalRegion}");
            } else {
                putenv("AWS_REGION");
            }

            if ($expectNotice) {
                restore_error_handler();
            }
        }
    }

    public static function regionPrecedenceProvider(): array
    {
        return [
            'config overrides env' => ['us-west-2', 'eu-west-1', 'us-west-2', false],
            'env used when no config' => [null, 'eu-west-1', 'eu-west-1', false],
            'fallback when neither' => [null, null, 'us-east-1', true],
            'empty string uses fallback' => ['', null, 'us-east-1', true],
        ];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(
        string $region,
        string $expectedEndpoint
    ): void
    {
        $tokenFile = tempnam(sys_get_temp_dir(), 'token');
        file_put_contents($tokenFile, 'test-token-content');

        $config = [
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'WebIdentityTokenFile' => $tokenFile,
            'region' => $region
        ];

        $provider = new AssumeRoleWithWebIdentityCredentialProvider($config);

        // Get the client via reflection
        $reflection = new \ReflectionClass($provider);
        $clientProperty = $reflection->getProperty('client');
        $stsClient = $clientProperty->getValue($provider);

        // Set up middleware to capture the endpoint
        $capturedEndpoint = null;
        $stsClient->getHandlerList()->appendBuild(
            Middleware::tap(
                function ($cmd, $req) use (&$capturedEndpoint): void {
                    $capturedEndpoint = (string) $req->getUri();
                }
            )
        );

        // Mock the STS response
        $stsClient->getHandlerList()->setHandler(
            function ($c, $r): PromiseInterface {
                $result = [
                    'Credentials' => [
                        'AccessKeyId'     => 'foo',
                        'SecretAccessKey' => 'bar',
                        'SessionToken'    => 'baz',
                        'Expiration'      => DateTimeResult::fromEpoch(time() + 10)
                    ],
                    'AssumedRoleUser' => [
                        'AssumedRoleId' => 'ARXXXXXXXXXXXXXXXXXXX:test_session',
                        'Arn' => self::SAMPLE_ROLE_ARN . "/test_session"
                    ]
                ];
                return Promise\Create::promiseFor(new Result($result));
            }
        );

        try {
            $provider()->wait();

            $this->assertEquals(
                $expectedEndpoint,
                $capturedEndpoint,
                "Failed asserting endpoint for region: {$region}"
            );
        } finally {
            unlink($tokenFile);
        }
    }

    public static function endpointProvider(): array
    {
        return [
            'us-east-1' => [
                'region' => 'us-east-1',
                'expectedEndpoint' => 'https://sts.us-east-1.amazonaws.com/'
            ],
            'us-west-2' => [
                'region' => 'us-west-2',
                'expectedEndpoint' => 'https://sts.us-west-2.amazonaws.com/'
            ],
            'eu-west-1' => [
                'region' => 'eu-west-1',
                'expectedEndpoint' => 'https://sts.eu-west-1.amazonaws.com/'
            ],
            'ap-southeast-1' => [
                'region' => 'ap-southeast-1',
                'expectedEndpoint' => 'https://sts.ap-southeast-1.amazonaws.com/'
            ],
            'sa-east-1' => [
                'region' => 'sa-east-1',
                'expectedEndpoint' => 'https://sts.sa-east-1.amazonaws.com/'
            ]
        ];
    }
}
