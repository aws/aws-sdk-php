<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\ExpiredTokenException;
use Aws\Services\Sts\Exception\IDPCommunicationErrorException;
use Aws\Services\Sts\Exception\IDPRejectedClaimException;
use Aws\Services\Sts\Exception\InvalidIdentityTokenException;
use Aws\Services\Sts\Exception\MalformedPolicyDocumentException;
use Aws\Services\Sts\Exception\PackedPolicyTooLargeException;
use Aws\Services\Sts\Exception\RegionDisabledException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\AssumeRoleWithWebIdentityRequest;
use Aws\Services\Sts\Output\AssumeRoleWithWebIdentityResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns a set of temporary security credentials for users who have been authenticated in a mobile or web application
 * with a web identity provider. Example providers include the OAuth 2.0 providers Login with Amazon and Facebook, or
 * any OpenID Connect-compatible identity provider such as Google or Amazon Cognito federated identities. For mobile
 * applications, we recommend that you use Amazon Cognito. You can use Amazon Cognito with the Amazon Web Services SDK
 * for iOS Developer Guide and the Amazon Web Services SDK for Android Developer Guide to uniquely identify a user. You
 * can also supply the user with a consistent identity throughout the lifetime of an application. To learn more about
 * Amazon Cognito, see Amazon Cognito identity pools in Amazon Cognito Developer Guide. Calling
 * AssumeRoleWithWebIdentity does not require the use of Amazon Web Services security credentials. Therefore, you can
 * distribute an application (for example, on mobile devices) that requests temporary security credentials without
 * including long-term Amazon Web Services credentials in the application. You also don't need to deploy server-based
 * proxy services that use long-term Amazon Web Services credentials. Instead, the identity of the caller is validated
 * by using a token from the web identity provider. For a comparison of AssumeRoleWithWebIdentity with the other API
 * operations that produce temporary credentials, see Requesting Temporary Security Credentials and Compare STS
 * credentials in the IAM User Guide. The temporary security credentials returned by this API consist of an access key
 * ID, a secret access key, and a security token. Applications can use these temporary security credentials to sign
 * calls to Amazon Web Services service API operations. Session Duration By default, the temporary security credentials
 * created by AssumeRoleWithWebIdentity last for one hour. However, you can use the optional DurationSeconds parameter
 * to specify the duration of your session. You can provide a value from 900 seconds (15 minutes) up to the maximum
 * session duration setting for the role. This setting can have a value from 1 hour to 12 hours. To learn how to view
 * the maximum value for your role, see Update the maximum session duration for a role in the IAM User Guide. The
 * maximum session duration limit applies when you use the AssumeRole* API operations or the assume-role* CLI commands.
 * However the limit does not apply when you use those operations to create a console URL. For more information, see
 * Using IAM Roles in the IAM User Guide. Permissions The temporary security credentials created by
 * AssumeRoleWithWebIdentity can be used to make API calls to any Amazon Web Services service with the following
 * exception: you cannot call the STS GetFederationToken or GetSessionToken API operations. (Optional) You can pass
 * inline or managed session policies to this operation. You can pass a single JSON policy document to use as an inline
 * session policy. You can also specify up to 10 managed policy Amazon Resource Names (ARNs) to use as managed session
 * policies. The plaintext that you use for both inline and managed session policies can't exceed 2,048 characters.
 * Passing policies to this operation returns new temporary credentials. The resulting session's permissions are the
 * intersection of the role's identity-based policy and the session policies. You can use the role's temporary
 * credentials in subsequent Amazon Web Services API calls to access resources in the account that owns the role. You
 * cannot use session policies to grant more permissions than those allowed by the identity-based policy of the role
 * that is being assumed. For more information, see Session Policies in the IAM User Guide. Tags (Optional) You can
 * configure your IdP to pass attributes into your web identity token as session tags. Each session tag consists of a
 * key name and an associated value. For more information about session tags, see Passing session tags using
 * AssumeRoleWithWebIdentity in the IAM User Guide. You can pass up to 50 session tags. The plaintext session tag keys
 * can’t exceed 128 characters and the values can’t exceed 256 characters. For these and additional limits, see IAM
 * and STS Character Limits in the IAM User Guide. You can pass a session tag with the same key as a tag that is
 * attached to the role. When you do, the session tag overrides the role tag with the same key. An administrator must
 * grant you the permissions necessary to pass session tags. The administrator can also create granular permissions to
 * allow you to pass only specific session tags. For more information, see Tutorial: Using Tags for Attribute-Based
 * Access Control in the IAM User Guide. You can set the session tags as transitive. Transitive tags persist during role
 * chaining. For more information, see Chaining Roles with Session Tags in the IAM User Guide. Identities Before your
 * application can call AssumeRoleWithWebIdentity, you must have an identity token from a supported identity provider
 * and create a role that the application can assume. The role that your application assumes must trust the identity
 * provider that is associated with the identity token. In other words, the identity provider must be specified in the
 * role's trust policy. Calling AssumeRoleWithWebIdentity can result in an entry in your CloudTrail logs. The entry
 * includes the Subject of the provided web identity token. We recommend that you avoid using any personally
 * identifiable information (PII) in this field. For example, you could instead use a GUID or a pairwise identifier, as
 * suggested in the OIDC specification. For more information about how to use OIDC federation and the
 * AssumeRoleWithWebIdentity API, see the following resources: Using Web Identity Federation API Operations for Mobile
 * Apps and Federation Through a Web-based Identity Provider. Amazon Web Services SDK for iOS Developer Guide and Amazon
 * Web Services SDK for Android Developer Guide. These toolkits contain sample apps that show how to invoke the identity
 * providers. The toolkits then show how to use the information from these providers to get and use temporary security
 * credentials.
 */
final class AssumeRoleWithWebIdentityOperation implements OperationInterface
{
    public const NAME = 'AssumeRoleWithWebIdentity';
    public const ID = 'com.amazonaws.sts#AssumeRoleWithWebIdentity';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = AssumeRoleWithWebIdentityRequest::class;
    public const OUTPUT_CLASS = AssumeRoleWithWebIdentityResponse::class;
    public const AUTH_SCHEMES = [
        'smithy.api#noAuth'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#ExpiredTokenException' => 'com.amazonaws.sts#ExpiredTokenException',
        'ExpiredTokenException' => 'com.amazonaws.sts#ExpiredTokenException',
        'com.amazonaws.sts#IDPCommunicationErrorException' => 'com.amazonaws.sts#IDPCommunicationErrorException',
        'IDPCommunicationErrorException' => 'com.amazonaws.sts#IDPCommunicationErrorException',
        'IDPCommunicationError' => 'com.amazonaws.sts#IDPCommunicationErrorException',
        'com.amazonaws.sts#IDPRejectedClaimException' => 'com.amazonaws.sts#IDPRejectedClaimException',
        'IDPRejectedClaimException' => 'com.amazonaws.sts#IDPRejectedClaimException',
        'IDPRejectedClaim' => 'com.amazonaws.sts#IDPRejectedClaimException',
        'com.amazonaws.sts#InvalidIdentityTokenException' => 'com.amazonaws.sts#InvalidIdentityTokenException',
        'InvalidIdentityTokenException' => 'com.amazonaws.sts#InvalidIdentityTokenException',
        'InvalidIdentityToken' => 'com.amazonaws.sts#InvalidIdentityTokenException',
        'com.amazonaws.sts#MalformedPolicyDocumentException' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'MalformedPolicyDocumentException' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'MalformedPolicyDocument' => 'com.amazonaws.sts#MalformedPolicyDocumentException',
        'com.amazonaws.sts#PackedPolicyTooLargeException' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'PackedPolicyTooLargeException' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'PackedPolicyTooLarge' => 'com.amazonaws.sts#PackedPolicyTooLargeException',
        'com.amazonaws.sts#RegionDisabledException' => 'com.amazonaws.sts#RegionDisabledException',
        'RegionDisabledException' => 'com.amazonaws.sts#RegionDisabledException'
    ];
    public const TARGET = 'AssumeRoleWithWebIdentity';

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
            id: 'com.amazonaws.sts#AssumeRoleWithWebIdentity',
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
        return AssumeRoleWithWebIdentityRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssumeRoleWithWebIdentityResponse::schema();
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
            IDPCommunicationErrorException::schema(),
            IDPRejectedClaimException::schema(),
            InvalidIdentityTokenException::schema(),
            MalformedPolicyDocumentException::schema(),
            PackedPolicyTooLargeException::schema(),
            RegionDisabledException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return AssumeRoleWithWebIdentityRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssumeRoleWithWebIdentityResponse::fromMembers($members);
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
            'com.amazonaws.sts#IDPCommunicationErrorException' => IDPCommunicationErrorException::schema(),
            'IDPCommunicationErrorException' => IDPCommunicationErrorException::schema(),
            'IDPCommunicationError' => IDPCommunicationErrorException::schema(),
            'com.amazonaws.sts#IDPRejectedClaimException' => IDPRejectedClaimException::schema(),
            'IDPRejectedClaimException' => IDPRejectedClaimException::schema(),
            'IDPRejectedClaim' => IDPRejectedClaimException::schema(),
            'com.amazonaws.sts#InvalidIdentityTokenException' => InvalidIdentityTokenException::schema(),
            'InvalidIdentityTokenException' => InvalidIdentityTokenException::schema(),
            'InvalidIdentityToken' => InvalidIdentityTokenException::schema(),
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
