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
 * An object that contains information about email that was sent from the selected domain.
 */
final class OverallVolume implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#OverallVolume';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_STATISTICS;
    private static Schema $SCHEMA_READ_RATE_PERCENT;
    private static Schema $SCHEMA_DOMAIN_ISP_PLACEMENTS;

    /**
     * @param ?VolumeStatistics $volumeStatistics An object that contains information about the numbers of messages that
     *        arrived in recipients' inboxes and junk mail folders.
     * @param ?float $readRatePercent The percentage of emails that were sent from the domain that were read by their
     *        recipients.
     * @param list<\Aws\Services\Sesv2\Shape\DomainIspPlacement>|null $domainIspPlacements
     */
    public function __construct(
        public readonly ?VolumeStatistics $volumeStatistics = null,
        public readonly ?float $readRatePercent = null,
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
        $s = Schemas::overallVolume();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_STATISTICS = $m[0];
        self::$SCHEMA_READ_RATE_PERCENT = $m[1];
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
        if (isset($this->volumeStatistics)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME_STATISTICS, $this->volumeStatistics, 0);
        }
        if (isset($this->readRatePercent)) {
            $serializer->serializeFloat(self::$SCHEMA_READ_RATE_PERCENT, $this->readRatePercent, 1);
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
            0 => $this->volumeStatistics,
            1 => $this->readRatePercent,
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
            $this->volumeStatistics,
            $this->readRatePercent,
            $this->domainIspPlacements
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
