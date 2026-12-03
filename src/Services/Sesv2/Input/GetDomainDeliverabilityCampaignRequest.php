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
 * Retrieve all the deliverability data for a specific campaign. This data is available for a campaign only if the
 * campaign sent email by using a domain that the Deliverability dashboard is enabled for
 * (PutDeliverabilityDashboardOption operation).
 */
final class GetDomainDeliverabilityCampaignRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetDomainDeliverabilityCampaignRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAMPAIGN_ID;

    /**
     * @param ?string $campaignId The unique identifier for the campaign. The Deliverability dashboard automatically
     *        generates and assigns this identifier to a campaign.
     */
    public function __construct(
        public readonly ?string $campaignId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDomainDeliverabilityCampaignRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAMPAIGN_ID = $m[0];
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
        if (isset($this->campaignId)) {
            $serializer->serializeString(self::$SCHEMA_CAMPAIGN_ID, $this->campaignId, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->campaignId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->campaignId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
