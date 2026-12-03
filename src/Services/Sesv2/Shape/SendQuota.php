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
 * An object that contains information about the per-day and per-second sending limits for your Amazon SES account in
 * the current Amazon Web Services Region.
 */
final class SendQuota implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SendQuota';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAX24_HOUR_SEND;
    private static Schema $SCHEMA_MAX_SEND_RATE;
    private static Schema $SCHEMA_SENT_LAST24_HOURS;

    public readonly float $max24HourSend;
    public readonly float $maxSendRate;
    public readonly float $sentLast24Hours;

    /**
     * @param ?float $max24HourSend The maximum number of emails that you can send in the current Amazon Web Services Region
     *        over a 24-hour period. A value of -1 signifies an unlimited quota. (This value is also referred to as your
     * sending
     *        quota.)
     * @param ?float $maxSendRate The maximum number of emails that you can send per second in the current Amazon Web
     *        Services Region. This value is also called your maximum sending rate or your maximum TPS (transactions per
     * second)
     *        rate.
     * @param ?float $sentLast24Hours The number of emails sent from your Amazon SES account in the current Amazon Web
     *        Services Region over the past 24 hours.
     */
    public function __construct(
        ?float $max24HourSend = null,
        ?float $maxSendRate = null,
        ?float $sentLast24Hours = null
    ) {
        $this->max24HourSend = $max24HourSend ?? 0.0;
        $this->maxSendRate = $maxSendRate ?? 0.0;
        $this->sentLast24Hours = $sentLast24Hours ?? 0.0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sendQuota();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAX24_HOUR_SEND = $m[0];
        self::$SCHEMA_MAX_SEND_RATE = $m[1];
        self::$SCHEMA_SENT_LAST24_HOURS = $m[2];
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
        $serializer->serializeFloat(self::$SCHEMA_MAX24_HOUR_SEND, $this->max24HourSend, 0);
        $serializer->serializeFloat(self::$SCHEMA_MAX_SEND_RATE, $this->maxSendRate, 1);
        $serializer->serializeFloat(self::$SCHEMA_SENT_LAST24_HOURS, $this->sentLast24Hours, 2);
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->max24HourSend,
            1 => $this->maxSendRate,
            2 => $this->sentLast24Hours,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->max24HourSend,
            $this->maxSendRate,
            $this->sentLast24Hours
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
