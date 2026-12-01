<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CopyTagsFromSource;
use Aws\Services\Ec2\Shape\InstanceSpecification;
use Aws\Services\Ec2\Shape\SnapshotLocationEnum;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateSnapshotsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateSnapshotsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_SPECIFICATION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_COPY_TAGS_FROM_SOURCE;
    private static Schema $SCHEMA_LOCATION;

    public readonly ?CopyTagsFromSource $copyTagsFromSource;
    public readonly ?SnapshotLocationEnum $location;

    /**
     * @param ?InstanceSpecification $instanceSpecification The instance to specify which volumes should be included in the
     *        snapshots.
     * @param ?string $description A description propagated to every snapshot specified by the instance.
     * @param ?string $outpostArn Only supported for instances on Outposts. If the source instance is not on an Outpost,
     *        omit this parameter. To create the snapshots on the same Outpost as the source instance, specify the ARN of
     * that
     *        Outpost. The snapshots must be created on the same Outpost as the instance. To create the snapshots in the
     * parent
     *        Region of the Outpost, omit this parameter. For more information, see Create local snapshots from volumes on
     * an
     *        Outpost in the Amazon EBS User Guide.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?CopyTagsFromSource $copyTagsFromSource Copies the tags from the specified volume to corresponding snapshot.
     * @param ?SnapshotLocationEnum $location Only supported for instances in Local Zones. If the source instance is not in
     *        a Local Zone, omit this parameter. To create local snapshots in the same Local Zone as the source instance,
     * specify
     *        local. To create regional snapshots in the parent Region of the Local Zone, specify regional or omit this
     * parameter.
     *        Default value: regional
     */
    public function __construct(
        public readonly ?InstanceSpecification $instanceSpecification = null,
        public readonly ?string $description = null,
        public readonly ?string $outpostArn = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null,
        CopyTagsFromSource|string|null $copyTagsFromSource = null,
        SnapshotLocationEnum|string|null $location = null
    ) {
        $this->copyTagsFromSource = $copyTagsFromSource === null || $copyTagsFromSource instanceof CopyTagsFromSource ? $copyTagsFromSource : CopyTagsFromSource::fromValue($copyTagsFromSource);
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
        $s = Schemas::createSnapshotsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_SPECIFICATION = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_OUTPOST_ARN = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_COPY_TAGS_FROM_SOURCE = $m[5];
        self::$SCHEMA_LOCATION = $m[6];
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
        if (isset($this->instanceSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_SPECIFICATION, $this->instanceSpecification, 0);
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->copyTagsFromSource)) {
            $serializer->serializeString(self::$SCHEMA_COPY_TAGS_FROM_SOURCE, $this->copyTagsFromSource->value, 5);
        }
        if (isset($this->location)) {
            $serializer->serializeString(self::$SCHEMA_LOCATION, $this->location->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceSpecification,
            1 => $this->description,
            2 => $this->outpostArn,
            3 => $this->tagSpecifications,
            4 => $this->dryRun,
            5 => $this->copyTagsFromSource,
            6 => $this->location,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceSpecification,
            $this->description,
            $this->outpostArn,
            $this->tagSpecifications,
            $this->dryRun,
            $this->copyTagsFromSource,
            $this->location
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
