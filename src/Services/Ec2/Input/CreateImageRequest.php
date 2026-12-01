<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\BootModeOverrideValues;
use Aws\Services\Ec2\Shape\SnapshotLocationEnum;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateImageRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateImageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_SNAPSHOT_LOCATION;
    private static Schema $SCHEMA_BOOT_MODE_OVERRIDE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_NO_REBOOT;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;

    public readonly ?SnapshotLocationEnum $snapshotLocation;
    public readonly ?BootModeOverrideValues $bootModeOverride;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?string $name A name for the new image. Constraints: 3-128 alphanumeric characters, parentheses (()), square
     *        brackets ([]), spaces ( ), periods (.), slashes (/), dashes (-), single quotes ('), at-signs (@), or
     * underscores(_)
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?SnapshotLocationEnum $snapshotLocation Only supported for instances in Local Zones and for instances on
     *        Outposts that support local snapshots. If the source instance is not in one of these locations, omit this
     * parameter.
     *        The Amazon S3 location where the snapshots will be stored. To create local snapshots in the same Local Zone or
     * on the
     *        same Outpost as the source instance, specify local. To create regional snapshots in the parent Region of the
     * Local
     *        Zone or Outpost, specify regional. If the source instance is in a Local Zone and you omit this parameter,
     * regional
     *        snapshots are created in the parent Region of the Local Zone. If the source instance is on an Outpost that
     * supports
     *        local snapshots, this parameter is required. If you omit it, the request fails with an InvalidParameterValue
     * error.
     *        Default: regional (for instances in Local Zones only)
     * @param ?BootModeOverrideValues $bootModeOverride The boot mode of the new image, which overrides the default boot
     *        mode. By default, if you do not specify this parameter, the new image inherits the boot-mode from the source
     *        instance. A value of uefi indicates that the image only supports UEFI boot mode. You can specify this
     * parameter only
     *        if the current-instance-boot-mode of the source instance is uefi. To find the boot-mode or
     * current-instance-boot-mode
     *        of an instance, see DescribeInstances. The operating system contained in the AMI must be configured to support
     * the
     *        specified boot mode. For more information, see Instance launch behavior with Amazon EC2 boot modes in the
     * Amazon EC2
     *        User Guide.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description A description for the new image.
     * @param ?bool $noReboot Indicates whether or not the instance should be automatically rebooted before creating the
     *        image. Specify one of the following values: true - The instance is not rebooted before creating the image.
     * This
     *        creates crash-consistent snapshots that include only the data that has been written to the volumes at the time
     * the
     *        snapshots are created. Buffered data and data in memory that has not yet been written to the volumes is not
     * included
     *        in the snapshots. false - The instance is rebooted before creating the image. This ensures that all buffered
     * data and
     *        data in memory is written to the volumes before the snapshots are created. Default: false
     * @param list<\Aws\Services\Ec2\Shape\BlockDeviceMapping>|null $blockDeviceMappings
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $name = null,
        public readonly ?array $tagSpecifications = null,
        SnapshotLocationEnum|string|null $snapshotLocation = null,
        BootModeOverrideValues|string|null $bootModeOverride = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?bool $noReboot = null,
        public readonly ?array $blockDeviceMappings = null
    ) {
        $this->snapshotLocation = $snapshotLocation === null || $snapshotLocation instanceof SnapshotLocationEnum ? $snapshotLocation : SnapshotLocationEnum::fromValue($snapshotLocation);
        $this->bootModeOverride = $bootModeOverride === null || $bootModeOverride instanceof BootModeOverrideValues ? $bootModeOverride : BootModeOverrideValues::fromValue($bootModeOverride);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createImageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[2];
        self::$SCHEMA_SNAPSHOT_LOCATION = $m[3];
        self::$SCHEMA_BOOT_MODE_OVERRIDE = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_NO_REBOOT = $m[7];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[8];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 1);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 2);
        }
        if (isset($this->snapshotLocation)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_LOCATION, $this->snapshotLocation->value, 3);
        }
        if (isset($this->bootModeOverride)) {
            $serializer->serializeString(self::$SCHEMA_BOOT_MODE_OVERRIDE, $this->bootModeOverride->value, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->noReboot)) {
            $serializer->serializeBoolean(self::$SCHEMA_NO_REBOOT, $this->noReboot, 7);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->name,
            2 => $this->tagSpecifications,
            3 => $this->snapshotLocation,
            4 => $this->bootModeOverride,
            5 => $this->dryRun,
            6 => $this->description,
            7 => $this->noReboot,
            8 => $this->blockDeviceMappings,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->name,
            $this->tagSpecifications,
            $this->snapshotLocation,
            $this->bootModeOverride,
            $this->dryRun,
            $this->description,
            $this->noReboot,
            $this->blockDeviceMappings
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
