<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DeliverabilityDashboardAccountStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * An object that shows the status of the Deliverability dashboard.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDeliverabilityDashboardOptionsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DASHBOARD_ENABLED;
    private static Schema $SCHEMA_SUBSCRIPTION_EXPIRY_DATE;
    private static Schema $SCHEMA_ACCOUNT_STATUS;
    private static Schema $SCHEMA_ACTIVE_SUBSCRIBED_DOMAINS;
    private static Schema $SCHEMA_PENDING_EXPIRATION_SUBSCRIBED_DOMAINS;

    public readonly bool $dashboardEnabled;
    public readonly ?DeliverabilityDashboardAccountStatus $accountStatus;

    /**
     * @param ?bool $dashboardEnabled Specifies whether the Deliverability dashboard is enabled. If this value is true, the
     *        dashboard is enabled.
     * @param ?float $subscriptionExpiryDate The date when your current subscription to the Deliverability dashboard is
     *        scheduled to expire, if your subscription is scheduled to expire at the end of the current calendar month.
     * This value
     *        is null if you have an active subscription that isn’t due to expire at the end of the month.
     * @param ?DeliverabilityDashboardAccountStatus $accountStatus The current status of your Deliverability dashboard
     *        subscription. If this value is PENDING_EXPIRATION, your subscription is scheduled to expire at the end of the
     * current
     *        calendar month.
     * @param list<\Aws\Services\Sesv2\Shape\DomainDeliverabilityTrackingOption>|null $activeSubscribedDomains
     * @param list<\Aws\Services\Sesv2\Shape\DomainDeliverabilityTrackingOption>|null $pendingExpirationSubscribedDomains
     */
    public function __construct(
        ?bool $dashboardEnabled = null,
        public readonly ?float $subscriptionExpiryDate = null,
        DeliverabilityDashboardAccountStatus|string|null $accountStatus = null,
        public readonly ?array $activeSubscribedDomains = null,
        public readonly ?array $pendingExpirationSubscribedDomains = null
    ) {
        $this->dashboardEnabled = $dashboardEnabled ?? false;
        $this->accountStatus = $accountStatus === null || $accountStatus instanceof DeliverabilityDashboardAccountStatus ? $accountStatus : DeliverabilityDashboardAccountStatus::fromValue($accountStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDeliverabilityDashboardOptionsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DASHBOARD_ENABLED = $m[0];
        self::$SCHEMA_SUBSCRIPTION_EXPIRY_DATE = $m[1];
        self::$SCHEMA_ACCOUNT_STATUS = $m[2];
        self::$SCHEMA_ACTIVE_SUBSCRIBED_DOMAINS = $m[3];
        self::$SCHEMA_PENDING_EXPIRATION_SUBSCRIBED_DOMAINS = $m[4];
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
        $serializer->serializeBoolean(self::$SCHEMA_DASHBOARD_ENABLED, $this->dashboardEnabled, 0);
        if (isset($this->subscriptionExpiryDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SUBSCRIPTION_EXPIRY_DATE, $this->subscriptionExpiryDate, 1);
        }
        if (isset($this->accountStatus)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_STATUS, $this->accountStatus->value, 2);
        }
        if (isset($this->activeSubscribedDomains)) {
            $serializer->serializeList(self::$SCHEMA_ACTIVE_SUBSCRIBED_DOMAINS, $this->activeSubscribedDomains, 3);
        }
        if (isset($this->pendingExpirationSubscribedDomains)) {
            $serializer->serializeList(self::$SCHEMA_PENDING_EXPIRATION_SUBSCRIBED_DOMAINS, $this->pendingExpirationSubscribedDomains, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dashboardEnabled,
            1 => $this->subscriptionExpiryDate,
            2 => $this->accountStatus,
            3 => $this->activeSubscribedDomains,
            4 => $this->pendingExpirationSubscribedDomains,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dashboardEnabled,
            $this->subscriptionExpiryDate,
            $this->accountStatus,
            $this->activeSubscribedDomains,
            $this->pendingExpirationSubscribedDomains
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
