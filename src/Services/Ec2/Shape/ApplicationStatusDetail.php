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
 * Describes the details of an application status check for an instance.
 */
final class ApplicationStatusDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ApplicationStatusDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPLICATION_STATUS_CHECK_ID;
    private static Schema $SCHEMA_CHECK_UPDATE_TIME;
    private static Schema $SCHEMA_AGGREGATION;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_TIME_STAMP;
    private static Schema $SCHEMA_STATUS_SINCE;
    private static Schema $SCHEMA_REASON;

    public readonly ?AggregationStatusEnum $aggregation;
    public readonly ?ApplicationStatusCheckEnum $status;

    /**
     * @param ?string $applicationStatusCheckId The ID of the application status check.
     * @param ?float $checkUpdateTime The date and time when the check was last updated.
     * @param ?AggregationStatusEnum $aggregation The aggregation setting for the application status check. When set to
     *        included, the result of this check contributes to the instance-level application status. When set to excluded,
     * the
     *        check runs independently and does not affect the instance-level status.
     * @param ?ApplicationStatusCheckEnum $status The status of the individual application status check. Possible values:
     *        passed – The check reached its success threshold. failed – The check reached its failure threshold.
     * initializing
     *        – The check is initializing or has not reached a success or failure threshold. insufficient-data – The
     * check does
     *        not have enough data to determine a result. not-applicable – The check does not apply to the instance. This
     * value
     *        reflects the check result and is not affected by aggregation or suppression.
     * @param ?float $statusTimeStamp The date and time of the last status update for this check.
     * @param ?float $statusSince The date and time when the current status started for this check.
     * @param ?ApplicationStatusReason $reason The reason for the current status.
     */
    public function __construct(
        public readonly ?string $applicationStatusCheckId = null,
        public readonly ?float $checkUpdateTime = null,
        AggregationStatusEnum|string|null $aggregation = null,
        ApplicationStatusCheckEnum|string|null $status = null,
        public readonly ?float $statusTimeStamp = null,
        public readonly ?float $statusSince = null,
        public readonly ?ApplicationStatusReason $reason = null
    ) {
        $this->aggregation = $aggregation === null || $aggregation instanceof AggregationStatusEnum ? $aggregation : AggregationStatusEnum::fromValue($aggregation);
        $this->status = $status === null || $status instanceof ApplicationStatusCheckEnum ? $status : ApplicationStatusCheckEnum::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::applicationStatusDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPLICATION_STATUS_CHECK_ID = $m[0];
        self::$SCHEMA_CHECK_UPDATE_TIME = $m[1];
        self::$SCHEMA_AGGREGATION = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_STATUS_TIME_STAMP = $m[4];
        self::$SCHEMA_STATUS_SINCE = $m[5];
        self::$SCHEMA_REASON = $m[6];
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
        if (isset($this->applicationStatusCheckId)) {
            $serializer->serializeString(self::$SCHEMA_APPLICATION_STATUS_CHECK_ID, $this->applicationStatusCheckId, 0);
        }
        if (isset($this->checkUpdateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CHECK_UPDATE_TIME, $this->checkUpdateTime, 1);
        }
        if (isset($this->aggregation)) {
            $serializer->serializeString(self::$SCHEMA_AGGREGATION, $this->aggregation->value, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->statusTimeStamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STATUS_TIME_STAMP, $this->statusTimeStamp, 4);
        }
        if (isset($this->statusSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STATUS_SINCE, $this->statusSince, 5);
        }
        if (isset($this->reason)) {
            $serializer->serializeStruct(self::$SCHEMA_REASON, $this->reason, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->applicationStatusCheckId,
            1 => $this->checkUpdateTime,
            2 => $this->aggregation,
            3 => $this->status,
            4 => $this->statusTimeStamp,
            5 => $this->statusSince,
            6 => $this->reason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->applicationStatusCheckId,
            $this->checkUpdateTime,
            $this->aggregation,
            $this->status,
            $this->statusTimeStamp,
            $this->statusSince,
            $this->reason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
