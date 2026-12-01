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
 * Describes a watermark attached to an AMI.
 */
final class ImageWatermark implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageWatermark';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WATERMARK_KEY;
    private static Schema $SCHEMA_SOURCE_IMAGE_REGION;
    private static Schema $SCHEMA_SOURCE_IMAGE_ID;
    private static Schema $SCHEMA_SOURCE_IMAGE_CREATION_TIME;
    private static Schema $SCHEMA_WATERMARK_CREATION_TIME;

    /**
     * @param ?string $watermarkKey The watermark identifier, in accountId:watermarkName format (for example,
     *        123456789012:approvedAmi). The accountId portion is the Amazon Web Services account ID of the watermark
     * creator. The
     *        watermarkName portion is customer-provided.
     * @param ?string $sourceImageRegion The Region where the watermark was originally attached.
     * @param ?string $sourceImageId The ID of the AMI to which the watermark was originally attached.
     * @param ?float $sourceImageCreationTime The creation date of the source AMI, in the following format:
     *        YYYY-MM-DDTHH:MM:SS.ssssss+HH:MM.
     * @param ?float $watermarkCreationTime The date and time the watermark was attached to the AMI, in the following
     *        format: YYYY-MM-DDTHH:MM:SS.ssssss+HH:MM.
     */
    public function __construct(
        public readonly ?string $watermarkKey = null,
        public readonly ?string $sourceImageRegion = null,
        public readonly ?string $sourceImageId = null,
        public readonly ?float $sourceImageCreationTime = null,
        public readonly ?float $watermarkCreationTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageWatermark();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WATERMARK_KEY = $m[0];
        self::$SCHEMA_SOURCE_IMAGE_REGION = $m[1];
        self::$SCHEMA_SOURCE_IMAGE_ID = $m[2];
        self::$SCHEMA_SOURCE_IMAGE_CREATION_TIME = $m[3];
        self::$SCHEMA_WATERMARK_CREATION_TIME = $m[4];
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
        if (isset($this->watermarkKey)) {
            $serializer->serializeString(self::$SCHEMA_WATERMARK_KEY, $this->watermarkKey, 0);
        }
        if (isset($this->sourceImageRegion)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IMAGE_REGION, $this->sourceImageRegion, 1);
        }
        if (isset($this->sourceImageId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IMAGE_ID, $this->sourceImageId, 2);
        }
        if (isset($this->sourceImageCreationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SOURCE_IMAGE_CREATION_TIME, $this->sourceImageCreationTime, 3);
        }
        if (isset($this->watermarkCreationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_WATERMARK_CREATION_TIME, $this->watermarkCreationTime, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->watermarkKey,
            1 => $this->sourceImageRegion,
            2 => $this->sourceImageId,
            3 => $this->sourceImageCreationTime,
            4 => $this->watermarkCreationTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->watermarkKey,
            $this->sourceImageRegion,
            $this->sourceImageId,
            $this->sourceImageCreationTime,
            $this->watermarkCreationTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
