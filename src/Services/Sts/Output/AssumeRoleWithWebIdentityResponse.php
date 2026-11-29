<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\AssumedRoleUser;
use Aws\Services\Sts\Shape\Credentials;
use Aws\Services\Sts\Shape\TrustedIdentityPropagationContext;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the response to a successful AssumeRoleWithWebIdentity request, including temporary Amazon Web Services
 * credentials that can be used to make Amazon Web Services requests.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class AssumeRoleWithWebIdentityResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRoleWithWebIdentityResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREDENTIALS;
    private static Schema $SCHEMA_SUBJECT_FROM_WEB_IDENTITY_TOKEN;
    private static Schema $SCHEMA_ASSUMED_ROLE_USER;
    private static Schema $SCHEMA_PACKED_POLICY_SIZE;
    private static Schema $SCHEMA_PROVIDER;
    private static Schema $SCHEMA_AUDIENCE;
    private static Schema $SCHEMA_SOURCE_IDENTITY;
    private static Schema $SCHEMA_SESSION_TOKEN_UTILIZATION;
    private static Schema $SCHEMA_SESSION_TOKEN_SIZE;
    private static Schema $SCHEMA_TRUSTED_IDENTITY_PROPAGATION_CONTEXT;

    /**
     * @param ?Credentials $credentials The temporary security credentials, which include an access key ID, a secret access
     *        key, and a security token. The size of the security token that STS API operations return is not fixed. We
     * strongly
     *        recommend that you make no assumptions about the maximum size.
     * @param ?string $subjectFromWebIdentityToken The unique user identifier that is returned by the identity provider.
     *        This identifier is associated with the WebIdentityToken that was submitted with the AssumeRoleWithWebIdentity
     * call.
     *        The identifier is typically unique to the user and the application that acquired the WebIdentityToken
     * (pairwise
     *        identifier). For OpenID Connect ID tokens, this field contains the value returned by the identity provider as
     * the
     *        token's sub (Subject) claim.
     * @param ?AssumedRoleUser $assumedRoleUser The Amazon Resource Name (ARN) and the assumed role ID, which are
     *        identifiers that you can use to refer to the resulting temporary security credentials. For example, you can
     * reference
     *        these credentials as a principal in a resource-based policy by using the ARN or assumed role ID. The ARN and
     * ID
     *        include the RoleSessionName that you specified when you called AssumeRole.
     * @param ?int $packedPolicySize The percentage (0-100) of the maximum allowed session token size that the returned
     *        session token consumes. This field is deprecated. Use SessionTokenUtilization instead.
     * @param ?string $provider The issuing authority of the web identity token presented. For OpenID Connect ID tokens,
     *        this contains the value of the iss field. For OAuth 2.0 access tokens, this contains the value of the
     * ProviderId
     *        parameter that was passed in the AssumeRoleWithWebIdentity request.
     * @param ?string $audience The intended audience (also known as client ID) of the web identity token. This is
     *        traditionally the client identifier issued to the application that requested the web identity token.
     * @param ?string $sourceIdentity The value of the source identity that is returned in the JSON web token (JWT) from the
     *        identity provider. You can require users to set a source identity value when they assume a role. You do this
     * by using
     *        the sts:SourceIdentity condition key in a role trust policy. That way, actions that are taken with the role
     * are
     *        associated with that user. After the source identity is set, the value cannot be changed. It is present in the
     *        request for all actions that are taken by the role and persists across chained role sessions. You can
     * configure your
     *        identity provider to use an attribute associated with your users, like user name or email, as the source
     * identity
     *        when calling AssumeRoleWithWebIdentity. You do this by adding a claim to the JSON web token. To learn more
     * about OIDC
     *        tokens and claims, see Using Tokens with User Pools in the Amazon Cognito Developer Guide. For more
     * information about
     *        using source identity, see Monitor and control actions taken with assumed roles in the IAM User Guide. The
     * regex used
     *        to validate this parameter is a string of characters consisting of upper- and lower-case alphanumeric
     * characters with
     *        no spaces. You can also include underscores or any of the following characters: =,.@-
     * @param ?TrustedIdentityPropagationContext $trustedIdentityPropagationContext The trusted identity propagation context
     *        that Amazon Web Services STS set in the session from the web identity token, through the context provider
     * attached to
     *        the OpenID Connect identity provider. It is present only when Amazon Web Services STS set such context in the
     *        session. It contains the aws:OriginIdentity/Subject, aws:OriginIdentity/SubjectType, aws:OriginIdentity/Issuer
     * and
     *        aws:OriginIdentity/FederatedProviderArn keys and the aws:TransactionContext/IdentityProvider/* keys that
     * Amazon Web
     *        Services STS set in the session. Other keys in the session, such as aws:IdentityCenterInstanceArn and
     *        aws:IdentityStoreArn for an identity provider with an Identity Center instance attached, are not returned.
     * This
     *        element contains information about the end user. Do not log it.
     */
    public function __construct(
        public readonly ?Credentials $credentials = null,
        public readonly ?string $subjectFromWebIdentityToken = null,
        public readonly ?AssumedRoleUser $assumedRoleUser = null,
        /** @deprecated */
        public readonly ?int $packedPolicySize = null,
        public readonly ?string $provider = null,
        public readonly ?string $audience = null,
        public readonly ?string $sourceIdentity = null,
        public readonly ?int $sessionTokenUtilization = null,
        public readonly ?int $sessionTokenSize = null,
        /** @sensitive */
        public readonly ?TrustedIdentityPropagationContext $trustedIdentityPropagationContext = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::assumeRoleWithWebIdentityResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREDENTIALS = $m[0];
        self::$SCHEMA_SUBJECT_FROM_WEB_IDENTITY_TOKEN = $m[1];
        self::$SCHEMA_ASSUMED_ROLE_USER = $m[2];
        self::$SCHEMA_PACKED_POLICY_SIZE = $m[3];
        self::$SCHEMA_PROVIDER = $m[4];
        self::$SCHEMA_AUDIENCE = $m[5];
        self::$SCHEMA_SOURCE_IDENTITY = $m[6];
        self::$SCHEMA_SESSION_TOKEN_UTILIZATION = $m[7];
        self::$SCHEMA_SESSION_TOKEN_SIZE = $m[8];
        self::$SCHEMA_TRUSTED_IDENTITY_PROPAGATION_CONTEXT = $m[9];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->credentials)) {
            $serializer->serializeStruct(self::$SCHEMA_CREDENTIALS, $this->credentials, 0);
        }
        if (isset($this->subjectFromWebIdentityToken)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT_FROM_WEB_IDENTITY_TOKEN, $this->subjectFromWebIdentityToken, 1);
        }
        if (isset($this->assumedRoleUser)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSUMED_ROLE_USER, $this->assumedRoleUser, 2);
        }
        if (isset($this->packedPolicySize)) {
            $serializer->serializeInteger(self::$SCHEMA_PACKED_POLICY_SIZE, $this->packedPolicySize, 3);
        }
        if (isset($this->provider)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER, $this->provider, 4);
        }
        if (isset($this->audience)) {
            $serializer->serializeString(self::$SCHEMA_AUDIENCE, $this->audience, 5);
        }
        if (isset($this->sourceIdentity)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IDENTITY, $this->sourceIdentity, 6);
        }
        if (isset($this->sessionTokenUtilization)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_UTILIZATION, $this->sessionTokenUtilization, 7);
        }
        if (isset($this->sessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_SIZE, $this->sessionTokenSize, 8);
        }
        if (isset($this->trustedIdentityPropagationContext)) {
            $serializer->serializeStruct(self::$SCHEMA_TRUSTED_IDENTITY_PROPAGATION_CONTEXT, $this->trustedIdentityPropagationContext, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->credentials,
            1 => $this->subjectFromWebIdentityToken,
            2 => $this->assumedRoleUser,
            3 => $this->packedPolicySize,
            4 => $this->provider,
            5 => $this->audience,
            6 => $this->sourceIdentity,
            7 => $this->sessionTokenUtilization,
            8 => $this->sessionTokenSize,
            9 => $this->trustedIdentityPropagationContext,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->credentials,
            $this->subjectFromWebIdentityToken,
            $this->assumedRoleUser,
            $this->packedPolicySize,
            $this->provider,
            $this->audience,
            $this->sourceIdentity,
            $this->sessionTokenUtilization,
            $this->sessionTokenSize,
            $this->trustedIdentityPropagationContext
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
