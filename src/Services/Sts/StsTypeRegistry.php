<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts;

use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\TypeRegistryDeserializeTrait;
use Smithy\Core\Serde\TypeRegistryInterface;

/**
 * Shape-ID registry for the Sts service.
 *
 * Populated once at codegen time from the service closure. Callers
 * use `schemaFor` for lazy schema resolution, `classFor` for the
 * class name when they need to reflect on the generated type, and
 * `shapeIdFor` for the inverse lookup keyed by class. `deserialize`
 * builds the registered shape that a document's discriminator names.
 */
final class StsTypeRegistry implements TypeRegistryInterface
{
    use TypeRegistryDeserializeTrait;

    /**
     * @var array<string, class-string>
     */
    private const CLASSES_BY_SHAPE_ID = [
        'com.amazonaws.sts#AssumeRoleRequest' => 'Aws\\Services\\Sts\\Input\\AssumeRoleRequest',
        'com.amazonaws.sts#AssumeRoleResponse' => 'Aws\\Services\\Sts\\Output\\AssumeRoleResponse',
        'com.amazonaws.sts#AssumeRoleWithSAMLRequest' => 'Aws\\Services\\Sts\\Input\\AssumeRoleWithSAMLRequest',
        'com.amazonaws.sts#AssumeRoleWithSAMLResponse' => 'Aws\\Services\\Sts\\Output\\AssumeRoleWithSAMLResponse',
        'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest' => 'Aws\\Services\\Sts\\Input\\AssumeRoleWithWebIdentityRequest',
        'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse' => 'Aws\\Services\\Sts\\Output\\AssumeRoleWithWebIdentityResponse',
        'com.amazonaws.sts#AssumeRootRequest' => 'Aws\\Services\\Sts\\Input\\AssumeRootRequest',
        'com.amazonaws.sts#AssumeRootResponse' => 'Aws\\Services\\Sts\\Output\\AssumeRootResponse',
        'com.amazonaws.sts#AssumedRoleUser' => 'Aws\\Services\\Sts\\Shape\\AssumedRoleUser',
        'com.amazonaws.sts#Credentials' => 'Aws\\Services\\Sts\\Shape\\Credentials',
        'com.amazonaws.sts#DecodeAuthorizationMessageRequest' => 'Aws\\Services\\Sts\\Input\\DecodeAuthorizationMessageRequest',
        'com.amazonaws.sts#DecodeAuthorizationMessageResponse' => 'Aws\\Services\\Sts\\Output\\DecodeAuthorizationMessageResponse',
        'com.amazonaws.sts#ExpiredTokenException' => 'Aws\\Services\\Sts\\Exception\\ExpiredTokenException',
        'com.amazonaws.sts#ExpiredTradeInTokenException' => 'Aws\\Services\\Sts\\Exception\\ExpiredTradeInTokenException',
        'com.amazonaws.sts#FederatedUser' => 'Aws\\Services\\Sts\\Shape\\FederatedUser',
        'com.amazonaws.sts#GetAccessKeyInfoRequest' => 'Aws\\Services\\Sts\\Input\\GetAccessKeyInfoRequest',
        'com.amazonaws.sts#GetAccessKeyInfoResponse' => 'Aws\\Services\\Sts\\Output\\GetAccessKeyInfoResponse',
        'com.amazonaws.sts#GetCallerIdentityRequest' => 'Aws\\Services\\Sts\\Input\\GetCallerIdentityRequest',
        'com.amazonaws.sts#GetCallerIdentityResponse' => 'Aws\\Services\\Sts\\Output\\GetCallerIdentityResponse',
        'com.amazonaws.sts#GetCertificateRequest' => 'Aws\\Services\\Sts\\Input\\GetCertificateRequest',
        'com.amazonaws.sts#GetCertificateResponse' => 'Aws\\Services\\Sts\\Output\\GetCertificateResponse',
        'com.amazonaws.sts#GetDelegatedAccessTokenRequest' => 'Aws\\Services\\Sts\\Input\\GetDelegatedAccessTokenRequest',
        'com.amazonaws.sts#GetDelegatedAccessTokenResponse' => 'Aws\\Services\\Sts\\Output\\GetDelegatedAccessTokenResponse',
        'com.amazonaws.sts#GetFederationTokenRequest' => 'Aws\\Services\\Sts\\Input\\GetFederationTokenRequest',
        'com.amazonaws.sts#GetFederationTokenResponse' => 'Aws\\Services\\Sts\\Output\\GetFederationTokenResponse',
        'com.amazonaws.sts#GetScopedCredentialsRequest' => 'Aws\\Services\\Sts\\Input\\GetScopedCredentialsRequest',
        'com.amazonaws.sts#GetScopedCredentialsResponse' => 'Aws\\Services\\Sts\\Output\\GetScopedCredentialsResponse',
        'com.amazonaws.sts#GetSessionTokenRequest' => 'Aws\\Services\\Sts\\Input\\GetSessionTokenRequest',
        'com.amazonaws.sts#GetSessionTokenResponse' => 'Aws\\Services\\Sts\\Output\\GetSessionTokenResponse',
        'com.amazonaws.sts#GetTrustBundlesRequest' => 'Aws\\Services\\Sts\\Input\\GetTrustBundlesRequest',
        'com.amazonaws.sts#GetTrustBundlesResponse' => 'Aws\\Services\\Sts\\Output\\GetTrustBundlesResponse',
        'com.amazonaws.sts#GetWebIdentityTokenRequest' => 'Aws\\Services\\Sts\\Input\\GetWebIdentityTokenRequest',
        'com.amazonaws.sts#GetWebIdentityTokenResponse' => 'Aws\\Services\\Sts\\Output\\GetWebIdentityTokenResponse',
        'com.amazonaws.sts#IDPCommunicationErrorException' => 'Aws\\Services\\Sts\\Exception\\IDPCommunicationErrorException',
        'com.amazonaws.sts#IDPRejectedClaimException' => 'Aws\\Services\\Sts\\Exception\\IDPRejectedClaimException',
        'com.amazonaws.sts#InsufficientSessionLifetimeException' => 'Aws\\Services\\Sts\\Exception\\InsufficientSessionLifetimeException',
        'com.amazonaws.sts#InvalidAttestationDocumentException' => 'Aws\\Services\\Sts\\Exception\\InvalidAttestationDocumentException',
        'com.amazonaws.sts#InvalidAuthorizationMessageException' => 'Aws\\Services\\Sts\\Exception\\InvalidAuthorizationMessageException',
        'com.amazonaws.sts#InvalidContextAssertionException' => 'Aws\\Services\\Sts\\Exception\\InvalidContextAssertionException',
        'com.amazonaws.sts#InvalidIdentityTokenException' => 'Aws\\Services\\Sts\\Exception\\InvalidIdentityTokenException',
        'com.amazonaws.sts#InvalidSubjectCredentialsException' => 'Aws\\Services\\Sts\\Exception\\InvalidSubjectCredentialsException',
        'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException' => 'Aws\\Services\\Sts\\Exception\\InvalidWorkloadIdentityConfigurationException',
        'com.amazonaws.sts#IssueWorkloadIdentityContextRequest' => 'Aws\\Services\\Sts\\Input\\IssueWorkloadIdentityContextRequest',
        'com.amazonaws.sts#IssueWorkloadIdentityContextResponse' => 'Aws\\Services\\Sts\\Output\\IssueWorkloadIdentityContextResponse',
        'com.amazonaws.sts#JWTPayloadSizeExceededException' => 'Aws\\Services\\Sts\\Exception\\JWTPayloadSizeExceededException',
        'com.amazonaws.sts#MalformedCertificateSigningRequestException' => 'Aws\\Services\\Sts\\Exception\\MalformedCertificateSigningRequestException',
        'com.amazonaws.sts#MalformedPolicyDocumentException' => 'Aws\\Services\\Sts\\Exception\\MalformedPolicyDocumentException',
        'com.amazonaws.sts#OriginIdentity' => 'Aws\\Services\\Sts\\Shape\\OriginIdentity',
        'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException' => 'Aws\\Services\\Sts\\Exception\\OutboundWebIdentityFederationDisabledException',
        'com.amazonaws.sts#PackedPolicyTooLargeException' => 'Aws\\Services\\Sts\\Exception\\PackedPolicyTooLargeException',
        'com.amazonaws.sts#PolicyDescriptorType' => 'Aws\\Services\\Sts\\Shape\\PolicyDescriptorType',
        'com.amazonaws.sts#ProvidedContext' => 'Aws\\Services\\Sts\\Shape\\ProvidedContext',
        'com.amazonaws.sts#RegionDisabledException' => 'Aws\\Services\\Sts\\Exception\\RegionDisabledException',
        'com.amazonaws.sts#RegionalSignerUnavailableException' => 'Aws\\Services\\Sts\\Exception\\RegionalSignerUnavailableException',
        'com.amazonaws.sts#ResourceNotFoundException' => 'Aws\\Services\\Sts\\Exception\\ResourceNotFoundException',
        'com.amazonaws.sts#ScopedSession' => 'Aws\\Services\\Sts\\Shape\\ScopedSession',
        'com.amazonaws.sts#SessionDurationEscalationException' => 'Aws\\Services\\Sts\\Exception\\SessionDurationEscalationException',
        'com.amazonaws.sts#SignerNotConfiguredException' => 'Aws\\Services\\Sts\\Exception\\SignerNotConfiguredException',
        'com.amazonaws.sts#Tag' => 'Aws\\Services\\Sts\\Shape\\Tag',
        'com.amazonaws.sts#TransactionContext' => 'Aws\\Services\\Sts\\Shape\\TransactionContext',
        'com.amazonaws.sts#TrustBundleEntry' => 'Aws\\Services\\Sts\\Shape\\TrustBundleEntry',
        'com.amazonaws.sts#TrustedIdentityPropagationContext' => 'Aws\\Services\\Sts\\Shape\\TrustedIdentityPropagationContext',
        'com.amazonaws.sts#invalidAttestationDocumentReason' => 'Aws\\Services\\Sts\\Shape\\invalidAttestationDocumentReason',
        'com.amazonaws.sts#invalidWorkloadIdentityConfigurationReason' => 'Aws\\Services\\Sts\\Shape\\invalidWorkloadIdentityConfigurationReason',
        'com.amazonaws.sts#webIdentityTokenSubjectModeType' => 'Aws\\Services\\Sts\\Shape\\webIdentityTokenSubjectModeType',
        'com.amazonaws.sts#webIdentityTokenTypeType' => 'Aws\\Services\\Sts\\Shape\\webIdentityTokenTypeType'
    ];

    /**
     * @var array<class-string, string>
     */
    private const SHAPE_IDS_BY_CLASS = [
        'Aws\\Services\\Sts\\Input\\AssumeRoleRequest' => 'com.amazonaws.sts#AssumeRoleRequest',
        'Aws\\Services\\Sts\\Output\\AssumeRoleResponse' => 'com.amazonaws.sts#AssumeRoleResponse',
        'Aws\\Services\\Sts\\Input\\AssumeRoleWithSAMLRequest' => 'com.amazonaws.sts#AssumeRoleWithSAMLRequest',
        'Aws\\Services\\Sts\\Output\\AssumeRoleWithSAMLResponse' => 'com.amazonaws.sts#AssumeRoleWithSAMLResponse',
        'Aws\\Services\\Sts\\Input\\AssumeRoleWithWebIdentityRequest' => 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest',
        'Aws\\Services\\Sts\\Output\\AssumeRoleWithWebIdentityResponse' => 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse',
        'Aws\\Services\\Sts\\Input\\AssumeRootRequest' => 'com.amazonaws.sts#AssumeRootRequest',
        'Aws\\Services\\Sts\\Output\\AssumeRootResponse' => 'com.amazonaws.sts#AssumeRootResponse',
        'Aws\\Services\\Sts\\Shape\\AssumedRoleUser' => 'com.amazonaws.sts#AssumedRoleUser',
        'Aws\\Services\\Sts\\Shape\\Credentials' => 'com.amazonaws.sts#Credentials',
        'Aws\\Services\\Sts\\Input\\DecodeAuthorizationMessageRequest' => 'com.amazonaws.sts#DecodeAuthorizationMessageRequest',
        'Aws\\Services\\Sts\\Output\\DecodeAuthorizationMessageResponse' => 'com.amazonaws.sts#DecodeAuthorizationMessageResponse',
        'Aws\\Services\\Sts\\Exception\\ExpiredTokenException' => 'com.amazonaws.sts#ExpiredTokenException',
        'Aws\\Services\\Sts\\Exception\\ExpiredTradeInTokenException' => 'com.amazonaws.sts#ExpiredTradeInTokenException',
        'Aws\\Services\\Sts\\Shape\\FederatedUser' => 'com.amazonaws.sts#FederatedUser',
        'Aws\\Services\\Sts\\Input\\GetAccessKeyInfoRequest' => 'com.amazonaws.sts#GetAccessKeyInfoRequest',
        'Aws\\Services\\Sts\\Output\\GetAccessKeyInfoResponse' => 'com.amazonaws.sts#GetAccessKeyInfoResponse',
        'Aws\\Services\\Sts\\Input\\GetCallerIdentityRequest' => 'com.amazonaws.sts#GetCallerIdentityRequest',
        'Aws\\Services\\Sts\\Output\\GetCallerIdentityResponse' => 'com.amazonaws.sts#GetCallerIdentityResponse',
        'Aws\\Services\\Sts\\Input\\GetCertificateRequest' => 'com.amazonaws.sts#GetCertificateRequest',
        'Aws\\Services\\Sts\\Output\\GetCertificateResponse' => 'com.amazonaws.sts#GetCertificateResponse',
        'Aws\\Services\\Sts\\Input\\GetDelegatedAccessTokenRequest' => 'com.amazonaws.sts#GetDelegatedAccessTokenRequest',
        'Aws\\Services\\Sts\\Output\\GetDelegatedAccessTokenResponse' => 'com.amazonaws.sts#GetDelegatedAccessTokenResponse',
        'Aws\\Services\\Sts\\Input\\GetFederationTokenRequest' => 'com.amazonaws.sts#GetFederationTokenRequest',
        'Aws\\Services\\Sts\\Output\\GetFederationTokenResponse' => 'com.amazonaws.sts#GetFederationTokenResponse',
        'Aws\\Services\\Sts\\Input\\GetScopedCredentialsRequest' => 'com.amazonaws.sts#GetScopedCredentialsRequest',
        'Aws\\Services\\Sts\\Output\\GetScopedCredentialsResponse' => 'com.amazonaws.sts#GetScopedCredentialsResponse',
        'Aws\\Services\\Sts\\Input\\GetSessionTokenRequest' => 'com.amazonaws.sts#GetSessionTokenRequest',
        'Aws\\Services\\Sts\\Output\\GetSessionTokenResponse' => 'com.amazonaws.sts#GetSessionTokenResponse',
        'Aws\\Services\\Sts\\Input\\GetTrustBundlesRequest' => 'com.amazonaws.sts#GetTrustBundlesRequest',
        'Aws\\Services\\Sts\\Output\\GetTrustBundlesResponse' => 'com.amazonaws.sts#GetTrustBundlesResponse',
        'Aws\\Services\\Sts\\Input\\GetWebIdentityTokenRequest' => 'com.amazonaws.sts#GetWebIdentityTokenRequest',
        'Aws\\Services\\Sts\\Output\\GetWebIdentityTokenResponse' => 'com.amazonaws.sts#GetWebIdentityTokenResponse',
        'Aws\\Services\\Sts\\Exception\\IDPCommunicationErrorException' => 'com.amazonaws.sts#IDPCommunicationErrorException',
        'Aws\\Services\\Sts\\Exception\\IDPRejectedClaimException' => 'com.amazonaws.sts#IDPRejectedClaimException',
        'Aws\\Services\\Sts\\Exception\\InsufficientSessionLifetimeException' => 'com.amazonaws.sts#InsufficientSessionLifetimeException',
        'Aws\\Services\\Sts\\Exception\\InvalidAttestationDocumentException' => 'com.amazonaws.sts#InvalidAttestationDocumentException',
        'Aws\\Services\\Sts\\Exception\\InvalidAuthorizationMessageException' => 'com.amazonaws.sts#InvalidAuthorizationMessageException',
        'Aws\\Services\\Sts\\Exception\\InvalidContextAssertionException' => 'com.amazonaws.sts#InvalidContextAssertionException',
        'Aws\\Services\\Sts\\Exception\\InvalidIdentityTokenException' => 'com.amazonaws.sts#InvalidIdentityTokenException',
        'Aws\\Services\\Sts\\Exception\\InvalidSubjectCredentialsException' => 'com.amazonaws.sts#InvalidSubjectCredentialsException',
        'Aws\\Services\\Sts\\Exception\\InvalidWorkloadIdentityConfigurationException' => 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException',
        'Aws\\Services\\Sts\\Input\\IssueWorkloadIdentityContextRequest' => 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest',
        'Aws\\Services\\Sts\\Output\\IssueWorkloadIdentityContextResponse' => 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse',
        'Aws\\Services\\Sts\\Exception\\JWTPayloadSizeExceededException' => 'com.amazonaws.sts#JWTPayloadSizeExceededException',
        'Aws\\Services\\Sts\\Exception\\MalformedCertificateSigningRequestException' => 'com.amazonaws.sts#MalformedCertificateSigningRequestException',
        'Aws\\Services\\Sts\\Exception\\MalformedPolicyDocumentException' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'Aws\\Services\\Sts\\Shape\\OriginIdentity' => 'com.amazonaws.sts#OriginIdentity',
        'Aws\\Services\\Sts\\Exception\\OutboundWebIdentityFederationDisabledException' => 'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException',
        'Aws\\Services\\Sts\\Exception\\PackedPolicyTooLargeException' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'Aws\\Services\\Sts\\Shape\\PolicyDescriptorType' => 'com.amazonaws.sts#PolicyDescriptorType',
        'Aws\\Services\\Sts\\Shape\\ProvidedContext' => 'com.amazonaws.sts#ProvidedContext',
        'Aws\\Services\\Sts\\Exception\\RegionDisabledException' => 'com.amazonaws.sts#RegionDisabledException',
        'Aws\\Services\\Sts\\Exception\\RegionalSignerUnavailableException' => 'com.amazonaws.sts#RegionalSignerUnavailableException',
        'Aws\\Services\\Sts\\Exception\\ResourceNotFoundException' => 'com.amazonaws.sts#ResourceNotFoundException',
        'Aws\\Services\\Sts\\Shape\\ScopedSession' => 'com.amazonaws.sts#ScopedSession',
        'Aws\\Services\\Sts\\Exception\\SessionDurationEscalationException' => 'com.amazonaws.sts#SessionDurationEscalationException',
        'Aws\\Services\\Sts\\Exception\\SignerNotConfiguredException' => 'com.amazonaws.sts#SignerNotConfiguredException',
        'Aws\\Services\\Sts\\Shape\\Tag' => 'com.amazonaws.sts#Tag',
        'Aws\\Services\\Sts\\Shape\\TransactionContext' => 'com.amazonaws.sts#TransactionContext',
        'Aws\\Services\\Sts\\Shape\\TrustBundleEntry' => 'com.amazonaws.sts#TrustBundleEntry',
        'Aws\\Services\\Sts\\Shape\\TrustedIdentityPropagationContext' => 'com.amazonaws.sts#TrustedIdentityPropagationContext',
        'Aws\\Services\\Sts\\Shape\\invalidAttestationDocumentReason' => 'com.amazonaws.sts#invalidAttestationDocumentReason',
        'Aws\\Services\\Sts\\Shape\\invalidWorkloadIdentityConfigurationReason' => 'com.amazonaws.sts#invalidWorkloadIdentityConfigurationReason',
        'Aws\\Services\\Sts\\Shape\\webIdentityTokenSubjectModeType' => 'com.amazonaws.sts#webIdentityTokenSubjectModeType',
        'Aws\\Services\\Sts\\Shape\\webIdentityTokenTypeType' => 'com.amazonaws.sts#webIdentityTokenTypeType'
    ];

    /**
     * Return the generated class name for a Smithy shape ID,
     * or null when the ID is unknown to this service.
     */
    public function classFor(string $shapeId): ?string
    {
        return self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
    }

    /**
     * Return the Smithy shape ID for a generated class.
     * Returns null when this codegen run did not produce the class.
     *
     * @param class-string $class
     */
    public function shapeIdFor(string $class): ?string
    {
        return self::SHAPE_IDS_BY_CLASS[$class] ?? null;
    }

    /**
     * Resolve a shape ID to its `Schema` object. Uses the generated
     * class's lazy `schema()` static, so schemas are only built the
     * first time they are accessed.
     *
     * Returns null when the shape ID is not registered.
     */
    public function schemaFor(string $shapeId): ?Schema
    {
        $class = self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
        if ($class === null) {
            return null;
        }
        return \method_exists($class, 'schema') ? $class::schema() : null;
    }

    /**
     * Iterate every registered (shape ID, class-string) pair. Useful
     * for building higher-level indexes on top of the registry (a
     * category-scoped subset, a namespace filter, etc.).
     *
     * @return array<string, class-string>
     */
    public function all(): array
    {
        return self::CLASSES_BY_SHAPE_ID;
    }
}
