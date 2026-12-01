<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\AlreadyExistsException;
use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\LimitExceededException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\PutDeliverabilityDashboardOptionRequest;
use Aws\Services\Sesv2\Output\PutDeliverabilityDashboardOptionResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Enable or disable the Deliverability dashboard. When you enable the Deliverability dashboard, you gain access to
 * reputation, deliverability, and other metrics for the domains that you use to send email. You also gain the ability
 * to perform predictive inbox placement tests. When you use the Deliverability dashboard, you pay a monthly
 * subscription charge, in addition to any other fees that you accrue by using Amazon SES and other Amazon Web Services
 * services. For more information about the features and cost of a Deliverability dashboard subscription, see Amazon SES
 * Pricing.
 */
final class PutDeliverabilityDashboardOptionOperation implements OperationInterface
{
    public const NAME = 'PutDeliverabilityDashboardOption';
    public const ID = 'com.amazonaws.sesv2#PutDeliverabilityDashboardOption';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = PutDeliverabilityDashboardOptionRequest::class;
    public const OUTPUT_CLASS = PutDeliverabilityDashboardOptionResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#AlreadyExistsException' => 'com.amazonaws.sesv2#AlreadyExistsException',
        'AlreadyExistsException' => 'com.amazonaws.sesv2#AlreadyExistsException',
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#LimitExceededException' => 'com.amazonaws.sesv2#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.sesv2#LimitExceededException',
        'com.amazonaws.sesv2#NotFoundException' => 'com.amazonaws.sesv2#NotFoundException',
        'NotFoundException' => 'com.amazonaws.sesv2#NotFoundException',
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
            id: 'com.amazonaws.sesv2#PutDeliverabilityDashboardOption',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'PUT',
                    'uri' => '/v2/email/deliverability-dashboard',
                    'code' => 200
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
        return PutDeliverabilityDashboardOptionRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return PutDeliverabilityDashboardOptionResponse::schema();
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
            AlreadyExistsException::schema(),
            BadRequestException::schema(),
            LimitExceededException::schema(),
            NotFoundException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return PutDeliverabilityDashboardOptionRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return PutDeliverabilityDashboardOptionResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sesv2#AlreadyExistsException' => AlreadyExistsException::schema(),
            'AlreadyExistsException' => AlreadyExistsException::schema(),
            'com.amazonaws.sesv2#BadRequestException' => BadRequestException::schema(),
            'BadRequestException' => BadRequestException::schema(),
            'com.amazonaws.sesv2#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'com.amazonaws.sesv2#NotFoundException' => NotFoundException::schema(),
            'NotFoundException' => NotFoundException::schema(),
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
