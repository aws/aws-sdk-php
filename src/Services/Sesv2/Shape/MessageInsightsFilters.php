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
 * An object containing Message Insights filters. If you specify multiple filters, the filters are joined by AND. If you
 * specify multiple values for a filter, the values are joined by OR. Filter values are case-sensitive.
 * FromEmailAddress, Destination, and Subject filters support partial match. A partial match is performed by using the *
 * wildcard character placed at the beginning (suffix match), the end (prefix match) or both ends of the string
 * (contains match). In order to match the literal characters * or \, they must be escaped using the \ character. If no
 * wildcard character is present, an exact match is performed.
 */
final class MessageInsightsFilters implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MessageInsightsFilters';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FROM_EMAIL_ADDRESS;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_ISP;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_LAST_DELIVERY_EVENT;
    private static Schema $SCHEMA_LAST_ENGAGEMENT_EVENT;

    /**
     * @param list<string>|null $fromEmailAddress
     * @param list<string>|null $destination
     * @param list<string>|null $subject
     * @param list<string>|null $isp
     * @param list<string>|null $tenantName
     * @param list<\Aws\Services\Sesv2\Shape\DeliveryEventType>|null $lastDeliveryEvent
     * @param list<\Aws\Services\Sesv2\Shape\EngagementEventType>|null $lastEngagementEvent
     */
    public function __construct(
        public readonly ?array $fromEmailAddress = null,
        public readonly ?array $destination = null,
        public readonly ?array $subject = null,
        public readonly ?array $isp = null,
        public readonly ?array $tenantName = null,
        public readonly ?array $lastDeliveryEvent = null,
        public readonly ?array $lastEngagementEvent = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::messageInsightsFilters();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FROM_EMAIL_ADDRESS = $m[0];
        self::$SCHEMA_DESTINATION = $m[1];
        self::$SCHEMA_SUBJECT = $m[2];
        self::$SCHEMA_ISP = $m[3];
        self::$SCHEMA_TENANT_NAME = $m[4];
        self::$SCHEMA_LAST_DELIVERY_EVENT = $m[5];
        self::$SCHEMA_LAST_ENGAGEMENT_EVENT = $m[6];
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
        if (isset($this->fromEmailAddress)) {
            $serializer->serializeList(self::$SCHEMA_FROM_EMAIL_ADDRESS, $this->fromEmailAddress, 0);
        }
        if (isset($this->destination)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATION, $this->destination, 1);
        }
        if (isset($this->subject)) {
            $serializer->serializeList(self::$SCHEMA_SUBJECT, $this->subject, 2);
        }
        if (isset($this->isp)) {
            $serializer->serializeList(self::$SCHEMA_ISP, $this->isp, 3);
        }
        if (isset($this->tenantName)) {
            $serializer->serializeList(self::$SCHEMA_TENANT_NAME, $this->tenantName, 4);
        }
        if (isset($this->lastDeliveryEvent)) {
            $serializer->serializeList(self::$SCHEMA_LAST_DELIVERY_EVENT, $this->lastDeliveryEvent, 5);
        }
        if (isset($this->lastEngagementEvent)) {
            $serializer->serializeList(self::$SCHEMA_LAST_ENGAGEMENT_EVENT, $this->lastEngagementEvent, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fromEmailAddress,
            1 => $this->destination,
            2 => $this->subject,
            3 => $this->isp,
            4 => $this->tenantName,
            5 => $this->lastDeliveryEvent,
            6 => $this->lastEngagementEvent,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fromEmailAddress,
            $this->destination,
            $this->subject,
            $this->isp,
            $this->tenantName,
            $this->lastDeliveryEvent,
            $this->lastEngagementEvent
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
