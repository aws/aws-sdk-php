<?php
namespace Aws\Test\Credentials;

use Aws\Arn\ArnParser;
use Aws\Command;
use Aws\Credentials\AssumeRoleCredentialProvider;
use Aws\Credentials\Credentials;
use Aws\Exception\AwsException;
use Aws\Exception\NonRecoverableCredentialsException;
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

#[CoversClass(AssumeRoleCredentialProvider::class)]
class AssumeRoleCredentialProviderTest extends TestCase
{
    const SAMPLE_ROLE_ARN = 'arn:aws:iam::012345678910:role/role_name';

    use UsesServiceTrait;

    #[DataProvider('insufficientArguments')]
    public function testEnsureSourceProfileProvidedForAssumeRole($config)
    {
        $this->expectExceptionMessage("Missing required 'AssumeRoleCredentialProvider' configuration option:");
        $this->expectException(\InvalidArgumentException::class);
        new AssumeRoleCredentialProvider($config);
    }

    public static function insufficientArguments(): array
    {
        $client = [
            'client' => new StsClient([
                'region' => 'us-west-2',
                'version' => 'latest',
                'credentials' => new Credentials('foo', 'bar')
            ])
        ];
        $params = [
            'assume_role_params' => [
                'RoleArn' => self::SAMPLE_ROLE_ARN,
                'RoleSessionName' => 'test_session',
            ]
        ];

        return [
            [ $client ],
            [ $params ],
        ];
    }

    public function testCanLoadAssumeRoleCredentials()
    {
        $result = [
            'Credentials' => [
                'AccessKeyId'     => 'foo',
                'SecretAccessKey' => 'bar',
                'SessionToken'    => null,
                'Expiration'      => DateTimeResult::fromEpoch(time() + 10)
            ],
            'AssumedRoleUser' => [
                'AssumedRoleId' => 'ARXXXXXXXXXXXXXXXXXXX:test_session',
                'Arn' => self::SAMPLE_ROLE_ARN . "/test_session"
            ]
        ];

        $sts = $this->getTestClient('Sts');
        $sts->getHandlerList()->setHandler(
            function ($c, $r) use ($result): PromiseInterface {
                return Promise\Create::promiseFor(new Result($result));
            }
        );
        $args['client'] = $sts;
        $args['assume_role_params'] = [
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'RoleSessionName' => 'test_session',
        ];
        $provider = new AssumeRoleCredentialProvider($args);
        $creds = $provider()->wait();

        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('bar', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
        $expectedAccountId = ArnParser::parse(self::SAMPLE_ROLE_ARN)->getAccountId();
        $this->assertSame($expectedAccountId, $creds->getAccountId());
    }

    public function testThrowsExceptionWhenRetrievingAssumeRoleCredentialFails()
    {
        $this->expectExceptionMessage("Error in retrieving assume role credentials: ");
        $this->expectException(\Aws\Exception\CredentialsException::class);
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => new Credentials('foo', 'bar'),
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
        $args['client'] = $sts;
        $args['assume_role_params'] = [
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'RoleSessionName' => 'test_session',
        ];
        $provider = new AssumeRoleCredentialProvider($args);
        $provider()->wait();
    }

    public function testRegionDisabledExceptionIsNonRecoverable()
    {
        $stsException = new StsException(
            'STS is disabled in this region',
            new Command('AssumeRole'),
            ['code' => 'RegionDisabledException']
        );
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function () use ($stsException): PromiseInterface {
                return Promise\Create::rejectionFor($stsException);
            },
        ]);
        $provider = new AssumeRoleCredentialProvider([
            'client' => $sts,
            'assume_role_params' => [
                'RoleArn' => self::SAMPLE_ROLE_ARN,
                'RoleSessionName' => 'test_session',
            ],
        ]);

        try {
            $provider()->wait();
            $this->fail('Expected a non-recoverable credentials error.');
        } catch (NonRecoverableCredentialsException $e) {
            $this->assertSame($stsException, $e->getPrevious());
        }
    }

    #[DataProvider('stsErrorCodeProvider')]
    public function testClassifiesStsErrorCodes(string $code, bool $nonRecoverable)
    {
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function () use ($code): PromiseInterface {
                return Promise\Create::rejectionFor(new StsException(
                    'sts failure',
                    new Command('AssumeRole'),
                    ['code' => $code]
                ));
            },
        ]);
        $provider = new AssumeRoleCredentialProvider([
            'client' => $sts,
            'assume_role_params' => [
                'RoleArn' => self::SAMPLE_ROLE_ARN,
                'RoleSessionName' => 'test_session',
            ],
        ]);

        try {
            $provider()->wait();
            $this->fail('Expected an exception.');
        } catch (NonRecoverableCredentialsException $e) {
            $this->assertTrue($nonRecoverable, "$code must be recoverable");
        } catch (\Exception $e) {
            $this->assertFalse($nonRecoverable, "$code must be non-recoverable");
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

    public function testWrapsNonRuntimeExceptionWhenRetrievingAssumeRoleCredentialFails()
    {
        $exception = new \Exception('Request cancelled');
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => new Credentials('foo', 'bar'),
            'http_handler' => function () use ($exception): void {
                throw $exception;
            }
        ]);
        $args['client'] = $sts;
        $args['assume_role_params'] = [
            'RoleArn' => self::SAMPLE_ROLE_ARN,
            'RoleSessionName' => 'test_session',
        ];
        $provider = new AssumeRoleCredentialProvider($args);

        try {
            $provider()->wait();
            $this->fail('Expected a CredentialsException to be thrown.');
        } catch (\Aws\Exception\CredentialsException $e) {
            $this->assertSame(
                'Error in retrieving assume role credentials: Request cancelled',
                $e->getMessage()
            );
            $this->assertSame($exception, $e->getPrevious());
        }
    }
}
