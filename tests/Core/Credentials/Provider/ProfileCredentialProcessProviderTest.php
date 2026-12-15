<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Provider;

use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsProfile;
use Aws\Core\Credentials\Provider\ProfileCredentialProcessProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\BearerToken;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityResolverInterface;

final class ProfileCredentialProcessProviderTest extends TestCase
{
    public function testSetupRegistersTerminalResolverForCredentialProcess(): void
    {
        $provider = new ProfileCredentialProcessProvider();
        $setup = $this->setupFor(['credential_process' => $this->processCommand('PROC')]);
        $setup->setCurrentProvider($provider);

        $provider->setup(AwsCredentialsIdentityInterface::class, $setup);

        $this->assertTrue($setup->isTerminal());
        $registration = $setup->registrations()[0];
        $this->assertSame('ProfileCredentialProcess', $registration['metadata']->providerName);
        $this->assertSame(['v', 'w'], $registration['metadata']->featureIds);
        $identity = $registration['resolver']->resolveIdentity()->unwrap();
        $this->assertInstanceOf(AwsCredentialsIdentityInterface::class, $identity);
        $this->assertSame('PROC', $identity->getAccessKeyId());
        $this->assertTrue($registration['resolver']->isInvalidationSupported());
    }

    public function testProfileWithoutCredentialProcessRegistersNothing(): void
    {
        $provider = new ProfileCredentialProcessProvider();
        $setup = $this->setupFor(['aws_access_key_id' => 'AKID', 'aws_secret_access_key' => 'SECRET']);
        $setup->setCurrentProvider($provider);

        $provider->setup(AwsCredentialsIdentityInterface::class, $setup);

        $this->assertSame([], $setup->registrations());
    }

    public function testCreatesNoResolverForOtherIdentityTypes(): void
    {
        $setup = $this->setupFor(['credential_process' => $this->processCommand('PROC')]);

        $this->assertNull((new ProfileCredentialProcessProvider())->createResolver(BearerToken::class, $setup));
    }

    public function testUnassembledProviderReportsAMiss(): void
    {
        $this->assertNull((new ProfileCredentialProcessProvider())->resolveIdentity()->identity);
    }

    public function testReturnsCredentialsFromCredentialProcessJsonOutput(): void
    {
        $script = $this->makeScript(<<<'PHP'
<?php
echo json_encode([
    'Version' => 1,
    'AccessKeyId' => 'AKID',
    'SecretAccessKey' => 'SECRET',
    'SessionToken' => 'TOKEN',
    'Expiration' => gmdate('c', time() + 3600),
]);
PHP);

        $identity = $this->resolverFor($this->phpCommand($script))->resolveIdentity()->unwrap();

        $this->assertInstanceOf(AwsCredentials::class, $identity);
        $this->assertSame('AKID', $identity->getAccessKeyId());
        $this->assertSame('SECRET', $identity->getSecretAccessKey());
        $this->assertSame('TOKEN', $identity->getSessionToken());
        $this->assertNotNull($identity->getExpirationTime());
    }

    public function testRejectsInvalidVersion(): void
    {
        $script = $this->makeScript(
            "<?php echo json_encode(['Version' => 2, 'AccessKeyId' => 'A', 'SecretAccessKey' => 'B']);"
        );
        $resolver = $this->resolverFor($this->phpCommand($script));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('credential_process does not return Version == 1');

        $resolver->resolveIdentity()->unwrap();
    }

    public function testRejectsExpiredCredentials(): void
    {
        $script = $this->makeScript(<<<'PHP'
<?php
echo json_encode([
    'AccessKeyId' => 'AKID',
    'SecretAccessKey' => 'SECRET',
    'Expiration' => gmdate('c', time() - 60),
]);
PHP);
        $resolver = $this->resolverFor($this->phpCommand($script));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('credential_process returned expired credentials');

        $resolver->resolveIdentity()->unwrap();
    }

    public function testCachesCredentialProcessResultsUntilInvalidated(): void
    {
        $stateFile = tempnam(sys_get_temp_dir(), 'profile-process-state-');
        self::assertNotFalse($stateFile);

        try {
            file_put_contents($stateFile, json_encode([
                'Version' => 1,
                'AccessKeyId' => 'FIRST',
                'SecretAccessKey' => 'SECRET',
                'Expiration' => gmdate('c', time() + 3600),
            ]));

            $script = $this->makeScript(
                '<?php echo file_get_contents(' . var_export($stateFile, true) . ');'
            );
            $resolver = $this->resolverFor($this->phpCommand($script));

            $first = $resolver->resolveIdentity()->unwrap();

            file_put_contents($stateFile, json_encode([
                'Version' => 1,
                'AccessKeyId' => 'SECOND',
                'SecretAccessKey' => 'SECRET',
                'Expiration' => gmdate('c', time() + 3600),
            ]));

            $second = $resolver->resolveIdentity()->unwrap();
            $resolver->invalidate($first);
            $third = $resolver->resolveIdentity()->unwrap();

            $this->assertSame('FIRST', $first->getAccessKeyId());
            $this->assertSame('FIRST', $second->getAccessKeyId());
            $this->assertSame('SECOND', $third->getAccessKeyId());
        } finally {
            @unlink($stateFile);
        }
    }

    public function testRefreshesCredentialProcessResultsInsideRefreshWindow(): void
    {
        $stateFile = tempnam(sys_get_temp_dir(), 'profile-process-state-');
        self::assertNotFalse($stateFile);

        try {
            file_put_contents($stateFile, json_encode([
                'Version' => 1,
                'AccessKeyId' => 'FIRST',
                'SecretAccessKey' => 'SECRET',
                'Expiration' => gmdate('c', time() + 60),
            ]));

            $script = $this->makeScript(
                '<?php echo file_get_contents(' . var_export($stateFile, true) . ');'
            );
            $resolver = $this->resolverFor($this->phpCommand($script), 300);

            $first = $resolver->resolveIdentity()->unwrap();

            file_put_contents($stateFile, json_encode([
                'Version' => 1,
                'AccessKeyId' => 'SECOND',
                'SecretAccessKey' => 'SECRET',
                'Expiration' => gmdate('c', time() + 3600),
            ]));

            $second = $resolver->resolveIdentity()->unwrap();

            $this->assertSame('FIRST', $first->getAccessKeyId());
            $this->assertSame('SECOND', $second->getAccessKeyId());
        } finally {
            @unlink($stateFile);
        }
    }

    /**
     * @return IdentityResolverInterface<AwsCredentialsIdentityInterface>
     */
    private function resolverFor(string $command, ?int $refreshWindowSeconds = null): IdentityResolverInterface
    {
        $resolver = (new ProfileCredentialProcessProvider($refreshWindowSeconds))->createResolver(
            AwsCredentialsIdentityInterface::class,
            $this->setupFor(['credential_process' => $command])
        );
        self::assertNotNull($resolver);

        return $resolver;
    }

    /**
     * @param array<string, string> $values
     * @return ChainSetup
     */
    private function setupFor(array $values): ChainSetup
    {
        $setup = new ChainSetup([
            AwsCredentialChainContext::PROFILE => new AwsProfile('p', $values),
        ]);

        return $setup;
    }

    private function processCommand(string $accessKey): string
    {
        return $this->phpCommand($this->makeScript(
            "<?php echo json_encode(['Version' => 1, 'AccessKeyId' => '{$accessKey}', 'SecretAccessKey' => 'SECRET']);"
        ));
    }

    private function makeScript(string $contents): string
    {
        $path = sys_get_temp_dir() . '/profile-process-' . bin2hex(random_bytes(6)) . '.php';
        file_put_contents($path, $contents);
        return $path;
    }

    private function phpCommand(string $script): string
    {
        return escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script);
    }
}
