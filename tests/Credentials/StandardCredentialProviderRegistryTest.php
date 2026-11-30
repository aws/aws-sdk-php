<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials;

use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\Provider\ContainerCredentialProvider;
use Aws\Core\Credentials\Provider\EnvCredentialProvider;
use Aws\Core\Credentials\Provider\InstanceProfileProvider;
use Aws\Core\Credentials\Provider\ProfileCredentialProvider;
use Aws\Core\Credentials\Provider\SharedConfigProvider;
use Aws\Core\Credentials\Provider\StsAssumeRoleProvider;
use Aws\Core\Credentials\Provider\StsWebIdentityProvider;
use Aws\Core\Credentials\StandardCredentialProviderRegistry;
use Aws\Core\Credentials\AwsCredentialChainContext;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\ChainSetup;

final class StandardCredentialProviderRegistryTest extends TestCase
{
    private const VARS = [
        'AWS_ACCESS_KEY_ID',
        'AWS_SECRET_ACCESS_KEY',
        'AWS_SESSION_TOKEN',
        'AWS_WEB_IDENTITY_TOKEN_FILE',
        'AWS_ROLE_ARN',
        'AWS_PROFILE',
        'AWS_CONTAINER_CREDENTIALS_FULL_URI',
        'AWS_CONTAINER_CREDENTIALS_RELATIVE_URI',
    ];

    /** @var array<string, string|false> */
    private array $originalEnv = [];

    protected function setUp(): void
    {
        foreach (self::VARS as $name) {
            $this->originalEnv[$name] = getenv($name);
            putenv($name);
            unset($_ENV[$name]);
        }
    }

    protected function tearDown(): void
    {
        foreach (self::VARS as $name) {
            $prior = $this->originalEnv[$name] ?? false;
            if ($prior === false) {
                putenv($name);
            } else {
                putenv("{$name}={$prior}");
            }
        }
    }

    public function testCreateBuildsTheFullStandardChain(): void
    {
        $registry = StandardCredentialProviderRegistry::create();

        $this->assertCount(7, $registry->providers());
        $this->assertInstanceOf(EnvCredentialProvider::class, $registry->providers()[0]);
        $this->assertInstanceOf(SharedConfigProvider::class, $registry->providers()[1]);
        $this->assertInstanceOf(StsWebIdentityProvider::class, $registry->providers()[2]);
        $this->assertInstanceOf(StsAssumeRoleProvider::class, $registry->providers()[3]);
        $this->assertInstanceOf(ProfileCredentialProvider::class, $registry->providers()[4]);
        $this->assertInstanceOf(ContainerCredentialProvider::class, $registry->providers()[5]);
        $this->assertInstanceOf(InstanceProfileProvider::class, $registry->providers()[6]);
    }

    public function testCreateClaimsTheServiceBackedSlots(): void
    {
        $claimed = StandardCredentialProviderRegistry::create()->claimedSlotNames();

        // Slots owned by the two STS providers must be claimed so
        // the chain does not emit a "missing provider" hint for them.
        $this->assertArrayHasKey(AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::PROFILE_WEB_IDENTITY->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::PROFILE_ASSUME_ROLE->value, $claimed);
        // Plus the slots owned by the core providers.
        $this->assertArrayHasKey(AwsCredentialSource::ENVIRONMENT->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::EC2_INSTANCE_METADATA->value, $claimed);
    }

    public function testEnvironmentKeysComeBeforeEveryOtherSource(): void
    {
        putenv('AWS_ACCESS_KEY_ID=ENV');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $this->tempFile('token', 'TOKEN'));
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');

        $order = $this->registeredOrder(credentials: "[default]\naws_access_key_id = K\naws_secret_access_key = S\n");

        $this->assertSame(['Environment'], $order);
    }

    public function testEnvironmentWebIdentityComesBeforeProfileSources(): void
    {
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $this->tempFile('token', 'TOKEN'));
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');

        $order = $this->registeredOrder(credentials: "[default]\naws_access_key_id = K\naws_secret_access_key = S\n");

        $this->assertSame(['StsWebIdentity'], $order);
    }

    public function testProfileWebIdentityComesBeforeKeys(): void
    {
        $token = $this->tempFile('token', 'TOKEN');
        $order = $this->registeredOrder(config: <<<CFG
[default]
role_arn = arn:aws:iam::123456789012:role/demo
web_identity_token_file = {$token}
aws_access_key_id = K
aws_secret_access_key = S
CFG);

        $this->assertSame(['StsWebIdentity'], $order);
    }

    public function testCredentialProcessComesBeforeStaticKeysAndAssumeRole(): void
    {
        $order = $this->registeredOrder(config: <<<CFG
[default]
role_arn = arn:aws:iam::123456789012:role/demo
source_profile = other
aws_access_key_id = K
aws_secret_access_key = S
credential_process = {PROCESS}

[other]
aws_access_key_id = O
aws_secret_access_key = S
CFG);

        $this->assertSame(['Profile', 'Ec2InstanceMetadata'], $order);
        $this->assertSame(['v'], $this->lastFeatureIds);
        $this->assertSame('PROC', $this->lastResolved?->getAccessKeyId());
    }

    public function testAssumeRoleComesBeforeStaticKeys(): void
    {
        $order = $this->registeredOrder(config: <<<CFG
[default]
role_arn = arn:aws:iam::123456789012:role/demo
source_profile = other
aws_access_key_id = K
aws_secret_access_key = S

[other]
aws_access_key_id = O
aws_secret_access_key = S
CFG);

        $this->assertSame(['ProfileAssumeRole'], $order);
    }

    public function testCredentialsFileKeysComeBeforeConfigFileKeys(): void
    {
        $order = $this->registeredOrder(
            credentials: "[default]\naws_access_key_id = CREDS\naws_secret_access_key = S\n",
            config: "[default]\naws_access_key_id = CONFIG\naws_secret_access_key = S\ncredential_process = {PROCESS}\n"
        );

        $this->assertSame(['Profile', 'Ec2InstanceMetadata'], $order);
        $this->assertSame(['n'], $this->lastFeatureIds);
        $this->assertSame('CREDS', $this->lastResolved?->getAccessKeyId());
    }

    public function testEcsComesAfterProfileKeys(): void
    {
        putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=/v2/credentials/1');

        $order = $this->registeredOrder(credentials: "[default]\naws_access_key_id = K\naws_secret_access_key = S\n");

        $this->assertSame(['Profile', 'EcsContainer'], $order);
    }

    /** @var list<string> */
    private array $lastFeatureIds = [];
    private ?\Smithy\Auth\Aws\AwsCredentialsIdentityInterface $lastResolved = null;

    /**
     * Run each standard provider's setup in registry order and return the
     * names of the resolvers they register, stopping after a terminal one.
     *
     * @return list<string>
     */
    private function registeredOrder(string $credentials = '', string $config = ''): array
    {
        $dir = sys_get_temp_dir() . '/aws-std-registry-' . bin2hex(random_bytes(6));
        mkdir($dir, 0777, true);
        $script = $dir . '/process.php';
        file_put_contents(
            $script,
            "<?php echo json_encode(['Version' => 1, 'AccessKeyId' => 'PROC', 'SecretAccessKey' => 'S']);"
        );
        $process = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script);
        file_put_contents($dir . '/credentials', str_replace('{PROCESS}', $process, $credentials));
        file_put_contents($dir . '/config', str_replace('{PROCESS}', $process, $config));

        $setup = new ChainSetup([
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $dir . '/credentials',
            AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
        ]);
        foreach (StandardCredentialProviderRegistry::create()->providers() as $provider) {
            if ($setup->isTerminal()) {
                break;
            }

            $setup->setCurrentProvider($provider);
            $provider->setup($setup);
        }

        $names = [];
        foreach ($setup->registrations() as $registration) {
            $names[] = $registration['metadata']->providerName;
            if ($registration['metadata']->providerName === 'Profile') {
                $this->lastFeatureIds = $registration['metadata']->featureIds;
                // Only the local Profile provider resolves here; no network source runs.
                $this->lastResolved = $registration['resolver']->resolveIdentity()->identity;
            }
        }

        return $names;
    }

    private function tempFile(string $name, string $contents): string
    {
        $path = sys_get_temp_dir() . '/aws-std-registry-' . bin2hex(random_bytes(6)) . '-' . $name;
        file_put_contents($path, $contents);

        return $path;
    }
}
