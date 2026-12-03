<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Enable or disable the Deliverability dashboard. When you enable the Deliverability dashboard, you gain access to
 * reputation, deliverability, and other metrics for the domains that you use to send email using Amazon SES API v2. You
 * also gain the ability to perform predictive inbox placement tests. When you use the Deliverability dashboard, you pay
 * a monthly subscription charge, in addition to any other fees that you accrue by using Amazon SES and other Amazon Web
 * Services services. For more information about the features and cost of a Deliverability dashboard subscription, see
 * Amazon Pinpoint Pricing.
 */
final class PutDeliverabilityDashboardOptionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutDeliverabilityDashboardOptionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DASHBOARD_ENABLED;
    private static Schema $SCHEMA_SUBSCRIBED_DOMAINS;

    /**
     * @param ?bool $dashboardEnabled Specifies whether to enable the Deliverability dashboard. To enable the dashboard, set
     *        this value to true.
     * @param list<\Aws\Services\Sesv2\Shape\DomainDeliverabilityTrackingOption>|null $subscribedDomains
     */
    public function __construct(
        public readonly ?bool $dashboardEnabled = null,
        public readonly ?array $subscribedDomains = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putDeliverabilityDashboardOptionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DASHBOARD_ENABLED = $m[0];
        self::$SCHEMA_SUBSCRIBED_DOMAINS = $m[1];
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
        if (isset($this->dashboardEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_DASHBOARD_ENABLED, $this->dashboardEnabled, 0);
        }
        if (isset($this->subscribedDomains)) {
            $serializer->serializeList(self::$SCHEMA_SUBSCRIBED_DOMAINS, $this->subscribedDomains, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dashboardEnabled,
            1 => $this->subscribedDomains,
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
            $this->subscribedDomains
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
