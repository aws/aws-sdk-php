<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * An array of objects that provide deliverability data for all the campaigns that used a specific domain to send email
 * during a specified time range. This data is available for a domain only if you enabled the Deliverability dashboard
 * for the domain.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ListDomainDeliverabilityCampaignsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DOMAIN_DELIVERABILITY_CAMPAIGNS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\DomainDeliverabilityCampaign>|null $domainDeliverabilityCampaigns
     * @param ?string $nextToken A token that’s returned from a previous call to the ListDomainDeliverabilityCampaigns
     *        operation. This token indicates the position of the campaign in the list of campaigns.
     */
    public function __construct(
        public readonly ?array $domainDeliverabilityCampaigns = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listDomainDeliverabilityCampaignsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DOMAIN_DELIVERABILITY_CAMPAIGNS = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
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
        if (isset($this->domainDeliverabilityCampaigns)) {
            $serializer->serializeList(self::$SCHEMA_DOMAIN_DELIVERABILITY_CAMPAIGNS, $this->domainDeliverabilityCampaigns, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->domainDeliverabilityCampaigns,
            1 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->domainDeliverabilityCampaigns,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
