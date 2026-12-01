<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\GetCapacityManagerSupportabilityScoresRequest;
use Aws\Services\Ec2\Output\GetCapacityManagerSupportabilityScoresResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Scores how well each instance type and Availability Zone combination can support a capacity request, based on current
 * Amazon EC2 capacity. The response includes a score for each combination and an aggregate score for all combinations
 * in the request. This action doesn't launch or reserve instances, and a score doesn't guarantee that a later launch
 * will succeed. Call this action in the Region where you turned on Capacity Manager. A single request can include
 * Availability Zones in any Region. Real-time supportability checks are available only to Amazon Web Services Support
 * customers on the Unified Operations plan. For more information, see Check supportability in the Amazon EC2 User
 * Guide.
 */
final class GetCapacityManagerSupportabilityScoresOperation implements OperationInterface
{
    public const NAME = 'GetCapacityManagerSupportabilityScores';
    public const ID = 'com.amazonaws.ec2#GetCapacityManagerSupportabilityScores';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = GetCapacityManagerSupportabilityScoresRequest::class;
    public const OUTPUT_CLASS = GetCapacityManagerSupportabilityScoresResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'GetCapacityManagerSupportabilityScores';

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
        return Ec2Exception::class;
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
            id: 'com.amazonaws.ec2#GetCapacityManagerSupportabilityScores',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetCapacityManagerSupportabilityScoresRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetCapacityManagerSupportabilityScoresResult::schema();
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
        return [];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetCapacityManagerSupportabilityScoresRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetCapacityManagerSupportabilityScoresResult::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return null;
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
