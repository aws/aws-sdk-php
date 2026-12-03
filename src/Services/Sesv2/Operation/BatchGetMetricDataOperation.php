<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\InternalServiceErrorException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\BatchGetMetricDataRequest;
use Aws\Services\Sesv2\Output\BatchGetMetricDataResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves batches of metric data collected based on your sending activity. You can execute this operation no more
 * than 16 times per second, and with at most 160 queries from the batches per second (cumulative).
 */
final class BatchGetMetricDataOperation implements OperationInterface
{
    public const NAME = 'BatchGetMetricData';
    public const ID = 'com.amazonaws.sesv2#BatchGetMetricData';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = BatchGetMetricDataRequest::class;
    public const OUTPUT_CLASS = BatchGetMetricDataResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#InternalServiceErrorException' => 'com.amazonaws.sesv2#InternalServiceErrorException',
        'InternalServiceErrorException' => 'com.amazonaws.sesv2#InternalServiceErrorException',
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
            id: 'com.amazonaws.sesv2#BatchGetMetricData',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/v2/email/metrics/batch',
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
        return BatchGetMetricDataRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return BatchGetMetricDataResponse::schema();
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
            InternalServiceErrorException::schema(),
            NotFoundException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return BatchGetMetricDataRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return BatchGetMetricDataResponse::fromMembers($members);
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
            'com.amazonaws.sesv2#InternalServiceErrorException' => InternalServiceErrorException::schema(),
            'InternalServiceErrorException' => InternalServiceErrorException::schema(),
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
