<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\ConflictException;
use Aws\Services\Sesv2\Exception\InternalServiceErrorException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\UpdateRecommendationRequest;
use Aws\Services\Sesv2\Output\UpdateRecommendationResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Records your decision on a recommendation in your Amazon SES account in the current Amazon Web Services Region.
 * ACCEPTED lets Amazon SES make the change that the recommendation's action describes. REJECTED declines the change. A
 * successful response confirms that your decision is recorded. Action execution is asynchronous. Use GetRecommendation
 * to check progress. An action status of SUCCESS means the action completed. A recommendation status of FIXED means the
 * success condition has been met. Retry a failed request with the same decision. Repeating a recorded decision
 * preserves it. Retrying ACCEPTED can resume action execution. ConflictException indicates that the decision conflicts
 * with the recommendation's current state. BadRequestException indicates a request with no decision to record, because
 * it omits the optional Status. NotFoundException indicates that the recommendation or action is unavailable.
 */
final class UpdateRecommendationOperation implements OperationInterface
{
    public const NAME = 'UpdateRecommendation';
    public const ID = 'com.amazonaws.sesv2#UpdateRecommendation';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = UpdateRecommendationRequest::class;
    public const OUTPUT_CLASS = UpdateRecommendationResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#ConflictException' => 'com.amazonaws.sesv2#ConflictException',
        'ConflictException' => 'com.amazonaws.sesv2#ConflictException',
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
            id: 'com.amazonaws.sesv2#UpdateRecommendation',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'PUT',
                    'uri' => '/v2/email/vdm/recommendations/{RecommendationId}',
                    'code' => 200,
                    'pathSegments' => [['/v2/email/vdm/recommendations/', null, false], [null, 0, false]]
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
        return UpdateRecommendationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return UpdateRecommendationResponse::schema();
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
            InternalServiceErrorException::schema(),
            NotFoundException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return UpdateRecommendationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return UpdateRecommendationResponse::fromMembers($members);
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
