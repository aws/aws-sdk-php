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
 * Provides a summary of the performance status check results for an instance.
 */
final class PerformanceStatusSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PerformanceStatusSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_IMPAIRED_SINCE;
    private static Schema $SCHEMA_REMEDIATION;

    public readonly ?SummaryStatus $status;

    /**
     * @param ?SummaryStatus $status The current status.
     * @param ?float $impairedSince The date and time when the performance status became impaired.
     * @param ?string $remediation The recommended action to remediate the impaired instance, if one is available. This
     *        value is returned only when the instance is impaired.
     */
    public function __construct(
        SummaryStatus|string|null $status = null,
        public readonly ?float $impairedSince = null,
        public readonly ?string $remediation = null
    ) {
        $this->status = $status === null || $status instanceof SummaryStatus ? $status : SummaryStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::performanceStatusSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS = $m[0];
        self::$SCHEMA_IMPAIRED_SINCE = $m[1];
        self::$SCHEMA_REMEDIATION = $m[2];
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
        if (isset($this->impairedSince)) {
            $serializer->serializeTimestamp(self::$SCHEMA_IMPAIRED_SINCE, $this->impairedSince, 1);
        }
        if (isset($this->remediation)) {
            $serializer->serializeString(self::$SCHEMA_REMEDIATION, $this->remediation, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->status,
            1 => $this->impairedSince,
            2 => $this->remediation,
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
            $this->impairedSince,
            $this->remediation
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
