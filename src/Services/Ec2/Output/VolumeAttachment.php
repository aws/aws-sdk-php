<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TrimState;
use Aws\Services\Ec2\Shape\VolumeAttachmentState;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Describes volume attachment details.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class VolumeAttachment implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_ASSOCIATED_RESOURCE;
    private static Schema $SCHEMA_INSTANCE_OWNING_SERVICE;
    private static Schema $SCHEMA_EBS_CARD_INDEX;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_TRIM_STATE;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_DEVICE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_ATTACH_TIME;

    public readonly ?TrimState $trimState;
    public readonly ?VolumeAttachmentState $state;

    /**
     * @param ?bool $deleteOnTermination Indicates whether the EBS volume is deleted on instance termination.
     * @param ?string $associatedResource The ARN of the Amazon Web Services-managed resource to which the volume is
     *        attached.
     * @param ?string $instanceOwningService The service principal of the Amazon Web Services service that owns the
     *        underlying resource to which the volume is attached. This parameter is returned only for volumes that are
     * attached to
     *        Amazon Web Services-managed resources.
     * @param ?int $ebsCardIndex The index of the EBS card. Some instance types support multiple EBS cards. The default EBS
     *        card index is 0.
     * @param ?string $availabilityZone The name of the Availability Zone of the attachment. For a Multi-Availability Zone
     *        volume, compare this value with the volume's AvailabilityZone (the active Availability Zone) and the standby
     *        Availability Zone in its MultiAvailabilityZoneConfiguration to determine whether the instance is in the active
     * or the
     *        standby Availability Zone.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the attachment. For a Multi-Availability Zone
     *        volume, compare this value with the volume's AvailabilityZoneId (the active Availability Zone) and the standby
     *        Availability Zone ID in its MultiAvailabilityZoneConfiguration to determine whether the instance is in the
     * active or
     *        the standby Availability Zone.
     * @param ?TrimState $trimState A read-only value that indicates whether the volume is reporting TRIM support to the
     *        operating system for this attachment. Amazon EBS sets this value from the volume's TrimOnAttach setting when
     * the
     *        volume attaches, and the value doesn't change for the life of the attachment. You can't set TrimState
     * directly. To
     *        change it, modify TrimOnAttach, then detach and reattach the volume. For volumes with Multi-Attach enabled,
     * each
     *        attachment has its own TrimState. This value isn't returned for unattached volumes. Valid values: enabled: The
     * volume
     *        reports TRIM support to the operating system. disabled: The volume does not report TRIM support to the
     * operating
     *        system.
     * @param ?string $volumeId The ID of the volume.
     * @param ?string $instanceId The ID of the instance. If the volume is attached to an Amazon Web Services-managed
     *        resource, this parameter returns null.
     * @param ?string $device The device name. If the volume is attached to an Amazon Web Services-managed resource, this
     *        parameter returns null.
     * @param ?VolumeAttachmentState $state The attachment state of the volume.
     * @param ?float $attachTime The time stamp when the attachment initiated.
     */
    public function __construct(
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?string $associatedResource = null,
        public readonly ?string $instanceOwningService = null,
        public readonly ?int $ebsCardIndex = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        TrimState|string|null $trimState = null,
        public readonly ?string $volumeId = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $device = null,
        VolumeAttachmentState|string|null $state = null,
        public readonly ?float $attachTime = null
    ) {
        $this->trimState = $trimState === null || $trimState instanceof TrimState ? $trimState : TrimState::fromValue($trimState);
        $this->state = $state === null || $state instanceof VolumeAttachmentState ? $state : VolumeAttachmentState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[0];
        self::$SCHEMA_ASSOCIATED_RESOURCE = $m[1];
        self::$SCHEMA_INSTANCE_OWNING_SERVICE = $m[2];
        self::$SCHEMA_EBS_CARD_INDEX = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
        self::$SCHEMA_TRIM_STATE = $m[6];
        self::$SCHEMA_VOLUME_ID = $m[7];
        self::$SCHEMA_INSTANCE_ID = $m[8];
        self::$SCHEMA_DEVICE = $m[9];
        self::$SCHEMA_STATE = $m[10];
        self::$SCHEMA_ATTACH_TIME = $m[11];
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
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 0);
        }
        if (isset($this->associatedResource)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATED_RESOURCE, $this->associatedResource, 1);
        }
        if (isset($this->instanceOwningService)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_OWNING_SERVICE, $this->instanceOwningService, 2);
        }
        if (isset($this->ebsCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_EBS_CARD_INDEX, $this->ebsCardIndex, 3);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 4);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 5);
        }
        if (isset($this->trimState)) {
            $serializer->serializeString(self::$SCHEMA_TRIM_STATE, $this->trimState->value, 6);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 7);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 8);
        }
        if (isset($this->device)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE, $this->device, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 10);
        }
        if (isset($this->attachTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ATTACH_TIME, $this->attachTime, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deleteOnTermination,
            1 => $this->associatedResource,
            2 => $this->instanceOwningService,
            3 => $this->ebsCardIndex,
            4 => $this->availabilityZone,
            5 => $this->availabilityZoneId,
            6 => $this->trimState,
            7 => $this->volumeId,
            8 => $this->instanceId,
            9 => $this->device,
            10 => $this->state,
            11 => $this->attachTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deleteOnTermination,
            $this->associatedResource,
            $this->instanceOwningService,
            $this->ebsCardIndex,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->trimState,
            $this->volumeId,
            $this->instanceId,
            $this->device,
            $this->state,
            $this->attachTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
