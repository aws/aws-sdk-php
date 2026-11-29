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

final class AssumeRoleWithWebIdentityRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#AssumeRoleWithWebIdentityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROLE_ARN;
    private static Schema $SCHEMA_ROLE_SESSION_NAME;
    private static Schema $SCHEMA_WEB_IDENTITY_TOKEN;
    private static Schema $SCHEMA_PROVIDER_ID;
    private static Schema $SCHEMA_POLICY_ARNS;
    private static Schema $SCHEMA_POLICY;
    private static Schema $SCHEMA_DURATION_SECONDS;
    private static Schema $SCHEMA_MINIMUM_SESSION_TOKEN_SIZE;

    /**
     * @param ?string $roleArn The Amazon Resource Name (ARN) of the role that the caller is assuming. Additional
     *        considerations apply to Amazon Cognito identity pools that assume cross-account IAM roles. The trust policies
     * of
     *        these roles must accept the cognito-identity.amazonaws.com service principal and must contain the
     *        cognito-identity.amazonaws.com:aud condition key to restrict role assumption to users from your intended
     * identity
     *        pools. A policy that trusts Amazon Cognito identity pools without this condition creates a risk that a user
     * from an
     *        unintended identity pool can assume the role. For more information, see Trust policies for IAM roles in Basic
     *        (Classic) authentication in the Amazon Cognito Developer Guide.
     * @param ?string $roleSessionName An identifier for the assumed role session. Typically, you pass the name or
     *        identifier that is associated with the user who is using your application. That way, the temporary security
     *        credentials that your application will use are associated with that user. This session name is included as
     * part of
     *        the ARN and assumed role ID in the AssumedRoleUser response element. For security purposes, administrators can
     * view
     *        this field in CloudTrail logs to help identify who performed an action in Amazon Web Services. Your
     * administrator
     *        might require that you specify your user name as the session name when you assume the role. For more
     * information, see
     *        sts:RoleSessionName . The regex used to validate this parameter is a string of characters consisting of upper-
     * and
     *        lower-case alphanumeric characters with no spaces. You can also include underscores or any of the following
     *        characters: =,.@-
     * @param ?string $webIdentityToken The OAuth 2.0 access token or OpenID Connect ID token that is provided by the
     *        identity provider. Your application must get this token by authenticating the user who is using your
     * application with
     *        a web identity provider before the application makes an AssumeRoleWithWebIdentity call. Timestamps in the
     * token must
     *        be formatted as either an integer or a long integer. Tokens must be signed using either RSA keys (RS256,
     * RS384, or
     *        RS512) or ECDSA keys (ES256, ES384, or ES512).
     * @param ?string $providerId The fully qualified host component of the domain name of the OAuth 2.0 identity provider.
     *        Do not specify this value for an OpenID Connect identity provider. Currently www.amazon.com and
     * graph.facebook.com
     *        are the only supported identity providers for OAuth 2.0 access tokens. Do not include URL schemes and port
     * numbers.
     *        Do not specify this value for OpenID Connect ID tokens.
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
     * @param ?int $durationSeconds The duration, in seconds, of the role session. The value can range from 900 seconds (15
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
        public readonly ?string $roleSessionName = null,
        /** @sensitive */
        public readonly ?string $webIdentityToken = null,
        public readonly ?string $providerId = null,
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
        $s = Schemas::assumeRoleWithWebIdentityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROLE_ARN = $m[0];
        self::$SCHEMA_ROLE_SESSION_NAME = $m[1];
        self::$SCHEMA_WEB_IDENTITY_TOKEN = $m[2];
        self::$SCHEMA_PROVIDER_ID = $m[3];
        self::$SCHEMA_POLICY_ARNS = $m[4];
        self::$SCHEMA_POLICY = $m[5];
        self::$SCHEMA_DURATION_SECONDS = $m[6];
        self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE = $m[7];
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
        if (isset($this->webIdentityToken)) {
            $serializer->serializeString(self::$SCHEMA_WEB_IDENTITY_TOKEN, $this->webIdentityToken, 2);
        }
        if (isset($this->providerId)) {
            $serializer->serializeString(self::$SCHEMA_PROVIDER_ID, $this->providerId, 3);
        }
        if (isset($this->policyArns)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_ARNS, $this->policyArns, 4);
        }
        if (isset($this->policy)) {
            $serializer->serializeString(self::$SCHEMA_POLICY, $this->policy, 5);
        }
        if (isset($this->durationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION_SECONDS, $this->durationSeconds, 6);
        }
        if (isset($this->minimumSessionTokenSize)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_SESSION_TOKEN_SIZE, $this->minimumSessionTokenSize, 7);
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
            2 => $this->webIdentityToken,
            3 => $this->providerId,
            4 => $this->policyArns,
            5 => $this->policy,
            6 => $this->durationSeconds,
            7 => $this->minimumSessionTokenSize,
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
            $this->webIdentityToken,
            $this->providerId,
            $this->policyArns,
            $this->policy,
            $this->durationSeconds,
            $this->minimumSessionTokenSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
