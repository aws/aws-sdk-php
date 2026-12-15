<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials\Provider;

use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\AwsProfile;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\StaticCredentialProvider;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\OrderingConstraint;

/**
 * Resolve static or session keys from the selected shared-config profile.
 *
 * One instance owns one slot: `PROFILE_SESSION_KEYS` resolves
 * `aws_access_key_id`, `aws_secret_access_key` and `aws_session_token`;
 * `PROFILE_STATIC_KEYS` resolves the two keys without a session token. Both
 * defer when the profile sets `role_arn`, so the role, not the keys, is the
 * profile's identity. The keys are read once during assembly.
 */
final class ProfileKeysProvider implements ChainIdentityProviderInterface
{
    /**
     * Create a profile keys provider for one slot.
     *
     * @throws \InvalidArgumentException When `$source` is not a profile keys
     *     slot.
     */
    public function __construct(
        private readonly AwsCredentialSource $source = AwsCredentialSource::PROFILE_STATIC_KEYS
    ) {
        if ($source !== AwsCredentialSource::PROFILE_STATIC_KEYS
            && $source !== AwsCredentialSource::PROFILE_SESSION_KEYS
        ) {
            throw new \InvalidArgumentException(
                'ProfileKeysProvider supports PROFILE_STATIC_KEYS and PROFILE_SESSION_KEYS, not '
                . $source->value
            );
        }
    }

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return $this->source->canonicalName();
    }

    /**
     * Return the provider ordering.
     */
    public function ordering(): OrderingConstraint
    {
        return OrderingConstraint::standard($this->source->value);
    }

    /**
     * Return the emitted feature IDs.
     *
     * @return list<string>
     */
    public function featureIds(): array
    {
        return ['n'];
    }

    /**
     * Register a terminal resolver when the selected profile holds this
     * slot's keys and no role.
     *
     * @return void
     */
    public function setup(string $identityType, ChainSetup $setup): void
    {
        if (!\is_a(AwsCredentials::class, $identityType, true)) {
            return;
        }

        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        if (!$profile instanceof AwsProfile || $profile->get('role_arn') !== null) {
            return;
        }

        $credentials = self::credentials($profile);
        if ($credentials === null
            || ($credentials->sessionToken !== null)
                !== ($this->source === AwsCredentialSource::PROFILE_SESSION_KEYS)
        ) {
            return;
        }

        $setup->addTerminalResolver(new StaticCredentialProvider($credentials));
    }

    /**
     * Return the profile's complete keys, or null when either key is missing.
     */
    public static function credentials(AwsProfile $profile): ?AwsCredentials
    {
        $accessKey = $profile->get('aws_access_key_id');
        $secretKey = $profile->get('aws_secret_access_key');
        if ($accessKey === null || $secretKey === null) {
            return null;
        }

        return new AwsCredentials(
            accessKeyId: $accessKey,
            secretAccessKey: $secretKey,
            sessionToken: $profile->get('aws_session_token'),
            accountId: $profile->get('aws_account_id')
        );
    }
}
