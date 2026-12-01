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
 * Information about an association between a branch network interface with a trunk network interface.
 */
final class TrunkInterfaceAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TrunkInterfaceAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_BRANCH_INTERFACE_ID;
    private static Schema $SCHEMA_TRUNK_INTERFACE_ID;
    private static Schema $SCHEMA_INTERFACE_PROTOCOL;
    private static Schema $SCHEMA_VLAN_ID;
    private static Schema $SCHEMA_GRE_KEY;
    private static Schema $SCHEMA_TAGS;

    public readonly ?InterfaceProtocolType $interfaceProtocol;

    /**
     * @param ?string $associationId The ID of the association.
     * @param ?string $branchInterfaceId The ID of the branch network interface.
     * @param ?string $trunkInterfaceId The ID of the trunk network interface.
     * @param ?InterfaceProtocolType $interfaceProtocol The interface protocol. Valid values are VLAN and GRE.
     * @param ?int $vlanId The ID of the VLAN when you use the VLAN protocol.
     * @param ?int $greKey The application key when you use the GRE protocol.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $associationId = null,
        public readonly ?string $branchInterfaceId = null,
        public readonly ?string $trunkInterfaceId = null,
        InterfaceProtocolType|string|null $interfaceProtocol = null,
        public readonly ?int $vlanId = null,
        public readonly ?int $greKey = null,
        public readonly ?array $tags = null
    ) {
        $this->interfaceProtocol = $interfaceProtocol === null || $interfaceProtocol instanceof InterfaceProtocolType ? $interfaceProtocol : InterfaceProtocolType::fromValue($interfaceProtocol);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trunkInterfaceAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_BRANCH_INTERFACE_ID = $m[1];
        self::$SCHEMA_TRUNK_INTERFACE_ID = $m[2];
        self::$SCHEMA_INTERFACE_PROTOCOL = $m[3];
        self::$SCHEMA_VLAN_ID = $m[4];
        self::$SCHEMA_GRE_KEY = $m[5];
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
        if (isset($this->associationId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_ID, $this->associationId, 0);
        }
        if (isset($this->branchInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_BRANCH_INTERFACE_ID, $this->branchInterfaceId, 1);
        }
        if (isset($this->trunkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_TRUNK_INTERFACE_ID, $this->trunkInterfaceId, 2);
        }
        if (isset($this->interfaceProtocol)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_PROTOCOL, $this->interfaceProtocol->value, 3);
        }
        if (isset($this->vlanId)) {
            $serializer->serializeInteger(self::$SCHEMA_VLAN_ID, $this->vlanId, 4);
        }
        if (isset($this->greKey)) {
            $serializer->serializeInteger(self::$SCHEMA_GRE_KEY, $this->greKey, 5);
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
            0 => $this->associationId,
            1 => $this->branchInterfaceId,
            2 => $this->trunkInterfaceId,
            3 => $this->interfaceProtocol,
            4 => $this->vlanId,
            5 => $this->greKey,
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
            $this->associationId,
            $this->branchInterfaceId,
            $this->trunkInterfaceId,
            $this->interfaceProtocol,
            $this->vlanId,
            $this->greKey,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
