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
 * Describes a health check path for an application status check request.
 */
final class HealthCheckPathRequestObject implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HealthCheckPathRequestObject';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE;
    private static Schema $SCHEMA_DESTINATIONS;

    /**
     * @param ?HealthCheckPathSourceRequestObject $source The source for the health check path.
     * @param list<\Aws\Services\Ec2\Shape\HealthCheckPathDestinationRequestObject>|null $destinations
     */
    public function __construct(
        public readonly ?HealthCheckPathSourceRequestObject $source = null,
        public readonly ?array $destinations = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::healthCheckPathRequestObject();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE = $m[0];
        self::$SCHEMA_DESTINATIONS = $m[1];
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
        if (isset($this->source)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE, $this->source, 0);
        }
        if (isset($this->destinations)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATIONS, $this->destinations, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->source,
            1 => $this->destinations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->source,
            $this->destinations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
