<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceInterruptionBehavior;
use Aws\Services\Ec2\Shape\RequestSpotLaunchSpecification;
use Aws\Services\Ec2\Shape\SpotInstanceType;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the parameters for RequestSpotInstances.
 */
final class RequestSpotInstancesRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RequestSpotInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_SPECIFICATION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SPOT_PRICE;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VALID_FROM;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_LAUNCH_GROUP;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_GROUP;
    private static Schema $SCHEMA_BLOCK_DURATION_MINUTES;

    public readonly ?InstanceInterruptionBehavior $instanceInterruptionBehavior;
    public readonly ?SpotInstanceType $type;

    /**
     * @param ?RequestSpotLaunchSpecification $launchSpecification The launch specification.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?InstanceInterruptionBehavior $instanceInterruptionBehavior The behavior when a Spot Instance is interrupted.
     *        The default is terminate.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $spotPrice The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your instances will be interrupted more
     *        frequently than if you do not specify this parameter.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency in Amazon EC2 API requests in the Amazon EC2 User
     * Guide.
     * @param ?int $instanceCount The maximum number of Spot Instances to launch. Default: 1
     * @param ?SpotInstanceType $type The Spot Instance request type. Default: one-time
     * @param ?float $validFrom The start date of the request. If this is a one-time request, the request becomes active at
     *        this date and time and remains active until all instances launch, the request expires, or the request is
     * canceled. If
     *        the request is persistent, the request becomes active at this date and time and remains active until it
     * expires or is
     *        canceled. The specified start date and time cannot be equal to the current date and time. You must specify a
     * start
     *        date and time that occurs after the current date and time.
     * @param ?float $validUntil The end date of the request, in UTC format (YYYY-MM-DDTHH:MM:SSZ). For a persistent
     *        request, the request remains active until the ValidUntil date and time is reached. Otherwise, the request
     * remains
     *        active until you cancel it. For a one-time request, the request remains active until all instances launch, the
     *        request is canceled, or the ValidUntil date and time is reached. By default, the request is valid for 7 days
     * from the
     *        date the request was created.
     * @param ?string $launchGroup The instance launch group. Launch groups are Spot Instances that launch together and
     *        terminate together. Default: Instances are launched and terminated individually
     * @param ?string $availabilityZoneGroup The user-specified name for a logical grouping of requests. When you specify an
     *        Availability Zone group in a Spot Instance request, all Spot Instances in the request are launched in the same
     *        Availability Zone. Instance proximity is maintained with this parameter, but the choice of Availability Zone
     * is not.
     *        The group applies only to requests for Spot Instances of the same instance type. Any additional Spot Instance
     *        requests that are specified with the same Availability Zone group name are launched in that same Availability
     * Zone,
     *        as long as at least one instance from the group is still active. If there is no active instance running in the
     *        Availability Zone group that you specify for a new Spot Instance request (all instances are terminated, the
     * request
     *        is expired, or the maximum price you specified falls below current Spot price), then Amazon EC2 launches the
     * instance
     *        in any Availability Zone where the constraint can be met. Consequently, the subsequent set of Spot Instances
     * could be
     *        placed in a different zone from the original request, even if you specified the same Availability Zone group.
     *        Default: Instances are launched in any available Availability Zone.
     * @param ?int $blockDurationMinutes Deprecated.
     */
    public function __construct(
        public readonly ?RequestSpotLaunchSpecification $launchSpecification = null,
        public readonly ?array $tagSpecifications = null,
        InstanceInterruptionBehavior|string|null $instanceInterruptionBehavior = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $spotPrice = null,
        public readonly ?string $clientToken = null,
        public readonly ?int $instanceCount = null,
        SpotInstanceType|string|null $type = null,
        public readonly ?float $validFrom = null,
        public readonly ?float $validUntil = null,
        public readonly ?string $launchGroup = null,
        public readonly ?string $availabilityZoneGroup = null,
        public readonly ?int $blockDurationMinutes = null
    ) {
        $this->instanceInterruptionBehavior = $instanceInterruptionBehavior === null || $instanceInterruptionBehavior instanceof InstanceInterruptionBehavior ? $instanceInterruptionBehavior : InstanceInterruptionBehavior::fromValue($instanceInterruptionBehavior);
        $this->type = $type === null || $type instanceof SpotInstanceType ? $type : SpotInstanceType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::requestSpotInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_SPECIFICATION = $m[0];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[1];
        self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_SPOT_PRICE = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
        self::$SCHEMA_INSTANCE_COUNT = $m[6];
        self::$SCHEMA_TYPE = $m[7];
        self::$SCHEMA_VALID_FROM = $m[8];
        self::$SCHEMA_VALID_UNTIL = $m[9];
        self::$SCHEMA_LAUNCH_GROUP = $m[10];
        self::$SCHEMA_AVAILABILITY_ZONE_GROUP = $m[11];
        self::$SCHEMA_BLOCK_DURATION_MINUTES = $m[12];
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
        if (isset($this->launchSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_SPECIFICATION, $this->launchSpecification, 0);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 1);
        }
        if (isset($this->instanceInterruptionBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR, $this->instanceInterruptionBehavior->value, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->spotPrice)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_PRICE, $this->spotPrice, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 6);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 7);
        }
        if (isset($this->validFrom)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_FROM, $this->validFrom, 8);
        }
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 9);
        }
        if (isset($this->launchGroup)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_GROUP, $this->launchGroup, 10);
        }
        if (isset($this->availabilityZoneGroup)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_GROUP, $this->availabilityZoneGroup, 11);
        }
        if (isset($this->blockDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_BLOCK_DURATION_MINUTES, $this->blockDurationMinutes, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchSpecification,
            1 => $this->tagSpecifications,
            2 => $this->instanceInterruptionBehavior,
            3 => $this->dryRun,
            4 => $this->spotPrice,
            5 => $this->clientToken,
            6 => $this->instanceCount,
            7 => $this->type,
            8 => $this->validFrom,
            9 => $this->validUntil,
            10 => $this->launchGroup,
            11 => $this->availabilityZoneGroup,
            12 => $this->blockDurationMinutes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchSpecification,
            $this->tagSpecifications,
            $this->instanceInterruptionBehavior,
            $this->dryRun,
            $this->spotPrice,
            $this->clientToken,
            $this->instanceCount,
            $this->type,
            $this->validFrom,
            $this->validUntil,
            $this->launchGroup,
            $this->availabilityZoneGroup,
            $this->blockDurationMinutes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
