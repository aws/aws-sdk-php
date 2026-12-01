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
 * Describes a private IPv4 address specification for a secondary interface request.
 */
final class SecondaryInterfacePrivateIpAddressSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryInterfacePrivateIpAddressSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;

    /**
     * @param ?string $privateIpAddress The private IPv4 address.
     */
    public function __construct(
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
        $s = Schemas::secondaryInterfacePrivateIpAddressSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[0];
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
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->privateIpAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->privateIpAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
