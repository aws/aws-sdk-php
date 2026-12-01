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
 * A single entry in an image usage report, detailing how an image is being used by a specific Amazon Web Services
 * account and resource type.
 */
final class ImageUsageReportEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageUsageReportEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_REPORT_ID;
    private static Schema $SCHEMA_USAGE_COUNT;
    private static Schema $SCHEMA_ACCOUNT_ID;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_REPORT_CREATION_TIME;

    /**
     * @param ?string $resourceType The type of resource (ec2:Instance | ec2:LaunchTemplate | imagebuilder:ImageRecipe |
     *        imagebuilder:ContainerRecipe).
     * @param ?string $reportId The ID of the report.
     * @param ?int $usageCount The number of times resources of this type reference this image in the account.
     * @param ?string $accountId The ID of the account that uses the image.
     * @param ?string $imageId The ID of the image.
     * @param ?float $reportCreationTime The date and time the report creation was initiated.
     */
    public function __construct(
        public readonly ?string $resourceType = null,
        public readonly ?string $reportId = null,
        public readonly ?int $usageCount = null,
        public readonly ?string $accountId = null,
        public readonly ?string $imageId = null,
        public readonly ?float $reportCreationTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageUsageReportEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_TYPE = $m[0];
        self::$SCHEMA_REPORT_ID = $m[1];
        self::$SCHEMA_USAGE_COUNT = $m[2];
        self::$SCHEMA_ACCOUNT_ID = $m[3];
        self::$SCHEMA_IMAGE_ID = $m[4];
        self::$SCHEMA_REPORT_CREATION_TIME = $m[5];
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
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType, 0);
        }
        if (isset($this->reportId)) {
            $serializer->serializeString(self::$SCHEMA_REPORT_ID, $this->reportId, 1);
        }
        if (isset($this->usageCount)) {
            $serializer->serializeInteger(self::$SCHEMA_USAGE_COUNT, $this->usageCount, 2);
        }
        if (isset($this->accountId)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_ID, $this->accountId, 3);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 4);
        }
        if (isset($this->reportCreationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_REPORT_CREATION_TIME, $this->reportCreationTime, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceType,
            1 => $this->reportId,
            2 => $this->usageCount,
            3 => $this->accountId,
            4 => $this->imageId,
            5 => $this->reportCreationTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceType,
            $this->reportId,
            $this->usageCount,
            $this->accountId,
            $this->imageId,
            $this->reportCreationTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
