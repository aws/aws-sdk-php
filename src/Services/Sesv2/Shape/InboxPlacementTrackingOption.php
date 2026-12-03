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
 * An object that contains information about the inbox placement data settings for a verified domain that’s associated
 * with your Amazon Web Services account. This data is available only if you enabled the Deliverability dashboard for
 * the domain.
 */
final class InboxPlacementTrackingOption implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#InboxPlacementTrackingOption';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GLOBAL;
    private static Schema $SCHEMA_TRACKED_ISPS;

    public readonly bool $global;

    /**
     * @param ?bool $global Specifies whether inbox placement data is being tracked for the domain.
     * @param list<string>|null $trackedIsps
     */
    public function __construct(
        ?bool $global = null,
        public readonly ?array $trackedIsps = null
    ) {
        $this->global = $global ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::inboxPlacementTrackingOption();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GLOBAL = $m[0];
        self::$SCHEMA_TRACKED_ISPS = $m[1];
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
        $serializer->serializeBoolean(self::$SCHEMA_GLOBAL, $this->global, 0);
        if (isset($this->trackedIsps)) {
            $serializer->serializeList(self::$SCHEMA_TRACKED_ISPS, $this->trackedIsps, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->global,
            1 => $this->trackedIsps,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->global,
            $this->trackedIsps
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
