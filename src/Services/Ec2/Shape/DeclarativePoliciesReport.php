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
 * Describes the metadata of the account status report.
 */
final class DeclarativePoliciesReport implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeclarativePoliciesReport';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPORT_ID;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_PREFIX;
    private static Schema $SCHEMA_TARGET_ID;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?ReportState $status;

    /**
     * @param ?string $reportId The ID of the report.
     * @param ?string $s3Bucket The name of the Amazon S3 bucket where the report is located.
     * @param ?string $s3Prefix The prefix for your S3 object.
     * @param ?string $targetId The root ID, organizational unit ID, or account ID. Format: For root: r-ab12 For OU:
     *        ou-ab12-cdef1234 For account: 123456789012
     * @param ?float $startTime The time when the report generation started.
     * @param ?float $endTime The time when the report generation ended.
     * @param ?ReportState $status The current status of the report.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $reportId = null,
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Prefix = null,
        public readonly ?string $targetId = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        ReportState|string|null $status = null,
        public readonly ?array $tags = null
    ) {
        $this->status = $status === null || $status instanceof ReportState ? $status : ReportState::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::declarativePoliciesReport();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPORT_ID = $m[0];
        self::$SCHEMA_S3_BUCKET = $m[1];
        self::$SCHEMA_S3_PREFIX = $m[2];
        self::$SCHEMA_TARGET_ID = $m[3];
        self::$SCHEMA_START_TIME = $m[4];
        self::$SCHEMA_END_TIME = $m[5];
        self::$SCHEMA_STATUS = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->reportId)) {
            $serializer->serializeString(self::$SCHEMA_REPORT_ID, $this->reportId, 0);
        }
        if (isset($this->s3Bucket)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET, $this->s3Bucket, 1);
        }
        if (isset($this->s3Prefix)) {
            $serializer->serializeString(self::$SCHEMA_S3_PREFIX, $this->s3Prefix, 2);
        }
        if (isset($this->targetId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ID, $this->targetId, 3);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 4);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 5);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reportId,
            1 => $this->s3Bucket,
            2 => $this->s3Prefix,
            3 => $this->targetId,
            4 => $this->startTime,
            5 => $this->endTime,
            6 => $this->status,
            7 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reportId,
            $this->s3Bucket,
            $this->s3Prefix,
            $this->targetId,
            $this->startTime,
            $this->endTime,
            $this->status,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
