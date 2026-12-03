<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to obtain deliverability metrics for a domain.
 */
final class GetDomainStatisticsReportRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetDomainStatisticsReportRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DOMAIN;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;

    /**
     * @param ?string $domain The domain that you want to obtain deliverability metrics for.
     * @param ?float $startDate The first day (in Unix time) that you want to obtain domain deliverability metrics for.
     * @param ?float $endDate The last day (in Unix time) that you want to obtain domain deliverability metrics for. The
     *        EndDate that you specify has to be less than or equal to 30 days after the StartDate.
     */
    public function __construct(
        public readonly ?string $domain = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDomainStatisticsReportRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DOMAIN = $m[0];
        self::$SCHEMA_START_DATE = $m[1];
        self::$SCHEMA_END_DATE = $m[2];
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
        if (isset($this->domain)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN, $this->domain, 0);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 1);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->domain,
            1 => $this->startDate,
            2 => $this->endDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->domain,
            $this->startDate,
            $this->endDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
