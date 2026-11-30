<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AssumeRoleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRoleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROLE_ARN;
    private static Schema $SCHEMA_ROLE_SESSION_NAME;
    private static Schema $SCHEMA_POLICY_ARNS;
    private static Schema $SCHEMA_POLICY;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_TRANSITIVE_TAG_KEYS;
    private static Schema $SCHEMA_EXTERNAL_ID;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_TOKEN_CODE;
    private static Schema $SCHEMA_SOURCE_IDENTITY;
    private static Schema $SCHEMA_PROVIDED_CONTEXTS;
    private static Schema $SCHEMA_MINIMUM_SESSION_TOKEN_SIZE;

    /**
     * @param ?string $roleArn The Amazon Resource Name (ARN) of the role to assume.
     * @param ?string $roleSessionName An identifier for the assumed role session. Use the role session name to uniquely
     *        identify a session when the same role is assumed by different principals or for different reasons. In
     * cross-account
     *        scenarios, the role session name is visible to, and can be logged by the account that owns the role. The role
     * session
     *        name is also used in the ARN of the assumed role principal. This means that subsequent cross-account API
     * requests
     *        that use the temporary security credentials will expose the role session name to the external account in their
     *        CloudTrail logs. For security purposes, administrators can view this field in CloudTrail logs to help identify
     * who
     *        performed an action in Amazon Web Services. Your administrator might require that you specify your user name
     * as the
     *        session name when you assume the role. For more information, see sts:RoleSessionName . The regex used to
     * validate
     *        this parameter is a string of characters consisting of upper- and lower-case alphanumeric characters with no
     * spaces.
     *        You can also include underscores or any of the following characters: +=,.@-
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
     * @param ?int $durationSeconds The duration, in seconds, of the role session. The value specified can range from 900
     *        seconds (15 minutes) up to the maximum session duration set for the role. The maximum session duration setting
     * can
     *        have a value from 1 hour to 12 hours. If you specify a value higher than this setting or the administrator
     * setting
     *        (whichever is lower), the operation fails. For example, if you specify a session duration of 12 hours, but
     * your
     *        administrator set the maximum session duration to 6 hours, your operation fails. Role chaining limits your
     * Amazon Web
     *        Services CLI or Amazon Web Services API role session to a maximum of one hour. When you use the AssumeRole API
     *        operation to assume a role, you can specify the duration of your role session with the DurationSeconds
     * parameter. You
     *        can specify a parameter value of up to 43200 seconds (12 hours), depending on the maximum session duration
     * setting
     *        for your role. However, if you assume a role using role chaining and provide a DurationSeconds parameter value
     *        greater than one hour, the operation fails. To learn how to view the maximum value for your role, see Update
     * the
     *        maximum session duration for a role. By default, the value is set to 3600 seconds. The DurationSeconds
     * parameter is
     *        separate from the duration of a console session that you might request using the returned credentials. The
     * request to
     *        the federation endpoint for a console sign-in token takes a SessionDuration parameter that specifies the
     * maximum
     *        length of the console session. For more information, see Creating a URL that Enables Federated Users to Access
     * the
     *        Amazon Web Services Management Console in the IAM User Guide.
     * @param list<\Aws\Services\Sts\Shape\Tag>|null $tags
     * @param list<string>|null $transitiveTagKeys
     * @param ?string $externalId A unique identifier that might be required when you assume a role in another account. If
     *        the administrator of the account to which the role belongs provided you with an external ID, then provide that
     * value
     *        in the ExternalId parameter. This value can be any string, such as a passphrase or account number. A
     * cross-account
     *        role is usually set up to trust everyone in an account. Therefore, the administrator of the trusting account
     * might
     *        send an external ID to the administrator of the trusted account. That way, only someone with the ID can assume
     * the
     *        role, rather than everyone in the account. For more information about the external ID, see How to Use an
     * External ID
     *        When Granting Access to Your Amazon Web Services Resources to a Third Party in the IAM User Guide. The regex
     * used to
     *        validate this parameter is a string of characters consisting of upper- and lower-case alphanumeric characters
     * with no
     *        spaces. You can also include underscores or any of the following characters: +=,.@:\/-
     * @param ?string $serialNumber The identification number of the MFA device that is associated with the user who is
     *        making the AssumeRole call. Specify this value if the trust policy of the role being assumed includes a
     * condition
     *        that requires MFA authentication. The value is either the serial number for a hardware device (such as
     * GAHT12345678)
     *        or an Amazon Resource Name (ARN) for a virtual device (such as arn:aws:iam::123456789012:mfa/user). The regex
     * used to
     *        validate this parameter is a string of characters consisting of upper- and lower-case alphanumeric characters
     * with no
     *        spaces. You can also include underscores or any of the following characters: +=/:,.@-
     * @param ?string $tokenCode The value provided by the MFA device, if the trust policy of the role being assumed
     *        requires MFA. (In other words, if the policy includes a condition that tests for MFA). If the role being
     * assumed
     *        requires MFA and if the TokenCode value is missing or expired, the AssumeRole call returns an "access denied"
     * error.
     *        The format for this parameter, as described by its regex pattern, is a sequence of six numeric digits.
     * @param ?string $sourceIdentity The source identity specified by the principal that is calling the AssumeRole
     *        operation. The source identity value persists across chained role sessions. You can require users to specify a
     * source
     *        identity when they assume a role. You do this by using the sts:SourceIdentity condition key in a role trust
     * policy.
     *        You can use source identity information in CloudTrail logs to determine who took actions with a role. You can
     * use the
     *        aws:SourceIdentity condition key to further control access to Amazon Web Services resources based on the value
     * of
     *        source identity. For more information about using source identity, see Monitor and control actions taken with
     * assumed
     *        roles in the IAM User Guide. The regex used to validate this parameter is a string of characters consisting of
     * upper-
     *        and lower-case alphanumeric characters with no spaces. You can also include underscores or any of the
     * following
     *        characters: +=,.@-. You cannot use a value that begins with the text aws:. This prefix is reserved for Amazon
     * Web
     *        Services internal use.
     * @param list<\Aws\Services\Sts\Shape\ProvidedContext>|null $providedContexts
     */
    public function __construct(
        public readonly ?string $roleArn = null,
        public readonly ?string $roleSessionName = null,
        public readonly ?array $policyArns = null,
        public readonly ?string $policy = null,
        public readonly ?int $durationSeconds = null,
        public readonly ?array $tags = null,
        public readonly ?array $transitiveTagKeys = null,
        public readonly ?string $externalId = null,
        public readonly ?string $serialNumber = null,
        public readonly ?string $tokenCode = null,
        public readonly ?string $sourceIdentity = null,
        public readonly ?array $providedContexts = null,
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
        $s = Schemas::assumeRoleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROLE_ARN = $m[0];
        self::$SCHEMA_ROLE_SESSION_NAME = $m[1];
        self::$SCHEMA_POLICY_ARNS = $m[2];
        self::$SCHEMA_POLICY = $m[3];
        self::$SCHEMA_DURATION_SECONDS = $m[4];
        self::$SCHEMA_TAGS = $m[5];
        self::$SCHEMA_TRANSITIVE_TAG_KEYS = $m[6];
        self::$SCHEMA_EXTERNAL_ID = $m[7];
        self::$SCHEMA_SERIAL_NUMBER = $m[8];
        self::$SCHEMA_TOKEN_CODE = $m[9];
        self::$SCHEMA_SOURCE_IDENTITY = $m[10];
        self::$SCHEMA_PROVIDED_CONTEXTS = $m[11];
        self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE = $m[12];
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
        if (isset($this->roleSessionName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_SESSION_NAME, $this->roleSessionName, 1);
        }
        if (isset($this->policyArns)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_ARNS, $this->policyArns, 2);
        }
        if (isset($this->policy)) {
            $serializer->serializeString(self::$SCHEMA_POLICY, $this->policy, 3);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
        if (isset($this->transitiveTagKeys)) {
            $serializer->serializeList(self::$SCHEMA_TRANSITIVE_TAG_KEYS, $this->transitiveTagKeys, 6);
        }
        if (isset($this->externalId)) {
            $serializer->serializeString(self::$SCHEMA_EXTERNAL_ID, $this->externalId, 7);
        }
        if (isset($this->serialNumber)) {
            $serializer->serializeString(self::$SCHEMA_SERIAL_NUMBER, $this->serialNumber, 8);
        }
        if (isset($this->tokenCode)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN_CODE, $this->tokenCode, 9);
        }
        if (isset($this->sourceIdentity)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IDENTITY, $this->sourceIdentity, 10);
        }
        if (isset($this->providedContexts)) {
            $serializer->serializeList(self::$SCHEMA_PROVIDED_CONTEXTS, $this->providedContexts, 11);
        }
        if (isset($this->minimumSessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE, $this->minimumSessionTokenSize, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->roleArn,
            1 => $this->roleSessionName,
            2 => $this->policyArns,
            3 => $this->policy,
            4 => $this->durationSeconds,
            5 => $this->tags,
            6 => $this->transitiveTagKeys,
            7 => $this->externalId,
            8 => $this->serialNumber,
            9 => $this->tokenCode,
            10 => $this->sourceIdentity,
            11 => $this->providedContexts,
            12 => $this->minimumSessionTokenSize,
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
            $this->roleSessionName,
            $this->policyArns,
            $this->policy,
            $this->durationSeconds,
            $this->tags,
            $this->transitiveTagKeys,
            $this->externalId,
            $this->serialNumber,
            $this->tokenCode,
            $this->sourceIdentity,
            $this->providedContexts,
            $this->minimumSessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
