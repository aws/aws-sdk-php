<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An assessment of one aspect of email deliverability. READINESS covers your sending setup, DELIVERY covers whether
 * messages reach recipients' mail servers, and ENGAGEMENT covers how recipients respond to your messages.
 */
final class HealthVital implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#HealthVital';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VITAL_NAME;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_ISSUES;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_SCORE;
    private static Schema $SCHEMA_MAX_SCORE;

    public readonly ?HealthVitalName $vitalName;
    public readonly ?HealthStatus $status;
    public readonly ?HealthStatusReason $reason;

    /**
     * @param ?HealthVitalName $vitalName The name of the vital: READINESS, DELIVERY, or ENGAGEMENT.
     * @param ?HealthStatus $status The status of the vital. Amazon SES returns HEALTHY, WARNING, or INSUFFICIENT_DATA.
     * @param list<\Aws\Services\Sesv2\Shape\HealthIssue>|null $issues
     * @param ?HealthStatusReason $reason When present, explains why the vital has the status INSUFFICIENT_DATA.
     * @param ?int $score The current score for this vital. Absent when Status is INSUFFICIENT_DATA.
     * @param ?int $maxScore The maximum possible score for this vital. For a scored vital, the difference between MaxScore
     *        and Score is the total points deducted by its issues.
     */
    public function __construct(
        HealthVitalName|string|null $vitalName = null,
        HealthStatus|string|null $status = null,
        public readonly ?array $issues = null,
        HealthStatusReason|string|null $reason = null,
        public readonly ?int $score = null,
        public readonly ?int $maxScore = null
    ) {
        $this->vitalName = $vitalName === null || $vitalName instanceof HealthVitalName ? $vitalName : HealthVitalName::fromValue($vitalName);
        $this->status = $status === null || $status instanceof HealthStatus ? $status : HealthStatus::fromValue($status);
        $this->reason = $reason === null || $reason instanceof HealthStatusReason ? $reason : HealthStatusReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::healthVital();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VITAL_NAME = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_ISSUES = $m[2];
        self::$SCHEMA_REASON = $m[3];
        self::$SCHEMA_SCORE = $m[4];
        self::$SCHEMA_MAX_SCORE = $m[5];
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
        if (isset($this->vitalName)) {
            $serializer->serializeString(self::$SCHEMA_VITAL_NAME, $this->vitalName->value, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->issues)) {
            $serializer->serializeList(self::$SCHEMA_ISSUES, $this->issues, 2);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason->value, 3);
        }
        if (isset($this->score)) {
            $serializer->serializeInteger(self::$SCHEMA_SCORE, $this->score, 4);
        }
        if (isset($this->maxScore)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SCORE, $this->maxScore, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vitalName,
            1 => $this->status,
            2 => $this->issues,
            3 => $this->reason,
            4 => $this->score,
            5 => $this->maxScore,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vitalName,
            $this->status,
            $this->issues,
            $this->reason,
            $this->score,
            $this->maxScore
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
