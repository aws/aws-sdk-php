<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DetachVolumeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DetachVolumeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_DEVICE;
    private static Schema $SCHEMA_FORCE;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $volumeId The ID of the volume.
     * @param ?string $device The device name.
     * @param ?bool $force Forces detachment if the previous detachment attempt did not occur cleanly (for example, logging
     *        into an instance, unmounting the volume, and detaching normally). This option can lead to data loss or a
     * corrupted
     *        file system. Use this option only as a last resort to detach a volume from a failed instance. The instance
     * won't have
     *        an opportunity to flush file system caches or file system metadata. If you use this option, you must perform
     * file
     *        system check and repair procedures.
     * @param ?string $instanceId The ID of the instance. If you are detaching a Multi-Attach enabled volume, you must
     *        specify an instance ID.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        public readonly ?string $device = null,
        public readonly ?bool $force = null,
        public readonly ?string $instanceId = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::detachVolumeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_DEVICE = $m[1];
        self::$SCHEMA_FORCE = $m[2];
        self::$SCHEMA_INSTANCE_ID = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 0);
        }
        if (isset($this->device)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE, $this->device, 1);
        }
        if (isset($this->force)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE, $this->force, 2);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->device,
            2 => $this->force,
            3 => $this->instanceId,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->volumeId,
            $this->device,
            $this->force,
            $this->instanceId,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
