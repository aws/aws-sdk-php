<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class AssumeRoleWithSAMLRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRoleWithSAMLRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROLE_ARN;
    private static Schema $SCHEMA_PRINCIPAL_ARN;
    private static Schema $SCHEMA_SAML_ASSERTION;
    private static Schema $SCHEMA_POLICY_ARNS;
    private static Schema $SCHEMA_POLICY;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_MINIMUM_SESSION_TOKEN_SIZE;

    /**
     * @param ?string $roleArn The Amazon Resource Name (ARN) of the role that the caller is assuming.
     * @param ?string $principalArn The Amazon Resource Name (ARN) of the SAML provider in IAM that describes the IdP.
     * @param ?string $sAMLAssertion The base64 encoded SAML authentication response provided by the IdP. For more
     *        information, see Configuring a Relying Party and Adding Claims in the IAM User Guide.
     * @param list<\Aws\Services\Sts\Shape\PolicyDescriptorType>|null $policyArns
     * @param ?string $policy An IAM policy in JSON format that you want to use as an inline session policy. This parameter
     *        is optional. Passing policies to this operation returns new temporary credentials. The resulting session's
     *        permissions are the intersection of the role's identity-based policy and the session policies. You can use the
     * role's
     *        temporary credentials in subsequent Amazon Web Services API calls to access resources in the account that owns
     * the
     *        role. You cannot use session policies to grant more permissions than those allowed by the identity-based
     * policy of
     *        the role that is being assumed. For more information, see Session Policies in the IAM User Guide. The
     * plaintext that
     *        you use for both inline and managed session policies can't exceed 2,048 characters. The JSON policy characters
     * can be
     *        any ASCII character from the space character to the end of the valid character list (\u0020 through \u00FF).
     * It can
     *        also include the tab (\u0009), linefeed (\u000A), and carriage return (\u000D) characters. For more
     * information about
     *        role session permissions, see Session policies.
     * @param ?int $durationSeconds The duration, in seconds, of the role session. Your role session lasts for the duration
     *        that you specify for the DurationSeconds parameter, or until the time specified in the SAML authentication
     * response's
     *        SessionNotOnOrAfter value, whichever is shorter. You can provide a DurationSeconds value from 900 seconds (15
     *        minutes) up to the maximum session duration setting for the role. This setting can have a value from 1 hour to
     * 12
     *        hours. If you specify a value higher than this setting, the operation fails. For example, if you specify a
     * session
     *        duration of 12 hours, but your administrator set the maximum session duration to 6 hours, your operation
     * fails. To
     *        learn how to view the maximum value for your role, see View the Maximum Session Duration Setting for a Role in
     * the
     *        IAM User Guide. By default, the value is set to 3600 seconds. The DurationSeconds parameter is separate from
     * the
     *        duration of a console session that you might request using the returned credentials. The request to the
     * federation
     *        endpoint for a console sign-in token takes a SessionDuration parameter that specifies the maximum length of
     * the
     *        console session. For more information, see Creating a URL that Enables Federated Users to Access the Amazon
     * Web
     *        Services Management Console in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $roleArn = null,
        public readonly ?string $principalArn = null,
        /** @sensitive */
        public readonly ?string $sAMLAssertion = null,
        public readonly ?array $policyArns = null,
        public readonly ?string $policy = null,
        public readonly ?int $durationSeconds = null,
        public readonly ?int $minimumSessionTokenSize = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::assumeRoleWithSAMLRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROLE_ARN = $m[0];
        self::$SCHEMA_PRINCIPAL_ARN = $m[1];
        self::$SCHEMA_SAML_ASSERTION = $m[2];
        self::$SCHEMA_POLICY_ARNS = $m[3];
        self::$SCHEMA_POLICY = $m[4];
        self::$SCHEMA_DURATION_SECONDS = $m[5];
        self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE = $m[6];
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
        if (isset($this->roleArn)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_ARN, $this->roleArn, 0);
        }
        if (isset($this->principalArn)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL_ARN, $this->principalArn, 1);
        }
        if (isset($this->sAMLAssertion)) {
            $serializer->serializeString(self::$SCHEMA_SAML_ASSERTION, $this->sAMLAssertion, 2);
        }
        if (isset($this->policyArns)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_ARNS, $this->policyArns, 3);
        }
        if (isset($this->policy)) {
            $serializer->serializeString(self::$SCHEMA_POLICY, $this->policy, 4);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 5);
        }
        if (isset($this->minimumSessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE, $this->minimumSessionTokenSize, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->roleArn,
            1 => $this->principalArn,
            2 => $this->sAMLAssertion,
            3 => $this->policyArns,
            4 => $this->policy,
            5 => $this->durationSeconds,
            6 => $this->minimumSessionTokenSize,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->roleArn,
            $this->principalArn,
            $this->sAMLAssertion,
            $this->policyArns,
            $this->policy,
            $this->durationSeconds,
            $this->minimumSessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
