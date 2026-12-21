<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\ListWorkloadIdentityProviderOutboundSignersRequest;
use Aws\Services\Iam\Output\ListWorkloadIdentityProviderOutboundSignersResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Lists every outbound signer of a workload identity provider: X.509 and JWT, in every status, including retired
 * (INACTIVE) entries. For an organization-scoped provider, any account in the organization can call this operation.
 * GetWorkloadIdentityProvider also returns the provider's signers, but at most ten per credential format and without
 * retired entries. Use this operation to see every entry, for example to find retired entries to delete. One flat list
 * – SignerType on each entry tells you its format and which member of Configuration is set. Consistent order, not
 * chronological – Signers are returned in the same order on every call, but that order is not by signing time, so a
 * signer recorded later can appear before one recorded earlier. Sort on StartSigningTime if you need time order.
 * Consistent paging – Signers created or deleted between calls do not shift the page boundary, so each entry appears
 * at most once. Markers are tied to the request – A marker only works with the same provider ARN, spelled exactly as
 * in the request that returned it. A provider with no signers returns an empty list with IsTruncated set to false. You
 * can paginate the results using the MaxItems and Marker parameters. If IsTruncated is true, pass the returned Marker
 * in the next request to retrieve the next page, and repeat until IsTruncated is false.
 */
final class ListWorkloadIdentityProviderOutboundSignersOperation implements OperationInterface
{
    public const NAME = 'ListWorkloadIdentityProviderOutboundSigners';
    public const ID = 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSigners';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = ListWorkloadIdentityProviderOutboundSignersRequest::class;
    public const OUTPUT_CLASS = ListWorkloadIdentityProviderOutboundSignersResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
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
    public const TARGET = 'ListWorkloadIdentityProviderOutboundSigners';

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
            id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSigners',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'Marker',
                    'outputToken' => 'Marker',
                    'items' => 'OutboundSigners',
                    'pageSize' => 'MaxItems'
                ],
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
        return ListWorkloadIdentityProviderOutboundSignersRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ListWorkloadIdentityProviderOutboundSignersResponse::schema();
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
            InvalidInputException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ListWorkloadIdentityProviderOutboundSignersRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ListWorkloadIdentityProviderOutboundSignersResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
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
