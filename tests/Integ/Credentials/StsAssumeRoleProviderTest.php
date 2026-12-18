<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Credentials;

use Aws\Core\Credentials\AwsConfigFile;
use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\Provider\EnvCredentialProvider;
use Aws\Core\Credentials\Provider\StsAssumeRoleProvider;
use Aws\Services\Sts\StsClient;
use Aws\Services\Sts\StsClientConfig;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainSetup;

/**
 * Run the STS assume-role provider against real STS.
 *
 * Needs the environment variable `SMITHY_IT_ROLE_ARN` and long-term or
 * session credentials in the standard environment variables, which the
 * profile uses as its `credential_source`. Skipped without them. STS creates
 * no resources. Credential values are never printed.
 */
final class StsAssumeRoleProviderTest extends TestCase
{
    public function testAssumesTheRoleFromEnvironmentCredentialSource(): void
    {
        $roleArn = \getenv('SMITHY_IT_ROLE_ARN');
        if (!\is_string($roleArn) || $roleArn === '') {
            self::markTestSkipped('Set SMITHY_IT_ROLE_ARN to a role these credentials can assume.');
        }

        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for STS integration tests: ' . $missing);
        }

        $dir = \sys_get_temp_dir() . '/aws-sts-provider-integ-' . \bin2hex(\random_bytes(6));
        \mkdir($dir, 0777, true);
        \file_put_contents($dir . '/config', "[default]\nrole_arn = {$roleArn}\ncredential_source = Environment\nregion = "
            . IntegEnvironment::region() . "\n");

        $provider = new StsAssumeRoleProvider();
        $setup = new ChainSetup(
            [
                AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
                AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $dir . '/credentials',
            ],
            sourceProviders: [new EnvCredentialProvider()]
        );
        $setup->setCurrentProvider($provider);
        $file = AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config');
        $setup->setProperty(AwsCredentialChainContext::PROFILE_FILE, $file);
        $setup->setProperty(AwsCredentialChainContext::PROFILE, $file->getProfile('default'));
        $provider->setup(AwsCredentialsIdentityInterface::class, $setup);

        try {
            $registrations = $setup->registrations();
            self::assertCount(1, $registrations);
            $assumed = $registrations[0]['resolver']->resolveIdentity()->unwrap();
            self::assertInstanceOf(AwsCredentialsIdentityInterface::class, $assumed);
        } finally {
            @\unlink($dir . '/config');
            @\rmdir($dir);
        }

        $identity = (new StsClient(new StsClientConfig(
            region: IntegEnvironment::region(),
            credentials: $assumed,
        )))->getCallerIdentity();

        self::assertStringContainsString(':assumed-role/', (string) $identity->arn);
    }
}
