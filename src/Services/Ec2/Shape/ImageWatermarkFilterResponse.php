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
 * The watermark filter criteria for an allowed image. Each entry can specify one or more fields. All specified fields
 * must match the same watermark on the image.
 */
final class ImageWatermarkFilterResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageWatermarkFilterResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WATERMARK_KEY;
    private static Schema $SCHEMA_SOURCE_IMAGE_REGION;
    private static Schema $SCHEMA_MAXIMUM_DAYS_SINCE_SOURCE_IMAGE_CREATED;
    private static Schema $SCHEMA_MAXIMUM_DAYS_SINCE_WATERMARK_CREATED;

    /**
     * @param ?string $watermarkKey The accountId:name of the watermark. Supports wildcards (*, ?).
     * @param ?string $sourceImageRegion The Region where the watermark was originally created. Supports wildcards (*, ?).
     * @param ?int $maximumDaysSinceSourceImageCreated The maximum number of days that have elapsed since the source image
     *        was created. Constraints: Minimum value of 0. Maximum value of 2147483647.
     * @param ?int $maximumDaysSinceWatermarkCreated The maximum number of days that have elapsed since the watermark was
     *        attached to the image. Constraints: Minimum value of 0. Maximum value of 2147483647.
     */
    public function __construct(
        public readonly ?string $watermarkKey = null,
        public readonly ?string $sourceImageRegion = null,
        public readonly ?int $maximumDaysSinceSourceImageCreated = null,
        public readonly ?int $maximumDaysSinceWatermarkCreated = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageWatermarkFilterResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WATERMARK_KEY = $m[0];
        self::$SCHEMA_SOURCE_IMAGE_REGION = $m[1];
        self::$SCHEMA_MAXIMUM_DAYS_SINCE_SOURCE_IMAGE_CREATED = $m[2];
        self::$SCHEMA_MAXIMUM_DAYS_SINCE_WATERMARK_CREATED = $m[3];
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
        if (isset($this->maximumDaysSinceSourceImageCreated)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_DAYS_SINCE_SOURCE_IMAGE_CREATED, $this->maximumDaysSinceSourceImageCreated, 2);
        }
        if (isset($this->maximumDaysSinceWatermarkCreated)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_DAYS_SINCE_WATERMARK_CREATED, $this->maximumDaysSinceWatermarkCreated, 3);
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
            2 => $this->maximumDaysSinceSourceImageCreated,
            3 => $this->maximumDaysSinceWatermarkCreated,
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
            $this->maximumDaysSinceSourceImageCreated,
            $this->maximumDaysSinceWatermarkCreated
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
