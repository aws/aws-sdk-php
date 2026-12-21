<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\ConcurrentModificationException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\DeleteWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Output\DeleteWorkloadIdentityProviderOutboundSignerResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Permanently removes one X.509 outbound signer entry from a workload identity provider. The provider stops signing
 * with that entry's certificate authority, and IAM stops publishing the entry's trust material. The certificate
 * authority itself is not deleted. For an organization-scoped provider, only the organization's management account or a
 * delegated administrator can call this operation. Credentials issued by a deleted signer can no longer be verified. To
 * stop signing while keeping existing credentials verifiable, use DisableWorkloadIdentityProviderOutboundSigner and
 * wait until the signer is INACTIVE before you delete it. You can delete a VALIDATING or an INACTIVE entry. IAM rejects
 * an ACTIVE or an IN_TRANSITION entry with InvalidInputException, so disable the signer first. You identify the entry
 * by its certificate authority, through the identifier and the account. IAM removes only that entry, even if the slot
 * holds others. After you delete the last entry in a slot, CreateWorkloadIdentityProviderOutboundSigner can fill the
 * slot again. IAM releases the association in Amazon Web Services Private CA using your credentials. If Amazon Web
 * Services Private CA refuses to release the association, IAM removes nothing. If Amazon Web Services Private CA
 * reports that the association is already gone, the deletion goes ahead. In neither case is the certificate authority
 * or its certificate deleted. The certificate authority remains in Amazon Web Services Private CA in your account, and
 * deleting it there is a separate action that you take yourself. Delete every X.509 outbound signer on a provider
 * before you delete the provider itself.
 */
final class DeleteWorkloadIdentityProviderOutboundSignerOperation implements OperationInterface
{
    public const NAME = 'DeleteWorkloadIdentityProviderOutboundSigner';
    public const ID = 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSigner';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = DeleteWorkloadIdentityProviderOutboundSignerRequest::class;
    public const OUTPUT_CLASS = DeleteWorkloadIdentityProviderOutboundSignerResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModification' => 'com.amazonaws.iam#ConcurrentModificationException',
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
    public const TARGET = 'DeleteWorkloadIdentityProviderOutboundSigner';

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
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSigner',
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
        return DeleteWorkloadIdentityProviderOutboundSignerRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DeleteWorkloadIdentityProviderOutboundSignerResponse::schema();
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
            InvalidInputException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DeleteWorkloadIdentityProviderOutboundSignerRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DeleteWorkloadIdentityProviderOutboundSignerResponse::fromMembers($members);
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
