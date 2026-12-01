<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateCapacityReservationRequest;
use Aws\Services\Ec2\Output\CreateCapacityReservationResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a new Capacity Reservation with the specified attributes. Capacity Reservations enable you to reserve
 * capacity for your Amazon EC2 instances in a specific Availability Zone for any duration. You can create a Capacity
 * Reservation at any time, and you can choose when it starts. You can create a Capacity Reservation for immediate use
 * or you can request a Capacity Reservation for a future date. For more information, see Reserve compute capacity with
 * On-Demand Capacity Reservations in the Amazon EC2 User Guide. Your request to create a Capacity Reservation could
 * fail if: Amazon EC2 does not have sufficient capacity. In this case, try again at a later time, try in a different
 * Availability Zone, or request a smaller Capacity Reservation. If your workload is flexible across instance types and
 * sizes, try with different instance attributes. The requested quantity exceeds your On-Demand Instance quota. In this
 * case, increase your On-Demand Instance quota for the requested instance type and try again. For more information, see
 * Amazon EC2 Service Quotas in the Amazon EC2 User Guide.
 */
final class CreateCapacityReservationOperation implements OperationInterface
{
    public const NAME = 'CreateCapacityReservation';
    public const ID = 'com.amazonaws.ec2#CreateCapacityReservation';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateCapacityReservationRequest::class;
    public const OUTPUT_CLASS = CreateCapacityReservationResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateCapacityReservation';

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
            id: 'com.amazonaws.ec2#CreateCapacityReservation',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateCapacityReservationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateCapacityReservationResult::schema();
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
        return CreateCapacityReservationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateCapacityReservationResult::fromMembers($members);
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
