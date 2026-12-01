<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SnapshotLocationEnum;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateSnapshotRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateSnapshotRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_LOCATION;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?SnapshotLocationEnum $location;

    /**
     * @param ?string $volumeId The ID of the Amazon EBS volume.
     * @param ?string $description A description for the snapshot.
     * @param ?string $outpostArn Only supported for volumes on Outposts. If the source volume is not on an Outpost, omit
     *        this parameter. To create the snapshot on the same Outpost as the source volume, specify the ARN of that
     * Outpost. The
     *        snapshot must be created on the same Outpost as the volume. To create the snapshot in the parent Region of the
     *        Outpost, omit this parameter. For more information, see Create local snapshots from volumes on an Outpost in
     * the
     *        Amazon EBS User Guide.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?SnapshotLocationEnum $location Only supported for volumes in Local Zones. If the source volume is not in a
     *        Local Zone, omit this parameter. To create a local snapshot in the same Local Zone as the source volume,
     * specify
     *        local. To create a regional snapshot in the parent Region of the Local Zone, specify regional or omit this
     * parameter.
     *        Default value: regional
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        public readonly ?string $description = null,
        public readonly ?string $outpostArn = null,
        public readonly ?array $tagSpecifications = null,
        SnapshotLocationEnum|string|null $location = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->location = $location === null || $location instanceof SnapshotLocationEnum ? $location : SnapshotLocationEnum::fromValue($location);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createSnapshotRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_OUTPOST_ARN = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
        self::$SCHEMA_LOCATION = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
        }
        if (isset($this->location)) {
            $serializer->serializeString(self::$SCHEMA_LOCATION, $this->location->value, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->description,
            2 => $this->outpostArn,
            3 => $this->tagSpecifications,
            4 => $this->location,
            5 => $this->dryRun,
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
            $this->description,
            $this->outpostArn,
            $this->tagSpecifications,
            $this->location,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
