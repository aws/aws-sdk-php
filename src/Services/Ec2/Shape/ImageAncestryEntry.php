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
 * Information about a single AMI in the ancestry chain and its source (parent) AMI.
 */
final class ImageAncestryEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageAncestryEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREATION_DATE;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_IMAGE_OWNER_ALIAS;
    private static Schema $SCHEMA_SOURCE_IMAGE_ID;
    private static Schema $SCHEMA_SOURCE_IMAGE_REGION;

    /**
     * @param ?float $creationDate The date and time when this AMI was created.
     * @param ?string $imageId The ID of this AMI.
     * @param ?string $imageOwnerAlias The owner alias (amazon | aws-backup-vault | aws-marketplace ) of this AMI, if one is
     *        assigned. Otherwise, the value is null.
     * @param ?string $sourceImageId The ID of the parent AMI.
     * @param ?string $sourceImageRegion The Amazon Web Services Region of the parent AMI.
     */
    public function __construct(
        public readonly ?float $creationDate = null,
        public readonly ?string $imageId = null,
        public readonly ?string $imageOwnerAlias = null,
        public readonly ?string $sourceImageId = null,
        public readonly ?string $sourceImageRegion = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageAncestryEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREATION_DATE = $m[0];
        self::$SCHEMA_IMAGE_ID = $m[1];
        self::$SCHEMA_IMAGE_OWNER_ALIAS = $m[2];
        self::$SCHEMA_SOURCE_IMAGE_ID = $m[3];
        self::$SCHEMA_SOURCE_IMAGE_REGION = $m[4];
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
        if (isset($this->creationDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_DATE, $this->creationDate, 0);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 1);
        }
        if (isset($this->imageOwnerAlias)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_OWNER_ALIAS, $this->imageOwnerAlias, 2);
        }
        if (isset($this->sourceImageId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IMAGE_ID, $this->sourceImageId, 3);
        }
        if (isset($this->sourceImageRegion)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IMAGE_REGION, $this->sourceImageRegion, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->creationDate,
            1 => $this->imageId,
            2 => $this->imageOwnerAlias,
            3 => $this->sourceImageId,
            4 => $this->sourceImageRegion,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->creationDate,
            $this->imageId,
            $this->imageOwnerAlias,
            $this->sourceImageId,
            $this->sourceImageRegion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
