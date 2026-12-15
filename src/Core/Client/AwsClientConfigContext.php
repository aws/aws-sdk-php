<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Client;

use Aws\Core\Credentials\AwsConfigFile;
use Aws\Core\Credentials\AwsProfile;
use Smithy\Core\Shape\SensitiveDataRedactor;

/**
 * Snapshot AWS client config inputs at construction time.
 */
final class AwsClientConfigContext
{
    /**
     * @param array<string, string> $env
     */
    public function __construct(
        public readonly array $env,
        public readonly string $profileName,
        public readonly ?string $credentialsFilePath,
        public readonly ?string $configFilePath,
        public readonly AwsConfigFile $profileFile,
        public readonly ?AwsProfile $profile
    ) {}

    /**
     * Return a representation for PHP debugging functions that lists the
     * environment variable names and masks their values.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'env' => \array_map(
                static fn(string $_value): string
                    => SensitiveDataRedactor::REDACTED,
                $this->env
            ),
            'profileName' => $this->profileName,
            'credentialsFilePath' => $this->credentialsFilePath,
            'configFilePath' => $this->configFilePath,
            'profileFile' => $this->profileFile,
            'profile' => $this->profile
        ];
    }

    /**
     * Return one snapshotted env var.
     */
    public function env(string $name): ?string
    {
        return $this->env[$name] ?? null;
    }
}
