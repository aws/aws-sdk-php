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
 * An object that contains information about a blacklisting event that impacts one of the dedicated IP addresses that is
 * associated with your account.
 */
final class BlacklistEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#BlacklistEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RBL_NAME;
    private static Schema $SCHEMA_LISTING_TIME;
    private static Schema $SCHEMA_DESCRIPTION;

    /**
     * @param ?string $rblName The name of the blacklist that the IP address appears on.
     * @param ?float $listingTime The time when the blacklisting event occurred.
     * @param ?string $description Additional information about the blacklisting event, as provided by the blacklist
     *        maintainer.
     */
    public function __construct(
        public readonly ?string $rblName = null,
        public readonly ?float $listingTime = null,
        public readonly ?string $description = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::blacklistEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RBL_NAME = $m[0];
        self::$SCHEMA_LISTING_TIME = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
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
        if (isset($this->rblName)) {
            $serializer->serializeString(self::$SCHEMA_RBL_NAME, $this->rblName, 0);
        }
        if (isset($this->listingTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LISTING_TIME, $this->listingTime, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->rblName,
            1 => $this->listingTime,
            2 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->rblName,
            $this->listingTime,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
