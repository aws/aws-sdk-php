<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Aws\Core\Credentials\AwsConfigFile;
use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\Provider\ContainerCredentialProvider;
use Aws\Core\Credentials\Provider\EnvCredentialProvider;
use Aws\Core\Credentials\Provider\InstanceProfileProvider;
use Aws\Core\Credentials\Provider\ProfileCredentialProcessProvider;
use Aws\Core\Credentials\Provider\ProfileKeysProvider;
use Aws\Core\Credentials\Provider\SharedConfigProvider;
use Aws\Core\Credentials\Provider\SsoSessionProvider;
use Aws\Core\Credentials\Provider\StsAssumeRoleProvider;
use Aws\Core\Credentials\Provider\StsWebIdentityProvider;
use Aws\Tests\Utils\Http\MockHttpClient;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\BearerToken;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Http\Message\Response;

/**
 * Turn one modular credential chain test case into chain inputs.
 *
 * Each module token installs the SDK providers for its slots. Providers
 * that resolve locally (environment, shared config, profile keys) run as
 * they are; ECS and IMDS run with a fake transport; assume role runs with an
 * STS client that answers `stsResponse`. Web identity, SSO and
 * `credential_process` use a {@see SimulatedSourceProvider} that mirrors the
 * real provider's name, slot and feature IDs.
 */
final class SpecificationCaseFixture
{
    /**
     * Slots each module token claims.
     */
    private const MODULE_SLOTS = [
        'core' => [
            AwsCredentialSource::ENVIRONMENT,
            AwsCredentialSource::SHARED_CONFIG,
            AwsCredentialSource::PROFILE_STATIC_KEYS,
            AwsCredentialSource::PROFILE_SESSION_KEYS,
            AwsCredentialSource::PROFILE_CREDENTIAL_PROCESS,
        ],
        'sts' => [
            AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV,
            AwsCredentialSource::PROFILE_ASSUME_ROLE,
            AwsCredentialSource::PROFILE_WEB_IDENTITY,
        ],
        'sso' => [
            AwsCredentialSource::PROFILE_SSO_SESSION,
            AwsCredentialSource::PROFILE_LEGACY_SSO,
        ],
        'ecs' => [AwsCredentialSource::ECS_CONTAINER],
        'imds' => [AwsCredentialSource::EC2_INSTANCE_METADATA],
        'login' => [AwsCredentialSource::PROFILE_LOGIN],
    ];

    /**
     * Canned response each stand-in resolves.
     */
    private const STAND_IN_RESPONSES = [
        'WEB_IDENTITY_TOKEN_ENV' => 'stsResponse',
        'PROFILE_WEB_IDENTITY' => 'stsResponse',
        'PROFILE_SSO_SESSION' => 'ssoResponse',
        'PROFILE_CREDENTIAL_PROCESS' => 'processResponse',
    ];

    /** @var list<string> Role ARN of each simulated AssumeRole call. */
    public array $assumeRoleCalls = [];

    public readonly InvalidationLog $invalidations;

    /**
     * @param array<string, mixed> $input
     */
    public function __construct(
        private readonly array $input,
        private readonly string $directory
    ) {
        $this->invalidations = new InvalidationLog();
    }

    /**
     * Return the module token that owns a slot.
     */
    public static function moduleToken(AwsCredentialSource $slot): string
    {
        foreach (self::MODULE_SLOTS as $token => $slots) {
            if (\in_array($slot, $slots, true)) {
                return $token;
            }
        }

        return 'core';
    }

    /**
     * Return the installed providers for an AWS credentials chain.
     *
     * @return list<ChainIdentityProviderInterface>
     */
    public function providers(): array
    {
        $providers = $this->realProviders();
        foreach ($this->standIns() as $slot => $mirrored) {
            $response = $this->response(self::STAND_IN_RESPONSES[$slot]);
            $providers[] = new SimulatedSourceProvider(
                $mirrored,
                AwsCredentialsIdentityInterface::class,
                SimulatedResolver::credentials($response),
                SimulatedResolver::error($response)
            );
        }

        foreach ($this->customDefinitions() as $definition) {
            $providers[] = new CustomChainProvider(
                $definition,
                SimulatedResolver::credentials(self::definitionResponse($definition)),
                $this->invalidations
            );
        }

        return $providers;
    }

    /**
     * Return the installed providers for a bearer token chain: the same
     * providers, with the stand-ins and custom providers resolving tokens.
     *
     * @return list<ChainIdentityProviderInterface>
     */
    public function tokenProviders(): array
    {
        $providers = $this->realProviders();
        foreach ($this->standIns() as $slot => $mirrored) {
            $response = $this->response(self::STAND_IN_RESPONSES[$slot]);
            $providers[] = new SimulatedSourceProvider(
                $mirrored,
                BearerToken::class,
                SimulatedResolver::token($response),
                SimulatedResolver::error($response)
            );
        }

        foreach ($this->customDefinitions() as $definition) {
            $providers[] = new CustomChainProvider(
                $definition,
                SimulatedResolver::token(self::definitionResponse($definition)),
                $this->invalidations
            );
        }

        return $providers;
    }

    /**
     * @return array<string, mixed>
     */
    public function properties(): array
    {
        $config = $this->directory . '/config';
        /** @var array{aws?: string} $files */
        $files = $this->input['configFiles'] ?? [];
        file_put_contents($config, $files['aws'] ?? '');
        $properties = [
            AwsCredentialChainContext::CONFIG_FILE_PATH => $config,
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $this->directory . '/credentials',
        ];

        if (isset($this->input['preloadedConfigFile'])) {
            $preloaded = $this->directory . '/preloaded';
            file_put_contents($preloaded, (string) $this->input['preloadedConfigFile']);
            $properties[AwsCredentialChainContext::PROFILE_FILE] = AwsConfigFile::fromFiles(null, $preloaded);
        }

        if (isset($this->input['profileNameOverride'])) {
            $properties[AwsCredentialChainContext::PROFILE_NAME_OVERRIDE] = $this->input['profileNameOverride'];
        }

        return $properties;
    }

    /**
     * @return \Closure(string): ?string
     */
    public function env(): \Closure
    {
        /** @var array<string, string> $env */
        $env = $this->input['env'] ?? [];

        return static fn (string $name): ?string => $env[$name] ?? null;
    }

    /**
     * @return array<string, bool>
     */
    private function installedSlots(): array
    {
        /** @var list<string> $modules */
        $modules = $this->input['installedModules'] ?? [];
        $slots = [];
        foreach (['core', ...$modules] as $token) {
            foreach (self::MODULE_SLOTS[$token] ?? [] as $slot) {
                $slots[$slot->value] = true;
            }
        }

        return $slots;
    }

    /**
     * @return list<ChainIdentityProviderInterface>
     */
    private function realProviders(): array
    {
        $installed = $this->installedSlots();
        $providers = [];
        foreach (AwsCredentialSource::cases() as $slot) {
            if (!isset($installed[$slot->value])) {
                continue;
            }

            $provider = match ($slot) {
                AwsCredentialSource::ENVIRONMENT => new EnvCredentialProvider(),
                AwsCredentialSource::SHARED_CONFIG => new SharedConfigProvider(),
                AwsCredentialSource::PROFILE_STATIC_KEYS,
                AwsCredentialSource::PROFILE_SESSION_KEYS => new ProfileKeysProvider($slot),
                AwsCredentialSource::PROFILE_ASSUME_ROLE => new StsAssumeRoleProvider(
                    fn (): SimulatedStsClient => new SimulatedStsClient(
                        $this->response('stsResponse'),
                        $this->assumeRoleCalls
                    )
                ),
                AwsCredentialSource::ECS_CONTAINER => new ContainerCredentialProvider($this->ecsClient()),
                AwsCredentialSource::EC2_INSTANCE_METADATA => new InstanceProfileProvider(
                    fn (): RecordingInstanceProfileClient => $this->imdsClient()
                ),
                default => null,
            };
            if ($provider !== null) {
                $providers[] = $provider;
            }
        }

        return $providers;
    }

    /**
     * Return the real providers that the installed stand-ins mirror, by slot.
     *
     * @return array<string, ChainIdentityProviderInterface>
     */
    private function standIns(): array
    {
        $installed = $this->installedSlots();
        $mirrored = [
            'WEB_IDENTITY_TOKEN_ENV' => new StsWebIdentityProvider(source: AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV),
            'PROFILE_WEB_IDENTITY' => new StsWebIdentityProvider(source: AwsCredentialSource::PROFILE_WEB_IDENTITY),
            'PROFILE_SSO_SESSION' => new SsoSessionProvider(),
            'PROFILE_CREDENTIAL_PROCESS' => new ProfileCredentialProcessProvider(),
        ];

        return \array_intersect_key($mirrored, $installed);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function customDefinitions(): array
    {
        /** @var list<array<string, mixed>> $definitions */
        $definitions = $this->input['customProviders'] ?? [];

        return $definitions;
    }

    /**
     * @param array<string, mixed> $definition
     * @return array<string, mixed>|null
     */
    private static function definitionResponse(array $definition): ?array
    {
        $response = $definition['response'] ?? null;

        return \is_array($response) ? $response : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function response(string $key): ?array
    {
        $response = $this->input[$key] ?? null;

        return \is_array($response) ? $response : null;
    }

    private function ecsClient(): MockHttpClient
    {
        $client = new MockHttpClient();
        $response = $this->response('httpResponse') ?? [];
        $client->queueResponse(new Response(200, [], (string) json_encode([
            'AccessKeyId' => $response['accessKeyId'] ?? null,
            'SecretAccessKey' => $response['secretAccessKey'] ?? null,
            'Token' => $response['sessionToken'] ?? null,
            'AccountId' => $response['accountId'] ?? null,
        ])));

        return $client;
    }

    private function imdsClient(): RecordingInstanceProfileClient
    {
        $response = $this->response('imdsResponse') ?? ['error' => 'no imdsResponse configured'];

        return new RecordingInstanceProfileClient(static function (string $path) use ($response): string {
            if (isset($response['error'])) {
                throw new \RuntimeException(SimulatedResolver::error($response));
            }

            if (str_ends_with($path, '-extended')) {
                return 'instance-role';
            }

            return (string) json_encode([
                'Code' => 'Success',
                'AccessKeyId' => $response['accessKeyId'] ?? null,
                'SecretAccessKey' => $response['secretAccessKey'] ?? null,
                'Token' => $response['sessionToken'] ?? null,
                'Expiration' => gmdate('Y-m-d\TH:i:s\Z', time() + 3600),
                'AccountId' => $response['accountId'] ?? null,
            ]);
        });
    }
}
