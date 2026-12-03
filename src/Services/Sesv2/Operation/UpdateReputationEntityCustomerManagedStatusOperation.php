<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\ConflictException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\UpdateReputationEntityCustomerManagedStatusRequest;
use Aws\Services\Sesv2\Output\UpdateReputationEntityCustomerManagedStatusResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Update the customer-managed sending status for a reputation entity. This allows you to enable, disable, or reinstate
 * sending for the entity. The customer-managed status works in conjunction with the Amazon Web Services Amazon
 * SES-managed status to determine the overall sending capability. When you update the customer-managed status, the
 * Amazon Web Services Amazon SES-managed status remains unchanged. If Amazon Web Services Amazon SES has disabled the
 * entity, it will not be allowed to send regardless of the customer-managed status setting. When you reinstate an
 * entity through the customer-managed status, it can continue sending only if the Amazon Web Services Amazon
 * SES-managed status also permits sending, even if there are active reputation findings, until the findings are
 * resolved or new violations occur.
 */
final class UpdateReputationEntityCustomerManagedStatusOperation implements OperationInterface
{
    public const NAME = 'UpdateReputationEntityCustomerManagedStatus';
    public const ID = 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatus';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = UpdateReputationEntityCustomerManagedStatusRequest::class;
    public const OUTPUT_CLASS = UpdateReputationEntityCustomerManagedStatusResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#ConflictException' => 'com.amazonaws.sesv2#ConflictException',
        'ConflictException' => 'com.amazonaws.sesv2#ConflictException',
        'com.amazonaws.sesv2#TooManyRequestsException' => 'com.amazonaws.sesv2#TooManyRequestsException',
        'TooManyRequestsException' => 'com.amazonaws.sesv2#TooManyRequestsException'
    ];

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
        return Sesv2Exception::class;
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
            id: 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatus',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'PUT',
                    'uri' => '/v2/email/reputation/entities/{ReputationEntityType}/{ReputationEntityReference}/customer-managed-status',
                    'code' => 200,
                    'pathSegments' => [['/v2/email/reputation/entities/', null, false], [null, 0, false], ['/', null, false], [null, 1, false], ['/customer-managed-status', null, false]]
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
        return UpdateReputationEntityCustomerManagedStatusRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return UpdateReputationEntityCustomerManagedStatusResponse::schema();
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
            BadRequestException::schema(),
            ConflictException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return UpdateReputationEntityCustomerManagedStatusRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return UpdateReputationEntityCustomerManagedStatusResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sesv2#BadRequestException' => BadRequestException::schema(),
            'BadRequestException' => BadRequestException::schema(),
            'com.amazonaws.sesv2#ConflictException' => ConflictException::schema(),
            'ConflictException' => ConflictException::schema(),
            'com.amazonaws.sesv2#TooManyRequestsException' => TooManyRequestsException::schema(),
            'TooManyRequestsException' => TooManyRequestsException::schema(),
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
