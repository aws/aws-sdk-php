<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\RequestSpotFleetRequest;
use Aws\Services\Ec2\Output\RequestSpotFleetResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a Spot Fleet request. The Spot Fleet request specifies the total target capacity and the On-Demand target
 * capacity. Amazon EC2 calculates the difference between the total capacity and On-Demand capacity, and launches the
 * difference as Spot capacity. You can submit a single request that includes multiple launch specifications that vary
 * by instance type, AMI, Availability Zone, or subnet. By default, the Spot Fleet requests Spot Instances in the Spot
 * Instance pool where the price per unit is the lowest. Each launch specification can include its own instance
 * weighting that reflects the value of the instance type to your application workload. Alternatively, you can specify
 * that the Spot Fleet distribute the target capacity across the Spot pools included in its launch specifications. By
 * ensuring that the Spot Instances in your Spot Fleet are in different Spot pools, you can improve the availability of
 * your fleet. You can specify tags for the Spot Fleet request and instances launched by the fleet. You cannot tag other
 * resource types in a Spot Fleet request because only the spot-fleet-request and instance resource types are supported.
 * For more information, see Spot Fleet requests in the Amazon EC2 User Guide. We strongly discourage using the
 * RequestSpotFleet API because it is a legacy API with no planned investment. For options for requesting Spot
 * Instances, see Which is the best Spot request method to use? in the Amazon EC2 User Guide.
 */
final class RequestSpotFleetOperation implements OperationInterface
{
    public const NAME = 'RequestSpotFleet';
    public const ID = 'com.amazonaws.ec2#RequestSpotFleet';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = RequestSpotFleetRequest::class;
    public const OUTPUT_CLASS = RequestSpotFleetResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'RequestSpotFleet';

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
            id: 'com.amazonaws.ec2#RequestSpotFleet',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return RequestSpotFleetRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return RequestSpotFleetResponse::schema();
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
        return RequestSpotFleetRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return RequestSpotFleetResponse::fromMembers($members);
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
