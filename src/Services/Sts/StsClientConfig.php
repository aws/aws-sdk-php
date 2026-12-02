<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts;

use Aws\Core\Checksum\RequestChecksumCalculation;
use Aws\Core\Checksum\ResponseChecksumValidation;
use Aws\Core\Client\AbstractAwsClientConfig;
use Aws\Services\Sts\Endpoint\StsEndpointBytecode;
use Aws\Services\Sts\Endpoint\StsEndpointKeyBuilder;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\Aws\SigV4AuthScheme;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Client\Auth\AuthSchemeResolverInterface;
use Smithy\Client\Endpoint\EndpointResolverInterface;
use Smithy\Client\Interceptor\InterceptorChain;
use Smithy\Client\Plugin\PluginState;
use Smithy\Client\Protocol\ProtocolResolverInterface;
use Smithy\Client\Retry\RetryStrategyInterface;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Core\Transport\TransportInterface;
use Smithy\Http\Client\CurlClient;
use Smithy\Http\Client\HttpClientInterface;
use Smithy\Protocol\Aws\AwsQueryClientProtocol;
use Smithy\Protocol\ClientProtocolInterface;

/**
 * Configuration for {@see StsClient}.
 *
 * Wires the AWS runtime, modeled protocol, endpoint rules,
 * and signing name for Sts.
 */
final class StsClientConfig extends AbstractAwsClientConfig
{
    public function __construct(
        /**
         * Whether the global endpoint should be used, rather then the regional endpoint for us-east-1.
         * @builtIn AWS::STS::UseGlobalEndpoint
         */
        public readonly bool $useGlobalEndpoint = false,
        ?string $region = null,
        IdentityResolverInterface|AwsCredentialsIdentityInterface|null $credentials = null,
        ?IdentityResolverInterface $tokenProvider = null,
        ?string $signingRegion = null,
        bool $useDualStack = false,
        bool $useFips = false,
        ?string $userAgentAppId = null,
        InterceptorChain $interceptors = new InterceptorChain(),
        array $supportedAuthSchemes = [],
        ?AuthSchemeResolverInterface $authSchemeResolver = null,
        ?array $authSchemePreference = null,
        ?string $retryMode = null,
        ?int $maxAttempts = null,
        RequestChecksumCalculation|string|null $requestChecksumCalculation = null,
        ResponseChecksumValidation|string|null $responseChecksumValidation = null,
        ?RetryStrategyInterface $retryStrategy = null,
        string $retryScope = 'sts',
        array $context = [],
        ?HttpClientInterface $httpClient = null,
        ?PluginState $pluginState = null,
        ?TransportInterface $transport = null,
        ?ClientProtocolInterface $protocol = null,
        ?ProtocolResolverInterface $protocolResolver = null,
        ?string $protocolId = null,
        ?ServiceInterface $service = null,
        ?bool $protocolIsExplicit = null,
        ?string $endpoint = null,
        ?EndpointResolverInterface $endpointResolver = null
    ) {
        [$region, $context] = self::resolveRegionAndContext(
            $region,
            $context
        );

        $effectiveSigningRegion = $signingRegion ?? $region;

        if ($supportedAuthSchemes === []) {
            $supportedAuthSchemes = [
                new SigV4AuthScheme('sts', $effectiveSigningRegion)
            ];
        }

        parent::__construct(
            region: $region,
            credentials: $credentials,
            tokenProvider: $tokenProvider,
            signingRegion: $signingRegion,
            useDualStack: $useDualStack,
            useFips: $useFips,
            userAgentAppId: $userAgentAppId,
            interceptors: $interceptors,
            supportedAuthSchemes: $supportedAuthSchemes,
            authSchemeResolver: $authSchemeResolver,
            authSchemePreference: $authSchemePreference,
            retryMode: $retryMode,
            maxAttempts: $maxAttempts,
            requestChecksumCalculation: $requestChecksumCalculation,
            responseChecksumValidation: $responseChecksumValidation,
            supportsFlexibleChecksums: false,
            retryStrategy: $retryStrategy,
            retryScope: $retryScope,
            context: $context,
            httpClient: $httpClient,
            pluginState: $pluginState,
            transport: $transport,
            protocol: $protocol,
            protocolResolver: $protocolResolver,
            protocolId: $protocolId,
            service: $service,
            protocolIsExplicit: $protocolIsExplicit,
            endpoint: $endpoint,
            endpointResolver: $endpointResolver
        );
    }

    /**
     * @param array<string, mixed> $overrides
     */
    protected function copyWith(array $overrides): static
    {
        return new static(
            useGlobalEndpoint: \array_key_exists('useGlobalEndpoint', $overrides)
                ? $overrides['useGlobalEndpoint']
                : $this->useGlobalEndpoint,
            region: \array_key_exists('region', $overrides)
                ? $overrides['region']
                : $this->region,
            credentials: \array_key_exists('credentials', $overrides)
                ? $overrides['credentials']
                : $this->credentials,
            tokenProvider: \array_key_exists('tokenProvider', $overrides)
                ? $overrides['tokenProvider']
                : $this->tokenProvider,
            signingRegion: \array_key_exists('signingRegion', $overrides)
                ? $overrides['signingRegion']
                : $this->signingRegion,
            useDualStack: \array_key_exists('useDualStack', $overrides)
                ? $overrides['useDualStack']
                : $this->useDualStack,
            useFips: \array_key_exists('useFips', $overrides)
                ? $overrides['useFips']
                : $this->useFips,
            userAgentAppId: \array_key_exists('userAgentAppId', $overrides)
                ? $overrides['userAgentAppId']
                : $this->userAgentAppId,
            interceptors: \array_key_exists('interceptors', $overrides)
                ? $overrides['interceptors']
                : $this->interceptorChain,
            supportedAuthSchemes: \array_key_exists('supportedAuthSchemes', $overrides)
                ? $overrides['supportedAuthSchemes']
                : $this->supportedAuthSchemes,
            authSchemeResolver: \array_key_exists('authSchemeResolver', $overrides)
                ? $overrides['authSchemeResolver']
                : $this->authSchemeResolver,
            authSchemePreference: \array_key_exists('authSchemePreference', $overrides)
                ? $overrides['authSchemePreference']
                : $this->authSchemePreference,
            retryMode: \array_key_exists('retryMode', $overrides)
                ? $overrides['retryMode']
                : $this->retryMode,
            maxAttempts: \array_key_exists('maxAttempts', $overrides)
                ? $overrides['maxAttempts']
                : $this->maxAttempts,
            retryStrategy: \array_key_exists('retryStrategy', $overrides)
                ? $overrides['retryStrategy']
                : $this->retryStrategy,
            retryScope: \array_key_exists('retryScope', $overrides)
                ? $overrides['retryScope']
                : $this->retryScope,
            context: \array_key_exists('context', $overrides)
                ? $overrides['context']
                : $this->context,
            httpClient: $this->httpClientForCopy($overrides),
            pluginState: \array_key_exists('pluginState', $overrides)
                ? $overrides['pluginState']
                : $this->getPluginState(),
            transport: $this->transportForCopy($overrides),
            protocol: \array_key_exists('protocol', $overrides)
                ? $overrides['protocol']
                : $this->protocol,
            protocolResolver: \array_key_exists('protocolResolver', $overrides)
                ? $overrides['protocolResolver']
                : $this->protocolResolver,
            protocolId: \array_key_exists('protocolId', $overrides)
                ? $overrides['protocolId']
                : $this->protocolId,
            service: \array_key_exists('service', $overrides)
                ? $overrides['service']
                : $this->service,
            protocolIsExplicit: $overrides['protocolIsExplicit']
                ?? $this->hasExplicitProtocol(),
            endpointResolver: $this->endpointResolverForCopy($overrides)
        );
    }

    protected function createProtocol(): ClientProtocolInterface
    {
        return new AwsQueryClientProtocol(StsService::instance());
    }

    protected function getHttpClient(): HttpClientInterface
    {
        return new CurlClient();
    }

    protected function getEndpointResolver(): EndpointResolverInterface
    {
        return $this->bytecodeEndpointResolver(
            StsEndpointBytecode::get(),
            staticContext: [
                'UseGlobalEndpoint' => $this->useGlobalEndpoint
            ],
            keyBuilder: StsEndpointKeyBuilder::build()
        );
    }

    protected function getSigningName(): string
    {
        return 'sts';
    }
}
