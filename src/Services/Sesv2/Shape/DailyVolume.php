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
 * An object that contains information about the volume of email sent on each day of the analysis period.
 */
final class DailyVolume implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DailyVolume';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_VOLUME_STATISTICS;
    private static Schema $SCHEMA_DOMAIN_ISP_PLACEMENTS;

    /**
     * @param ?float $startDate The date that the DailyVolume metrics apply to, in Unix time.
     * @param ?VolumeStatistics $volumeStatistics An object that contains inbox placement metrics for a specific day in the
     *        analysis period.
     * @param list<\Aws\Services\Sesv2\Shape\DomainIspPlacement>|null $domainIspPlacements
     */
    public function __construct(
        public readonly ?float $startDate = null,
        public readonly ?VolumeStatistics $volumeStatistics = null,
        public readonly ?array $domainIspPlacements = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dailyVolume();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_START_DATE = $m[0];
        self::$SCHEMA_VOLUME_STATISTICS = $m[1];
        self::$SCHEMA_DOMAIN_ISP_PLACEMENTS = $m[2];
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
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 0);
        }
        if (isset($this->volumeStatistics)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME_STATISTICS, $this->volumeStatistics, 1);
        }
        if (isset($this->domainIspPlacements)) {
            $serializer->serializeList(self::$SCHEMA_DOMAIN_ISP_PLACEMENTS, $this->domainIspPlacements, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->startDate,
            1 => $this->volumeStatistics,
            2 => $this->domainIspPlacements,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->startDate,
            $this->volumeStatistics,
            $this->domainIspPlacements
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
