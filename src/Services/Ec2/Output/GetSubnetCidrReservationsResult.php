<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetSubnetCidrReservationsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetSubnetCidrReservationsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_IPV4_CIDR_RESERVATIONS;
    private static Schema $SCHEMA_SUBNET_IPV6_CIDR_RESERVATIONS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Ec2\Shape\SubnetCidrReservation>|null $subnetIpv4CidrReservations
     * @param list<\Aws\Services\Ec2\Shape\SubnetCidrReservation>|null $subnetIpv6CidrReservations
     * @param ?string $nextToken The token to use to retrieve the next page of results. This value is null when there are no
     *        more results to return.
     */
    public function __construct(
        public readonly ?array $subnetIpv4CidrReservations = null,
        public readonly ?array $subnetIpv6CidrReservations = null,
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
        $s = Schemas::getSubnetCidrReservationsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_IPV4_CIDR_RESERVATIONS = $m[0];
        self::$SCHEMA_SUBNET_IPV6_CIDR_RESERVATIONS = $m[1];
        self::$SCHEMA_NEXT_TOKEN = $m[2];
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
        if (isset($this->subnetIpv4CidrReservations)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IPV4_CIDR_RESERVATIONS, $this->subnetIpv4CidrReservations, 0);
        }
        if (isset($this->subnetIpv6CidrReservations)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IPV6_CIDR_RESERVATIONS, $this->subnetIpv6CidrReservations, 1);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetIpv4CidrReservations,
            1 => $this->subnetIpv6CidrReservations,
            2 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetIpv4CidrReservations,
            $this->subnetIpv6CidrReservations,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
