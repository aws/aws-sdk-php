<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials\Provider;

use Aws\Core\Credentials\AwsConfigFile;
use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\AwsProfile;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\OrderingConstraint;

/**
 * Load shared config state into the credential chain.
 *
 * This provider is responsible for parsing the AWS shared credentials and
 * config files, selecting the active profile, and exposing that profile to
 * later providers through the chain setup property bag. A profile or parsed
 * file already in the setup is used as is. It also records the
 * profile's detected credential sources so the chain can emit missing-module
 * hints when a configured source is missing its provider.
 */
final class SharedConfigProvider implements ChainIdentityProviderInterface
{
    public const ENV_PROFILE = 'AWS_PROFILE';
    public const ENV_SHARED_CREDENTIALS_FILE = 'AWS_SHARED_CREDENTIALS_FILE';
    public const ENV_CONFIG_FILE = 'AWS_CONFIG_FILE';

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return AwsCredentialSource::SHARED_CONFIG->canonicalName();
    }

    /**
     * Return the provider ordering.
     */
    public function ordering(): OrderingConstraint
    {
        return OrderingConstraint::standard(AwsCredentialSource::SHARED_CONFIG->value);
    }

    /**
     * Return the emitted feature IDs.
     *
     * @return list<string>
     */
    public function featureIds(): array
    {
        return [];
    }

    /**
     * Load the shared profile state into the chain setup.
     *
     * @return void
     */
    public function setup(string $identityType, ChainSetup $setup): void
    {
        $profileName = self::resolveProfileName($setup);
        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        if (!$profile instanceof AwsProfile) {
            $profileFile = $this->resolveProfileFile($setup);
            $profile = $profileFile->getProfile($profileName);
            if (!$profile instanceof AwsProfile) {
                return;
            }

            $setup->setProperty(AwsCredentialChainContext::PROFILE, $profile);
        }

        $this->markDetectedSources($setup, $profile);
    }

    /**
     * Load the shared files from the given paths, falling back to the process environment.
     */
    public static function loadConfigFile(?string $credentialsFile = null, ?string $configFile = null): AwsConfigFile
    {
        return AwsConfigFile::fromEnvironment(self::locationEnv(self::readEnv(...)), $credentialsFile, $configFile);
    }

    /**
     * @param ChainSetup $setup
     */
    private function resolveProfileFile(ChainSetup $setup): AwsConfigFile
    {
        $profileFile = $setup->getProperty(AwsCredentialChainContext::PROFILE_FILE);
        if ($profileFile instanceof AwsConfigFile) {
            return $profileFile;
        }

        $credentialsFile = $setup->getProperty(AwsCredentialChainContext::CREDENTIALS_FILE_PATH);
        $configFile = $setup->getProperty(AwsCredentialChainContext::CONFIG_FILE_PATH);
        $resolved = AwsConfigFile::fromEnvironment(
            self::locationEnv($setup->getenv(...)),
            \is_string($credentialsFile) ? $credentialsFile : null,
            \is_string($configFile) ? $configFile : null
        );
        $setup->setProperty(AwsCredentialChainContext::PROFILE_FILE, $resolved);

        return $resolved;
    }

    /**
     * Return the profile name for the chain, resolving it once and storing it
     * in the setup: the profile override, else `AWS_PROFILE`, else `default`.
     */
    public static function resolveProfileName(ChainSetup $setup): string
    {
        $stored = $setup->getProperty(AwsCredentialChainContext::PROFILE_NAME);
        if (\is_string($stored) && $stored !== '') {
            return $stored;
        }

        $override = $setup->getProperty(
            AwsCredentialChainContext::PROFILE_NAME_OVERRIDE
        );
        $name = \is_string($override) && $override !== ''
            ? $override
            : ($setup->getenv(self::ENV_PROFILE) ?? 'default');
        $setup->setProperty(AwsCredentialChainContext::PROFILE_NAME, $name);

        return $name;
    }

    /**
     * @param ChainSetup $setup
     */
    private function markDetectedSources(
        ChainSetup $setup,
        AwsProfile $profile
    ): void
    {
        foreach ($profile->detectedCredentialSources() as $source) {
            $setup->markDetected($source->value);
        }
    }

    /**
     * Return the env values used to locate the shared files.
     *
     * @param callable(string): ?string $getenv
     * @return array<string, ?string>
     */
    private static function locationEnv(callable $getenv): array
    {
        $env = [];
        foreach (AwsConfigFile::ENV_NAMES as $name) {
            $env[$name] = $getenv($name);
        }

        return $env;
    }

    /**
     * Read an env var.
     */
    private static function readEnv(string $name): ?string
    {
        $value = $_ENV[$name] ?? getenv($name);
        if ($value === false || $value === '') {
            return null;
        }

        return (string) $value;
    }
}
