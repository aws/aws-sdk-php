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
 * An object that contains information about the Deliverability dashboard subscription for a verified domain that you
 * use to send email and currently has an active Deliverability dashboard subscription. If a Deliverability dashboard
 * subscription is active for a domain, you gain access to reputation, inbox placement, and other metrics for the
 * domain.
 */
final class DomainDeliverabilityTrackingOption implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DomainDeliverabilityTrackingOption';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DOMAIN;
    private static Schema $SCHEMA_SUBSCRIPTION_START_DATE;
    private static Schema $SCHEMA_INBOX_PLACEMENT_TRACKING_OPTION;

    /**
     * @param ?string $domain A verified domain that’s associated with your Amazon Web Services account and currently has
     *        an active Deliverability dashboard subscription.
     * @param ?float $subscriptionStartDate The date when you enabled the Deliverability dashboard for the domain.
     * @param ?InboxPlacementTrackingOption $inboxPlacementTrackingOption An object that contains information about the
     *        inbox placement data settings for the domain.
     */
    public function __construct(
        public readonly ?string $domain = null,
        public readonly ?float $subscriptionStartDate = null,
        public readonly ?InboxPlacementTrackingOption $inboxPlacementTrackingOption = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::domainDeliverabilityTrackingOption();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DOMAIN = $m[0];
        self::$SCHEMA_SUBSCRIPTION_START_DATE = $m[1];
        self::$SCHEMA_INBOX_PLACEMENT_TRACKING_OPTION = $m[2];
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
        if (isset($this->subscriptionStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SUBSCRIPTION_START_DATE, $this->subscriptionStartDate, 1);
        }
        if (isset($this->inboxPlacementTrackingOption)) {
            $serializer->serializeStruct(self::$SCHEMA_INBOX_PLACEMENT_TRACKING_OPTION, $this->inboxPlacementTrackingOption, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->domain,
            1 => $this->subscriptionStartDate,
            2 => $this->inboxPlacementTrackingOption,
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
            $this->subscriptionStartDate,
            $this->inboxPlacementTrackingOption
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
