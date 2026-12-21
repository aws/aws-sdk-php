<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\HealthStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * The health of your account.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetHealthResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetHealthResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_VITALS;
    private static Schema $SCHEMA_SCORE;
    private static Schema $SCHEMA_LAST_UPDATED_TIMESTAMP;

    public readonly ?HealthStatus $status;

    /**
     * @param ?HealthStatus $status The account health status. Amazon SES returns HEALTHY, INFO, WARNING, or
     *        INSUFFICIENT_DATA.
     * @param list<\Aws\Services\Sesv2\Shape\HealthVital>|null $vitals
     * @param ?int $score The health score, out of 100. It is the sum of the vitals' scores, and the vitals' MaxScore values
     *        add up to 100 when fully scored. Absent when Amazon SES has no account health score to report.
     * @param ?float $lastUpdatedTimestamp The time when Amazon SES last updated the health of the account.
     */
    public function __construct(
        HealthStatus|string|null $status = null,
        public readonly ?array $vitals = null,
        public readonly ?int $score = null,
        public readonly ?float $lastUpdatedTimestamp = null
    ) {
        $this->status = $status === null || $status instanceof HealthStatus ? $status : HealthStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getHealthResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS = $m[0];
        self::$SCHEMA_VITALS = $m[1];
        self::$SCHEMA_SCORE = $m[2];
        self::$SCHEMA_LAST_UPDATED_TIMESTAMP = $m[3];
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
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 0);
        }
        if (isset($this->vitals)) {
            $serializer->serializeList(self::$SCHEMA_VITALS, $this->vitals, 1);
        }
        if (isset($this->score)) {
            $serializer->serializeInteger(self::$SCHEMA_SCORE, $this->score, 2);
        }
        if (isset($this->lastUpdatedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATED_TIMESTAMP, $this->lastUpdatedTimestamp, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->status,
            1 => $this->vitals,
            2 => $this->score,
            3 => $this->lastUpdatedTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->status,
            $this->vitals,
            $this->score,
            $this->lastUpdatedTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
