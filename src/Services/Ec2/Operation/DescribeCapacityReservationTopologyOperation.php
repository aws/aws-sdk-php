<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeCapacityReservationTopologyRequest;
use Aws\Services\Ec2\Output\DescribeCapacityReservationTopologyResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes a tree-based hierarchy that represents the physical host placement of your pending or active Capacity
 * Reservations within an Availability Zone or Local Zone. You can use this information to determine the relative
 * proximity of your capacity within the Amazon Web Services network before it is launched and use this information to
 * allocate capacity together to support your tightly coupled workloads. Capacity Reservation topology is supported for
 * specific instance types only. For more information, see Prerequisites for Amazon EC2 instance topology in the Amazon
 * EC2 User Guide. The Amazon EC2 API follows an eventual consistency model due to the distributed nature of the system
 * supporting it. As a result, when you call the DescribeCapacityReservationTopology API command immediately after
 * launching instances, the response might return a null value for capacityBlockId because the data might not have fully
 * propagated across all subsystems. For more information, see Eventual consistency in the Amazon EC2 API in the Amazon
 * EC2 Developer Guide. For more information, see Amazon EC2 topology in the Amazon EC2 User Guide.
 */
final class DescribeCapacityReservationTopologyOperation implements OperationInterface
{
    public const NAME = 'DescribeCapacityReservationTopology';
    public const ID = 'com.amazonaws.ec2#DescribeCapacityReservationTopology';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeCapacityReservationTopologyRequest::class;
    public const OUTPUT_CLASS = DescribeCapacityReservationTopologyResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeCapacityReservationTopology';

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
            id: 'com.amazonaws.ec2#DescribeCapacityReservationTopology',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DescribeCapacityReservationTopologyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeCapacityReservationTopologyResult::schema();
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
        return DescribeCapacityReservationTopologyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeCapacityReservationTopologyResult::fromMembers($members);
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
