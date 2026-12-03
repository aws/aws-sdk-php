<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\ConcurrentModificationException;
use Aws\Services\Iam\Exception\EntityAlreadyExistsException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\OpenIdIdpCommunicationErrorException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\CreateOpenIDConnectProviderRequest;
use Aws\Services\Iam\Output\CreateOpenIDConnectProviderResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates an IAM entity to describe an identity provider (IdP) that supports OpenID Connect (OIDC). The OIDC provider
 * that you create with this operation can be used as a principal in a role's trust policy. Such a policy establishes a
 * trust relationship between Amazon Web Services and the OIDC provider. If you are using an OIDC identity provider from
 * Google, Facebook, or Amazon Cognito, you don't need to create a separate IAM identity provider. These OIDC identity
 * providers are already built-in to Amazon Web Services and are available for your use. Instead, you can move directly
 * to creating new roles using your identity provider. To learn more, see Creating a role for web identity or OpenID
 * connect federation in the IAM User Guide. When you create the IAM OIDC provider, you specify the following: The URL
 * of the OIDC identity provider (IdP) to trust A list of client IDs (also known as audiences) that identify the
 * application or applications allowed to authenticate using the OIDC provider A list of tags that are attached to the
 * specified IAM OIDC provider A list of thumbprints of one or more server certificates that the IdP uses A trusted
 * identity propagation context provider that defines how the subject is derived and how keys from the provider's token
 * are mapped into trusted context keys. Specifying a context provider enables trusted identity propagation for the
 * provider. For more information, see ContextProvider. The ARN of an IAM Identity Center instance to associate with the
 * OIDC provider. If you specify an IAM Identity Center instance, you must also specify a context provider. You get the
 * URL, client IDs, and thumbprints from the OIDC IdP you want to use to access Amazon Web Services. Amazon Web Services
 * secures communication with OIDC identity providers (IdPs) using our library of trusted root certificate authorities
 * (CAs) to verify the JSON Web Key Set (JWKS) endpoint's TLS certificate. If your OIDC IdP relies on a certificate that
 * is not signed by one of these trusted CAs, only then we secure communication using the thumbprints set in the IdP's
 * configuration. The trust for the OIDC provider is derived from the IAM provider that this operation creates.
 * Therefore, it is best to limit access to the CreateOpenIDConnectProvider operation to highly privileged users. To
 * control who can configure trusted identity propagation on an OIDC provider, use the iam:EnableIdentityPropagation,
 * iam:EnableIdentityCenterAssociation, iam:RequestIdentityProviderIssuers, iam:ResourceIdentityProviderIssuers,
 * iam:RequestIdentityCenterInstanceArn, and iam:ResourceIdentityCenterInstanceArn condition keys in IAM policies. The
 * Request keys contain the values in the request. The Resource keys contain the values stored on the provider.
 */
final class CreateOpenIDConnectProviderOperation implements OperationInterface
{
    public const NAME = 'CreateOpenIDConnectProvider';
    public const ID = 'com.amazonaws.iam#CreateOpenIDConnectProvider';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = CreateOpenIDConnectProviderRequest::class;
    public const OUTPUT_CLASS = CreateOpenIDConnectProviderResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModification' => 'com.amazonaws.iam#ConcurrentModificationException',
        'com.amazonaws.iam#EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExists' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'com.amazonaws.iam#InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInput' => 'com.amazonaws.iam#InvalidInputException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#OpenIdIdpCommunicationErrorException' => 'com.amazonaws.iam#OpenIdIdpCommunicationErrorException',
        'OpenIdIdpCommunicationErrorException' => 'com.amazonaws.iam#OpenIdIdpCommunicationErrorException',
        'OpenIdIdpCommunicationError' => 'com.amazonaws.iam#OpenIdIdpCommunicationErrorException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'CreateOpenIDConnectProvider';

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
        return IamException::class;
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
            id: 'com.amazonaws.iam#CreateOpenIDConnectProvider',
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
        return CreateOpenIDConnectProviderRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateOpenIDConnectProviderResponse::schema();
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
            ConcurrentModificationException::schema(),
            EntityAlreadyExistsException::schema(),
            InvalidInputException::schema(),
            LimitExceededException::schema(),
            OpenIdIdpCommunicationErrorException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateOpenIDConnectProviderRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateOpenIDConnectProviderResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModification' => ConcurrentModificationException::schema(),
            'com.amazonaws.iam#EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExists' => EntityAlreadyExistsException::schema(),
            'com.amazonaws.iam#InvalidInputException' => InvalidInputException::schema(),
            'InvalidInputException' => InvalidInputException::schema(),
            'InvalidInput' => InvalidInputException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#OpenIdIdpCommunicationErrorException' => OpenIdIdpCommunicationErrorException::schema(),
            'OpenIdIdpCommunicationErrorException' => OpenIdIdpCommunicationErrorException::schema(),
            'OpenIdIdpCommunicationError' => OpenIdIdpCommunicationErrorException::schema(),
            'com.amazonaws.iam#ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailure' => ServiceFailureException::schema(),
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
