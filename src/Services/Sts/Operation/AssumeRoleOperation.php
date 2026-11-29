<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\ExpiredTokenException;
use Aws\Services\Sts\Exception\InvalidContextAssertionException;
use Aws\Services\Sts\Exception\MalformedPolicyDocumentException;
use Aws\Services\Sts\Exception\PackedPolicyTooLargeException;
use Aws\Services\Sts\Exception\RegionDisabledException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Output\AssumeRoleResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns a set of temporary security credentials that you can use to access Amazon Web Services resources. These
 * temporary credentials consist of an access key ID, a secret access key, and a security token. Typically, you use
 * AssumeRole within your account or for cross-account access. For a comparison of AssumeRole with other API operations
 * that produce temporary credentials, see Requesting Temporary Security Credentials and Compare STS credentials in the
 * IAM User Guide. Permissions The temporary security credentials created by AssumeRole can be used to make API calls to
 * any Amazon Web Services service with the following exception: You cannot call the Amazon Web Services STS
 * GetFederationToken or GetSessionToken API operations. (Optional) You can pass inline or managed session policies to
 * this operation. You can pass a single JSON policy document to use as an inline session policy. You can also specify
 * up to 10 managed policy Amazon Resource Names (ARNs) to use as managed session policies. The plaintext that you use
 * for both inline and managed session policies can't exceed 2,048 characters. Passing policies to this operation
 * returns new temporary credentials. The resulting session's permissions are the intersection of the role's
 * identity-based policy and the session policies. You can use the role's temporary credentials in subsequent Amazon Web
 * Services API calls to access resources in the account that owns the role. You cannot use session policies to grant
 * more permissions than those allowed by the identity-based policy of the role that is being assumed. For more
 * information, see Session Policies in the IAM User Guide. When you create a role, you create two policies: a role
 * trust policy that specifies who can assume the role, and a permissions policy that specifies what can be done with
 * the role. You specify the trusted principal that is allowed to assume the role in the role trust policy. To assume a
 * role from a different account, your Amazon Web Services account must be trusted by the role. The trust relationship
 * is defined in the role's trust policy when the role is created. That trust policy states which accounts are allowed
 * to delegate that access to users in the account. A user who wants to access a role in a different account must also
 * have permissions that are delegated from the account administrator. The administrator must attach a policy that
 * allows the user to call AssumeRole for the ARN of the role in the other account. To allow a user to assume a role in
 * the same account, you can do either of the following: Attach a policy to the user that allows the user to call
 * AssumeRole (as long as the role's trust policy trusts the account). Add the user as a principal directly in the
 * role's trust policy. You can do either because the role’s trust policy acts as an IAM resource-based policy. When a
 * resource-based policy grants access to a principal in the same account, no additional identity-based policy is
 * required. For more information about trust policies and resource-based policies, see IAM Policies in the IAM User
 * Guide. Tags (Optional) You can pass tag key-value pairs to your session. These tags are called session tags. For more
 * information about session tags, see Passing Session Tags in STS in the IAM User Guide. An administrator must grant
 * you the permissions necessary to pass session tags. The administrator can also create granular permissions to allow
 * you to pass only specific session tags. For more information, see Tutorial: Using Tags for Attribute-Based Access
 * Control in the IAM User Guide. You can set the session tags as transitive. Transitive tags persist during role
 * chaining. For more information, see Chaining Roles with Session Tags in the IAM User Guide. Using MFA with AssumeRole
 * (Optional) You can include multi-factor authentication (MFA) information when you call AssumeRole. This is useful for
 * cross-account scenarios to ensure that the user that assumes the role has been authenticated with an Amazon Web
 * Services MFA device. In that scenario, the trust policy of the role being assumed includes a condition that tests for
 * MFA authentication. If the caller does not include valid MFA information, the request to assume the role is denied.
 * The condition in a trust policy that tests for MFA authentication might look like the following example. "Condition":
 * {"Bool": {"aws:MultiFactorAuthPresent": true}} For more information, see Configuring MFA-Protected API Access in the
 * IAM User Guide guide. To use MFA with AssumeRole, you pass values for the SerialNumber and TokenCode parameters. The
 * SerialNumber value identifies the user's hardware or virtual MFA device. The TokenCode is the time-based one-time
 * password (TOTP) that the MFA device produces.
 */
final class AssumeRoleOperation implements OperationInterface
{
    public const NAME = 'AssumeRole';
    public const ID = 'com.amazonaws.sts#AssumeRole';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = AssumeRoleRequest::class;
    public const OUTPUT_CLASS = AssumeRoleResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#ExpiredTokenException' => 'com.amazonaws.sts#ExpiredTokenException',
        'ExpiredTokenException' => 'com.amazonaws.sts#ExpiredTokenException',
        'com.amazonaws.sts#InvalidContextAssertionException' => 'com.amazonaws.sts#InvalidContextAssertionException',
        'InvalidContextAssertionException' => 'com.amazonaws.sts#InvalidContextAssertionException',
        'InvalidContextAssertion' => 'com.amazonaws.sts#InvalidContextAssertionException',
        'com.amazonaws.sts#MalformedPolicyDocumentException' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'MalformedPolicyDocumentException' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'MalformedPolicyDocument' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'com.amazonaws.sts#PackedPolicyTooLargeException' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'PackedPolicyTooLargeException' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'PackedPolicyTooLarge' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'com.amazonaws.sts#RegionDisabledException' => 'com.amazonaws.sts#RegionDisabledException',
        'RegionDisabledException' => 'com.amazonaws.sts#RegionDisabledException'
    ];
    public const TARGET = 'AssumeRole';

    private static ?self $INSTANCE = null;
    private static ?Schema $SCHEMA = null;

    public static function instance(): self
    {
        return self::$INSTANCE ??= new self();
    }

    private function __construct() {}

    public function getName(): string
    {
        return self::NAME;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function getServiceId(): string
    {
        return self::SERVICE_ID;
    }

    public function getServiceExceptionClass(): string
    {
        return StsException::class;
    }

    public function getRuntimeIdentity(): string
    {
        return self::class;
    }

    public function getEffectiveAuthSchemes(): array
    {
        return self::AUTH_SCHEMES;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.sts#AssumeRole',
            type: ShapeType::Operation,
            traits: [
                Schema::T_ERRORS => self::ERRORS
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssumeRoleRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssumeRoleResponse::schema();
    }

    public function getOutputSchema(): Schema
    {
        return self::outputSchema();
    }

    /**
     * @return list<Schema> Modeled error schemas.
     */
    public function getErrorSchemas(): array
    {
        return [
            ExpiredTokenException::schema(),
            InvalidContextAssertionException::schema(),
            MalformedPolicyDocumentException::schema(),
            PackedPolicyTooLargeException::schema(),
            RegionDisabledException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return AssumeRoleRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssumeRoleResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#ExpiredTokenException' => ExpiredTokenException::schema(),
            'ExpiredTokenException' => ExpiredTokenException::schema(),
            'com.amazonaws.sts#InvalidContextAssertionException' => InvalidContextAssertionException::schema(),
            'InvalidContextAssertionException' => InvalidContextAssertionException::schema(),
            'InvalidContextAssertion' => InvalidContextAssertionException::schema(),
            'com.amazonaws.sts#MalformedPolicyDocumentException' => MalformedPolicyDocumentException::schema(),
            'MalformedPolicyDocumentException' => MalformedPolicyDocumentException::schema(),
            'MalformedPolicyDocument' => MalformedPolicyDocumentException::schema(),
            'com.amazonaws.sts#PackedPolicyTooLargeException' => PackedPolicyTooLargeException::schema(),
            'PackedPolicyTooLargeException' => PackedPolicyTooLargeException::schema(),
            'PackedPolicyTooLarge' => PackedPolicyTooLargeException::schema(),
            'com.amazonaws.sts#RegionDisabledException' => RegionDisabledException::schema(),
            'RegionDisabledException' => RegionDisabledException::schema(),
            default => null
        };
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): ?Schema
    {
        return null;
    }
}
