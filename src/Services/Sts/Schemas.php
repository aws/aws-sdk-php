<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts;

use Aws\Services\Sts\Exception\ExpiredTokenException;
use Aws\Services\Sts\Exception\ExpiredTradeInTokenException;
use Aws\Services\Sts\Exception\IDPCommunicationErrorException;
use Aws\Services\Sts\Exception\IDPRejectedClaimException;
use Aws\Services\Sts\Exception\InsufficientSessionLifetimeException;
use Aws\Services\Sts\Exception\InvalidAttestationDocumentException;
use Aws\Services\Sts\Exception\InvalidAuthorizationMessageException;
use Aws\Services\Sts\Exception\InvalidContextAssertionException;
use Aws\Services\Sts\Exception\InvalidIdentityTokenException;
use Aws\Services\Sts\Exception\InvalidSubjectCredentialsException;
use Aws\Services\Sts\Exception\InvalidWorkloadIdentityConfigurationException;
use Aws\Services\Sts\Exception\JWTPayloadSizeExceededException;
use Aws\Services\Sts\Exception\MalformedCertificateSigningRequestException;
use Aws\Services\Sts\Exception\MalformedPolicyDocumentException;
use Aws\Services\Sts\Exception\OutboundWebIdentityFederationDisabledException;
use Aws\Services\Sts\Exception\PackedPolicyTooLargeException;
use Aws\Services\Sts\Exception\RegionDisabledException;
use Aws\Services\Sts\Exception\RegionalSignerUnavailableException;
use Aws\Services\Sts\Exception\ResourceNotFoundException;
use Aws\Services\Sts\Exception\SessionDurationEscalationException;
use Aws\Services\Sts\Exception\SignerNotConfiguredException;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Input\AssumeRoleWithSAMLRequest;
use Aws\Services\Sts\Input\AssumeRoleWithWebIdentityRequest;
use Aws\Services\Sts\Input\AssumeRootRequest;
use Aws\Services\Sts\Input\DecodeAuthorizationMessageRequest;
use Aws\Services\Sts\Input\GetAccessKeyInfoRequest;
use Aws\Services\Sts\Input\GetCallerIdentityRequest;
use Aws\Services\Sts\Input\GetCertificateRequest;
use Aws\Services\Sts\Input\GetDelegatedAccessTokenRequest;
use Aws\Services\Sts\Input\GetFederationTokenRequest;
use Aws\Services\Sts\Input\GetScopedCredentialsRequest;
use Aws\Services\Sts\Input\GetSessionTokenRequest;
use Aws\Services\Sts\Input\GetTrustBundlesRequest;
use Aws\Services\Sts\Input\GetWebIdentityTokenRequest;
use Aws\Services\Sts\Input\IssueWorkloadIdentityContextRequest;
use Aws\Services\Sts\Output\AssumeRoleResponse;
use Aws\Services\Sts\Output\AssumeRoleWithSAMLResponse;
use Aws\Services\Sts\Output\AssumeRoleWithWebIdentityResponse;
use Aws\Services\Sts\Output\AssumeRootResponse;
use Aws\Services\Sts\Output\DecodeAuthorizationMessageResponse;
use Aws\Services\Sts\Output\GetAccessKeyInfoResponse;
use Aws\Services\Sts\Output\GetCallerIdentityResponse;
use Aws\Services\Sts\Output\GetCertificateResponse;
use Aws\Services\Sts\Output\GetDelegatedAccessTokenResponse;
use Aws\Services\Sts\Output\GetFederationTokenResponse;
use Aws\Services\Sts\Output\GetScopedCredentialsResponse;
use Aws\Services\Sts\Output\GetSessionTokenResponse;
use Aws\Services\Sts\Output\GetTrustBundlesResponse;
use Aws\Services\Sts\Output\GetWebIdentityTokenResponse;
use Aws\Services\Sts\Output\IssueWorkloadIdentityContextResponse;
use Aws\Services\Sts\Shape\AssumedRoleUser;
use Aws\Services\Sts\Shape\Credentials;
use Aws\Services\Sts\Shape\FederatedUser;
use Aws\Services\Sts\Shape\OriginIdentity;
use Aws\Services\Sts\Shape\PolicyDescriptorType;
use Aws\Services\Sts\Shape\ProvidedContext;
use Aws\Services\Sts\Shape\ScopedSession;
use Aws\Services\Sts\Shape\Tag;
use Aws\Services\Sts\Shape\TransactionContext;
use Aws\Services\Sts\Shape\TrustBundleEntry;
use Aws\Services\Sts\Shape\TrustedIdentityPropagationContext;
use Aws\Services\Sts\Shape\invalidAttestationDocumentReason;
use Aws\Services\Sts\Shape\invalidWorkloadIdentityConfigurationReason;
use Aws\Services\Sts\Shape\webIdentityTokenSubjectModeType;
use Aws\Services\Sts\Shape\webIdentityTokenTypeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\ShapeType;

/**
 * Centralized schema registry for all shapes in this service.
 *
 * Stores Schema objects as lazy public static properties.
 * Each structure has a dedicated member initializer.
 */
final class Schemas
{
    public static Schema $AssumeRoleRequest;
    public static Schema $AssumeRoleResponse;
    public static Schema $AssumeRoleWithSAMLRequest;
    public static Schema $AssumeRoleWithSAMLResponse;
    public static Schema $AssumeRoleWithWebIdentityRequest;
    public static Schema $AssumeRoleWithWebIdentityResponse;
    public static Schema $AssumeRootRequest;
    public static Schema $AssumeRootResponse;
    public static Schema $AssumedRoleUser;
    public static Schema $Credentials;
    public static Schema $DecodeAuthorizationMessageRequest;
    public static Schema $DecodeAuthorizationMessageResponse;
    public static Schema $ExpiredTokenException;
    public static Schema $ExpiredTradeInTokenException;
    public static Schema $FederatedUser;
    public static Schema $GetAccessKeyInfoRequest;
    public static Schema $GetAccessKeyInfoResponse;
    public static Schema $GetCallerIdentityRequest;
    public static Schema $GetCallerIdentityResponse;
    public static Schema $GetCertificateRequest;
    public static Schema $GetCertificateResponse;
    public static Schema $GetDelegatedAccessTokenRequest;
    public static Schema $GetDelegatedAccessTokenResponse;
    public static Schema $GetFederationTokenRequest;
    public static Schema $GetFederationTokenResponse;
    public static Schema $GetScopedCredentialsRequest;
    public static Schema $GetScopedCredentialsResponse;
    public static Schema $GetSessionTokenRequest;
    public static Schema $GetSessionTokenResponse;
    public static Schema $GetTrustBundlesRequest;
    public static Schema $GetTrustBundlesResponse;
    public static Schema $GetWebIdentityTokenRequest;
    public static Schema $GetWebIdentityTokenResponse;
    public static Schema $IDPCommunicationErrorException;
    public static Schema $IDPRejectedClaimException;
    public static Schema $InsufficientSessionLifetimeException;
    public static Schema $InvalidAttestationDocumentException;
    public static Schema $InvalidAuthorizationMessageException;
    public static Schema $InvalidContextAssertionException;
    public static Schema $InvalidIdentityTokenException;
    public static Schema $InvalidSubjectCredentialsException;
    public static Schema $InvalidWorkloadIdentityConfigurationException;
    public static Schema $IssueWorkloadIdentityContextRequest;
    public static Schema $IssueWorkloadIdentityContextResponse;
    public static Schema $JWTPayloadSizeExceededException;
    public static Schema $MalformedCertificateSigningRequestException;
    public static Schema $MalformedPolicyDocumentException;
    public static Schema $OriginIdentity;
    public static Schema $OutboundWebIdentityFederationDisabledException;
    public static Schema $PackedPolicyTooLargeException;
    public static Schema $PolicyDescriptorType;
    public static Schema $ProvidedContext;
    public static Schema $RegionDisabledException;
    public static Schema $RegionalSignerUnavailableException;
    public static Schema $ResourceNotFoundException;
    public static Schema $ScopedSession;
    public static Schema $SessionDurationEscalationException;
    public static Schema $SignerNotConfiguredException;
    public static Schema $Tag;
    public static Schema $TransactionContext;
    public static Schema $TrustBundleEntry;
    public static Schema $TrustedIdentityPropagationContext;
    public static Schema $invalidAttestationDocumentReason;
    public static Schema $invalidWorkloadIdentityConfigurationReason;
    public static Schema $webIdentityTokenSubjectModeType;
    public static Schema $webIdentityTokenTypeType;

    public static function assumeRoleRequest(): Schema
    {
        if (isset(self::$AssumeRoleRequest)) {
            return self::$AssumeRoleRequest;
        }

        return self::$AssumeRoleRequest = new Schema(
            id: 'com.amazonaws.sts#AssumeRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$RoleArn', type: ShapeType::String_, memberName: 'RoleArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$RoleSessionName', type: ShapeType::String_, memberName: 'RoleSessionName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$PolicyArns', type: ShapeType::List_, memberName: 'PolicyArns', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sts#policyDescriptorListType$member'] ??= new Schema(id: 'com.amazonaws.sts#policyDescriptorListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyDescriptorType()->getMembers(), targetClass: PolicyDescriptorType::class)),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sts#tagListType$member'] ??= new Schema(id: 'com.amazonaws.sts#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$TransitiveTagKeys', type: ShapeType::List_, memberName: 'TransitiveTagKeys', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.sts#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.sts#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$ExternalId', type: ShapeType::String_, memberName: 'ExternalId', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$TokenCode', type: ShapeType::String_, memberName: 'TokenCode', memberIndex: 9),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$SourceIdentity', type: ShapeType::String_, memberName: 'SourceIdentity', memberIndex: 10),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$ProvidedContexts', type: ShapeType::List_, memberName: 'ProvidedContexts', memberIndex: 11, listMember: SchemasMembers::$shared['com.amazonaws.sts#ProvidedContextsListType$member'] ??= new Schema(id: 'com.amazonaws.sts#ProvidedContextsListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::providedContext()->getMembers(), targetClass: ProvidedContext::class)),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleRequest$MinimumSessionTokenSize', type: ShapeType::Integer, memberName: 'MinimumSessionTokenSize', memberIndex: 12)
            ],
            targetClass: AssumeRoleRequest::class
        );
    }

    public static function assumeRoleResponse(): Schema
    {
        if (isset(self::$AssumeRoleResponse)) {
            return self::$AssumeRoleResponse;
        }

        return self::$AssumeRoleResponse = new Schema(
            id: 'com.amazonaws.sts#AssumeRoleResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRoleResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleResponse$AssumedRoleUser', type: ShapeType::Structure, memberName: 'AssumedRoleUser', memberIndex: 1, members: self::assumedRoleUser()->getMembers(), targetClass: AssumedRoleUser::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleResponse$PackedPolicySize', type: ShapeType::Integer, memberName: 'PackedPolicySize', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleResponse$SourceIdentity', type: ShapeType::String_, memberName: 'SourceIdentity', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleResponse$SessionTokenUtilization', type: ShapeType::Integer, memberName: 'SessionTokenUtilization', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleResponse$SessionTokenSize', type: ShapeType::Integer, memberName: 'SessionTokenSize', memberIndex: 5)
            ],
            targetClass: AssumeRoleResponse::class
        );
    }

    public static function assumeRoleWithSAMLRequest(): Schema
    {
        if (isset(self::$AssumeRoleWithSAMLRequest)) {
            return self::$AssumeRoleWithSAMLRequest;
        }

        return self::$AssumeRoleWithSAMLRequest = new Schema(
            id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest$RoleArn', type: ShapeType::String_, memberName: 'RoleArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest$PrincipalArn', type: ShapeType::String_, memberName: 'PrincipalArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest$SAMLAssertion', type: ShapeType::String_, memberName: 'SAMLAssertion', memberIndex: 2, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest$PolicyArns', type: ShapeType::List_, memberName: 'PolicyArns', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sts#policyDescriptorListType$member'] ??= new Schema(id: 'com.amazonaws.sts#policyDescriptorListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyDescriptorType()->getMembers(), targetClass: PolicyDescriptorType::class)),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLRequest$MinimumSessionTokenSize', type: ShapeType::Integer, memberName: 'MinimumSessionTokenSize', memberIndex: 6)
            ],
            targetClass: AssumeRoleWithSAMLRequest::class
        );
    }

    public static function assumeRoleWithSAMLResponse(): Schema
    {
        if (isset(self::$AssumeRoleWithSAMLResponse)) {
            return self::$AssumeRoleWithSAMLResponse;
        }

        return self::$AssumeRoleWithSAMLResponse = new Schema(
            id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$AssumedRoleUser', type: ShapeType::Structure, memberName: 'AssumedRoleUser', memberIndex: 1, members: self::assumedRoleUser()->getMembers(), targetClass: AssumedRoleUser::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$PackedPolicySize', type: ShapeType::Integer, memberName: 'PackedPolicySize', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$SubjectType', type: ShapeType::String_, memberName: 'SubjectType', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$Issuer', type: ShapeType::String_, memberName: 'Issuer', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$Audience', type: ShapeType::String_, memberName: 'Audience', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$NameQualifier', type: ShapeType::String_, memberName: 'NameQualifier', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$SourceIdentity', type: ShapeType::String_, memberName: 'SourceIdentity', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$SessionTokenUtilization', type: ShapeType::Integer, memberName: 'SessionTokenUtilization', memberIndex: 9),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$SessionTokenSize', type: ShapeType::Integer, memberName: 'SessionTokenSize', memberIndex: 10),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithSAMLResponse$TrustedIdentityPropagationContext', type: ShapeType::Structure, memberName: 'TrustedIdentityPropagationContext', memberIndex: 11, members: [new Schema(id: 'com.amazonaws.sts#TrustedIdentityPropagationContext$OriginIdentity', type: ShapeType::Structure, memberName: 'OriginIdentity', memberIndex: 0, targetClass: OriginIdentity::class), new Schema(id: 'com.amazonaws.sts#TrustedIdentityPropagationContext$TransactionContext', type: ShapeType::Structure, memberName: 'TransactionContext', memberIndex: 1, targetClass: TransactionContext::class)], traits: [20 => true], targetClass: TrustedIdentityPropagationContext::class)
            ],
            targetClass: AssumeRoleWithSAMLResponse::class
        );
    }

    public static function assumeRoleWithWebIdentityRequest(): Schema
    {
        if (isset(self::$AssumeRoleWithWebIdentityRequest)) {
            return self::$AssumeRoleWithWebIdentityRequest;
        }

        return self::$AssumeRoleWithWebIdentityRequest = new Schema(
            id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$RoleArn', type: ShapeType::String_, memberName: 'RoleArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$WebIdentityToken', type: ShapeType::String_, memberName: 'WebIdentityToken', memberIndex: 1, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$RoleSessionName', type: ShapeType::String_, memberName: 'RoleSessionName', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$ProviderId', type: ShapeType::String_, memberName: 'ProviderId', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$PolicyArns', type: ShapeType::List_, memberName: 'PolicyArns', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sts#policyDescriptorListType$member'] ??= new Schema(id: 'com.amazonaws.sts#policyDescriptorListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyDescriptorType()->getMembers(), targetClass: PolicyDescriptorType::class)),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest$MinimumSessionTokenSize', type: ShapeType::Integer, memberName: 'MinimumSessionTokenSize', memberIndex: 7)
            ],
            targetClass: AssumeRoleWithWebIdentityRequest::class
        );
    }

    public static function assumeRoleWithWebIdentityResponse(): Schema
    {
        if (isset(self::$AssumeRoleWithWebIdentityResponse)) {
            return self::$AssumeRoleWithWebIdentityResponse;
        }

        return self::$AssumeRoleWithWebIdentityResponse = new Schema(
            id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$SubjectFromWebIdentityToken', type: ShapeType::String_, memberName: 'SubjectFromWebIdentityToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$AssumedRoleUser', type: ShapeType::Structure, memberName: 'AssumedRoleUser', memberIndex: 2, members: self::assumedRoleUser()->getMembers(), targetClass: AssumedRoleUser::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$PackedPolicySize', type: ShapeType::Integer, memberName: 'PackedPolicySize', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$Provider', type: ShapeType::String_, memberName: 'Provider', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$Audience', type: ShapeType::String_, memberName: 'Audience', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$SourceIdentity', type: ShapeType::String_, memberName: 'SourceIdentity', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$SessionTokenUtilization', type: ShapeType::Integer, memberName: 'SessionTokenUtilization', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$SessionTokenSize', type: ShapeType::Integer, memberName: 'SessionTokenSize', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse$TrustedIdentityPropagationContext', type: ShapeType::Structure, memberName: 'TrustedIdentityPropagationContext', memberIndex: 9, members: [new Schema(id: 'com.amazonaws.sts#TrustedIdentityPropagationContext$OriginIdentity', type: ShapeType::Structure, memberName: 'OriginIdentity', memberIndex: 0, targetClass: OriginIdentity::class), new Schema(id: 'com.amazonaws.sts#TrustedIdentityPropagationContext$TransactionContext', type: ShapeType::Structure, memberName: 'TransactionContext', memberIndex: 1, targetClass: TransactionContext::class)], traits: [20 => true], targetClass: TrustedIdentityPropagationContext::class)
            ],
            targetClass: AssumeRoleWithWebIdentityResponse::class
        );
    }

    public static function assumeRootRequest(): Schema
    {
        if (isset(self::$AssumeRootRequest)) {
            return self::$AssumeRootRequest;
        }

        return self::$AssumeRootRequest = new Schema(
            id: 'com.amazonaws.sts#AssumeRootRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRootRequest$TargetPrincipal', type: ShapeType::String_, memberName: 'TargetPrincipal', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumeRootRequest$TaskPolicyArn', type: ShapeType::Structure, memberName: 'TaskPolicyArn', memberIndex: 1, members: self::policyDescriptorType()->getMembers(), traits: [14 => true], targetClass: PolicyDescriptorType::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRootRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#AssumeRootRequest$MinimumSessionTokenSize', type: ShapeType::Integer, memberName: 'MinimumSessionTokenSize', memberIndex: 3)
            ],
            targetClass: AssumeRootRequest::class
        );
    }

    public static function assumeRootResponse(): Schema
    {
        if (isset(self::$AssumeRootResponse)) {
            return self::$AssumeRootResponse;
        }

        return self::$AssumeRootResponse = new Schema(
            id: 'com.amazonaws.sts#AssumeRootResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumeRootResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#AssumeRootResponse$SourceIdentity', type: ShapeType::String_, memberName: 'SourceIdentity', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#AssumeRootResponse$SessionTokenUtilization', type: ShapeType::Integer, memberName: 'SessionTokenUtilization', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#AssumeRootResponse$SessionTokenSize', type: ShapeType::Integer, memberName: 'SessionTokenSize', memberIndex: 3)
            ],
            targetClass: AssumeRootResponse::class
        );
    }

    public static function assumedRoleUser(): Schema
    {
        if (isset(self::$AssumedRoleUser)) {
            return self::$AssumedRoleUser;
        }

        return self::$AssumedRoleUser = new Schema(
            id: 'com.amazonaws.sts#AssumedRoleUser',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#AssumedRoleUser$AssumedRoleId', type: ShapeType::String_, memberName: 'AssumedRoleId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#AssumedRoleUser$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: AssumedRoleUser::class
        );
    }

    public static function credentials(): Schema
    {
        if (isset(self::$Credentials)) {
            return self::$Credentials;
        }

        return self::$Credentials = new Schema(
            id: 'com.amazonaws.sts#Credentials',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#Credentials$AccessKeyId', type: ShapeType::String_, memberName: 'AccessKeyId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#Credentials$SecretAccessKey', type: ShapeType::String_, memberName: 'SecretAccessKey', memberIndex: 1, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sts#Credentials$SessionToken', type: ShapeType::String_, memberName: 'SessionToken', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#Credentials$Expiration', type: ShapeType::Timestamp, memberName: 'Expiration', memberIndex: 3, traits: [14 => true])
            ],
            targetClass: Credentials::class
        );
    }

    public static function decodeAuthorizationMessageRequest(): Schema
    {
        if (isset(self::$DecodeAuthorizationMessageRequest)) {
            return self::$DecodeAuthorizationMessageRequest;
        }

        return self::$DecodeAuthorizationMessageRequest = new Schema(
            id: 'com.amazonaws.sts#DecodeAuthorizationMessageRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#DecodeAuthorizationMessageRequest$EncodedMessage', type: ShapeType::String_, memberName: 'EncodedMessage', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DecodeAuthorizationMessageRequest::class
        );
    }

    public static function decodeAuthorizationMessageResponse(): Schema
    {
        if (isset(self::$DecodeAuthorizationMessageResponse)) {
            return self::$DecodeAuthorizationMessageResponse;
        }

        return self::$DecodeAuthorizationMessageResponse = new Schema(
            id: 'com.amazonaws.sts#DecodeAuthorizationMessageResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#DecodeAuthorizationMessageResponse$DecodedMessage', type: ShapeType::String_, memberName: 'DecodedMessage', memberIndex: 0)
            ],
            targetClass: DecodeAuthorizationMessageResponse::class
        );
    }

    public static function expiredTokenException(): Schema
    {
        if (isset(self::$ExpiredTokenException)) {
            return self::$ExpiredTokenException;
        }

        return self::$ExpiredTokenException = new Schema(
            id: 'com.amazonaws.sts#ExpiredTokenException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#ExpiredTokenException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ExpiredTokenException::class
        );
    }

    public static function expiredTradeInTokenException(): Schema
    {
        if (isset(self::$ExpiredTradeInTokenException)) {
            return self::$ExpiredTradeInTokenException;
        }

        return self::$ExpiredTradeInTokenException = new Schema(
            id: 'com.amazonaws.sts#ExpiredTradeInTokenException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#ExpiredTradeInTokenException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ExpiredTradeInTokenException::class
        );
    }

    public static function federatedUser(): Schema
    {
        if (isset(self::$FederatedUser)) {
            return self::$FederatedUser;
        }

        return self::$FederatedUser = new Schema(
            id: 'com.amazonaws.sts#FederatedUser',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#FederatedUser$FederatedUserId', type: ShapeType::String_, memberName: 'FederatedUserId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#FederatedUser$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: FederatedUser::class
        );
    }

    public static function getAccessKeyInfoRequest(): Schema
    {
        if (isset(self::$GetAccessKeyInfoRequest)) {
            return self::$GetAccessKeyInfoRequest;
        }

        return self::$GetAccessKeyInfoRequest = new Schema(
            id: 'com.amazonaws.sts#GetAccessKeyInfoRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetAccessKeyInfoRequest$AccessKeyId', type: ShapeType::String_, memberName: 'AccessKeyId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetAccessKeyInfoRequest::class
        );
    }

    public static function getAccessKeyInfoResponse(): Schema
    {
        if (isset(self::$GetAccessKeyInfoResponse)) {
            return self::$GetAccessKeyInfoResponse;
        }

        return self::$GetAccessKeyInfoResponse = new Schema(
            id: 'com.amazonaws.sts#GetAccessKeyInfoResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetAccessKeyInfoResponse$Account', type: ShapeType::String_, memberName: 'Account', memberIndex: 0)
            ],
            targetClass: GetAccessKeyInfoResponse::class
        );
    }

    public static function getCallerIdentityRequest(): Schema
    {
        if (isset(self::$GetCallerIdentityRequest)) {
            return self::$GetCallerIdentityRequest;
        }

        return self::$GetCallerIdentityRequest = new Schema(
            id: 'com.amazonaws.sts#GetCallerIdentityRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: GetCallerIdentityRequest::class
        );
    }

    public static function getCallerIdentityResponse(): Schema
    {
        if (isset(self::$GetCallerIdentityResponse)) {
            return self::$GetCallerIdentityResponse;
        }

        return self::$GetCallerIdentityResponse = new Schema(
            id: 'com.amazonaws.sts#GetCallerIdentityResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetCallerIdentityResponse$UserId', type: ShapeType::String_, memberName: 'UserId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sts#GetCallerIdentityResponse$Account', type: ShapeType::String_, memberName: 'Account', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#GetCallerIdentityResponse$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 2)
            ],
            targetClass: GetCallerIdentityResponse::class
        );
    }

    public static function getCertificateRequest(): Schema
    {
        if (isset(self::$GetCertificateRequest)) {
            return self::$GetCertificateRequest;
        }

        return self::$GetCertificateRequest = new Schema(
            id: 'com.amazonaws.sts#GetCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetCertificateRequest$CertificateSigningRequest', type: ShapeType::String_, memberName: 'CertificateSigningRequest', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#GetCertificateRequest$MaxDurationSeconds', type: ShapeType::Integer, memberName: 'MaxDurationSeconds', memberIndex: 1)
            ],
            targetClass: GetCertificateRequest::class
        );
    }

    public static function getCertificateResponse(): Schema
    {
        if (isset(self::$GetCertificateResponse)) {
            return self::$GetCertificateResponse;
        }

        return self::$GetCertificateResponse = new Schema(
            id: 'com.amazonaws.sts#GetCertificateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetCertificateResponse$Certificate', type: ShapeType::String_, memberName: 'Certificate', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sts#GetCertificateResponse$CertificateChain', type: ShapeType::String_, memberName: 'CertificateChain', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#GetCertificateResponse$NotBefore', type: ShapeType::Timestamp, memberName: 'NotBefore', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#GetCertificateResponse$NotAfter', type: ShapeType::Timestamp, memberName: 'NotAfter', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#GetCertificateResponse$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 4)
            ],
            targetClass: GetCertificateResponse::class
        );
    }

    public static function getDelegatedAccessTokenRequest(): Schema
    {
        if (isset(self::$GetDelegatedAccessTokenRequest)) {
            return self::$GetDelegatedAccessTokenRequest;
        }

        return self::$GetDelegatedAccessTokenRequest = new Schema(
            id: 'com.amazonaws.sts#GetDelegatedAccessTokenRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetDelegatedAccessTokenRequest$TradeInToken', type: ShapeType::String_, memberName: 'TradeInToken', memberIndex: 0, traits: [14 => true, 20 => true])
            ],
            targetClass: GetDelegatedAccessTokenRequest::class
        );
    }

    public static function getDelegatedAccessTokenResponse(): Schema
    {
        if (isset(self::$GetDelegatedAccessTokenResponse)) {
            return self::$GetDelegatedAccessTokenResponse;
        }

        return self::$GetDelegatedAccessTokenResponse = new Schema(
            id: 'com.amazonaws.sts#GetDelegatedAccessTokenResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetDelegatedAccessTokenResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#GetDelegatedAccessTokenResponse$PackedPolicySize', type: ShapeType::Integer, memberName: 'PackedPolicySize', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#GetDelegatedAccessTokenResponse$AssumedPrincipal', type: ShapeType::String_, memberName: 'AssumedPrincipal', memberIndex: 2)
            ],
            targetClass: GetDelegatedAccessTokenResponse::class
        );
    }

    public static function getFederationTokenRequest(): Schema
    {
        if (isset(self::$GetFederationTokenRequest)) {
            return self::$GetFederationTokenRequest;
        }

        return self::$GetFederationTokenRequest = new Schema(
            id: 'com.amazonaws.sts#GetFederationTokenRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenRequest$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenRequest$PolicyArns', type: ShapeType::List_, memberName: 'PolicyArns', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sts#policyDescriptorListType$member'] ??= new Schema(id: 'com.amazonaws.sts#policyDescriptorListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyDescriptorType()->getMembers(), targetClass: PolicyDescriptorType::class)),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sts#tagListType$member'] ??= new Schema(id: 'com.amazonaws.sts#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenRequest$MinimumSessionTokenSize', type: ShapeType::Integer, memberName: 'MinimumSessionTokenSize', memberIndex: 5)
            ],
            targetClass: GetFederationTokenRequest::class
        );
    }

    public static function getFederationTokenResponse(): Schema
    {
        if (isset(self::$GetFederationTokenResponse)) {
            return self::$GetFederationTokenResponse;
        }

        return self::$GetFederationTokenResponse = new Schema(
            id: 'com.amazonaws.sts#GetFederationTokenResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenResponse$FederatedUser', type: ShapeType::Structure, memberName: 'FederatedUser', memberIndex: 1, members: self::federatedUser()->getMembers(), targetClass: FederatedUser::class),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenResponse$PackedPolicySize', type: ShapeType::Integer, memberName: 'PackedPolicySize', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenResponse$SessionTokenUtilization', type: ShapeType::Integer, memberName: 'SessionTokenUtilization', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#GetFederationTokenResponse$SessionTokenSize', type: ShapeType::Integer, memberName: 'SessionTokenSize', memberIndex: 4)
            ],
            targetClass: GetFederationTokenResponse::class
        );
    }

    public static function getScopedCredentialsRequest(): Schema
    {
        if (isset(self::$GetScopedCredentialsRequest)) {
            return self::$GetScopedCredentialsRequest;
        }

        return self::$GetScopedCredentialsRequest = new Schema(
            id: 'com.amazonaws.sts#GetScopedCredentialsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsRequest$MinimumSessionTokenSize', type: ShapeType::Integer, memberName: 'MinimumSessionTokenSize', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsRequest$ScopedSessionDescription', type: ShapeType::String_, memberName: 'ScopedSessionDescription', memberIndex: 3)
            ],
            targetClass: GetScopedCredentialsRequest::class
        );
    }

    public static function getScopedCredentialsResponse(): Schema
    {
        if (isset(self::$GetScopedCredentialsResponse)) {
            return self::$GetScopedCredentialsResponse;
        }

        return self::$GetScopedCredentialsResponse = new Schema(
            id: 'com.amazonaws.sts#GetScopedCredentialsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsResponse$SessionInfo', type: ShapeType::Structure, memberName: 'SessionInfo', memberIndex: 1, members: self::scopedSession()->getMembers(), targetClass: ScopedSession::class),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsResponse$SessionTokenUtilization', type: ShapeType::Integer, memberName: 'SessionTokenUtilization', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsResponse$SessionTokenSize', type: ShapeType::Integer, memberName: 'SessionTokenSize', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsResponse$ScopedPoliciesCount', type: ShapeType::Integer, memberName: 'ScopedPoliciesCount', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sts#GetScopedCredentialsResponse$SourceIdentity', type: ShapeType::String_, memberName: 'SourceIdentity', memberIndex: 5)
            ],
            targetClass: GetScopedCredentialsResponse::class
        );
    }

    public static function getSessionTokenRequest(): Schema
    {
        if (isset(self::$GetSessionTokenRequest)) {
            return self::$GetSessionTokenRequest;
        }

        return self::$GetSessionTokenRequest = new Schema(
            id: 'com.amazonaws.sts#GetSessionTokenRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetSessionTokenRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sts#GetSessionTokenRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#GetSessionTokenRequest$TokenCode', type: ShapeType::String_, memberName: 'TokenCode', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#GetSessionTokenRequest$MinimumSessionTokenSize', type: ShapeType::Integer, memberName: 'MinimumSessionTokenSize', memberIndex: 3)
            ],
            targetClass: GetSessionTokenRequest::class
        );
    }

    public static function getSessionTokenResponse(): Schema
    {
        if (isset(self::$GetSessionTokenResponse)) {
            return self::$GetSessionTokenResponse;
        }

        return self::$GetSessionTokenResponse = new Schema(
            id: 'com.amazonaws.sts#GetSessionTokenResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetSessionTokenResponse$Credentials', type: ShapeType::Structure, memberName: 'Credentials', memberIndex: 0, members: self::credentials()->getMembers(), targetClass: Credentials::class),
                new Schema(id: 'com.amazonaws.sts#GetSessionTokenResponse$SessionTokenUtilization', type: ShapeType::Integer, memberName: 'SessionTokenUtilization', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#GetSessionTokenResponse$SessionTokenSize', type: ShapeType::Integer, memberName: 'SessionTokenSize', memberIndex: 2)
            ],
            targetClass: GetSessionTokenResponse::class
        );
    }

    public static function getTrustBundlesRequest(): Schema
    {
        if (isset(self::$GetTrustBundlesRequest)) {
            return self::$GetTrustBundlesRequest;
        }

        return self::$GetTrustBundlesRequest = new Schema(
            id: 'com.amazonaws.sts#GetTrustBundlesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetTrustBundlesRequest$ProviderArn', type: ShapeType::String_, memberName: 'ProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetTrustBundlesRequest::class
        );
    }

    public static function getTrustBundlesResponse(): Schema
    {
        if (isset(self::$GetTrustBundlesResponse)) {
            return self::$GetTrustBundlesResponse;
        }

        return self::$GetTrustBundlesResponse = new Schema(
            id: 'com.amazonaws.sts#GetTrustBundlesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetTrustBundlesResponse$TrustBundles', type: ShapeType::List_, memberName: 'TrustBundles', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sts#trustBundleListType$member'] ??= new Schema(id: 'com.amazonaws.sts#trustBundleListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::trustBundleEntry()->getMembers(), targetClass: TrustBundleEntry::class))
            ],
            targetClass: GetTrustBundlesResponse::class
        );
    }

    public static function getWebIdentityTokenRequest(): Schema
    {
        if (isset(self::$GetWebIdentityTokenRequest)) {
            return self::$GetWebIdentityTokenRequest;
        }

        return self::$GetWebIdentityTokenRequest = new Schema(
            id: 'com.amazonaws.sts#GetWebIdentityTokenRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenRequest$Audience', type: ShapeType::List_, memberName: 'Audience', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sts#webIdentityTokenAudienceListType$member'] ??= new Schema(id: 'com.amazonaws.sts#webIdentityTokenAudienceListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenRequest$SigningAlgorithm', type: ShapeType::String_, memberName: 'SigningAlgorithm', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenRequest$Scope', type: ShapeType::String_, memberName: 'Scope', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenRequest$SubjectMode', type: ShapeType::Enum, memberName: 'SubjectMode', memberIndex: 4, targetClass: webIdentityTokenSubjectModeType::class),
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sts#tagListType$member'] ??= new Schema(id: 'com.amazonaws.sts#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenRequest$TokenType', type: ShapeType::Enum, memberName: 'TokenType', memberIndex: 6, targetClass: webIdentityTokenTypeType::class)
            ],
            targetClass: GetWebIdentityTokenRequest::class
        );
    }

    public static function getWebIdentityTokenResponse(): Schema
    {
        if (isset(self::$GetWebIdentityTokenResponse)) {
            return self::$GetWebIdentityTokenResponse;
        }

        return self::$GetWebIdentityTokenResponse = new Schema(
            id: 'com.amazonaws.sts#GetWebIdentityTokenResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenResponse$WebIdentityToken', type: ShapeType::String_, memberName: 'WebIdentityToken', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sts#GetWebIdentityTokenResponse$Expiration', type: ShapeType::Timestamp, memberName: 'Expiration', memberIndex: 1)
            ],
            targetClass: GetWebIdentityTokenResponse::class
        );
    }

    public static function iDPCommunicationErrorException(): Schema
    {
        if (isset(self::$IDPCommunicationErrorException)) {
            return self::$IDPCommunicationErrorException;
        }

        return self::$IDPCommunicationErrorException = new Schema(
            id: 'com.amazonaws.sts#IDPCommunicationErrorException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#IDPCommunicationErrorException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: IDPCommunicationErrorException::class
        );
    }

    public static function iDPRejectedClaimException(): Schema
    {
        if (isset(self::$IDPRejectedClaimException)) {
            return self::$IDPRejectedClaimException;
        }

        return self::$IDPRejectedClaimException = new Schema(
            id: 'com.amazonaws.sts#IDPRejectedClaimException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#IDPRejectedClaimException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: IDPRejectedClaimException::class
        );
    }

    public static function insufficientSessionLifetimeException(): Schema
    {
        if (isset(self::$InsufficientSessionLifetimeException)) {
            return self::$InsufficientSessionLifetimeException;
        }

        return self::$InsufficientSessionLifetimeException = new Schema(
            id: 'com.amazonaws.sts#InsufficientSessionLifetimeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#InsufficientSessionLifetimeException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InsufficientSessionLifetimeException::class
        );
    }

    public static function invalidAttestationDocumentException(): Schema
    {
        if (isset(self::$InvalidAttestationDocumentException)) {
            return self::$InvalidAttestationDocumentException;
        }

        return self::$InvalidAttestationDocumentException = new Schema(
            id: 'com.amazonaws.sts#InvalidAttestationDocumentException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#InvalidAttestationDocumentException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0, traits: [0 => 'Message', 14 => true]),
                new Schema(id: 'com.amazonaws.sts#InvalidAttestationDocumentException$reason', type: ShapeType::Enum, memberName: 'reason', memberIndex: 1, traits: [14 => true], targetClass: invalidAttestationDocumentReason::class)
            ], traits: [23 => 'client'],
            targetClass: InvalidAttestationDocumentException::class
        );
    }

    public static function invalidAuthorizationMessageException(): Schema
    {
        if (isset(self::$InvalidAuthorizationMessageException)) {
            return self::$InvalidAuthorizationMessageException;
        }

        return self::$InvalidAuthorizationMessageException = new Schema(
            id: 'com.amazonaws.sts#InvalidAuthorizationMessageException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#InvalidAuthorizationMessageException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidAuthorizationMessageException::class
        );
    }

    public static function invalidContextAssertionException(): Schema
    {
        if (isset(self::$InvalidContextAssertionException)) {
            return self::$InvalidContextAssertionException;
        }

        return self::$InvalidContextAssertionException = new Schema(
            id: 'com.amazonaws.sts#InvalidContextAssertionException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#InvalidContextAssertionException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidContextAssertionException::class
        );
    }

    public static function invalidIdentityTokenException(): Schema
    {
        if (isset(self::$InvalidIdentityTokenException)) {
            return self::$InvalidIdentityTokenException;
        }

        return self::$InvalidIdentityTokenException = new Schema(
            id: 'com.amazonaws.sts#InvalidIdentityTokenException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#InvalidIdentityTokenException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidIdentityTokenException::class
        );
    }

    public static function invalidSubjectCredentialsException(): Schema
    {
        if (isset(self::$InvalidSubjectCredentialsException)) {
            return self::$InvalidSubjectCredentialsException;
        }

        return self::$InvalidSubjectCredentialsException = new Schema(
            id: 'com.amazonaws.sts#InvalidSubjectCredentialsException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#InvalidSubjectCredentialsException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidSubjectCredentialsException::class
        );
    }

    public static function invalidWorkloadIdentityConfigurationException(): Schema
    {
        if (isset(self::$InvalidWorkloadIdentityConfigurationException)) {
            return self::$InvalidWorkloadIdentityConfigurationException;
        }

        return self::$InvalidWorkloadIdentityConfigurationException = new Schema(
            id: 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0, traits: [0 => 'Message', 14 => true]),
                new Schema(id: 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException$reason', type: ShapeType::Enum, memberName: 'reason', memberIndex: 1, traits: [14 => true], targetClass: invalidWorkloadIdentityConfigurationReason::class)
            ], traits: [23 => 'client'],
            targetClass: InvalidWorkloadIdentityConfigurationException::class
        );
    }

    public static function issueWorkloadIdentityContextRequest(): Schema
    {
        if (isset(self::$IssueWorkloadIdentityContextRequest)) {
            return self::$IssueWorkloadIdentityContextRequest;
        }

        return self::$IssueWorkloadIdentityContextRequest = new Schema(
            id: 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest$AttestationDocument', type: ShapeType::String_, memberName: 'AttestationDocument', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest$TargetRoleArn', type: ShapeType::String_, memberName: 'TargetRoleArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest$DurationSeconds', type: ShapeType::Integer, memberName: 'DurationSeconds', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextRequest$SessionDurationSeconds', type: ShapeType::Integer, memberName: 'SessionDurationSeconds', memberIndex: 4)
            ],
            targetClass: IssueWorkloadIdentityContextRequest::class
        );
    }

    public static function issueWorkloadIdentityContextResponse(): Schema
    {
        if (isset(self::$IssueWorkloadIdentityContextResponse)) {
            return self::$IssueWorkloadIdentityContextResponse;
        }

        return self::$IssueWorkloadIdentityContextResponse = new Schema(
            id: 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse$ProvidedContext', type: ShapeType::Structure, memberName: 'ProvidedContext', memberIndex: 0, members: self::providedContext()->getMembers(), traits: [14 => true], targetClass: ProvidedContext::class),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse$Audience', type: ShapeType::String_, memberName: 'Audience', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse$Expiration', type: ShapeType::Timestamp, memberName: 'Expiration', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse$SessionExpiration', type: ShapeType::Timestamp, memberName: 'SessionExpiration', memberIndex: 4)
            ],
            targetClass: IssueWorkloadIdentityContextResponse::class
        );
    }

    public static function jWTPayloadSizeExceededException(): Schema
    {
        if (isset(self::$JWTPayloadSizeExceededException)) {
            return self::$JWTPayloadSizeExceededException;
        }

        return self::$JWTPayloadSizeExceededException = new Schema(
            id: 'com.amazonaws.sts#JWTPayloadSizeExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#JWTPayloadSizeExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: JWTPayloadSizeExceededException::class
        );
    }

    public static function malformedCertificateSigningRequestException(): Schema
    {
        if (isset(self::$MalformedCertificateSigningRequestException)) {
            return self::$MalformedCertificateSigningRequestException;
        }

        return self::$MalformedCertificateSigningRequestException = new Schema(
            id: 'com.amazonaws.sts#MalformedCertificateSigningRequestException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#MalformedCertificateSigningRequestException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: MalformedCertificateSigningRequestException::class
        );
    }

    public static function malformedPolicyDocumentException(): Schema
    {
        if (isset(self::$MalformedPolicyDocumentException)) {
            return self::$MalformedPolicyDocumentException;
        }

        return self::$MalformedPolicyDocumentException = new Schema(
            id: 'com.amazonaws.sts#MalformedPolicyDocumentException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#MalformedPolicyDocumentException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: MalformedPolicyDocumentException::class
        );
    }

    public static function originIdentity(): Schema
    {
        if (isset(self::$OriginIdentity)) {
            return self::$OriginIdentity;
        }

        return self::$OriginIdentity = new Schema(
            id: 'com.amazonaws.sts#OriginIdentity',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#OriginIdentity$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sts#OriginIdentity$SubjectType', type: ShapeType::String_, memberName: 'SubjectType', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sts#OriginIdentity$Issuer', type: ShapeType::String_, memberName: 'Issuer', memberIndex: 2, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sts#OriginIdentity$FederatedProviderArn', type: ShapeType::String_, memberName: 'FederatedProviderArn', memberIndex: 3)
            ],
            targetClass: OriginIdentity::class
        );
    }

    public static function outboundWebIdentityFederationDisabledException(): Schema
    {
        if (isset(self::$OutboundWebIdentityFederationDisabledException)) {
            return self::$OutboundWebIdentityFederationDisabledException;
        }

        return self::$OutboundWebIdentityFederationDisabledException = new Schema(
            id: 'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#OutboundWebIdentityFederationDisabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: OutboundWebIdentityFederationDisabledException::class
        );
    }

    public static function packedPolicyTooLargeException(): Schema
    {
        if (isset(self::$PackedPolicyTooLargeException)) {
            return self::$PackedPolicyTooLargeException;
        }

        return self::$PackedPolicyTooLargeException = new Schema(
            id: 'com.amazonaws.sts#PackedPolicyTooLargeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#PackedPolicyTooLargeException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: PackedPolicyTooLargeException::class
        );
    }

    public static function policyDescriptorType(): Schema
    {
        if (isset(self::$PolicyDescriptorType)) {
            return self::$PolicyDescriptorType;
        }

        return self::$PolicyDescriptorType = new Schema(
            id: 'com.amazonaws.sts#PolicyDescriptorType',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#PolicyDescriptorType$arn', type: ShapeType::String_, memberName: 'arn', memberIndex: 0)
            ],
            targetClass: PolicyDescriptorType::class
        );
    }

    public static function providedContext(): Schema
    {
        if (isset(self::$ProvidedContext)) {
            return self::$ProvidedContext;
        }

        return self::$ProvidedContext = new Schema(
            id: 'com.amazonaws.sts#ProvidedContext',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#ProvidedContext$ProviderArn', type: ShapeType::String_, memberName: 'ProviderArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sts#ProvidedContext$ContextAssertion', type: ShapeType::String_, memberName: 'ContextAssertion', memberIndex: 1)
            ],
            targetClass: ProvidedContext::class
        );
    }

    public static function regionDisabledException(): Schema
    {
        if (isset(self::$RegionDisabledException)) {
            return self::$RegionDisabledException;
        }

        return self::$RegionDisabledException = new Schema(
            id: 'com.amazonaws.sts#RegionDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#RegionDisabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: RegionDisabledException::class
        );
    }

    public static function regionalSignerUnavailableException(): Schema
    {
        if (isset(self::$RegionalSignerUnavailableException)) {
            return self::$RegionalSignerUnavailableException;
        }

        return self::$RegionalSignerUnavailableException = new Schema(
            id: 'com.amazonaws.sts#RegionalSignerUnavailableException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#RegionalSignerUnavailableException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: RegionalSignerUnavailableException::class
        );
    }

    public static function resourceNotFoundException(): Schema
    {
        if (isset(self::$ResourceNotFoundException)) {
            return self::$ResourceNotFoundException;
        }

        return self::$ResourceNotFoundException = new Schema(
            id: 'com.amazonaws.sts#ResourceNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#ResourceNotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sts#ResourceNotFoundException$ResourceId', type: ShapeType::String_, memberName: 'ResourceId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sts#ResourceNotFoundException$ResourceType', type: ShapeType::String_, memberName: 'ResourceType', memberIndex: 2)
            ], traits: [23 => 'client'],
            targetClass: ResourceNotFoundException::class
        );
    }

    public static function scopedSession(): Schema
    {
        if (isset(self::$ScopedSession)) {
            return self::$ScopedSession;
        }

        return self::$ScopedSession = new Schema(
            id: 'com.amazonaws.sts#ScopedSession',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#ScopedSession$ScopedSessionId', type: ShapeType::String_, memberName: 'ScopedSessionId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#ScopedSession$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: ScopedSession::class
        );
    }

    public static function sessionDurationEscalationException(): Schema
    {
        if (isset(self::$SessionDurationEscalationException)) {
            return self::$SessionDurationEscalationException;
        }

        return self::$SessionDurationEscalationException = new Schema(
            id: 'com.amazonaws.sts#SessionDurationEscalationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#SessionDurationEscalationException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: SessionDurationEscalationException::class
        );
    }

    public static function signerNotConfiguredException(): Schema
    {
        if (isset(self::$SignerNotConfiguredException)) {
            return self::$SignerNotConfiguredException;
        }

        return self::$SignerNotConfiguredException = new Schema(
            id: 'com.amazonaws.sts#SignerNotConfiguredException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#SignerNotConfiguredException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: SignerNotConfiguredException::class
        );
    }

    public static function tag(): Schema
    {
        if (isset(self::$Tag)) {
            return self::$Tag;
        }

        return self::$Tag = new Schema(
            id: 'com.amazonaws.sts#Tag',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#Tag$Key', type: ShapeType::String_, memberName: 'Key', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#Tag$Value', type: ShapeType::String_, memberName: 'Value', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: Tag::class
        );
    }

    public static function transactionContext(): Schema
    {
        if (isset(self::$TransactionContext)) {
            return self::$TransactionContext;
        }

        return self::$TransactionContext = new Schema(
            id: 'com.amazonaws.sts#TransactionContext',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#TransactionContext$IdentityProvider', type: ShapeType::Map, memberName: 'IdentityProvider', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sts#transactionContextIdentityProviderMapType$key'] ??= new Schema(id: 'com.amazonaws.sts#transactionContextIdentityProviderMapType$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sts#transactionContextIdentityProviderMapType$value'] ??= new Schema(id: 'com.amazonaws.sts#transactionContextIdentityProviderMapType$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [20 => true]))
            ],
            targetClass: TransactionContext::class
        );
    }

    public static function trustBundleEntry(): Schema
    {
        if (isset(self::$TrustBundleEntry)) {
            return self::$TrustBundleEntry;
        }

        return self::$TrustBundleEntry = new Schema(
            id: 'com.amazonaws.sts#TrustBundleEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#TrustBundleEntry$TrustDomain', type: ShapeType::String_, memberName: 'TrustDomain', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sts#TrustBundleEntry$Bundle', type: ShapeType::String_, memberName: 'Bundle', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: TrustBundleEntry::class
        );
    }

    public static function trustedIdentityPropagationContext(): Schema
    {
        if (isset(self::$TrustedIdentityPropagationContext)) {
            return self::$TrustedIdentityPropagationContext;
        }

        return self::$TrustedIdentityPropagationContext = new Schema(
            id: 'com.amazonaws.sts#TrustedIdentityPropagationContext',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sts#TrustedIdentityPropagationContext$OriginIdentity', type: ShapeType::Structure, memberName: 'OriginIdentity', memberIndex: 0, members: self::originIdentity()->getMembers(), targetClass: OriginIdentity::class),
                new Schema(id: 'com.amazonaws.sts#TrustedIdentityPropagationContext$TransactionContext', type: ShapeType::Structure, memberName: 'TransactionContext', memberIndex: 1, members: self::transactionContext()->getMembers(), targetClass: TransactionContext::class)
            ], traits: [20 => true],
            targetClass: TrustedIdentityPropagationContext::class
        );
    }

    public static function invalidAttestationDocumentReason(): Schema
    {
        if (isset(self::$invalidAttestationDocumentReason)) {
            return self::$invalidAttestationDocumentReason;
        }

        return self::$invalidAttestationDocumentReason = new Schema(
            id: 'com.amazonaws.sts#invalidAttestationDocumentReason',
            type: ShapeType::Enum,
            targetClass: invalidAttestationDocumentReason::class
        );
    }

    public static function invalidWorkloadIdentityConfigurationReason(): Schema
    {
        if (isset(self::$invalidWorkloadIdentityConfigurationReason)) {
            return self::$invalidWorkloadIdentityConfigurationReason;
        }

        return self::$invalidWorkloadIdentityConfigurationReason = new Schema(
            id: 'com.amazonaws.sts#invalidWorkloadIdentityConfigurationReason',
            type: ShapeType::Enum,
            targetClass: invalidWorkloadIdentityConfigurationReason::class
        );
    }

    public static function webIdentityTokenSubjectModeType(): Schema
    {
        if (isset(self::$webIdentityTokenSubjectModeType)) {
            return self::$webIdentityTokenSubjectModeType;
        }

        return self::$webIdentityTokenSubjectModeType = new Schema(
            id: 'com.amazonaws.sts#webIdentityTokenSubjectModeType',
            type: ShapeType::Enum,
            targetClass: webIdentityTokenSubjectModeType::class
        );
    }

    public static function webIdentityTokenTypeType(): Schema
    {
        if (isset(self::$webIdentityTokenTypeType)) {
            return self::$webIdentityTokenTypeType;
        }

        return self::$webIdentityTokenTypeType = new Schema(
            id: 'com.amazonaws.sts#webIdentityTokenTypeType',
            type: ShapeType::Enum,
            targetClass: webIdentityTokenTypeType::class
        );
    }

}

/**
 * Shared list and map member schemas for this service, keyed by member ID.
 *
 * Held here rather than on Schemas so no generated shape property can collide with it.
 */
final class SchemasMembers
{
    /** @var array<string, Schema> */
    public static array $shared = [];
}
