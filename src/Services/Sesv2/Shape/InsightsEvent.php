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
 * An object containing details about a specific event.
 */
final class InsightsEvent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#InsightsEvent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TIMESTAMP;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_DETAILS;

    public readonly ?EventType $type;

    /**
     * @param ?float $timestamp The timestamp of the event.
     * @param ?EventType $type The type of event: SEND - The send request was successful and SES will attempt to deliver the
     *        message to the recipient’s mail server. (If account-level or global suppression is being used, SES will
     * still count
     *        it as a send, but delivery is suppressed.) DELIVERY - SES successfully delivered the email to the recipient's
     * mail
     *        server. Excludes deliveries to the mailbox simulator, and those from emails addressed to more than one
     * recipient.
     *        BOUNCE - Feedback received for delivery failures. Additional details about the bounce are provided in the
     * Details
     *        object. Excludes bounces from the mailbox simulator, and those from emails addressed to more than one
     * recipient.
     *        COMPLAINT - Complaint received for the email. Additional details about the complaint are provided in the
     * Details
     *        object. This excludes complaints from the mailbox simulator, those originating from your account-level
     * suppression
     *        list (if enabled), and those from emails addressed to more than one recipient. OPEN - Open event for emails
     * including
     *        open trackers. Excludes opens for emails addressed to more than one recipient. CLICK - Click event for emails
     *        including wrapped links. Excludes clicks for emails addressed to more than one recipient.
     * @param ?EventDetails $details Details about bounce or complaint events.
     */
    public function __construct(
        public readonly ?float $timestamp = null,
        EventType|string|null $type = null,
        public readonly ?EventDetails $details = null
    ) {
        $this->type = $type === null || $type instanceof EventType ? $type : EventType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::insightsEvent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TIMESTAMP = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_DETAILS = $m[2];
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
        if (isset($this->timestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TIMESTAMP, $this->timestamp, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 1);
        }
        if (isset($this->details)) {
            $serializer->serializeStruct(self::$SCHEMA_DETAILS, $this->details, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->timestamp,
            1 => $this->type,
            2 => $this->details,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->timestamp,
            $this->type,
            $this->details
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
