<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials;

use Aws\Core\Credentials\AwsCredentialProviderRegistry;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\Provider\ContainerCredentialProvider;
use Aws\Core\Credentials\Provider\EnvCredentialProvider;
use Aws\Core\Credentials\Provider\InstanceProfileProvider;
use Aws\Core\Credentials\Provider\ProfileCredentialProvider;
use Aws\Core\Credentials\Provider\SharedConfigProvider;
use Aws\Core\Credentials\Provider\StsAssumeRoleProvider;
use Aws\Core\Credentials\Provider\StsWebIdentityProvider;

/**
 * Assemble the full standard AWS credential chain.
 *
 * Core's {@see AwsCredentialProviderRegistry} only knows the providers that
 * resolve credentials without calling a service. The providers that call STS
 * live in this package, which sits above core and above the service
 * packages, so wiring them here keeps core free of any service import and
 * leaves the package dependency graph acyclic.
 *
 * This is the composition that {@see AwsCredentialProviderRegistry::standard()}
 * used to return before the service providers were split out. Install this
 * package to opt into AssumeRole and WebIdentity resolution; otherwise core's standard chain resolves the remaining sources.
 */
final class StandardCredentialProviderRegistry
{
    /**
     * Build the full standard credential provider registry.
     *
     * The returned registry carries the non-service providers from core plus
     * the two STS providers from this package, and claims the
     * credential slots those two providers own so the chain's "missing
     * provider" hints stay accurate.
     *
     * The providers run in the order of the AWS SDK for PHP v3 default chain:
     * environment keys, web identity (environment, then profile), the shared
     * config profile (assume role, then the profile
     * provider with `credential_process` before keys, credentials file before
     * config file), ECS, then EC2 instance metadata.
     */
    public static function create(): AwsCredentialProviderRegistry
    {
        return new AwsCredentialProviderRegistry(
            [
                new EnvCredentialProvider(),
                new SharedConfigProvider(),
                new StsWebIdentityProvider(),
                new StsAssumeRoleProvider(),
                new ProfileCredentialProvider(),
                new ContainerCredentialProvider(),
                new InstanceProfileProvider(),
            ],
            [
                AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV,
                AwsCredentialSource::PROFILE_WEB_IDENTITY,
                AwsCredentialSource::PROFILE_ASSUME_ROLE,
            ]
        );
    }
}
