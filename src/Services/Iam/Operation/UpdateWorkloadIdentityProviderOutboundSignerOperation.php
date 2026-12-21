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
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\UpdateWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Output\UpdateWorkloadIdentityProviderOutboundSignerResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Rotates the X.509 outbound signer in a slot to a different Amazon Web Services Private CA certificate authority with
 * the same key algorithm. You can also use it to cancel or re-time a rotation that is already in progress. For an
 * organization-scoped provider, only the organization's management account or a delegated administrator can call this
 * operation. The certificate authority you specify determines what happens: A new authority – IAM adds a new entry
 * that starts signing after SigningDelayInHours. The current signer keeps signing until that moment and then stops, so
 * there is no gap and no overlap in signing. The current signer stays VALIDATING for 12 hours after it stops, then
 * becomes INACTIVE. The authority that is currently signing – If a rotation is pending, IAM cancels it and signing
 * continues without interruption. If no rotation is pending, the request makes no change. The authority that is being
 * rotated in – This changes the rotation's timing. Its start time moves to now plus SigningDelayInHours, and the
 * current signer stops at that same moment. IAM adds no entry. You can shorten the delay, and IAM does not check that
 * the delay leaves verifiers enough time to obtain the new trust material. An authority whose entry in the slot has
 * stopped signing – An entry that is disabled, VALIDATING or INACTIVE attaches again as the incoming signer,
 * following the rotation process above. A slot holds at most five entries. When a rotation would exceed that, IAM first
 * deletes the oldest INACTIVE entries in the slot, calling DeleteWorkloadIdentityProviderOutboundSigner on your behalf.
 * Those deletions are permanent even if the rotation then fails. If there are not enough INACTIVE entries, the request
 * fails with LimitExceededException. This operation only rotates within a slot. The certificate authority must
 * therefore use the same key algorithm as the slot's signer, and it must meet the certificate authority requirements
 * listed under CreateWorkloadIdentityProviderOutboundSigner. To start using a different key algorithm, use
 * CreateWorkloadIdentityProviderOutboundSigner to fill that slot.
 */
final class UpdateWorkloadIdentityProviderOutboundSignerOperation implements OperationInterface
{
    public const NAME = 'UpdateWorkloadIdentityProviderOutboundSigner';
    public const ID = 'com.amazonaws.iam#UpdateWorkloadIdentityProviderOutboundSigner';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = UpdateWorkloadIdentityProviderOutboundSignerRequest::class;
    public const OUTPUT_CLASS = UpdateWorkloadIdentityProviderOutboundSignerResponse::class;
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
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'UpdateWorkloadIdentityProviderOutboundSigner';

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
            id: 'com.amazonaws.iam#UpdateWorkloadIdentityProviderOutboundSigner',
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
        return UpdateWorkloadIdentityProviderOutboundSignerRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return UpdateWorkloadIdentityProviderOutboundSignerResponse::schema();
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
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return UpdateWorkloadIdentityProviderOutboundSignerRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return UpdateWorkloadIdentityProviderOutboundSignerResponse::fromMembers($members);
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
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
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
