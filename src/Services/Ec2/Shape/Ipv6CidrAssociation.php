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
 * Describes an IPv6 CIDR block association.
 */
final class Ipv6CidrAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Ipv6CidrAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPV6_CIDR;
    private static Schema $SCHEMA_ASSOCIATED_RESOURCE;

    /**
     * @param ?string $ipv6Cidr The IPv6 CIDR block.
     * @param ?string $associatedResource The resource that's associated with the IPv6 CIDR block.
     */
    public function __construct(
        public readonly ?string $ipv6Cidr = null,
        public readonly ?string $associatedResource = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipv6CidrAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPV6_CIDR = $m[0];
        self::$SCHEMA_ASSOCIATED_RESOURCE = $m[1];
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
        if (isset($this->ipv6Cidr)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR, $this->ipv6Cidr, 0);
        }
        if (isset($this->associatedResource)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATED_RESOURCE, $this->associatedResource, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipv6Cidr,
            1 => $this->associatedResource,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipv6Cidr,
            $this->associatedResource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
