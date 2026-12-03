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
 * A summary that describes the suppressed email address.
 */
final class SuppressedDestinationSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressedDestinationSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_ADDRESS;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_LAST_UPDATE_TIME;

    public readonly ?SuppressionListReason $reason;

    /**
     * @param ?string $emailAddress The email address that's on the suppression list for your account or for a specific
     *        tenant.
     * @param ?SuppressionListReason $reason The reason that the address was added to the suppression list for your account
     *        or for a specific tenant.
     * @param ?float $lastUpdateTime The date and time when the suppressed destination was last updated, shown in Unix time
     *        format.
     */
    public function __construct(
        public readonly ?string $emailAddress = null,
        SuppressionListReason|string|null $reason = null,
        public readonly ?float $lastUpdateTime = null
    ) {
        $this->reason = $reason === null || $reason instanceof SuppressionListReason ? $reason : SuppressionListReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::suppressedDestinationSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_ADDRESS = $m[0];
        self::$SCHEMA_REASON = $m[1];
        self::$SCHEMA_LAST_UPDATE_TIME = $m[2];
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
        if (isset($this->emailAddress)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_ADDRESS, $this->emailAddress, 0);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason->value, 1);
        }
        if (isset($this->lastUpdateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATE_TIME, $this->lastUpdateTime, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailAddress,
            1 => $this->reason,
            2 => $this->lastUpdateTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->emailAddress,
            $this->reason,
            $this->lastUpdateTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
