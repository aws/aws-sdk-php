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
 * Describes a target network that is associated with a Client VPN endpoint. A target network is a subnet in a VPC.
 */
final class AssociatedTargetNetwork implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociatedTargetNetwork';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_ID;
    private static Schema $SCHEMA_NETWORK_TYPE;

    public readonly ?AssociatedNetworkType $networkType;

    /**
     * @param ?string $networkId The ID of the subnet.
     * @param ?AssociatedNetworkType $networkType The target network type.
     */
    public function __construct(
        public readonly ?string $networkId = null,
        AssociatedNetworkType|string|null $networkType = null
    ) {
        $this->networkType = $networkType === null || $networkType instanceof AssociatedNetworkType ? $networkType : AssociatedNetworkType::fromValue($networkType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associatedTargetNetwork();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_ID = $m[0];
        self::$SCHEMA_NETWORK_TYPE = $m[1];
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
        if (isset($this->networkId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_ID, $this->networkId, 0);
        }
        if (isset($this->networkType)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_TYPE, $this->networkType->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkId,
            1 => $this->networkType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkId,
            $this->networkType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
