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
 * Contains the response to a successful AssumeRoleWithSAML request, including temporary Amazon Web Services credentials
 * that can be used to make Amazon Web Services requests.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class AssumeRoleWithSAMLResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRoleWithSAMLResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREDENTIALS;
    private static Schema $SCHEMA_ASSUMED_ROLE_USER;
    private static Schema $SCHEMA_PACKED_POLICY_SIZE;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_SUBJECT_TYPE;
    private static Schema $SCHEMA_ISSUER;
    private static Schema $SCHEMA_AUDIENCE;
    private static Schema $SCHEMA_NAME_QUALIFIER;
    private static Schema $SCHEMA_SOURCE_IDENTITY;
    private static Schema $SCHEMA_SESSION_TOKEN_UTILIZATION;
    private static Schema $SCHEMA_SESSION_TOKEN_SIZE;
    private static Schema $SCHEMA_TRUSTED_IDENTITY_PROPAGATION_CONTEXT;

    /**
     * @param ?Credentials $credentials The temporary security credentials, which include an access key ID, a secret access
     *        key, and a security (or session) token. The size of the security token that STS API operations return is not
     * fixed.
     *        We strongly recommend that you make no assumptions about the maximum size.
     * @param ?AssumedRoleUser $assumedRoleUser The identifiers for the temporary security credentials that the operation
     *        returns.
     * @param ?int $packedPolicySize The percentage (0-100) of the maximum allowed session token size that the returned
     *        session token consumes. This field is deprecated. Use SessionTokenUtilization instead.
     * @param ?string $subject The value of the NameID element in the Subject element of the SAML assertion. This is not the
     *        trusted identity propagation subject (aws:OriginIdentity/Subject). When the session carries trusted identity
     *        propagation context, that value is returned in TrustedIdentityPropagationContext.
     * @param ?string $subjectType The format of the name ID, as defined by the Format attribute in the NameID element of
     *        the SAML assertion. Typical examples of the format are transient or persistent. If the format includes the
     * prefix
     *        urn:oasis:names:tc:SAML:2.0:nameid-format, that prefix is removed. For example,
     *        urn:oasis:names:tc:SAML:2.0:nameid-format:transient is returned as transient. If the format includes any other
     *        prefix, the format is returned with no modifications. This is not the trusted identity propagation subject
     * type
     *        (aws:OriginIdentity/SubjectType). When the session carries trusted identity propagation context, that value is
     *        returned in TrustedIdentityPropagationContext.
     * @param ?string $issuer The value of the Issuer element of the SAML assertion. This is not the trusted identity
     *        propagation issuer (aws:OriginIdentity/Issuer). When the session carries trusted identity propagation context,
     * that
     *        value is returned in TrustedIdentityPropagationContext.
     * @param ?string $audience The value of the Recipient attribute of the SubjectConfirmationData element of the SAML
     *        assertion.
     * @param ?string $nameQualifier A hash value based on the concatenation of the following: The Issuer response value.
     *        The Amazon Web Services account ID. The friendly name (the last part of the ARN) of the SAML provider in IAM.
     * The
     *        combination of NameQualifier and Subject can be used to uniquely identify a user. The following pseudocode
     * shows how
     *        the hash value is calculated: BASE64 ( SHA1 ( "https://example.com/saml" + "123456789012" + "/MySAMLIdP" ) )
     * @param ?string $sourceIdentity The value in the SourceIdentity attribute in the SAML assertion. The source identity
     *        value persists across chained role sessions. You can require users to set a source identity value when they
     * assume a
     *        role. You do this by using the sts:SourceIdentity condition key in a role trust policy. That way, actions that
     * are
     *        taken with the role are associated with that user. After the source identity is set, the value cannot be
     * changed. It
     *        is present in the request for all actions that are taken by the role and persists across chained role
     * sessions. You
     *        can configure your SAML identity provider to use an attribute associated with your users, like user name or
     * email, as
     *        the source identity when calling AssumeRoleWithSAML. You do this by adding an attribute to the SAML assertion.
     * For
     *        more information about using source identity, see Monitor and control actions taken with assumed roles in the
     * IAM
     *        User Guide. The regex used to validate this parameter is a string of characters consisting of upper- and
     * lower-case
     *        alphanumeric characters with no spaces. You can also include underscores or any of the following characters:
     * =,.@-
     * @param ?TrustedIdentityPropagationContext $trustedIdentityPropagationContext The trusted identity propagation context
     *        that Amazon Web Services STS set in the session from the SAML assertion, through the context provider attached
     * to the
     *        SAML identity provider. It is present only when Amazon Web Services STS set such context in the session. It
     * contains
     *        the aws:OriginIdentity/Subject, aws:OriginIdentity/SubjectType, aws:OriginIdentity/Issuer and
     *        aws:OriginIdentity/FederatedProviderArn keys and the aws:TransactionContext/IdentityProvider/* keys that
     * Amazon Web
     *        Services STS set in the session. Other keys in the session, such as aws:IdentityCenterInstanceArn and
     *        aws:IdentityStoreArn for an identity provider with an Identity Center instance attached, are not returned. Its
     *        OriginIdentity members share the names Subject, SubjectType and Issuer with members of this response but carry
     * the
     *        trusted identity propagation values, which differ from the SAML assertion values. It is not returned when the
     * SAML
     *        assertion is encrypted, even though the session carries the context. This element contains information about
     * the end
     *        user. Do not log it.
     */
    public function __construct(
        public readonly ?Credentials $credentials = null,
        public readonly ?AssumedRoleUser $assumedRoleUser = null,
        /** @deprecated */
        public readonly ?int $packedPolicySize = null,
        public readonly ?string $subject = null,
        public readonly ?string $subjectType = null,
        public readonly ?string $issuer = null,
        public readonly ?string $audience = null,
        public readonly ?string $nameQualifier = null,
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
        $s = Schemas::assumeRoleWithSAMLResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREDENTIALS = $m[0];
        self::$SCHEMA_ASSUMED_ROLE_USER = $m[1];
        self::$SCHEMA_PACKED_POLICY_SIZE = $m[2];
        self::$SCHEMA_SUBJECT = $m[3];
        self::$SCHEMA_SUBJECT_TYPE = $m[4];
        self::$SCHEMA_ISSUER = $m[5];
        self::$SCHEMA_AUDIENCE = $m[6];
        self::$SCHEMA_NAME_QUALIFIER = $m[7];
        self::$SCHEMA_SOURCE_IDENTITY = $m[8];
        self::$SCHEMA_SESSION_TOKEN_UTILIZATION = $m[9];
        self::$SCHEMA_SESSION_TOKEN_SIZE = $m[10];
        self::$SCHEMA_TRUSTED_IDENTITY_PROPAGATION_CONTEXT = $m[11];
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
        if (isset($this->assumedRoleUser)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSUMED_ROLE_USER, $this->assumedRoleUser, 1);
        }
        if (isset($this->packedPolicySize)) {
            $serializer->serializeInteger(self::$SCHEMA_PACKED_POLICY_SIZE, $this->packedPolicySize, 2);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 3);
        }
        if (isset($this->subjectType)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT_TYPE, $this->subjectType, 4);
        }
        if (isset($this->issuer)) {
            $serializer->serializeString(self::$SCHEMA_ISSUER, $this->issuer, 5);
        }
        if (isset($this->audience)) {
            $serializer->serializeString(self::$SCHEMA_AUDIENCE, $this->audience, 6);
        }
        if (isset($this->nameQualifier)) {
            $serializer->serializeString(self::$SCHEMA_NAME_QUALIFIER, $this->nameQualifier, 7);
        }
        if (isset($this->sourceIdentity)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IDENTITY, $this->sourceIdentity, 8);
        }
        if (isset($this->sessionTokenUtilization)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_UTILIZATION, $this->sessionTokenUtilization, 9);
        }
        if (isset($this->sessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TOKEN_SIZE, $this->sessionTokenSize, 10);
        }
        if (isset($this->trustedIdentityPropagationContext)) {
            $serializer->serializeStruct(self::$SCHEMA_TRUSTED_IDENTITY_PROPAGATION_CONTEXT, $this->trustedIdentityPropagationContext, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->credentials,
            1 => $this->assumedRoleUser,
            2 => $this->packedPolicySize,
            3 => $this->subject,
            4 => $this->subjectType,
            5 => $this->issuer,
            6 => $this->audience,
            7 => $this->nameQualifier,
            8 => $this->sourceIdentity,
            9 => $this->sessionTokenUtilization,
            10 => $this->sessionTokenSize,
            11 => $this->trustedIdentityPropagationContext,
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
            $this->assumedRoleUser,
            $this->packedPolicySize,
            $this->subject,
            $this->subjectType,
            $this->issuer,
            $this->audience,
            $this->nameQualifier,
            $this->sourceIdentity,
            $this->sessionTokenUtilization,
            $this->sessionTokenSize,
            $this->trustedIdentityPropagationContext
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
