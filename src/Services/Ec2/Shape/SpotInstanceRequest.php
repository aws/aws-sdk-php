<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a Spot Instance request.
 */
final class SpotInstanceRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotInstanceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTUAL_BLOCK_HOURLY_PRICE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_GROUP;
    private static Schema $SCHEMA_BLOCK_DURATION_MINUTES;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_FAULT;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_LAUNCH_GROUP;
    private static Schema $SCHEMA_LAUNCH_SPECIFICATION;
    private static Schema $SCHEMA_LAUNCHED_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_LAUNCHED_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_PRODUCT_DESCRIPTION;
    private static Schema $SCHEMA_SPOT_INSTANCE_REQUEST_ID;
    private static Schema $SCHEMA_SPOT_PRICE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VALID_FROM;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR;

    public readonly ?RIProductDescription $productDescription;
    public readonly ?SpotInstanceState $state;
    public readonly ?SpotInstanceType $type;
    public readonly ?InstanceInterruptionBehavior $instanceInterruptionBehavior;

    /**
     * @param ?string $actualBlockHourlyPrice Deprecated.
     * @param ?string $availabilityZoneGroup The Availability Zone group. If you specify the same Availability Zone group
     *        for all Spot Instance requests, all Spot Instances are launched in the same Availability Zone.
     * @param ?int $blockDurationMinutes Deprecated.
     * @param ?float $createTime The date and time when the Spot Instance request was created, in UTC format (for example,
     *        YYYY-MM-DDTHH:MM:SSZ).
     * @param ?SpotInstanceStateFault $fault The fault codes for the Spot Instance request, if any.
     * @param ?string $instanceId The instance ID, if an instance has been launched to fulfill the Spot Instance request.
     * @param ?string $launchGroup The instance launch group. Launch groups are Spot Instances that launch together and
     *        terminate together.
     * @param ?LaunchSpecification $launchSpecification Additional information for launching instances.
     * @param ?string $launchedAvailabilityZone The Availability Zone in which the request is launched. Either
     *        launchedAvailabilityZone or launchedAvailabilityZoneId can be specified, but not both
     * @param ?string $launchedAvailabilityZoneId The ID of the Availability Zone in which the request is launched. Either
     *        launchedAvailabilityZone or launchedAvailabilityZoneId can be specified, but not both
     * @param ?RIProductDescription $productDescription The product description associated with the Spot Instance.
     * @param ?string $spotInstanceRequestId The ID of the Spot Instance request.
     * @param ?string $spotPrice The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your instances will be interrupted more
     *        frequently than if you do not specify this parameter.
     * @param ?SpotInstanceState $state The state of the Spot Instance request. Spot request status information helps track
     *        your Spot Instance requests. For more information, see Spot request status in the Amazon EC2 User Guide.
     * @param ?SpotInstanceStatus $status The status code and status message describing the Spot Instance request.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?SpotInstanceType $type The Spot Instance request type.
     * @param ?float $validFrom The start date of the request, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ). The
     *        request becomes active at this date and time.
     * @param ?float $validUntil The end date of the request, in UTC format (YYYY-MM-DDTHH:MM:SSZ). For a persistent
     *        request, the request remains active until the validUntil date and time is reached. Otherwise, the request
     * remains
     *        active until you cancel it. For a one-time request, the request remains active until all instances launch, the
     *        request is canceled, or the validUntil date and time is reached. By default, the request is valid for 7 days
     * from the
     *        date the request was created.
     * @param ?InstanceInterruptionBehavior $instanceInterruptionBehavior The behavior when a Spot Instance is interrupted.
     */
    public function __construct(
        public readonly ?string $actualBlockHourlyPrice = null,
        public readonly ?string $availabilityZoneGroup = null,
        public readonly ?int $blockDurationMinutes = null,
        public readonly ?float $createTime = null,
        public readonly ?SpotInstanceStateFault $fault = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $launchGroup = null,
        public readonly ?LaunchSpecification $launchSpecification = null,
        public readonly ?string $launchedAvailabilityZone = null,
        public readonly ?string $launchedAvailabilityZoneId = null,
        RIProductDescription|string|null $productDescription = null,
        public readonly ?string $spotInstanceRequestId = null,
        public readonly ?string $spotPrice = null,
        SpotInstanceState|string|null $state = null,
        public readonly ?SpotInstanceStatus $status = null,
        public readonly ?array $tags = null,
        SpotInstanceType|string|null $type = null,
        public readonly ?float $validFrom = null,
        public readonly ?float $validUntil = null,
        InstanceInterruptionBehavior|string|null $instanceInterruptionBehavior = null
    ) {
        $this->productDescription = $productDescription === null || $productDescription instanceof RIProductDescription ? $productDescription : RIProductDescription::fromValue($productDescription);
        $this->state = $state === null || $state instanceof SpotInstanceState ? $state : SpotInstanceState::fromValue($state);
        $this->type = $type === null || $type instanceof SpotInstanceType ? $type : SpotInstanceType::fromValue($type);
        $this->instanceInterruptionBehavior = $instanceInterruptionBehavior === null || $instanceInterruptionBehavior instanceof InstanceInterruptionBehavior ? $instanceInterruptionBehavior : InstanceInterruptionBehavior::fromValue($instanceInterruptionBehavior);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotInstanceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTUAL_BLOCK_HOURLY_PRICE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_GROUP = $m[1];
        self::$SCHEMA_BLOCK_DURATION_MINUTES = $m[2];
        self::$SCHEMA_CREATE_TIME = $m[3];
        self::$SCHEMA_FAULT = $m[4];
        self::$SCHEMA_INSTANCE_ID = $m[5];
        self::$SCHEMA_LAUNCH_GROUP = $m[6];
        self::$SCHEMA_LAUNCH_SPECIFICATION = $m[7];
        self::$SCHEMA_LAUNCHED_AVAILABILITY_ZONE = $m[8];
        self::$SCHEMA_LAUNCHED_AVAILABILITY_ZONE_ID = $m[9];
        self::$SCHEMA_PRODUCT_DESCRIPTION = $m[10];
        self::$SCHEMA_SPOT_INSTANCE_REQUEST_ID = $m[11];
        self::$SCHEMA_SPOT_PRICE = $m[12];
        self::$SCHEMA_STATE = $m[13];
        self::$SCHEMA_STATUS = $m[14];
        self::$SCHEMA_TAGS = $m[15];
        self::$SCHEMA_TYPE = $m[16];
        self::$SCHEMA_VALID_FROM = $m[17];
        self::$SCHEMA_VALID_UNTIL = $m[18];
        self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR = $m[19];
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
        if (isset($this->actualBlockHourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_ACTUAL_BLOCK_HOURLY_PRICE, $this->actualBlockHourlyPrice, 0);
        }
        if (isset($this->availabilityZoneGroup)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_GROUP, $this->availabilityZoneGroup, 1);
        }
        if (isset($this->blockDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_BLOCK_DURATION_MINUTES, $this->blockDurationMinutes, 2);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 3);
        }
        if (isset($this->fault)) {
            $serializer->serializeStruct(self::$SCHEMA_FAULT, $this->fault, 4);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 5);
        }
        if (isset($this->launchGroup)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_GROUP, $this->launchGroup, 6);
        }
        if (isset($this->launchSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_SPECIFICATION, $this->launchSpecification, 7);
        }
        if (isset($this->launchedAvailabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCHED_AVAILABILITY_ZONE, $this->launchedAvailabilityZone, 8);
        }
        if (isset($this->launchedAvailabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCHED_AVAILABILITY_ZONE_ID, $this->launchedAvailabilityZoneId, 9);
        }
        if (isset($this->productDescription)) {
            $serializer->serializeString(self::$SCHEMA_PRODUCT_DESCRIPTION, $this->productDescription->value, 10);
        }
        if (isset($this->spotInstanceRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_INSTANCE_REQUEST_ID, $this->spotInstanceRequestId, 11);
        }
        if (isset($this->spotPrice)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_PRICE, $this->spotPrice, 12);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 13);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 14);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 15);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 16);
        }
        if (isset($this->validFrom)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_FROM, $this->validFrom, 17);
        }
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 18);
        }
        if (isset($this->instanceInterruptionBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR, $this->instanceInterruptionBehavior->value, 19);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->actualBlockHourlyPrice,
            1 => $this->availabilityZoneGroup,
            2 => $this->blockDurationMinutes,
            3 => $this->createTime,
            4 => $this->fault,
            5 => $this->instanceId,
            6 => $this->launchGroup,
            7 => $this->launchSpecification,
            8 => $this->launchedAvailabilityZone,
            9 => $this->launchedAvailabilityZoneId,
            10 => $this->productDescription,
            11 => $this->spotInstanceRequestId,
            12 => $this->spotPrice,
            13 => $this->state,
            14 => $this->status,
            15 => $this->tags,
            16 => $this->type,
            17 => $this->validFrom,
            18 => $this->validUntil,
            19 => $this->instanceInterruptionBehavior,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->actualBlockHourlyPrice,
            $this->availabilityZoneGroup,
            $this->blockDurationMinutes,
            $this->createTime,
            $this->fault,
            $this->instanceId,
            $this->launchGroup,
            $this->launchSpecification,
            $this->launchedAvailabilityZone,
            $this->launchedAvailabilityZoneId,
            $this->productDescription,
            $this->spotInstanceRequestId,
            $this->spotPrice,
            $this->state,
            $this->status,
            $this->tags,
            $this->type,
            $this->validFrom,
            $this->validUntil,
            $this->instanceInterruptionBehavior
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
