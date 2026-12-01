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
 * A CIDR provisioned to an IPAM pool.
 */
final class IpamPoolCidr implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPoolCidr';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_FAILURE_REASON;
    private static Schema $SCHEMA_IPAM_POOL_CIDR_ID;
    private static Schema $SCHEMA_NETMASK_LENGTH;

    public readonly ?IpamPoolCidrState $state;

    /**
     * @param ?string $cidr The CIDR provisioned to the IPAM pool. A CIDR is a representation of an IP address and its
     *        associated network mask (or netmask) and refers to a range of IP addresses. An IPv4 CIDR example is
     * 10.24.34.0/23. An
     *        IPv6 CIDR example is 2001:DB8::/32.
     * @param ?IpamPoolCidrState $state The state of the CIDR.
     * @param ?IpamPoolCidrFailureReason $failureReason Details related to why an IPAM pool CIDR failed to be provisioned.
     * @param ?string $ipamPoolCidrId The IPAM pool CIDR ID.
     * @param ?int $netmaskLength The netmask length of the CIDR you'd like to provision to a pool. Can be used for
     *        provisioning Amazon-provided IPv6 CIDRs to top-level pools and for provisioning CIDRs to pools with source
     * pools.
     *        Cannot be used to provision BYOIP CIDRs to top-level pools. "NetmaskLength" or "Cidr" is required.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        IpamPoolCidrState|string|null $state = null,
        public readonly ?IpamPoolCidrFailureReason $failureReason = null,
        public readonly ?string $ipamPoolCidrId = null,
        public readonly ?int $netmaskLength = null
    ) {
        $this->state = $state === null || $state instanceof IpamPoolCidrState ? $state : IpamPoolCidrState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPoolCidr();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_STATE = $m[1];
        self::$SCHEMA_FAILURE_REASON = $m[2];
        self::$SCHEMA_IPAM_POOL_CIDR_ID = $m[3];
        self::$SCHEMA_NETMASK_LENGTH = $m[4];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 1);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeStruct(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 2);
        }
        if (isset($this->ipamPoolCidrId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_CIDR_ID, $this->ipamPoolCidrId, 3);
        }
        if (isset($this->netmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_NETMASK_LENGTH, $this->netmaskLength, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->state,
            2 => $this->failureReason,
            3 => $this->ipamPoolCidrId,
            4 => $this->netmaskLength,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->state,
            $this->failureReason,
            $this->ipamPoolCidrId,
            $this->netmaskLength
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
