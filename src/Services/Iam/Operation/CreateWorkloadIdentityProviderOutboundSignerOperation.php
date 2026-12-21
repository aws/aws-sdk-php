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
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\CreateWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Output\CreateWorkloadIdentityProviderOutboundSignerResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Attaches an Amazon Web Services Private CA certificate authority to a workload identity provider as an X.509 outbound
 * signer, in a slot that is empty. An outbound signer is the signing authority a provider uses to issue credentials of
 * one format. It belongs to its provider and has no ARN of its own. IAM groups X.509 signers into slots by key
 * algorithm. For an organization-scoped provider, only the organization's management account or a delegated
 * administrator can call this operation. The new signer starts in IN_TRANSITION and begins signing after
 * SigningDelayInHours. Until then, the provider issues no X.509 credentials from it. To see the new signer and its
 * StartSigningTime, call GetWorkloadIdentityProvider or ListWorkloadIdentityProviderOutboundSigners. If the slot for
 * the certificate authority's key algorithm already holds any signer, the request fails with
 * EntityAlreadyExistsException. That includes a signer that is disabled, VALIDATING or INACTIVE. To replace the
 * authority in a slot, use UpdateWorkloadIdentityProviderOutboundSigner. To free the slot, use
 * DeleteWorkloadIdentityProviderOutboundSigner. The certificate authority must meet all of the following requirements,
 * and a certificate authority that fails any of them returns InvalidInputException: It is in the US East (N. Virginia)
 * Amazon Web Services Region, us-east-1. Its status is ACTIVE. Its type is ROOT or SUBORDINATE. A subordinate
 * certificate authority must chain up to a root certificate authority, which is the certificate IAM publishes as the
 * trust anchor. Its key algorithm is one of EC_prime256v1, EC_secp384r1, EC_secp521r1, RSA_2048, RSA_3072 or RSA_4096.
 * ML-DSA and SM2 keys are not supported. It is a service-affiliated certificate authority created for use with IAM
 * Workload Identity, with a UsageMode of SERVICE_AFFILIATED and a service affiliation code of IAM_WORKLOAD_IDENTITY.
 * IAM chooses the signature algorithm from the certificate authority's key algorithm rather than from the certificate
 * authority's configured signing algorithm: EC_prime256v1 signs with ECDSA_SHA_256. EC_secp384r1 signs with
 * ECDSA_SHA_384. EC_secp521r1 signs with ECDSA_SHA_512. RSA_2048 signs with RSASSA_PKCS1_V1_5_SHA_256. RSA_3072 and
 * RSA_4096 sign with RSASSA_PKCS1_V1_5_SHA_384. IAM calls Amazon Web Services Private CA with your credentials, so you
 * need the acm-pca permissions on the certificate authority. If the certificate authority is in another account, that
 * certificate authority's resource policy must grant them too.
 */
final class CreateWorkloadIdentityProviderOutboundSignerOperation implements OperationInterface
{
    public const NAME = 'CreateWorkloadIdentityProviderOutboundSigner';
    public const ID = 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSigner';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = CreateWorkloadIdentityProviderOutboundSignerRequest::class;
    public const OUTPUT_CLASS = CreateWorkloadIdentityProviderOutboundSignerResponse::class;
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
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'CreateWorkloadIdentityProviderOutboundSigner';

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
            id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSigner',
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
        return CreateWorkloadIdentityProviderOutboundSignerRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateWorkloadIdentityProviderOutboundSignerResponse::schema();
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
            NoSuchEntityException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateWorkloadIdentityProviderOutboundSignerRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateWorkloadIdentityProviderOutboundSignerResponse::fromMembers($members);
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
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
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
