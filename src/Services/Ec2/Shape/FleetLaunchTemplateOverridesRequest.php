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
 * Describes overrides for a launch template.
 */
final class FleetLaunchTemplateOverridesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetLaunchTemplateOverridesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_MAX_PRICE;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_WEIGHTED_CAPACITY;
    private static Schema $SCHEMA_PRIORITY;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_METADATA_OPTIONS;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?InstanceType $instanceType;

    /**
     * @param ?InstanceType $instanceType The instance type. mac1.metal is not supported as a launch template override. If
     *        you specify InstanceType, you can't specify InstanceRequirements.
     * @param ?string $maxPrice The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your instances will be interrupted more
     *        frequently than if you do not specify this parameter. If you specify a maximum price, it must be more than USD
     *        $0.001. Specifying a value below USD $0.001 will result in an InvalidParameterValue error message.
     * @param ?string $subnetId The IDs of the subnets in which to launch the instances. Separate multiple subnet IDs using
     *        commas (for example, subnet-1234abcdeexample1, subnet-0987cdef6example2). A request of type instant can have
     * only one
     *        subnet ID.
     * @param ?string $availabilityZone The Availability Zone in which to launch the instances. For example, us-east-2a.
     *        Either AvailabilityZone or AvailabilityZoneId must be specified in the request, but not both.
     * @param ?float $weightedCapacity The number of units provided by the specified instance type. These are the same units
     *        that you chose to set the target capacity in terms of instances, or a performance characteristic such as
     * vCPUs,
     *        memory, or I/O. If the target capacity divided by this value is not a whole number, Amazon EC2 rounds the
     * number of
     *        instances to the next whole number. If this value is not specified, the default is 1. When specifying weights,
     * the
     *        price used in the lowest-price and price-capacity-optimized allocation strategies is per unit hour (where the
     *        instance price is divided by the specified weight). However, if all the specified weights are above the
     * requested
     *        TargetCapacity, resulting in only 1 instance being launched, the price used is per instance hour.
     * @param ?float $priority The priority for the launch template override. The highest priority is launched first. If the
     *        On-Demand AllocationStrategy is set to prioritized, EC2 Fleet uses priority to determine which launch template
     *        override to use first in fulfilling On-Demand capacity. If the Spot AllocationStrategy is set to
     *        capacity-optimized-prioritized, EC2 Fleet uses priority on a best-effort basis to determine which launch
     * template
     *        override to use in fulfilling Spot capacity, but optimizes for capacity first. Valid values are whole numbers
     *        starting at 0. The lower the number, the higher the priority. If no number is set, the launch template
     * override has
     *        the lowest priority. You can set the same priority for different launch template overrides.
     * @param ?Placement $placement The location where the instance launched, if applicable.
     * @param ?string $keyName The name of the key pair to use for the instances. Supported only for fleets of type instant.
     *        For more information, see Amazon EC2 key pairs in the Amazon EC2 User Guide.
     * @param list<\Aws\Services\Ec2\Shape\FleetBlockDeviceMappingRequest>|null $blockDeviceMappings
     * @param ?FleetIamInstanceProfileSpecificationRequest $iamInstanceProfile The IAM instance profile to associate with
     *        the instances. Supported only for fleets of type instant. For more information, see IAM roles for Amazon EC2
     * in the
     *        Amazon EC2 User Guide.
     * @param ?FleetInstanceMetadataOptionsRequest $metadataOptions The metadata options for the instances. Supported only
     *        for fleets of type instant. For more information, see Configure the instance metadata service in the Amazon
     * EC2 User
     *        Guide.
     * @param ?InstanceRequirementsRequest $instanceRequirements The attributes for the instance types. When you specify
     *        instance attributes, Amazon EC2 will identify instance types with those attributes. If you specify
     *        InstanceRequirements, you can't specify InstanceType.
     * @param ?string $imageId The ID of the AMI in the format ami-17characters00000. Alternatively, you can specify a
     *        Systems Manager parameter, using one of the following formats. The Systems Manager parameter will resolve to
     * an AMI
     *        ID on launch. To reference a public parameter: resolve:ssm:public-parameter To reference a parameter stored in
     * the
     *        same account: resolve:ssm:parameter-name resolve:ssm:parameter-name:version-number
     * resolve:ssm:parameter-name:label
     *        To reference a parameter shared from another Amazon Web Services account: resolve:ssm:parameter-ARN
     *        resolve:ssm:parameter-ARN:version-number resolve:ssm:parameter-ARN:label For more information, see Use a
     * Systems
     *        Manager parameter instead of an AMI ID in the Amazon EC2 User Guide. This parameter is only available for
     * fleets of
     *        type instant. For fleets of type maintain and request, you must specify the AMI ID in the launch template.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which to launch the instances. For example,
     *        use2-az1. Either AvailabilityZone or AvailabilityZoneId must be specified in the request, but not both.
     */
    public function __construct(
        InstanceType|string|null $instanceType = null,
        public readonly ?string $maxPrice = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?float $weightedCapacity = null,
        public readonly ?float $priority = null,
        public readonly ?Placement $placement = null,
        public readonly ?string $keyName = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?FleetIamInstanceProfileSpecificationRequest $iamInstanceProfile = null,
        public readonly ?FleetInstanceMetadataOptionsRequest $metadataOptions = null,
        public readonly ?InstanceRequirementsRequest $instanceRequirements = null,
        public readonly ?string $imageId = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetLaunchTemplateOverridesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_MAX_PRICE = $m[1];
        self::$SCHEMA_SUBNET_ID = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_WEIGHTED_CAPACITY = $m[4];
        self::$SCHEMA_PRIORITY = $m[5];
        self::$SCHEMA_PLACEMENT = $m[6];
        self::$SCHEMA_KEY_NAME = $m[7];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[8];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[9];
        self::$SCHEMA_METADATA_OPTIONS = $m[10];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[11];
        self::$SCHEMA_IMAGE_ID = $m[12];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[13];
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
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 0);
        }
        if (isset($this->maxPrice)) {
            $serializer->serializeString(self::$SCHEMA_MAX_PRICE, $this->maxPrice, 1);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 2);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 3);
        }
        if (isset($this->weightedCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_WEIGHTED_CAPACITY, $this->weightedCapacity, 4);
        }
        if (isset($this->priority)) {
            $serializer->serializeFloat(self::$SCHEMA_PRIORITY, $this->priority, 5);
        }
        if (isset($this->placement)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT, $this->placement, 6);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 7);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 8);
        }
        if (isset($this->iamInstanceProfile)) {
            $serializer->serializeStruct(self::$SCHEMA_IAM_INSTANCE_PROFILE, $this->iamInstanceProfile, 9);
        }
        if (isset($this->metadataOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_METADATA_OPTIONS, $this->metadataOptions, 10);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 11);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 12);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceType,
            1 => $this->maxPrice,
            2 => $this->subnetId,
            3 => $this->availabilityZone,
            4 => $this->weightedCapacity,
            5 => $this->priority,
            6 => $this->placement,
            7 => $this->keyName,
            8 => $this->blockDeviceMappings,
            9 => $this->iamInstanceProfile,
            10 => $this->metadataOptions,
            11 => $this->instanceRequirements,
            12 => $this->imageId,
            13 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceType,
            $this->maxPrice,
            $this->subnetId,
            $this->availabilityZone,
            $this->weightedCapacity,
            $this->priority,
            $this->placement,
            $this->keyName,
            $this->blockDeviceMappings,
            $this->iamInstanceProfile,
            $this->metadataOptions,
            $this->instanceRequirements,
            $this->imageId,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
