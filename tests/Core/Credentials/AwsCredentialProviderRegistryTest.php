<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials;

use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialProviderRegistry;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\Provider\ContainerCredentialProvider;
use Aws\Core\Credentials\Provider\EnvCredentialProvider;
use Aws\Core\Credentials\Provider\InstanceProfileProvider;
use Aws\Core\Credentials\Provider\ProfileCredentialProvider;
use Aws\Core\Credentials\Provider\SharedConfigProvider;
use Aws\Core\Credentials\Provider\LegacySsoProvider;
use Aws\Core\Credentials\Provider\SsoSessionProvider;
use Aws\Core\Credentials\Provider\StsAssumeRoleProvider;
use Aws\Core\Credentials\Provider\StsWebIdentityProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\OrderingConstraint;

final class AwsCredentialProviderRegistryTest extends TestCase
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

    public function testStandardRegistryOrdersProvidersLikeTheDefaultChain(): void
    {
        $registry = AwsCredentialProviderRegistry::standard();

        // The STS providers come from the aws/aws-sdk-php-credentials package,
        // which the monorepo autoloads, so the standard registry carries them.
        $this->assertCount(9, $registry->providers());
        $this->assertInstanceOf(EnvCredentialProvider::class, $registry->providers()[0]);
        $this->assertInstanceOf(SharedConfigProvider::class, $registry->providers()[1]);
        $this->assertInstanceOf(StsWebIdentityProvider::class, $registry->providers()[2]);
        $this->assertInstanceOf(SsoSessionProvider::class, $registry->providers()[3]);
        $this->assertInstanceOf(LegacySsoProvider::class, $registry->providers()[4]);
        $this->assertInstanceOf(StsAssumeRoleProvider::class, $registry->providers()[5]);
        $this->assertInstanceOf(ProfileCredentialProvider::class, $registry->providers()[6]);
        $this->assertInstanceOf(ContainerCredentialProvider::class, $registry->providers()[7]);
        $this->assertInstanceOf(InstanceProfileProvider::class, $registry->providers()[8]);
    }

    public function testStandardRegistryClaimsTheStsSlots(): void
    {
        $claimed = AwsCredentialProviderRegistry::standard()->claimedSlotNames();

        $this->assertArrayHasKey(AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::PROFILE_WEB_IDENTITY->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::PROFILE_SSO_SESSION->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::PROFILE_LEGACY_SSO->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::PROFILE_ASSUME_ROLE->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::ENVIRONMENT->value, $claimed);
        $this->assertArrayHasKey(AwsCredentialSource::EC2_INSTANCE_METADATA->value, $claimed);
    }

    public function testRegistryWithoutTheStsProvidersLeavesTheirSlotsUnclaimed(): void
    {
        $registry = new AwsCredentialProviderRegistry([
            new EnvCredentialProvider(),
            new SharedConfigProvider(),
            new ProfileCredentialProvider(),
            new ContainerCredentialProvider(),
            new InstanceProfileProvider(),
        ]);

        $this->assertCount(5, $registry->providers());
        $this->assertArrayNotHasKey(AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV->value, $registry->claimedSlotNames());
        $this->assertArrayNotHasKey(AwsCredentialSource::PROFILE_WEB_IDENTITY->value, $registry->claimedSlotNames());
        $this->assertArrayNotHasKey(AwsCredentialSource::PROFILE_SSO_SESSION->value, $registry->claimedSlotNames());
        $this->assertArrayNotHasKey(AwsCredentialSource::PROFILE_LEGACY_SSO->value, $registry->claimedSlotNames());
        $this->assertArrayNotHasKey(AwsCredentialSource::PROFILE_ASSUME_ROLE->value, $registry->claimedSlotNames());
    }

    public function testLegacySsoComesBeforeStaticKeys(): void
    {
        $order = $this->registeredOrder('', <<<CFG
[default]
sso_account_id = 123456789012
sso_role_name = SampleRole
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
aws_access_key_id = K
aws_secret_access_key = S
CFG);

        $this->assertSame(['ProfileLegacySso', 'Profile', 'Ec2InstanceMetadata'], $order);
    }

    public function testSsoSessionComesBeforeStaticKeysAndCredentialProcess(): void
    {
        $order = $this->registeredOrder('', <<<CFG
[default]
sso_session = dev
sso_account_id = 123456789012
sso_role_name = SampleRole
aws_access_key_id = K
aws_secret_access_key = S

[sso-session dev]
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG);

        $this->assertSame(['ProfileSsoSession', 'Profile', 'Ec2InstanceMetadata'], $order);
    }

    public function testStandardRegistrySkipsAProviderClassThatIsNotInstalled(): void
    {
        $method = new \ReflectionMethod(AwsCredentialProviderRegistry::class, 'installedProvider');

        $this->assertSame([], $method->invoke(null, 'Aws\\Core\\Credentials\\Provider\\NotInstalledProvider'));
        $this->assertCount(1, $method->invoke(null, StsAssumeRoleProvider::class));
    }

    public function testEnvironmentKeysComeBeforeWebIdentity(): void
    {
        putenv('AWS_ACCESS_KEY_ID=ENV');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $this->tempFile('TOKEN'));
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');

        $this->assertSame(['Environment'], $this->registeredOrder());
    }

    public function testEnvironmentWebIdentityComesBeforeProfileSources(): void
    {
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $this->tempFile('TOKEN'));
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');

        $order = $this->registeredOrder("[default]\naws_access_key_id = K\naws_secret_access_key = S\n");

        $this->assertSame(['StsWebIdentity'], $order);
    }

    public function testProfileWebIdentityComesBeforeKeys(): void
    {
        $token = $this->tempFile('TOKEN');
        $order = $this->registeredOrder('', <<<CFG
[default]
role_arn = arn:aws:iam::123456789012:role/demo
web_identity_token_file = {$token}
aws_access_key_id = K
aws_secret_access_key = S
CFG);

        $this->assertSame(['StsWebIdentity'], $order);
    }

    public function testAssumeRoleComesBeforeStaticKeys(): void
    {
        $order = $this->registeredOrder('', <<<CFG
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

    public function testWithProviderReturnsExtendedRegistry(): void
    {
        $registry = AwsCredentialProviderRegistry::standard();
        $extra = new /** @implements ChainIdentityProviderInterface<AwsCredentialsIdentityInterface> */ class implements ChainIdentityProviderInterface {
            public function name(): string { return 'custom'; }
            public function ordering(): OrderingConstraint { return OrderingConstraint::after('ENVIRONMENT'); }
            public function featureIds(): array { return []; }
            public function setup(ChainSetup $setup): void {}
        };

        $updated = $registry->withProvider($extra);

        $this->assertCount(9, $registry->providers());
        $this->assertCount(10, $updated->providers());
        $this->assertSame($extra, $updated->providers()[9]);
    }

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
        file_put_contents($dir . '/credentials', $credentials);
        file_put_contents($dir . '/config', $config);

        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $dir . '/credentials',
            AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
        ]);
        foreach (AwsCredentialProviderRegistry::standard()->providers() as $provider) {
            if ($setup->isTerminal()) {
                break;
            }

            $setup->setCurrentProvider($provider);
            $provider->setup($setup);
        }

        $names = [];
        foreach ($setup->registrations() as $registration) {
            $names[] = $registration['metadata']->providerName;
        }

        return $names;
    }

    private function tempFile(string $contents): string
    {
        $path = sys_get_temp_dir() . '/aws-std-registry-' . bin2hex(random_bytes(6)) . '-token';
        file_put_contents($path, $contents);

        return $path;
    }
}
