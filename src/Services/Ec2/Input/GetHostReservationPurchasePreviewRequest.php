<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetHostReservationPurchasePreviewRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetHostReservationPurchasePreviewRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HOST_ID_SET;
    private static Schema $SCHEMA_OFFERING_ID;

    /**
     * @param list<string>|null $hostIdSet
     * @param ?string $offeringId The offering ID of the reservation.
     */
    public function __construct(
        public readonly ?array $hostIdSet = null,
        public readonly ?string $offeringId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getHostReservationPurchasePreviewRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HOST_ID_SET = $m[0];
        self::$SCHEMA_OFFERING_ID = $m[1];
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
        if (isset($this->hostIdSet)) {
            $serializer->serializeList(self::$SCHEMA_HOST_ID_SET, $this->hostIdSet, 0);
        }
        if (isset($this->offeringId)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_ID, $this->offeringId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->hostIdSet,
            1 => $this->offeringId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->hostIdSet,
            $this->offeringId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
