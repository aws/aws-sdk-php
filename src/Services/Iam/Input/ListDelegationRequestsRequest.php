<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ListDelegationRequestsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ListDelegationRequestsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_MAX_ITEMS;

    /**
     * @param ?string $ownerId The owner ID to filter delegation requests by.
     * @param ?string $marker Use this parameter only when paginating results and only after you receive a response
     *        indicating that the results are truncated. Set it to the value of the Marker element in the response that you
     *        received to indicate where the next call should start.
     * @param ?int $maxItems Use this only when paginating results to indicate the maximum number of items you want in the
     *        response. If additional items exist beyond the maximum you specify, the IsTruncated response element is true.
     * If you
     *        do not include this parameter, the number of items defaults to 100. Note that IAM may return fewer results,
     * even when
     *        there are more results available. In that case, the IsTruncated response element returns true, and Marker
     * contains a
     *        value to include in the subsequent call that tells the service where to continue from.
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $marker = null,
        public readonly ?int $maxItems = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listDelegationRequestsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_MARKER = $m[1];
        self::$SCHEMA_MAX_ITEMS = $m[2];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 1);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->marker,
            2 => $this->maxItems,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->marker,
            $this->maxItems
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
