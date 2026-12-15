<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials\Provider;

use Aws\Core\Credentials\AwsCredentialChain;
use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\AwsProfile;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\CachingIdentityResolver;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\OrderingConstraint;
use Smithy\Auth\SourceIdentityProviderInterface;

/**
 * Resolve credentials from the `credential_process` of a shared-config
 * profile.
 *
 * The command is captured during assembly and runs when the credential
 * cache is populated or refreshed. As a named source, the provider resolves
 * the profile in the setup's {@see AwsCredentialChainContext::PROFILE}
 * property.
 *
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class ProfileCredentialProcessProvider implements
    SourceIdentityProviderInterface,
    IdentityResolverInterface
{
    private ?string $command = null;

    /**
     * Create a profile credential process provider.
     *
     * @param int|null $refreshWindowSeconds Advisory refresh window passed to
     *     the caching resolver. Null derives it from the credential lifetime.
     */
    public function __construct(
        private readonly ?int $refreshWindowSeconds = null
    ) {}

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return AwsCredentialSource::PROFILE_CREDENTIAL_PROCESS->canonicalName();
    }

    /**
     * Return the provider ordering.
     */
    public function ordering(): OrderingConstraint
    {
        return OrderingConstraint::standard(AwsCredentialSource::PROFILE_CREDENTIAL_PROCESS->value);
    }

    /**
     * Return the emitted feature IDs.
     *
     * @return list<string>
     */
    public function featureIds(): array
    {
        return ['v', 'w'];
    }

    /**
     * Register a terminal resolver when the selected profile sets
     * `credential_process`.
     *
     * @return void
     */
    public function setup(string $identityType, ChainSetup $setup): void
    {
        $resolver = $this->createResolver($identityType, $setup);
        if ($resolver !== null) {
            $setup->addTerminalResolver($resolver);
        }
    }

    /**
     * Create a caching resolver for the setup profile's
     * `credential_process`, or null when it sets none.
     *
     * @return CachingIdentityResolver<AwsCredentialsIdentityInterface>|null
     */
    public function createResolver(
        string $identityType,
        ChainSetup $setup
    ): ?CachingIdentityResolver
    {
        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        if (!\is_a(AwsCredentials::class, $identityType, true)
            || !$profile instanceof AwsProfile
        ) {
            return null;
        }

        $command = $profile->get('credential_process');
        if ($command === null) {
            return null;
        }

        $resolver = clone $this;
        $resolver->command = $command;

        return new CachingIdentityResolver(
            $resolver,
            $this->refreshWindowSeconds,
            AwsCredentialChain::sameCredential(...)
        );
    }

    /**
     * Run the captured command and parse its credentials.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        if ($this->command === null) {
            return IdentityResult::notFound(
                self::class,
                'No credential_process is configured'
            );
        }

        return IdentityResult::success(
            $this->parseCredentialProcessCredentials($this->runCommand($this->command))
        );
    }

    /**
     * Leave invalidation to the wrapping cache, which holds the identity state.
     */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
    }

    /**
     * Return true: each run of the command can return new credentials.
     */
    public function isInvalidationSupported(): bool
    {
        return true;
    }

    private function parseCredentialProcessCredentials(string $output): AwsCredentials
    {
        $data = json_decode($output, true);
        if (!\is_array($data)) {
            throw new \RuntimeException('credential_process returned invalid JSON');
        }

        if (isset($data['Version']) && $data['Version'] !== 1) {
            throw new \RuntimeException('credential_process does not return Version == 1');
        }

        $accessKey = $data['AccessKeyId'] ?? null;
        $secretKey = $data['SecretAccessKey'] ?? null;
        if (!\is_string($accessKey) || $accessKey === '') {
            throw new \RuntimeException('credential_process does not return valid credentials');
        }

        if (!\is_string($secretKey) || $secretKey === '') {
            throw new \RuntimeException('credential_process does not return valid credentials');
        }

        $sessionToken = $data['SessionToken'] ?? null;
        if ($sessionToken !== null && !\is_string($sessionToken)) {
            $sessionToken = null;
        }

        return new AwsCredentials(
            $accessKey,
            $secretKey,
            $sessionToken,
            $this->parseExpiration($data['Expiration'] ?? null)
        );
    }

    private function parseExpiration(mixed $expiration): ?float
    {
        if ($expiration === null) {
            return null;
        }

        if (!\is_string($expiration) || $expiration === '') {
            throw new \RuntimeException('credential_process returned invalid expiration');
        }

        try {
            $expirationTime = new \DateTimeImmutable($expiration);
        } catch (\Exception) {
            throw new \RuntimeException('credential_process returned invalid expiration');
        }

        $timestamp = (float) $expirationTime->getTimestamp();
        if ($timestamp <= microtime(true)) {
            throw new \RuntimeException('credential_process returned expired credentials');
        }

        return $timestamp;
    }

    private function runCommand(string $command): string
    {
        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($command, $descriptorSpec, $pipes);
        if (!is_resource($process)) {
            throw new \RuntimeException('Unable to execute credential_process command');
        }

        fclose($pipes[0]);
        $stdout = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            $message = trim((string) $stderr);
            if ($message === '') {
                $message = 'credential_process exited with code ' . $exitCode;
            }

            throw new \RuntimeException($message);
        }

        return (string) $stdout;
    }
}
