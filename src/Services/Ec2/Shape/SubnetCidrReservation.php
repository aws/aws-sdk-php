<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a subnet CIDR reservation.
 */
final class SubnetCidrReservation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SubnetCidrReservation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_CIDR_RESERVATION_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_RESERVATION_TYPE;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAGS;

    public readonly ?SubnetCidrReservationType $reservationType;

    /**
     * @param ?string $subnetCidrReservationId The ID of the subnet CIDR reservation.
     * @param ?string $subnetId The ID of the subnet.
     * @param ?string $cidr The CIDR that has been reserved.
     * @param ?SubnetCidrReservationType $reservationType The type of reservation.
     * @param ?string $ownerId The ID of the account that owns the subnet CIDR reservation.
     * @param ?string $description The description assigned to the subnet CIDR reservation.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $subnetCidrReservationId = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $cidr = null,
        SubnetCidrReservationType|string|null $reservationType = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $description = null,
        public readonly ?array $tags = null
    ) {
        $this->reservationType = $reservationType === null || $reservationType instanceof SubnetCidrReservationType ? $reservationType : SubnetCidrReservationType::fromValue($reservationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::subnetCidrReservation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_CIDR_RESERVATION_ID = $m[0];
        self::$SCHEMA_SUBNET_ID = $m[1];
        self::$SCHEMA_CIDR = $m[2];
        self::$SCHEMA_RESERVATION_TYPE = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->subnetCidrReservationId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_CIDR_RESERVATION_ID, $this->subnetCidrReservationId, 0);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 1);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 2);
        }
        if (isset($this->reservationType)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_TYPE, $this->reservationType->value, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetCidrReservationId,
            1 => $this->subnetId,
            2 => $this->cidr,
            3 => $this->reservationType,
            4 => $this->ownerId,
            5 => $this->description,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetCidrReservationId,
            $this->subnetId,
            $this->cidr,
            $this->reservationType,
            $this->ownerId,
            $this->description,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
