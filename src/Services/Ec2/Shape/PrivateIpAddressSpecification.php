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
 * Describes a secondary private IPv4 address for a network interface.
 */
final class PrivateIpAddressSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PrivateIpAddressSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PRIMARY;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;

    /**
     * @param ?bool $primary Indicates whether the private IPv4 address is the primary private IPv4 address. Only one IPv4
     *        address can be designated as primary.
     * @param ?string $privateIpAddress The private IPv4 address.
     */
    public function __construct(
        public readonly ?bool $primary = null,
        public readonly ?string $privateIpAddress = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::privateIpAddressSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PRIMARY = $m[0];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[1];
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
        if (isset($this->primary)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRIMARY, $this->primary, 0);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->primary,
            1 => $this->privateIpAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->primary,
            $this->privateIpAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
