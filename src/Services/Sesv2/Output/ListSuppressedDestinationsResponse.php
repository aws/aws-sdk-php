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
 * A list of suppressed email addresses.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ListSuppressedDestinationsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListSuppressedDestinationsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPRESSED_DESTINATION_SUMMARIES;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Sesv2\Shape\SuppressedDestinationSummary>|null $suppressedDestinationSummaries
     * @param ?string $nextToken A token that indicates that there are additional email addresses on the suppression list
     *        for your account or for the specified tenant. To view additional suppressed addresses, issue another request
     * to
     *        ListSuppressedDestinations, and pass this token in the NextToken parameter.
     */
    public function __construct(
        public readonly ?array $suppressedDestinationSummaries = null,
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
        $s = Schemas::listSuppressedDestinationsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPRESSED_DESTINATION_SUMMARIES = $m[0];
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
        if (isset($this->suppressedDestinationSummaries)) {
            $serializer->serializeList(self::$SCHEMA_SUPPRESSED_DESTINATION_SUMMARIES, $this->suppressedDestinationSummaries, 0);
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
            0 => $this->suppressedDestinationSummaries,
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
            $this->suppressedDestinationSummaries,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
