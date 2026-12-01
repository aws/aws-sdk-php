<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes the instances that could not be launched by the fleet.
 */
final class DescribeFleetError implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeFleetError';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_AND_OVERRIDES;
    private static Schema $SCHEMA_LIFECYCLE;
    private static Schema $SCHEMA_ERROR_CODE;
    private static Schema $SCHEMA_ERROR_MESSAGE;

    public readonly ?InstanceLifecycle $lifecycle;

    /**
     * @param ?LaunchTemplateAndOverridesResponse $launchTemplateAndOverrides The launch templates and overrides that were
     *        used for launching the instances. The values that you specify in the Overrides replace the values in the
     * launch
     *        template.
     * @param ?InstanceLifecycle $lifecycle Indicates if the instance that could not be launched was a Spot, On-Demand,
     *        Capacity Block for ML, or interruptible Capacity Reservation instance. If you are using
     * ReservedCapacityOptions with
     *        on-demand-capacity-reservation in the ReservationTypes list, the value can also be
     * on-demand-capacity-reservation.
     * @param ?string $errorCode The error code that indicates why the instance could not be launched. For more information
     *        about error codes, see Error codes.
     * @param ?string $errorMessage The error message that describes why the instance could not be launched. For more
     *        information about error messages, see Error codes.
     */
    public function __construct(
        public readonly ?LaunchTemplateAndOverridesResponse $launchTemplateAndOverrides = null,
        InstanceLifecycle|string|null $lifecycle = null,
        public readonly ?string $errorCode = null,
        public readonly ?string $errorMessage = null
    ) {
        $this->lifecycle = $lifecycle === null || $lifecycle instanceof InstanceLifecycle ? $lifecycle : InstanceLifecycle::fromValue($lifecycle);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeFleetError();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_AND_OVERRIDES = $m[0];
        self::$SCHEMA_LIFECYCLE = $m[1];
        self::$SCHEMA_ERROR_CODE = $m[2];
        self::$SCHEMA_ERROR_MESSAGE = $m[3];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->launchTemplateAndOverrides)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE_AND_OVERRIDES, $this->launchTemplateAndOverrides, 0);
        }
        if (isset($this->lifecycle)) {
            $serializer->serializeString(self::$SCHEMA_LIFECYCLE, $this->lifecycle->value, 1);
        }
        if (isset($this->errorCode)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_CODE, $this->errorCode, 2);
        }
        if (isset($this->errorMessage)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_MESSAGE, $this->errorMessage, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplateAndOverrides,
            1 => $this->lifecycle,
            2 => $this->errorCode,
            3 => $this->errorMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplateAndOverrides,
            $this->lifecycle,
            $this->errorCode,
            $this->errorMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
