<?php
namespace Aws\Test\Token;

use Aws\Command;
use Aws\Exception\AwsException;
use Aws\Exception\SsoTokenExpiredException;
use Aws\Exception\TokenException;
use Aws\Result;
use Aws\Test\UsesServiceTrait;
use Aws\Token\SsoTokenProvider;
use Aws\Token\TokenProvider;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

require_once __DIR__ . '/../Token/token_hack.php';

#[CoversClass(SsoTokenProvider::class)]
class SsoTokenProviderTest extends TestCase
{
    use UsesServiceTrait;

    private $home;
    private $homedrive;
    private $homepath;

    private function clearEnv() {
        putenv('AWS_SHARED_CREDENTIALS_FILE');
        putenv('HOME');
        putenv('AWS_PROFILE');
        unset($_SERVER['AWS_SHARED_CREDENTIALS_FILE']);
        unset($_SERVER['HOME']);
        unset($_SERVER['AWS_PROFILE']);

        $dir = sys_get_temp_dir() . '/.aws';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }

    public function set_up()
    {
        $this->home = getenv('HOME');
        $this->homedrive = getenv('HOMEDRIVE');
        $this->homepath = getenv('HOMEPATH');
    }

    public function tear_down()
    {
        putenv('HOME=' . $this->home);
        putenv('HOMEDRIVE=' . $this->homedrive);
        putenv('HOMEPATH=' . $this->homepath);
    }

    public function testSsoTokenProviderSuccess()
    {
        $dir = $this->clearEnv();
        $expiration = time() + 1000;
        $ini = <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = url.co.uk
sso_region = us-west-2
EOT;
        $tokenFile = <<<EOT
{
    "startUrl": "https://d-123.awsapps.com/start",
    "region": "us-west-2",
    "accessToken": "token",
    "expiresAt": "2500-12-25T21:30:00Z"
}
EOT;

        $configFilename = $dir . '/config';
        file_put_contents($configFilename, $ini);

        putenv('HOME=' . dirname($dir));

        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }

        file_put_contents($tokenLocation, $tokenFile);

        $result = [
            'roleCredentials' => [
                'accessKeyId'     => 'foo',
                'secretAccessKey' => 'assumedSecret',
                'sessionToken'    => null,
                'expiration'      => $expiration
            ],
        ];
        $sso = $this->getTestClient('SsoOidc', ['credentials' => false]);
        $this->addMockResults($sso, [
            new Result($result)
        ]);

        try {
            $token = call_user_func(TokenProvider::sso(
                'default',
                $configFilename,
                ['ssoClient' => $sso]
            ))->wait();
            $this->assertSame('token', $token->getToken());
            $this->assertSame(strtotime('2500-12-25T21:30:00Z'), $token->getExpiration());
            $this->assertNull($token->getRegistrationExpiresAt());

        } finally {
            unlink($dir . '/config');
            unlink($tokenLocation);
            rmdir(dirname($tokenLocation));
        }
    }

    public function testThrowsExceptionWithOnlyStartUrl()
    {
        $dir = $this->clearEnv();
        $ssoSessionName = "admin";
        $ini = <<<EOT
[profile test]
sso_session = $ssoSessionName
[sso-session $ssoSessionName]
sso_start_url = https://d-abc123.awsapps.com/start
EOT;
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, $ini);
        putenv('HOME=' . dirname($dir));
        putenv('AWS_PROFILE=test');

        $this->expectException(TokenException::class);
        $this->expectExceptionMessage("Sso session `{$ssoSessionName}` in {$configFilename} is missing the required property `sso_region`");
        try {
            $tokenProvider = new SsoTokenProvider('test', $dir . '/config');
            $tokenProvider()->wait();
        } finally {
            unlink($dir . '/config');
        }
    }

    public function testThrowsExceptionWithOnlySsoRegion()
    {
        $dir = $this->clearEnv();
        $ssoSessionName = "admin";
        $ini = <<<EOT
[profile test]
sso_session = $ssoSessionName
[sso-session $ssoSessionName]
sso_region = us-east-2
EOT;
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, $ini);
        putenv('HOME=' . dirname($dir));
        putenv('AWS_PROFILE=test');

        $this->expectException(TokenException::class);
        $this->expectExceptionMessage("Sso session `{$ssoSessionName}` in {$configFilename} is missing the required property `sso_start_url`");
        try {
            $tokenProvider = new SsoTokenProvider('test', $dir . '/config');
            $tokenProvider()->wait();
        } finally {
            unlink($configFilename);
        }
    }

    public function testThrowsExceptionForCredentialDaemonProfile()
    {
        $dir = $this->clearEnv();
        $ini = <<<EOT
[profile test]
credential_daemon = dev
sso_session = admin
sso_account_id = 111122223333
sso_role_name = Admin
[sso-session admin]
sso_start_url = https://d-abc123.awsapps.com/start
sso_region = us-east-2
EOT;
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, $ini);
        putenv('HOME=' . dirname($dir));

        $this->expectException(TokenException::class);
        $this->expectExceptionMessage(
            "Profile `test` in {$configFilename} gets its SSO session from a credential daemon,"
        );
        try {
            $tokenProvider = new SsoTokenProvider('test', $configFilename);
            $tokenProvider()->wait();
        } finally {
            unlink($configFilename);
        }
    }

    public function testThrowsExceptionForCredentialDaemonInCredentialsFile()
    {
        $dir = $this->clearEnv();
        $ini = <<<EOT
[profile test]
sso_session = admin
sso_account_id = 111122223333
sso_role_name = Admin
[sso-session admin]
sso_start_url = https://d-abc123.awsapps.com/start
sso_region = us-east-2
EOT;
        $configFilename = $dir . '/config';
        $credentialsFilename = $dir . '/credentials';
        file_put_contents($configFilename, $ini);
        file_put_contents($credentialsFilename, "[test]\ncredential_daemon = dev\n");
        putenv('HOME=' . dirname($dir));
        putenv('AWS_SHARED_CREDENTIALS_FILE=' . $credentialsFilename);

        $this->expectException(TokenException::class);
        $this->expectExceptionMessage(
            "Profile `test` in {$configFilename} gets its SSO session from a credential daemon,"
        );
        try {
            $tokenProvider = new SsoTokenProvider('test', $configFilename);
            $tokenProvider()->wait();
        } finally {
            putenv('AWS_SHARED_CREDENTIALS_FILE');
            unlink($configFilename);
            unlink($credentialsFilename);
        }
    }

    public function testCredentialDaemonSsoProfileWithoutAccountAndRoleIsUnchanged()
    {
        $dir = $this->clearEnv();
        $ini = <<<EOT
[profile test]
credential_daemon = dev
sso_session = admin
[sso-session admin]
sso_region = us-east-2
EOT;
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, $ini);
        putenv('HOME=' . dirname($dir));

        $this->expectException(TokenException::class);
        $this->expectExceptionMessage("is missing the required property `sso_start_url`");
        try {
            $tokenProvider = new SsoTokenProvider('test', $configFilename);
            $tokenProvider()->wait();
        } finally {
            unlink($configFilename);
        }
    }

    public function testThrowsExceptionWithNonExistingSession()
    {
        $dir = $this->clearEnv();
        $ini = <<<EOT
[profile test]
sso_session = admin
EOT;
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, $ini);
        putenv('HOME=' . dirname($dir));
        putenv('AWS_PROFILE=test');

        $this->expectException(TokenException::class);
        $this->expectExceptionMessage("Sso session `admin` does not exist in {$configFilename}");
        try {
            $tokenProvider = new SsoTokenProvider('test', $dir . '/config');
            $tokenProvider()->wait();
        } finally {
            unlink($dir . '/config');
        }
    }

    public function testTransientRefreshFailureIsNotConvertedToTokenException()
    {
        $dir = $this->clearEnv();
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = https://d-123.awsapps.com/start
sso_region = us-west-2
EOT
        );
        putenv('HOME=' . dirname($dir));

        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents($tokenLocation, json_encode([
            'accessToken' => 'token',
            'expiresAt' => gmdate('Y-m-d\TH:i:s\Z', \time() + 60),
            'clientId' => 'client',
            'clientSecret' => 'secret',
            'refreshToken' => 'refresh',
        ]));
        touch($tokenLocation, \time() - 31);

        $error = new AwsException(
            'OIDC unavailable',
            new Command('CreateToken'),
            ['code' => 'InternalServerException']
        );
        $ssoOidc = $this->getTestClient('SsoOidc', [
            'credentials' => false,
            'retries' => 0,
        ]);
        $this->addMockResults($ssoOidc, [$error]);

        try {
            (new SsoTokenProvider(
                'default',
                $configFilename,
                $ssoOidc
            ))()->wait();
            $this->fail('Expected the OIDC error.');
        } catch (AwsException $e) {
            $this->assertSame($error, $e);
        } finally {
            unlink($configFilename);
            unlink($tokenLocation);
            rmdir(dirname($tokenLocation));
        }
    }

    public function testTokenFileThatIsNotJsonThrowsTokenException()
    {
        $dir = $this->clearEnv();
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = https://d-123.awsapps.com/start
sso_region = us-west-2
EOT
        );
        putenv('HOME=' . dirname($dir));

        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents(
            $tokenLocation,
            '{"accessToken": "sso-access-token", "expiresAt": '
        );

        try {
            (new SsoTokenProvider('default', $configFilename))()->wait();
            $this->fail('Expected a TokenException.');
        } catch (TokenException $e) {
            $this->assertNotInstanceOf(SsoTokenExpiredException::class, $e);
            $this->assertStringContainsString('does not contain valid JSON', $e->getMessage());
        } finally {
            unlink($configFilename);
            unlink($tokenLocation);
            rmdir(dirname($tokenLocation));
        }
    }

    public static function expiredUnrefreshableTokenProvider(): array
    {
        $error = new AwsException(
            'OIDC unavailable',
            new Command('CreateToken'),
            ['code' => 'InternalServerException']
        );

        return [
            // No refresh token or client registration, so no refresh is possible.
            'missing refresh metadata' => [[], null],
            // A refresh is possible but CreateToken fails.
            'refresh fails' => [
                [
                    'clientId' => 'client',
                    'clientSecret' => 'secret',
                    'refreshToken' => 'refresh',
                ],
                $error,
            ],
        ];
    }

    /**
     * An expired token that could not be refreshed raises
     * SsoTokenExpiredException, which extends TokenException.
     */
    #[DataProvider('expiredUnrefreshableTokenProvider')]
    public function testExpiredTokenThatCannotBeRefreshedThrowsSsoTokenExpired(
        array $refreshMetadata,
        ?AwsException $refreshError
    ) {
        $dir = $this->clearEnv();
        $configFilename = $dir . '/config';
        file_put_contents($configFilename, <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = https://d-123.awsapps.com/start
sso_region = us-west-2
EOT
        );
        putenv('HOME=' . dirname($dir));

        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents($tokenLocation, json_encode([
            'accessToken' => 'token',
            'expiresAt' => gmdate('Y-m-d\TH:i:s\Z', \time() - 60),
        ] + $refreshMetadata));
        touch($tokenLocation, \time() - 31);

        $ssoOidc = $this->getTestClient('SsoOidc', [
            'credentials' => false,
            'retries' => 0,
        ]);
        if ($refreshError !== null) {
            $this->addMockResults($ssoOidc, [$refreshError]);
        }

        try {
            (new SsoTokenProvider(
                'default',
                $configFilename,
                $ssoOidc
            ))()->wait();
            $this->fail('Expected an SsoTokenExpiredException.');
        } catch (SsoTokenExpiredException $e) {
            $this->assertInstanceOf(TokenException::class, $e);
            if ($refreshError !== null) {
                $this->assertSame($refreshError, $e->getPrevious());
            }
        } finally {
            unlink($configFilename);
            unlink($tokenLocation);
            rmdir(dirname($tokenLocation));
        }
    }

    public function testSsoSessionUnspecified()
    {
        $dir = $this->clearEnv();
        $ini = <<<EOT
[profile test]
region = us-east-2
[sso-session admin]
sso_region = us-east-1
sso_start_url = https://d-abc123.awsapps.com/start
EOT;

        file_put_contents($dir . '/config', $ini);
        putenv('HOME=' . dirname($dir));
        putenv('AWS_PROFILE=test');

        try {
            $token = call_user_func(TokenProvider::defaultProvider())->wait();
            $this->assertNull($token);
        } catch (\Exception $e) {
            throw $e;
        } finally {
            unlink($dir . '/config');
        }
    }
}
