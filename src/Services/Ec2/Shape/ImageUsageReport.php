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
 * The configuration and status of an image usage report.
 */
final class ImageUsageReport implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageUsageReport';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_REPORT_ID;
    private static Schema $SCHEMA_RESOURCE_TYPES;
    private static Schema $SCHEMA_ACCOUNT_IDS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_EXPIRATION_TIME;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $imageId The ID of the image that was specified when the report was created.
     * @param ?string $reportId The ID of the report.
     * @param list<\Aws\Services\Ec2\Shape\ImageUsageResourceType>|null $resourceTypes
     * @param list<string>|null $accountIds
     * @param ?string $state The current state of the report. Possible values: available - The report is available to view.
     *        pending - The report is being created and not available to view. error - The report could not be created.
     * @param ?string $stateReason Provides additional details when the report is in an error state.
     * @param ?float $creationTime The date and time when the report was created.
     * @param ?float $expirationTime The date and time when Amazon EC2 will delete the report (30 days after the report was
     *        created).
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $imageId = null,
        public readonly ?string $reportId = null,
        public readonly ?array $resourceTypes = null,
        public readonly ?array $accountIds = null,
        public readonly ?string $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?float $creationTime = null,
        public readonly ?float $expirationTime = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageUsageReport();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_ID = $m[0];
        self::$SCHEMA_REPORT_ID = $m[1];
        self::$SCHEMA_RESOURCE_TYPES = $m[2];
        self::$SCHEMA_ACCOUNT_IDS = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_STATE_REASON = $m[5];
        self::$SCHEMA_CREATION_TIME = $m[6];
        self::$SCHEMA_EXPIRATION_TIME = $m[7];
        self::$SCHEMA_TAGS = $m[8];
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
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 0);
        }
        if (isset($this->reportId)) {
            $serializer->serializeString(self::$SCHEMA_REPORT_ID, $this->reportId, 1);
        }
        if (isset($this->resourceTypes)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_TYPES, $this->resourceTypes, 2);
        }
        if (isset($this->accountIds)) {
            $serializer->serializeList(self::$SCHEMA_ACCOUNT_IDS, $this->accountIds, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 4);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 5);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 6);
        }
        if (isset($this->expirationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION_TIME, $this->expirationTime, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageId,
            1 => $this->reportId,
            2 => $this->resourceTypes,
            3 => $this->accountIds,
            4 => $this->state,
            5 => $this->stateReason,
            6 => $this->creationTime,
            7 => $this->expirationTime,
            8 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageId,
            $this->reportId,
            $this->resourceTypes,
            $this->accountIds,
            $this->state,
            $this->stateReason,
            $this->creationTime,
            $this->expirationTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
