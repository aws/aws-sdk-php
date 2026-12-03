<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Retrieve deliverability data for all the campaigns that used a specific domain to send email during a specified time
 * range. This data is available for a domain only if you enabled the Deliverability dashboard.
 */
final class ListDomainDeliverabilityCampaignsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_SUBSCRIBED_DOMAIN;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_PAGE_SIZE;

    /**
     * @param ?float $startDate The first day that you want to obtain deliverability data for.
     * @param ?float $endDate The last day that you want to obtain deliverability data for. This value has to be less than
     *        or equal to 30 days after the value of the StartDate parameter.
     * @param ?string $subscribedDomain The domain to obtain deliverability data for.
     * @param ?string $nextToken A token that’s returned from a previous call to the ListDomainDeliverabilityCampaigns
     *        operation. This token indicates the position of a campaign in the list of campaigns.
     * @param ?int $pageSize The maximum number of results to include in response to a single call to the
     *        ListDomainDeliverabilityCampaigns operation. If the number of results is larger than the number that you
     * specify in
     *        this parameter, the response includes a NextToken element, which you can use to obtain additional results.
     */
    public function __construct(
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?string $subscribedDomain = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $pageSize = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listDomainDeliverabilityCampaignsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_START_DATE = $m[0];
        self::$SCHEMA_END_DATE = $m[1];
        self::$SCHEMA_SUBSCRIBED_DOMAIN = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
        self::$SCHEMA_PAGE_SIZE = $m[4];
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
     * Get the pagination token.
     */
    public function getPaginationToken(): ?string
    {
        return $this->nextToken;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_NEXT_TOKEN, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->pageSize;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_PAGE_SIZE, $pageSize);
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
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 0);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 1);
        }
        if (isset($this->subscribedDomain)) {
            $serializer->serializeString(self::$SCHEMA_SUBSCRIBED_DOMAIN, $this->subscribedDomain, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->startDate,
            1 => $this->endDate,
            2 => $this->subscribedDomain,
            3 => $this->nextToken,
            4 => $this->pageSize,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->startDate,
            $this->endDate,
            $this->subscribedDomain,
            $this->nextToken,
            $this->pageSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
