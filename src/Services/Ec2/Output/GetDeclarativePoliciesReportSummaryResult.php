<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDeclarativePoliciesReportSummaryResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetDeclarativePoliciesReportSummaryResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPORT_ID;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_PREFIX;
    private static Schema $SCHEMA_TARGET_ID;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_NUMBER_OF_ACCOUNTS;
    private static Schema $SCHEMA_NUMBER_OF_FAILED_ACCOUNTS;
    private static Schema $SCHEMA_ATTRIBUTE_SUMMARIES;

    /**
     * @param ?string $reportId The ID of the report.
     * @param ?string $s3Bucket The name of the Amazon S3 bucket where the report is located.
     * @param ?string $s3Prefix The prefix for your S3 object.
     * @param ?string $targetId The root ID, organizational unit ID, or account ID. Format: For root: r-ab12 For OU:
     *        ou-ab12-cdef1234 For account: 123456789012
     * @param ?float $startTime The time when the report generation started.
     * @param ?float $endTime The time when the report generation ended.
     * @param ?int $numberOfAccounts The total number of accounts associated with the specified targetId.
     * @param ?int $numberOfFailedAccounts The number of accounts where attributes could not be retrieved in any Region.
     * @param list<\Aws\Services\Ec2\Shape\AttributeSummary>|null $attributeSummaries
     */
    public function __construct(
        public readonly ?string $reportId = null,
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Prefix = null,
        public readonly ?string $targetId = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        public readonly ?int $numberOfAccounts = null,
        public readonly ?int $numberOfFailedAccounts = null,
        public readonly ?array $attributeSummaries = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDeclarativePoliciesReportSummaryResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPORT_ID = $m[0];
        self::$SCHEMA_S3_BUCKET = $m[1];
        self::$SCHEMA_S3_PREFIX = $m[2];
        self::$SCHEMA_TARGET_ID = $m[3];
        self::$SCHEMA_START_TIME = $m[4];
        self::$SCHEMA_END_TIME = $m[5];
        self::$SCHEMA_NUMBER_OF_ACCOUNTS = $m[6];
        self::$SCHEMA_NUMBER_OF_FAILED_ACCOUNTS = $m[7];
        self::$SCHEMA_ATTRIBUTE_SUMMARIES = $m[8];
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
        if (isset($this->numberOfAccounts)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_ACCOUNTS, $this->numberOfAccounts, 6);
        }
        if (isset($this->numberOfFailedAccounts)) {
            $serializer->serializeInteger(self::$SCHEMA_NUMBER_OF_FAILED_ACCOUNTS, $this->numberOfFailedAccounts, 7);
        }
        if (isset($this->attributeSummaries)) {
            $serializer->serializeList(self::$SCHEMA_ATTRIBUTE_SUMMARIES, $this->attributeSummaries, 8);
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
            6 => $this->numberOfAccounts,
            7 => $this->numberOfFailedAccounts,
            8 => $this->attributeSummaries,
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
            $this->numberOfAccounts,
            $this->numberOfFailedAccounts,
            $this->attributeSummaries
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
