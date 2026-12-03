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
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\CreateSAMLProviderRequest;
use Aws\Services\Iam\Output\CreateSAMLProviderResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates an IAM resource that describes an identity provider (IdP) that supports SAML 2.0. The SAML provider resource
 * that you create with this operation can be used as a principal in an IAM role's trust policy. Such a policy can
 * enable federated users who sign in using the SAML IdP to assume the role. You can create an IAM role that supports
 * Web-based single sign-on (SSO) to the Amazon Web Services Management Console or one that supports API access to
 * Amazon Web Services. When you create the SAML provider resource, you upload a SAML metadata document that you get
 * from your IdP. That document includes the issuer's name, expiration information, and keys that can be used to
 * validate the SAML authentication response (assertions) that the IdP sends. You must generate the metadata document
 * using the identity management software that is used as your organization's IdP. This operation requires Signature
 * Version 4. For more information, see Enabling SAML 2.0 federated users to access the Amazon Web Services Management
 * Console and About SAML 2.0-based federation in the IAM User Guide. To control who can configure trusted identity
 * propagation on a SAML provider, use the iam:EnableIdentityPropagation, iam:EnableIdentityCenterAssociation,
 * iam:RequestIdentityProviderIssuers, iam:ResourceIdentityProviderIssuers, iam:RequestIdentityCenterInstanceArn, and
 * iam:ResourceIdentityCenterInstanceArn condition keys in IAM policies. The Request keys contain the values in the
 * request. The Resource keys contain the values stored on the provider.
 */
final class CreateSAMLProviderOperation implements OperationInterface
{
    public const NAME = 'CreateSAMLProvider';
    public const ID = 'com.amazonaws.iam#CreateSAMLProvider';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = CreateSAMLProviderRequest::class;
    public const OUTPUT_CLASS = CreateSAMLProviderResponse::class;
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
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'CreateSAMLProvider';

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
            id: 'com.amazonaws.iam#CreateSAMLProvider',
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
        return CreateSAMLProviderRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateSAMLProviderResponse::schema();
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
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateSAMLProviderRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateSAMLProviderResponse::fromMembers($members);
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
