<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifySpotFleetRequestRequest;
use Aws\Services\Ec2\Output\ModifySpotFleetRequestResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the specified Spot Fleet request. You can only modify a Spot Fleet request of type maintain. While the Spot
 * Fleet request is being modified, it is in the modifying state. To scale up your Spot Fleet, increase its target
 * capacity. The Spot Fleet launches the additional Spot Instances according to the allocation strategy for the Spot
 * Fleet request. If the allocation strategy is lowestPrice, the Spot Fleet launches instances using the Spot Instance
 * pool with the lowest price. If the allocation strategy is diversified, the Spot Fleet distributes the instances
 * across the Spot Instance pools. If the allocation strategy is capacityOptimized, Spot Fleet launches instances from
 * Spot Instance pools with optimal capacity for the number of instances that are launching. To scale down your Spot
 * Fleet, decrease its target capacity. First, the Spot Fleet cancels any open requests that exceed the new target
 * capacity. You can request that the Spot Fleet terminate Spot Instances until the size of the fleet no longer exceeds
 * the new target capacity. If the allocation strategy is lowestPrice, the Spot Fleet terminates the instances with the
 * highest price per unit. If the allocation strategy is capacityOptimized, the Spot Fleet terminates the instances in
 * the Spot Instance pools that have the least available Spot Instance capacity. If the allocation strategy is
 * diversified, the Spot Fleet terminates instances across the Spot Instance pools. Alternatively, you can request that
 * the Spot Fleet keep the fleet at its current size, but not replace any Spot Instances that are interrupted or that
 * you terminate manually. If you are finished with your Spot Fleet for now, but will use it again later, you can set
 * the target capacity to 0.
 */
final class ModifySpotFleetRequestOperation implements OperationInterface
{
    public const NAME = 'ModifySpotFleetRequest';
    public const ID = 'com.amazonaws.ec2#ModifySpotFleetRequest';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifySpotFleetRequestRequest::class;
    public const OUTPUT_CLASS = ModifySpotFleetRequestResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifySpotFleetRequest';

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
            id: 'com.amazonaws.ec2#ModifySpotFleetRequest',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifySpotFleetRequestRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifySpotFleetRequestResponse::schema();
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
        return ModifySpotFleetRequestRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifySpotFleetRequestResponse::fromMembers($members);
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
