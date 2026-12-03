<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * An email's insights contain metadata and delivery information about a specific email.
 */
final class EmailInsights implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailInsights';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_ISP;
    private static Schema $SCHEMA_EVENTS;

    /**
     * @param ?string $destination The recipient of the email.
     * @param ?string $isp The recipient's ISP (e.g., Gmail, Yahoo, etc.).
     * @param list<\Aws\Services\Sesv2\Shape\InsightsEvent>|null $events
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $destination = null,
        public readonly ?string $isp = null,
        public readonly ?array $events = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::emailInsights();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION = $m[0];
        self::$SCHEMA_ISP = $m[1];
        self::$SCHEMA_EVENTS = $m[2];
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
        if (isset($this->destination)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION, $this->destination, 0);
        }
        if (isset($this->isp)) {
            $serializer->serializeString(self::$SCHEMA_ISP, $this->isp, 1);
        }
        if (isset($this->events)) {
            $serializer->serializeList(self::$SCHEMA_EVENTS, $this->events, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destination,
            1 => $this->isp,
            2 => $this->events,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destination,
            $this->isp,
            $this->events
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
