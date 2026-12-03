<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\OverallVolume;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * An object that includes statistics that are related to the domain that you specified.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDomainStatisticsReportResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetDomainStatisticsReportResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OVERALL_VOLUME;
    private static Schema $SCHEMA_DAILY_VOLUMES;

    /**
     * @param ?OverallVolume $overallVolume An object that contains deliverability metrics for the domain that you
     *        specified. The data in this object is a summary of all of the data that was collected from the StartDate to
     * the
     *        EndDate.
     * @param list<\Aws\Services\Sesv2\Shape\DailyVolume>|null $dailyVolumes
     */
    public function __construct(
        public readonly ?OverallVolume $overallVolume = null,
        public readonly ?array $dailyVolumes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDomainStatisticsReportResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OVERALL_VOLUME = $m[0];
        self::$SCHEMA_DAILY_VOLUMES = $m[1];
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
        if (isset($this->overallVolume)) {
            $serializer->serializeStruct(self::$SCHEMA_OVERALL_VOLUME, $this->overallVolume, 0);
        }
        if (isset($this->dailyVolumes)) {
            $serializer->serializeList(self::$SCHEMA_DAILY_VOLUMES, $this->dailyVolumes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->overallVolume,
            1 => $this->dailyVolumes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->overallVolume,
            $this->dailyVolumes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
